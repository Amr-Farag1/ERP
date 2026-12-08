<?php

namespace App\Services;

use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\PurchaseReturn;
use App\Models\PurchaseReturnItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class PurchaseReturnService
{
    protected StockService $stockService;

    protected CashTransactionService $cashTransactionService;

    public function __construct(
        StockService $stockService,
        CashTransactionService $cashTransactionService
    ) {
        $this->stockService = $stockService;
        $this->cashTransactionService = $cashTransactionService;
    }

    public function generateInvoiceNumber(): string
    {
        return 'PR-'.str_pad(
            (PurchaseReturn::max('id') ?? 0) + 1, 6, '0', STR_PAD_LEFT
        );
    }

    public function validatePurchaseReturnData(array $data)
    {
        return Validator::make($data, [
            'purchase_id' => ['required', 'integer', 'exists:purchases,id'],
            'return_date' => ['required', 'date', 'before_or_equal:today'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.purchase_item_id' => ['required', 'integer', 'exists:purchase_items,id', 'distinct'],
            'items.*.quantity' => ['required', 'numeric', 'gt:0'],
            'items.*.notes' => ['nullable', 'string', 'max:1000'],
        ])->validate();
    }

    public function validatePurchaseReturnItems(array $data, Purchase $purchase)
    {
        foreach ($data['items'] as $item) {
            $purchaseItem = $purchase->purchaseItems->firstWhere('id', $item['purchase_item_id']);
            if (! $purchaseItem) {
                throw ValidationException::withMessages([
                    'purchase_item_id' => 'This item does not belong to the selected purchase.',
                ]);
            }
            $returnedQuantity = PurchaseReturnItem::where('purchase_item_id', $purchaseItem->id)
                ->whereHas('purchaseReturn', function ($query) {
                    $query->where('status', 'completed');
                })->sum('quantity');
            if ($item['quantity'] > $purchaseItem->quantity - $returnedQuantity) {
                throw ValidationException::withMessages([
                    'items' => 'Return quantity exceeds available quantity.',
                ]);
            }
        }
    }

    public function calculateReturnTotal(array $data, Purchase $purchase): float
    {
        $total = 0;
        foreach ($data['items'] as $item) {
            $purchaseItem = $purchase->purchaseItems->firstWhere('id', $item['purchase_item_id']);
            $total += $this->calculateReturnItemTotal(
                $purchase,
                $purchaseItem,
                $item['quantity']
            );
        }

        return round($total, 2);
    }

    public function validatePurchase(int $id)
    {
        $purchase = Purchase::with(['warehouse', 'purchaseItems.product', 'purchaseItems.productUnit'])
            ->lockForUpdate()->findOrFail($id);
        if ($purchase->status !== 'completed') {
            throw ValidationException::withMessages([
                'purchase' => 'Purchase must be completed before creating a return.',
            ]);
        }

        return $purchase;
    }

    public function createReturn(array $data)
    {
        return DB::transaction(function () use ($data) {
            $data = $this->validatePurchaseReturnData($data);
            $purchase = $this->validatePurchase($data['purchase_id']);
            $this->validatePurchaseReturnItems($data, $purchase);
            $total = $this->calculateReturnTotal($data, $purchase);
            $return = PurchaseReturn::create([
                'purchase_id' => $purchase->id,
                'supplier_id' => $purchase->supplier_id,
                'user_id' => Auth::id(),
                'invoice_number' => $this->generateInvoiceNumber(),
                'return_date' => $data['return_date'],
                'total' => $total,
                'status' => 'completed',
                'notes' => $data['notes'] ?? null,
            ]);
            foreach ($data['items'] as $item) {
                $purchaseItem = $purchase->purchaseItems->firstWhere('id', $item['purchase_item_id']);
                $itemTotal = $this->calculateReturnItemTotal(
                    $purchase,
                    $purchaseItem,
                    $item['quantity']
                );
                $return->items()->create([
                    'purchase_item_id' => $purchaseItem->id,
                    'product_id' => $purchaseItem->product_id,
                    'product_unit_id' => $purchaseItem->product_unit_id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $itemTotal / $item['quantity'],
                    'total' => $itemTotal,
                    'notes' => $item['notes'] ?? null,
                ]);
                $this->stockService->decreaseStock(
                    $purchaseItem->product,
                    $purchase->warehouse,
                    $item['quantity'],
                    $purchaseItem->productUnit->conversion_factor,
                    $return,
                    'purchase_return'
                );
            }

            return $return;
        });
    }

    public function cancelReturn(int $id): PurchaseReturn
    {
        return DB::transaction(function () use ($id) {
            $return = PurchaseReturn::lockForUpdate()->findOrFail($id);
            $purchase = Purchase::with('warehouse')->lockForUpdate()->findOrFail($return->purchase_id);
            if ($return->status !== 'completed' || $return->settled_at !== null) {
                throw ValidationException::withMessages([
                    'purchase_return' => 'This return cannot be cancelled.',
                ]);
            }
            $return->load([
                'items' => function ($query) {
                    return $query->orderBy('id');
                },
                'items.product',
                'items.productUnit',
            ]);
            $movements = $return->stockMovements()->where('type', 'purchase_return')->orderBy('id')->get();
            if ($movements->count() !== $return->items->count()) {
                throw ValidationException::withMessages([
                    'purchase_return' => 'Stock movements do not match return items.',
                ]);
            }
            foreach ($return->items as $index => $item) {
                $movement = $movements[$index];
                if ($movement->product_id != $item->product_id) {
                    throw ValidationException::withMessages([
                        'purchase_return' => 'Stock movement does not match return item.',
                    ]);
                }
                $factor = $item->productUnit->conversion_factor;
                $this->stockService->increaseStock(
                    $item->product,
                    $purchase->warehouse,
                    $item->quantity,
                    $movement->unit_cost * $factor,
                    $factor,
                    $return,
                    'purchase_return_cancel'
                );
            }
            $return->update([
                'status' => 'cancelled',
            ]);

            return $return;
        });
    }

    public function settleRefund(int $id, array $data): PurchaseReturn
    {
        return DB::transaction(function () use ($id, $data) {
            $data = Validator::make($data, [
                'settlement_type' => ['required', 'in:deduct,cash,deferred'],
                'cashbox_id' => [
                    'required_if:settlement_type,cash',
                    'nullable',
                    'integer',
                    'exists:cashboxes,id',
                ],
            ])->validate();

            $returnReference = PurchaseReturn::findOrFail($id);

            $purchase = Purchase::whereKey($returnReference->purchase_id)
                ->lockForUpdate()
                ->firstOrFail();

            $return = PurchaseReturn::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($return->status !== 'completed' || $return->settled_at !== null) {
                throw ValidationException::withMessages([
                    'settlement' => 'This return cannot be settled.',
                ]);
            }
            $previousReturnsTotal = $purchase->purchaseReturns()->where('status', 'completed')->where('id', '!=', $return->id)->sum('total');
            $supplierBalance = $purchase->total - $purchase->paid_amount - $previousReturnsTotal;

            $deducted = min($return->total, max(0, $supplierBalance));

            $refundAmount = $return->total - $deducted;
            if (($refundAmount <= 0 && $data['settlement_type'] !== 'deduct') ||
                ($refundAmount > 0 && $data['settlement_type'] === 'deduct')
            ) {
                throw ValidationException::withMessages([
                    'settlement_type' => 'Invalid settlement type for the remaining return amount.',
                ]);
            }
            $cashRefund = 0;
            $deferred = 0;
            $cashboxId = null;

            if ($refundAmount > 0 && $data['settlement_type'] === 'cash') {
                $this->cashTransactionService->createTransaction([
                    'cashbox_id' => $data['cashbox_id'],
                    'type' => 'in',
                    'transaction_kind' => 'original',
                    'amount' => $refundAmount,
                    'transaction_date' => now()->toDateString(),
                    'description' => 'Refund for purchase return: '.$return->invoice_number,
                ], $return);
                $cashRefund = $refundAmount;
                $cashboxId = $data['cashbox_id'];
            }

            if ($refundAmount > 0 && $data['settlement_type'] === 'deferred') {
                $deferred = $refundAmount;
            }
            $return->update([
                'settlement_type' => $data['settlement_type'],
                'deducted_amount' => $deducted,
                'cash_refund_amount' => $cashRefund,
                'deferred_amount' => $deferred,
                'settlement_cashbox_id' => $cashboxId,
                'settled_at' => now(),
            ]);

            return $return;
        });
    }

    public function receiveDeferredRefund(int $id, int $cashboxId, float $amount): PurchaseReturn
    {
        return DB::transaction(function () use ($id, $cashboxId, $amount) {
            $return = PurchaseReturn::lockForUpdate()->findOrFail($id);
            $data = Validator::make([
                'cashbox_id' => $cashboxId,
                'amount' => $amount,
            ], [
                'cashbox_id' => ['required', 'integer', 'exists:cashboxes,id'],
                'amount' => ['required', 'numeric', 'gt:0'],
            ])->validate();
            if ($return->status !== 'completed' || $return->settlement_type !== 'deferred' || ! $return->settled_at) {
                throw ValidationException::withMessages([
                    'purchase_return' => 'This return has no deferred refund.',
                ]);
            }
            $remaining = $return->deferred_amount - $return->deferred_received_amount;
            if ($data['amount'] > $remaining) {
                throw ValidationException::withMessages([
                    'amount' => 'Invalid refund amount.',
                ]);
            }
            $this->cashTransactionService->createTransaction([
                'cashbox_id' => $data['cashbox_id'],
                'type' => 'in',
                'transaction_kind' => 'original',
                'amount' => $data['amount'],
                'transaction_date' => now()->toDateString(),
                'description' => 'Deferred refund for purchase return: '.$return->invoice_number,
            ], $return);
            $return->increment(
                'deferred_received_amount',
                $data['amount']
            );

            return $return;
        });
    }

    public function calculateReturnItemTotal(Purchase $purchase, PurchaseItem $purchaseItem, float $quantity): float
    {
        $subtotal = $purchase->subtotal;
        if ($subtotal <= 0) {
            return 0;
        }
        $itemTotal = $purchaseItem->total;
        $allocatedDiscount = $purchase->discount * ($itemTotal / $subtotal);
        $netItemTotal = $itemTotal - $allocatedDiscount;

        return round(
            ($netItemTotal / $purchaseItem->quantity) * $quantity, 2);
    }
}
