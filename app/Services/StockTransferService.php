<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockTransfer;
use App\Models\Warehouse;
use App\Models\WarehouseStock;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class StockTransferService
{
    protected StockService $stockService;

    public function __construct(StockService $stockService)
    {
        $this->stockService = $stockService;
    }

    public function transfer(array $data): StockTransfer
    {
        $data = Validator::make($data, [
            'from_warehouse_id' => ['required', 'integer', 'exists:warehouses,id'],
            'to_warehouse_id' => ['required', 'integer', 'exists:warehouses,id'],
            'transfer_number' => ['required', 'string', 'max:255', 'unique:stock_transfers,transfer_number'],
            'transfer_date' => ['required', 'date', 'before_or_equal:today'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'numeric', 'gt:0'],
        ])->validate();

        if ($data['from_warehouse_id'] == $data['to_warehouse_id']) {
            throw ValidationException::withMessages([
                'to_warehouse_id' => 'Source and destination warehouses must be different.',
            ]);
        }

        return DB::transaction(function () use ($data) {
            $warehouses = Warehouse::whereIn('id', [
                $data['from_warehouse_id'], $data['to_warehouse_id'],
            ])->orderBy('id')->lockForUpdate()->get()->keyBy('id');

            $sourceWarehouse = $warehouses->get($data['from_warehouse_id']);
            $destinationWarehouse = $warehouses->get($data['to_warehouse_id']);
            if (! $sourceWarehouse || ! $destinationWarehouse) {
                throw ValidationException::withMessages([
                    'warehouse' => 'Invalid warehouse selection.',
                ]);
            }

            if (! $sourceWarehouse->is_active || ! $destinationWarehouse->is_active) {
                throw ValidationException::withMessages([
                    'warehouse' => 'Both warehouses must be active.',
                ]);
            }
            $transfer = StockTransfer::create([
                'from_warehouse_id' => $sourceWarehouse->id,
                'to_warehouse_id' => $destinationWarehouse->id,
                'user_id' => Auth::id(),
                'transfer_number' => $data['transfer_number'],
                'transfer_date' => $data['transfer_date'],
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($data['items'] as $item) {
                $product = Product::findOrFail($item['product_id']);
                $quantity = $item['quantity'];

                foreach ([$sourceWarehouse->id, $destinationWarehouse->id] as $warehouseId) {
                    DB::table('warehouse_stocks')->insertOrIgnore([
                        'product_id' => $product->id,
                        'warehouse_id' => $warehouseId,
                        'quantity' => 0,
                        'average_cost' => 0,
                        'damaged_quantity' => 0,
                        'damaged_average_cost' => 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
                $stocks = WarehouseStock::where('product_id', $product->id)->whereIn('warehouse_id', [
                    $sourceWarehouse->id, $destinationWarehouse->id,
                ])->orderBy('warehouse_id')->lockForUpdate()->get();

                $sourceStock = $stocks->firstWhere(
                    'warehouse_id',
                    $sourceWarehouse->id
                );

                $destinationStock = $stocks->firstWhere(
                    'warehouse_id',
                    $destinationWarehouse->id
                );

                if (! $sourceStock || $sourceStock->quantity < $quantity) {
                    $availableQuantity = $sourceStock?->quantity ?? 0;

                    throw ValidationException::withMessages([
                        'items' => "Insufficient stock for product {$product->name}. Available: {$availableQuantity}, Requested: {$quantity}.",
                    ]);
                }

                $sourceAverageCost = $sourceStock->average_cost;
                $transfer->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_cost' => $sourceAverageCost,
                ]);

                $sourceStock->quantity -= $quantity;
                $sourceStock->save();
                $destinationStock->average_cost = $this->stockService->calculateAverageCost(
                    $destinationStock->quantity,
                    $destinationStock->average_cost,
                    $quantity,
                    $sourceAverageCost
                );

                $destinationStock->quantity += $quantity;
                $destinationStock->save();

                $transfer->stockMovements()->create([
                    'warehouse_id' => $sourceWarehouse->id,
                    'product_id' => $product->id,
                    'user_id' => Auth::id(),
                    'type' => 'transfer_out',
                    'stock_status' => 'available',
                    'quantity' => $quantity,
                    'unit_cost' => $sourceAverageCost,
                ]);

                $transfer->stockMovements()->create([
                    'warehouse_id' => $destinationWarehouse->id,
                    'product_id' => $product->id,
                    'user_id' => Auth::id(),
                    'type' => 'transfer_in',
                    'stock_status' => 'available',
                    'quantity' => $quantity,
                    'unit_cost' => $sourceAverageCost,
                ]);
            }

            return $transfer;
        });
    }
}
