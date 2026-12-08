<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\SalesReturn;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class SalesReturnService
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
        $nextNumber = (SalesReturn::max('id') ?? 0) + 1;

        return 'RET-'.str_pad($nextNumber, 6, '0', STR_PAD_LEFT);
    }

    public function validateSale(int $saleId, int $customerId)
    {
        $sale = Sale::whereKey($saleId)->lockForUpdate()->firstOrFail();
        if ($sale->status !== 'completed') {
            throw ValidationException::withMessages([
                'sale_id' => 'Only completed sales can be returned.',
            ]);
        }
        if ($sale->customer_id !== $customerId) {
            throw ValidationException::withMessages([
                'sale_id' => 'Sale does not belong to this customer.',
            ]);
        }

        return $sale;
    }

    public function checkReturns(SaleItem $saleItem)
    {
        $returnItem = $saleItem->returnItems()->where('type', 'returned')
            ->whereHas('salesReturn', function ($query) {
                $query->where('status', '!=', 'cancelled');
            })->sum('quantity');

        return $saleItem->quantity - $returnItem;
    }

    public function checkAmount(float $remainingQuantity, float $requestedQuantity)
    {
        if ($requestedQuantity > $remainingQuantity) {
            throw ValidationException::withMessages([
                'quantity' => 'Requested quantity more than remaining quantity.',
            ]);
        }
        if ($requestedQuantity <= 0) {
            throw ValidationException::withMessages([
                'quantity' => 'Quantity must be greater than 0.',
            ]);
        }
    }

    public function calculateItemsTotal(SaleItem $saleItem, float $requestedQuantity): float
    {
        $sale = $saleItem->sale;
        $subtotal = $sale->subtotal;
        if ($subtotal <= 0) {
            return 0;
        }
        $itemTotal = $saleItem->total;
        $allocatedDiscount = $sale->discount * ($itemTotal / $subtotal);
        $netItemTotal = $itemTotal - $allocatedDiscount;

        return round(
            ($netItemTotal / $saleItem->quantity) * $requestedQuantity, 2);
    }

    public function calculateReturnTotal(array $items): float
    {
        $total = 0;
        foreach ($items as $item) {
            $sale_item = $item['sale_item'];
            $quantity = $item['quantity'];
            $totalItems = $this->calculateItemsTotal($sale_item, $quantity);
            $total += $totalItems;
        }

        return $total;
    }

    public function validateReturnData(array $data): array
    {
        return Validator::make($data, [
            'sale_id' => ['required', 'integer', 'exists:sales,id'],
            'customer_id' => ['required', 'integer', 'exists:customers,id'],
            'return_date' => ['required', 'date', 'before_or_equal:today'],
            'type' => ['required', Rule::in(['return', 'exchange'])],
            'items' => ['required', 'array', 'min:1'],
            'items.*.sale_item_id' => ['required', 'integer', 'exists:sale_items,id'],
            'items.*.quantity' => ['required', 'numeric', 'gt:0'],
            'items.*.condition' => ['required', Rule::in(['good', 'damaged'])],
            'replacement_items' => ['required_if:type,exchange', 'array', 'min:1'],
            'replacement_items.*.product_id' => ['required_if:type,exchange', 'integer', 'exists:products,id'],
            'replacement_items.*.product_unit_id' => ['required_if:type,exchange', 'integer', 'exists:product_units,id'],
            'replacement_items.*.quantity' => ['required_if:type,exchange', 'numeric', 'gt:0'],
            'notes' => ['nullable', 'string'],
        ])->validate();
    }

    public function validateReturnItems(Sale $sale, array $data)
    {
        foreach (collect($data['items'])->groupBy('sale_item_id') as $id => $items) {
            $saleItem = $sale->saleItems()->findOrFail($id);
            $quantity = $items->sum('quantity');

            $this->checkAmount($this->checkReturns($saleItem), $quantity);
        }
        if ($data['type'] === 'exchange') {
            foreach (collect($data['replacement_items'])->groupBy('product_id') as $id => $items) {
                $product = Product::findOrFail($id);
                $quantity = $items->sum(function ($item) use ($product) {
                    $unit = $product->productUnits()->findOrFail($item['product_unit_id']);

                    return $item['quantity'] * $unit->conversion_factor;
                });
                $available = $product->warehouseStocks()->where('warehouse_id', $sale->warehouse_id)->value('quantity') ?? 0;
                $this->checkAmount($available, $quantity);
            }
        }
    }

    public function settledDifference(float $oldTotal, float $newTotal): float
    {
        return $oldTotal - $newTotal;
    }

    public function createReturn(array $data): SalesReturn
    {
        return DB::transaction(function () use ($data) {
            $data = $this->validateReturnData($data);
            $sale = $this->validateSale($data['sale_id'], $data['customer_id']);
            $this->validateReturnItems($sale, $data);
            $return = SalesReturn::create([
                'sale_id' => $sale->id,
                'customer_id' => $sale->customer_id,
                'invoice_number' => $this->generateInvoiceNumber(),
                'user_id' => Auth::id(),
                'type' => $data['type'],
                'return_date' => $data['return_date'],
                'status' => 'completed',
                'old_items_total' => 0,
                'new_items_total' => 0,
                'difference' => 0,
                'settlement_type' => 'none',
                'settled_amount' => 0,
                'notes' => $data['notes'] ?? null,
            ]);
            $oldTotal = $newTotal = 0;

            foreach ($data['items'] as $item) {
                $saleItem = $sale->saleItems()->findOrFail($item['sale_item_id']);
                $product = $saleItem->product;
                $factor = $saleItem->productUnit->conversion_factor;
                $quantity = $item['quantity'];

                $total = $this->calculateItemsTotal($saleItem, $quantity);
                $oldTotal += $total;
                $return->items()->create([
                    'sale_item_id' => $saleItem->id,
                    'product_id' => $product->id,
                    'product_unit_id' => $saleItem->product_unit_id,
                    'type' => 'returned',
                    'quantity' => $quantity,
                    'unit_price' => $total / $quantity,
                    'total' => $total,
                    'condition' => $item['condition'],
                ]);
                if ($item['condition'] === 'good') {
                    $this->stockService->increaseStock(
                        $product, $sale->warehouse, $quantity,
                        $saleItem->unit_cost, $factor, $return, 'sale_return'
                    );
                } else {
                    $this->stockService->increaseDamagedStock(
                        $product, $sale->warehouse, $quantity,
                        $saleItem->unit_cost, $factor, $return
                    );
                }
            }
            if ($data['type'] === 'exchange') {
                foreach ($data['replacement_items'] as $item) {
                    $product = Product::findOrFail($item['product_id']);
                    $unit = $product->productUnits()->findOrFail($item['product_unit_id']);
                    $quantity = $item['quantity'];
                    $total = round($quantity * $unit->selling_price, 2);
                    $newTotal += $total;
                    $return->items()->create([
                        'product_id' => $product->id,
                        'product_unit_id' => $unit->id,
                        'type' => 'replacement',
                        'quantity' => $quantity,
                        'unit_price' => $unit->selling_price,
                        'total' => $total,
                    ]);
                    $this->stockService->decreaseStock(
                        $product, $sale->warehouse, $quantity,
                        $unit->conversion_factor, $return
                    );
                }
            }
            $return->update([
                'old_items_total' => $oldTotal,
                'new_items_total' => $newTotal,
                'difference' => $this->settledDifference($oldTotal, $newTotal),
            ]);

            return $return;
        });
    }

    public function cancelReturn(int $id): SalesReturn
    {
        return DB::transaction(function () use ($id) {
            $return = SalesReturn::with(['sale.warehouse', 'items.product', 'items.productUnit'])
                ->lockForUpdate()->findOrFail($id);
            if ($return->status !== 'completed' || $return->settled_at !== null) {
                throw ValidationException::withMessages([
                    'return' => 'This return cannot be cancelled.',
                ]);
            }
            $movements = $return->stockMovements()->where('type', 'sale')->get();

            foreach ($return->items as $item) {
                $factor = $item->productUnit->conversion_factor;
                if ($item->type === 'replacement') {
                    $movement = null;
                    foreach ($movements as $key => $stockMovement) {
                        if ($stockMovement->product_id == $item->product_id &&
                            abs($stockMovement->quantity - ($item->quantity * $factor)) < 0.001
                        ) {
                            $movement = $stockMovement;
                            unset($movements[$key]);
                            break;
                        }
                    }
                    if (! $movement) {
                        throw ValidationException::withMessages([
                            'return' => 'Replacement stock movement not found.',
                        ]);
                    }
                    $this->stockService->increaseStock(
                        $item->product,
                        $return->sale->warehouse,
                        $item->quantity,
                        $movement->unit_cost * $factor,
                        $factor,
                        $return,
                        'adjustment_in'
                    );
                } elseif ($item->condition === 'good') {
                    $this->stockService->decreaseStock(
                        $item->product,
                        $return->sale->warehouse,
                        $item->quantity,
                        $factor,
                        $return,
                        'sale'
                    );
                } else {
                    $this->stockService->decreaseDamagedStock(
                        $item->product,
                        $return->sale->warehouse,
                        $item->quantity,
                        $factor,
                        $return
                    );
                }
            }
            $return->update(['status' => 'cancelled']);

            return $return;
        });
    }

    public function settleReturn(int $id, array $data): SalesReturn
    {
        return DB::transaction(function () use ($id, $data) {
            $data = Validator::make($data, [
                'settlement_type' => ['required', Rule::in(['cash', 'deferred', 'none'])],
                'cashbox_id' => [
                    'required_if:settlement_type,cash',
                    'nullable',
                    'integer',
                    'exists:cashboxes,id',
                ],
            ])->validate();
            $returnReference = SalesReturn::findOrFail($id);
            $sale = Sale::whereKey($returnReference->sale_id)->lockForUpdate()->firstOrFail();
            $return = SalesReturn::whereKey($id)->lockForUpdate()->firstOrFail();
            if (
                $return->status !== 'completed' ||
                $return->settled_at !== null
            ) {
                throw ValidationException::withMessages([
                    'return' => 'This return cannot be settled.',
                ]);
            }
            $difference = $return->difference;
            $amount = abs($difference);
            $deductedAmount = 0;
            if ($difference > 0) {
                $outstandingAmount = max(
                    0,
                    $this->calculateSaleBalanceBeforeReturn($sale, $return)
                );
                $deductedAmount = min($amount, $outstandingAmount);
            }
            $remainingAmount = $amount - $deductedAmount;
            if (
                ($remainingAmount > 0 && $data['settlement_type'] === 'none') ||
                ($remainingAmount == 0 && $data['settlement_type'] !== 'none')
            ) {
                throw ValidationException::withMessages([
                    'settlement_type' => 'Invalid settlement type for the remaining return amount.',
                ]);
            }
            if ($remainingAmount > 0 && $data['settlement_type'] === 'cash') {
                $this->cashTransactionService->createTransaction([
                    'cashbox_id' => $data['cashbox_id'],
                    'type' => $difference > 0 ? 'out' : 'in',
                    'transaction_kind' => 'original',
                    'amount' => $remainingAmount,
                    'transaction_date' => $return->return_date->toDateString(),
                    'description' => 'Sales return '.$return->invoice_number,
                ], $return);
            }
            $return->update([
                'cashbox_id' => $data['settlement_type'] === 'cash' ? $data['cashbox_id'] : null,
                'settlement_type' => $data['settlement_type'],
                'deducted_amount' => $deductedAmount,
                'settled_amount' => $data['settlement_type'] === 'cash' ? $remainingAmount : 0,
                'deferred_amount' => $data['settlement_type'] === 'deferred' ? $remainingAmount : 0,
                'deferred_settled_amount' => 0,
                'settled_at' => now(),
            ]);

            return $return;
        });
    }

    public function settleDeferredAmount(int $id, int $cashboxId, float $amount): SalesReturn
    {
        return DB::transaction(function () use ($id, $cashboxId, $amount) {
            $return = SalesReturn::whereKey($id)->lockForUpdate()->firstOrFail();
            $data = Validator::make([
                'cashbox_id' => $cashboxId,
                'amount' => $amount,
            ], [
                'cashbox_id' => ['required', 'integer', 'exists:cashboxes,id'],
                'amount' => ['required', 'numeric', 'min:0.01'],
            ])->validate();
            if ($return->status !== 'completed' || $return->settlement_type !== 'deferred' || $return->settled_at === null) {
                throw ValidationException::withMessages([
                    'return' => 'This return has no deferred amount.',
                ]);
            }
            $remaining = $return->deferred_amount - $return->deferred_settled_amount;
            if ($data['amount'] > $remaining) {
                throw ValidationException::withMessages([
                    'amount' => 'Amount exceeds remaining deferred balance.',
                ]);
            }
            $this->cashTransactionService->createTransaction([
                'cashbox_id' => $data['cashbox_id'],
                'type' => $return->difference > 0 ? 'out' : 'in',
                'transaction_kind' => 'original',
                'amount' => $data['amount'],
                'transaction_date' => now()->toDateString(),
                'description' => 'Deferred settlement for sales return: '.$return->invoice_number,
            ], $return);

            $return->increment('deferred_settled_amount', $data['amount']);

            return $return;
        });
    }

    private function calculateSaleBalanceBeforeReturn(Sale $sale, SalesReturn $currentReturn): float
    {
        $previousReturns = $sale->salesReturns()->where('status', 'completed')->where('id', '!=', $currentReturn->id);
        $returnedItems = $previousReturns->sum('old_items_total');
        $replacementItems = $previousReturns->sum('new_items_total');
        $paidAmount = $sale->customerPayments()->sum('amount');

        return $sale->total - $returnedItems + $replacementItems - $paidAmount;
    }
}
