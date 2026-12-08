<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Warehouse;
use App\Models\WarehouseStock;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;

class StockService
{
    public function increaseStock(
        Product $product,
        Warehouse $warehouse,
        float $quantity,
        float $unitCost,
        float $conversionFactor,
        Model $reference,
        string $movementType = 'purchase'
    ): void {
        $this->validateStockInputs($quantity, $conversionFactor);
        if (! in_array($movementType, [
            'purchase',
            'purchase_return_cancel',
            'sale_return',
            'adjustment_in',
        ], true)) {
            throw new InvalidArgumentException('Invalid stock movement type.');
        }
        if ($unitCost < 0) {
            throw new InvalidArgumentException('Unit cost cannot be negative.');
        }
        $stock = $this->getOrCreateStock($product->id, $warehouse->id);
        $baseQuantity = $quantity * $conversionFactor;
        $baseUnitCost = $unitCost / $conversionFactor;

        $stock->average_cost = $this->calculateAverageCost(
            $stock->quantity,
            $stock->average_cost,
            $baseQuantity,
            $baseUnitCost
        );
        $stock->quantity += $baseQuantity;
        $stock->save();
        $this->createStockMovement(
            $product,
            $warehouse,
            $baseQuantity,
            $baseUnitCost,
            $movementType,
            $reference
        );
    }
    public function decreaseStock(
        Product $product,
        Warehouse $warehouse,
        float $quantity,
        float $conversionFactor,
        Model $reference,
        string $movementType = 'sale'
    ): float {
        $this->validateStockInputs($quantity, $conversionFactor);
        if (! in_array($movementType, ['sale', 'purchase_return'], true)) {
            throw new InvalidArgumentException('Invalid stock movement type.');
        }
        $baseQuantity = $quantity * $conversionFactor;
        $stock = $this->getOrCreateStock($product->id, $warehouse->id);
        if ($stock->quantity < $baseQuantity) {
            throw ValidationException::withMessages([
                'items' => "Insufficient stock for product {$product->name}. Available: {$stock->quantity}.",
            ]);
        }
        $baseUnitCost = $stock->average_cost;
        $stock->quantity -= $baseQuantity;
        $stock->save();
        $this->createStockMovement(
            $product,
            $warehouse,
            $baseQuantity,
            $baseUnitCost,
            $movementType,
            $reference
        );

        return $baseUnitCost;
    }

    public function increaseDamagedStock(
        Product $product,
        Warehouse $warehouse,
        float $quantity,
        float $unitCost,
        float $conversionFactor,
        Model $reference
    ): void {
        $this->validateStockInputs($quantity, $conversionFactor);
        if ($unitCost < 0) {
            throw new InvalidArgumentException('Unit cost cannot be negative.');
        }
        $stock = $this->getOrCreateStock($product->id, $warehouse->id);
        $baseQuantity = $quantity * $conversionFactor;
        $baseUnitCost = $unitCost / $conversionFactor;
        $stock->damaged_average_cost = $this->calculateAverageCost(
            $stock->damaged_quantity,
            $stock->damaged_average_cost,
            $baseQuantity,
            $baseUnitCost
        );
        $stock->damaged_quantity += $baseQuantity;
        $stock->save();
        $this->createStockMovement(
            $product,
            $warehouse,
            $baseQuantity,
            $baseUnitCost,
            'sale_return',
            $reference,
            'damaged'
        );
    }

    public function decreaseDamagedStock(
        Product $product,
        Warehouse $warehouse,
        float $quantity,
        float $conversionFactor,
        Model $reference
    ): float {
        $this->validateStockInputs($quantity, $conversionFactor);
        $baseQuantity = $quantity * $conversionFactor;
        $stock = $this->getOrCreateStock($product->id, $warehouse->id);
        if ($stock->damaged_quantity < $baseQuantity) {
            throw ValidationException::withMessages([
                'items' => "Insufficient damaged stock for product {$product->name}. Available: {$stock->damaged_quantity}.",
            ]);
        }
        $baseUnitCost = $stock->damaged_average_cost;
        $stock->damaged_quantity -= $baseQuantity;
        $stock->save();
        $this->createStockMovement(
            $product,
            $warehouse,
            $baseQuantity,
            $baseUnitCost,
            'adjustment_out',
            $reference,
            'damaged'
        );

        return $baseUnitCost;
    }


private function getOrCreateStock(int $productId, int $warehouseId): WarehouseStock
{
    $stock = WarehouseStock::where('product_id', $productId)->where('warehouse_id', $warehouseId)->lockForUpdate()->first();
    if (! $stock) {
        DB::table('warehouse_stocks')->insertOrIgnore([
            'product_id' => $productId,
            'warehouse_id' => $warehouseId,
            'quantity' => 0,
            'average_cost' => 0,
            'damaged_quantity' => 0,
            'damaged_average_cost' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $stock = WarehouseStock::where('product_id', $productId)->where('warehouse_id', $warehouseId)->lockForUpdate()->firstOrFail();
    }

    return $stock;
}


    private function validateStockInputs(float $quantity, float $conversionFactor): void
    {
        if ($quantity <= 0 || $conversionFactor <= 0) {
            throw new InvalidArgumentException(
                'Quantity and conversion factor must be greater than zero.'
            );
        }
    }

    public function calculateAverageCost(
        float $oldQuantity,
        float $oldAverageCost,
        float $newQuantity,
        float $newUnitCost
    ): float {
        $totalQuantity = $oldQuantity + $newQuantity;
        if ($totalQuantity <= 0) {
            throw new InvalidArgumentException('Cannot calculate average cost when quantity is zero.');
        }

        return (
            ($oldQuantity * $oldAverageCost) + ($newQuantity * $newUnitCost)) / $totalQuantity;
    }

    public function createStockMovement(
        Product $product,
        Warehouse $warehouse,
        float $quantity,
        float $unitCost,
        string $type,
        Model $reference,
        string $stockStatus = 'available'
    ): StockMovement {
        return $reference->stockMovements()->create([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
            'warehouse_id' => $warehouse->id,
            'type' => $type,
            'stock_status' => $stockStatus,
            'quantity' => $quantity,
            'unit_cost' => $unitCost,
        ]);
    }

    public function adjustStock(array $data): void
    {
        DB::transaction(function () use ($data) {
            if (! in_array($data['type'], ['adjustment_in', 'adjustment_out'], true)) {
                throw new InvalidArgumentException('Invalid stock adjustment type.');
            }
            $quantity = (float) $data['quantity'];
            if ($quantity <= 0) {
                throw new InvalidArgumentException('Adjustment quantity must be greater than zero.');
            }
            $stock = $this->getOrCreateStock(
                (int) $data['product_id'],
                (int) $data['warehouse_id']
            );

            if ($data['type'] === 'adjustment_in') {
                $unitCost = $data['unit_cost'] ?? null;
                if ($unitCost !== null) {
                    if ($unitCost < 0) {
                        throw new InvalidArgumentException('Unit cost cannot be negative.');
                    }
                    $stock->average_cost = $this->calculateAverageCost(
                        $stock->quantity,
                        $stock->average_cost,
                        $quantity,
                        $unitCost
                    );
                }
                $stock->quantity += $quantity;
            } else {
                if ($stock->quantity < $quantity) {
                    throw ValidationException::withMessages([
                        'quantity' => 'Insufficient stock quantity.',
                    ]);
                }
                $stock->quantity -= $quantity;
            }
            $stock->save();
            StockMovement::create([
                'user_id' => Auth::id(),
                'product_id' => $data['product_id'],
                'warehouse_id' => $data['warehouse_id'],
                'type' => $data['type'],
                'stock_status' => 'available',
                'quantity' => $quantity,
                'unit_cost' => $data['type'] === 'adjustment_in' ? ($data['unit_cost'] ?? $stock->average_cost)
                    : $stock->average_cost,
                'notes' => $data['notes'] ?? null,
            ]);
        });
    }
}
