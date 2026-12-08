<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    protected $fillable = [
        'branch_id',
        'name',
        'type',
        'code',
        'address',
        'is_active',
    ];
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
    public function warehouseStocks()
    {
        return $this->hasMany(WarehouseStock::class);
    }
    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }
    public function purchases()
    {
        return $this->hasMany(Purchase::class);
    }
    public function sales()
    {
        return $this->hasMany(Sale::class);
    }
    public function scopeWarehouses($query)
    {
        return $query->where('type', 'warehouse');
    }

    public function scopeShops($query)
    {
        return $query->where('type', 'shop');
    }
    public function outgoingTransfers()
    {
        return $this->hasMany(StockTransfer::class, 'from_warehouse_id');
    }

    public function incomingTransfers()
    {
        return $this->hasMany(StockTransfer::class, 'to_warehouse_id');
    }
}
