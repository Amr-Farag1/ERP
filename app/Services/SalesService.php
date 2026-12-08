<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Sale;
use App\Models\Warehouse;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SalesService
{
    protected StockService $stockService;

    protected CustomerPaymentService $customerPaymentService;

    public function __construct(
        StockService $stockService,
        CustomerPaymentService $customerPaymentService
    ) {
        $this->stockService = $stockService;
        $this->customerPaymentService = $customerPaymentService;
    }

    private function generateInvoiceNumber(): string
    {
        $nextNumber = (Sale::max('id') ?? 0) + 1;

        return 'SAL-'.str_pad($nextNumber, 6, '0', STR_PAD_LEFT);
    }

    private function calculateSaleTotals(array $items, array $data): array
    {
        if (empty($items)) {
            throw ValidationException::withMessages([
                'items' => 'Sale must contain at least one item.',
            ]);
        }
        $subtotal = 0;
        foreach ($items as $index => $item) {
            $quantity = $item['quantity'];
            $unitPrice = $item['unit_price'];
            $itemDiscount = ($item['discount'] ?? 0);
            if ($quantity <= 0 || $unitPrice < 0) {
                throw ValidationException::withMessages([
                    "items.{$index}" => 'Invalid quantity or unit price.',
                ]);
            }
            $itemTotal = ($quantity * $unitPrice) - $itemDiscount;
            if ($itemDiscount < 0 || $itemTotal < 0) {
                throw ValidationException::withMessages([
                    "items.{$index}.discount" => 'Invalid item discount.',
                ]);
            }
            $subtotal += $itemTotal;
        }
        $discount = (float) ($data['discount'] ?? 0);
        $additionalCost = (float) ($data['additional_cost'] ?? 0);
        if ($discount < 0 || $discount > $subtotal) {
            throw ValidationException::withMessages([
                'discount' => 'Invalid sale discount.',
            ]);
        }
        if ($additionalCost < 0) {
            throw ValidationException::withMessages([
                'additional_cost' => 'Additional cost cannot be negative.',
            ]);
        }
        $total = $subtotal - $discount + $additionalCost;
        $paidAmount = (float) ($data['paid_amount'] ?? 0);

        if ($paidAmount < 0 || $paidAmount > $total) {
            throw ValidationException::withMessages([
                'paid_amount' => 'Paid amount must be between 0 and sale total.',
            ]);
        }

        return [
            'subtotal' => $subtotal,
            'discount' => $discount,
            'additional_cost' => $additionalCost,
            'total' => $total,
            'paid_amount' => $paidAmount,
        ];
    }

    public function processSale(array $data): Sale
    {
        return DB::transaction(function () use ($data) {
            $totals = $this->calculateSaleTotals(
                $data['items'],
                $data
            );
            $sale = Sale::create([
                'customer_id' => $data['customer_id'] ?? null,
                'warehouse_id' => $data['warehouse_id'],
                'user_id' => Auth::id(),
                'invoice_number' => $this->generateInvoiceNumber(),
                'sale_date' => $data['sale_date'],
                'subtotal' => $totals['subtotal'],
                'discount' => $totals['discount'],
                'additional_cost' => $totals['additional_cost'],
                'total' => $totals['total'],
                'paid_amount' => $totals['paid_amount'],
                'status' => 'draft',
                'notes' => $data['notes'] ?? null,
            ]);
            foreach ($data['items'] as $item) {
                $product = Product::findOrFail($item['product_id']);
                $productUnit = $product->productUnits()->where('id', $item['product_unit_id'])->firstOrFail();
                $quantity = $item['quantity'];
                $unitPrice = $item['unit_price'];
                $itemDiscount = ($item['discount'] ?? 0);
                $itemTotal = ($quantity * $unitPrice) - $itemDiscount;

                $sale->saleItems()->create([
                    'product_id' => $product->id,
                    'product_unit_id' => $productUnit->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'unit_cost' => 0,
                    'discount' => $itemDiscount,
                    'total' => $itemTotal,
                ]);
            }

            return $sale;
        });
    }

    public function completeSale(Sale $sale, ?int $cashboxId = null): Sale
    {
        return DB::transaction(function () use ($sale, $cashboxId) {
            $sale = Sale::whereKey($sale->id)->lockForUpdate()->firstOrFail();
            if ($sale->status !== 'draft') {
                throw new Exception('Sale cannot be completed.');
            }
            if ($sale->paid_amount > 0 && ! $cashboxId) {
                throw ValidationException::withMessages([
                    'cashbox_id' => 'Cashbox is required for the initial payment.',
                ]);
            }
            $sale->load('saleItems.product', 'saleItems.productUnit');
            $warehouse = Warehouse::findOrFail($sale->warehouse_id);
            foreach ($sale->saleItems as $item) {
                $baseUnitCost = $this->stockService->decreaseStock(
                    $item->product,
                    $warehouse,
                    $item->quantity,
                    $item->productUnit->conversion_factor,
                    $sale
                );
                $selectedUnitCost = $baseUnitCost * $item->productUnit->conversion_factor;
                $item->update([
                    'unit_cost' => $selectedUnitCost,
                ]);
            }
            $sale->update([
                'status' => 'completed',
            ]);
            if ($sale->paid_amount > 0) {
                $this->customerPaymentService->registerPayment($sale->id, [
                    'amount' => $sale->paid_amount,
                    'cashbox_id' => $cashboxId,
                    'payment_method' => 'cash',
                    'notes' => 'Initial sale payment',
                ]);
            }

            return $sale->refresh();
        });
    }

    public function updateSale(Sale $sale, array $data): Sale
    {
        return DB::transaction(function () use ($sale, $data) {
            $sale = Sale::where('id', $sale->id)->lockForUpdate()->firstOrFail();
            if ($sale->status !== 'draft') {
                throw new Exception('Only draft sales can be updated.');
            }
            $totals = $this->calculateSaleTotals($data['items'], $data);
            $sale->saleItems()->delete();
            foreach ($data['items'] as $item) {
                $product = Product::findOrFail($item['product_id']);
                $productUnit = $product->productUnits()->where('id', $item['product_unit_id'])->firstOrFail();
                $quantity = $item['quantity'];
                $unitPrice = $item['unit_price'];
                $itemDiscount = ($item['discount'] ?? 0);
                $itemTotal = ($quantity * $unitPrice) - $itemDiscount;
                $sale->saleItems()->create([
                    'product_id' => $product->id,
                    'product_unit_id' => $productUnit->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'unit_cost' => 0,
                    'discount' => $itemDiscount,
                    'total' => $itemTotal,
                ]);
            }
            $sale->update([
                'customer_id' => $data['customer_id'] ?? null,
                'warehouse_id' => $data['warehouse_id'],
                'sale_date' => $data['sale_date'],
                'subtotal' => $totals['subtotal'],
                'discount' => $totals['discount'],
                'additional_cost' => $totals['additional_cost'],
                'total' => $totals['total'],
                'paid_amount' => $totals['paid_amount'],
                'notes' => $data['notes'] ?? null,
            ]);

            return $sale;
        });
    }

    public function cancelSale(Sale $sale): Sale
    {
        return DB::transaction(function () use ($sale) {
            $sale = Sale::where('id', $sale->id)->lockForUpdate()->firstOrFail();
            if ($sale->status !== 'draft') {
                throw new Exception('Only draft sales can be cancelled.');
            }
            $sale->update([
                'status' => 'cancelled',
            ]);

            return $sale;
        });
    }
}
