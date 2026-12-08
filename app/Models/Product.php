<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'brand_id',
        'name',
        'sku',
        'description',
        'purchase_price',
        'selling_price',
        'is_active',
    ];
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function productUnits()
    {
        return $this->hasMany(ProductUnit::class);
    }
    public function warehouseStocks()
    {
        return $this->hasMany(WarehouseStock::class);
    }
    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }
    public function purchaseItems()
    {
        return $this->hasMany(PurchaseItem::class);
    }
    public function saleItems()
    {
        return $this->hasMany(SaleItem::class);
    }
    public function stockTransferItems()
    {
        return $this->hasMany(StockTransferItem::class);
    }
    public function purchaseReturnItems()
    {
        return $this->hasMany(PurchaseReturnItem::class);
    }
    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }
    public function salesReturnItems()
    {
        return $this->hasMany(SalesReturnItem::class);
    }
}
