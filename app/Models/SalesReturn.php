<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalesReturn extends Model
{
    protected $fillable = [
        'invoice_number',
        'customer_id',
        'sale_id',
        'cashbox_id',
        'user_id',
        'type',
        'status',
        'settlement_type',
        'settled_amount',
        'settled_at',
        'return_date',
        'old_items_total',
        'new_items_total',
        'difference',
        'deferred_amount',
        'deferred_settled_amount',
        'deducted_amount',
        'notes',
    ];

    protected $casts = [
        'return_date' => 'date',
        'old_items_total' => 'decimal:2',
        'new_items_total' => 'decimal:2',
        'difference' => 'decimal:2',
        'settled_amount' => 'decimal:2',
        'settled_at' => 'datetime',
        'deferred_amount' => 'decimal:2',
        'deferred_settled_amount' => 'decimal:2',
        'deducted_amount' => 'decimal:2',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function cashbox()
    {
        return $this->belongsTo(Cashbox::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(SalesReturnItem::class);
    }

    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    public function stockMovements()
    {
        return $this->morphMany(StockMovement::class, 'reference');
    }

    public function cashTransactions()
    {
        return $this->morphMany(CashTransaction::class, 'reference');
    }
}
