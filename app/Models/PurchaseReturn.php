<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseReturn extends Model
{
    protected $fillable = [
        'purchase_id',
        'supplier_id',
        'user_id',
        'invoice_number',
        'return_date',
        'total',
        'status',
        'settlement_type',
        'deducted_amount',
        'cash_refund_amount',
        'deferred_amount',
        'deferred_received_amount',
        'settlement_cashbox_id',
        'settled_at',
        'notes',
    ];

    protected $casts = [
        'return_date' => 'date',
        'total' => 'decimal:2',
        'deducted_amount' => 'decimal:2',
        'cash_refund_amount' => 'decimal:2',
        'deferred_amount' => 'decimal:2',
        'deferred_received_amount' => 'decimal:2',
        'settled_at' => 'datetime',
    ];
    public function purchase()
    {
        return $this->belongsTo(Purchase::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function stockMovements()
    {
        return $this->morphMany(StockMovement::class, 'reference');
    }

    public function items()
    {
        return $this->hasMany(PurchaseReturnItem::class);
    }
    public function cashTransactions()
    {
        return $this->morphMany(CashTransaction::class, 'reference');
    }
    public function settlementCashbox()
    {
        return $this->belongsTo(
            Cashbox::class,'settlement_cashbox_id');
    }
}
