<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    protected $fillable = [
        'supplier_id',
        'warehouse_id',
        'user_id',
        'invoice_number',
        'purchase_date',
        'subtotal',
        'discount',
        'additional_cost',
        'total',
        'paid_amount',
        'notes',
        'status',
    ];
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function purchaseItems()
    {
        return $this->hasMany(PurchaseItem::class);
    }
    public function supplierPayments()
    {
        return $this->hasMany(SupplierPayment::class);
    }
    public function stockMovements()
    {
        return $this->morphMany(StockMovement::class, 'reference');
    }
    public function purchaseReturns()
    {
        return $this->hasMany(PurchaseReturn::class);
    }
}
