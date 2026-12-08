<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    protected $fillable = [
        'warehouse_id',
        'product_id',
        'user_id',
        'type',
        'stock_status',
        'quantity',
        'unit_cost',
        'reference_type',
        'reference_id',
        'notes',
    ];
    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function reference()
    {
        return $this->morphTo();
    }
}
