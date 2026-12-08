<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Purchase;
use App\Models\Warehouse;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class PurchaseService
{
    protected StockService $stockService;

    public function __construct(StockService $stockService)
    {
        $this->stockService = $stockService;
    }

    private function generateInvoiceNumber(): string
    {
        $lastPurchase = Purchase::lockForUpdate()->orderByDesc('id')->first();
        $nextNumber = $lastPurchase ? $lastPurchase->id + 1 : 1;

        return 'PUR-'.str_pad($nextNumber, 6, '0', STR_PAD_LEFT);
    }

    private function validatePurchaseData(array $data): array
    {
        $validatedData = Validator::make($data, [
            'supplier_id' => ['required', 'integer', 'exists:suppliers,id'],
            'warehouse_id' => ['required', 'integer', 'exists:warehouses,id'],
            'purchase_date' => ['required', 'date', 'before_or_equal:today'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'additional_cost' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.product_unit_id' => ['required', 'integer', 'exists:product_units,id'],
            'items.*.quantity' => ['required', 'numeric', 'gt:0'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
            'items.*.discount' => ['nullable', 'numeric', 'min:0'],
        ])->validate();
        $subtotal = 0;

        foreach ($validatedData['items'] as $index => $item) {
            $itemTotalBeforeDiscount = $item['quantity'] * $item['unit_price'];
            $itemDiscount = $item['discount'] ?? 0;

            if ($itemDiscount > $itemTotalBeforeDiscount) {
                throw ValidationException::withMessages([
                    "items.$index.discount" => 'Item discount cannot exceed item total.',
                ]);
            }
            $subtotal += $itemTotalBeforeDiscount - $itemDiscount;
        }
        if (($validatedData['discount'] ?? 0) > $subtotal) {
            throw ValidationException::withMessages([
                'discount' => 'Purchase discount cannot exceed subtotal.',
            ]);
        }

        return $validatedData;
    }

    public function processPurchase(array $data): Purchase
    {
        return DB::transaction(function () use ($data) {
            $data = $this->validatePurchaseData($data);
            $subtotal = 0;
            foreach ($data['items'] as $item) {
                $quantity = $item['quantity'];
                $unitPrice = $item['unit_price'];
                $discount = $item['discount'] ?? 0;
                $subtotal += ($quantity * $unitPrice) - $discount;
            }
            $discount = $data['discount'] ?? 0;
            $additionalCost = $data['additional_cost'] ?? 0;
            $total = $subtotal - $discount + $additionalCost;

            $purchase = Purchase::create([
                'supplier_id' => $data['supplier_id'],
                'warehouse_id' => $data['warehouse_id'],
                'user_id' => Auth::id(),
                'invoice_number' => $this->generateInvoiceNumber(),
                'purchase_date' => $data['purchase_date'],
                'subtotal' => $subtotal,
                'discount' => $discount,
                'additional_cost' => $additionalCost,
                'total' => $total,
                'notes' => $data['notes'] ?? null,
            ]);
            foreach ($data['items'] as $item) {
                $quantity = $item['quantity'];
                $unitPrice = $item['unit_price'];
                $itemDiscount = $item['discount'] ?? 0;
                $itemTotal = ($quantity * $unitPrice) - $itemDiscount;
                $product = Product::findOrFail($item['product_id']);
                $productUnit = $product->productUnits()->where('id', $item['product_unit_id'])->firstOrFail();
                $purchase->purchaseItems()->create([
                    'product_id' => $product->id,
                    'product_unit_id' => $productUnit->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'discount' => $itemDiscount,
                    'total' => $itemTotal,
                ]);
            }

            return $purchase;
        });
    }


public function receivePurchase(Purchase $purchase): Purchase
{
    return DB::transaction(function () use ($purchase) {
        $purchase = Purchase::whereKey($purchase->id)->lockForUpdate()->firstOrFail();
        if ($purchase->status !== 'draft') {
            throw new Exception('Purchase cannot be received.');
        }
        $purchase->load('purchaseItems.product', 'purchaseItems.productUnit');
        $warehouse = Warehouse::findOrFail($purchase->warehouse_id);
        $subtotal = (float) $purchase->subtotal;
        $discount = (float) $purchase->discount;
        $additionalCost = (float) $purchase->additional_cost;

        if ($subtotal <= 0 && $additionalCost > 0) {
            throw ValidationException::withMessages([
                'additional_cost' => 'Cannot allocate additional cost when purchase subtotal is zero.',
            ]);
        }
        foreach ($purchase->purchaseItems as $item) {

            $itemTotal = (float) $item->total;
            $allocatedAdjustment = 0;
            if ($subtotal > 0) {
                $allocatedAdjustment = (
                    $itemTotal / $subtotal
                ) * ($additionalCost - $discount);
            }

            $totalItemCost = $itemTotal + $allocatedAdjustment;
            $unitCost = $totalItemCost / (float) $item->quantity;
            $this->stockService->increaseStock(
                $item->product,
                $warehouse,
                $item->quantity,
                $unitCost,
                $item->productUnit->conversion_factor,
                $purchase
            );
        }

        $purchase->update([
            'status' => 'completed',
        ]);

        return $purchase;
    });
}


    public function updatePurchase(Purchase $purchase, array $data): Purchase
    {
        return DB::transaction(function () use ($purchase, $data) {
            $purchase = Purchase::whereKey($purchase->id)->lockForUpdate()->firstOrFail();
            if ($purchase->status !== 'draft') {
                throw new Exception('Only draft purchases can be updated.');
            }
            $data = $this->validatePurchaseData($data);
            $items = $data['items'];
            unset($data['items']);

            $subtotal = 0;
            $discount = $data['discount'] ?? 0;
            $additionalCost = $data['additional_cost'] ?? 0;
            $purchase->purchaseItems()->delete();
            foreach ($items as $item) {
                $product = Product::findOrFail($item['product_id']);
                $productUnit = $product->productUnits()->where('id', $item['product_unit_id'])->firstOrFail();
                $quantity = $item['quantity'];
                $unitPrice = $item['unit_price'];
                $itemDiscount = $item['discount'] ?? 0;

                $itemTotal = ($quantity * $unitPrice) - $itemDiscount;
                $subtotal += $itemTotal;

                $purchase->purchaseItems()->create([
                    'product_id' => $product->id,
                    'product_unit_id' => $productUnit->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'discount' => $itemDiscount,
                    'total' => $itemTotal,
                ]);
            }

            $total = $subtotal - $discount + $additionalCost;

            $data['subtotal'] = $subtotal;
            $data['total'] = $total;
            unset($data['paid_amount']);
            $purchase->update($data);

            return $purchase;
        });
    }
}
