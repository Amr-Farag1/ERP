<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierPayment extends Model
{
    protected $fillable = [
        'supplier_id',
        'purchase_id',
        'cashbox_id',
        'user_id',
        'amount',
        'payment_date',
        'payment_method',
        'reference_number',
        'notes',
    ];
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
    public function cashbox()
    {
        return $this->belongsTo(Cashbox::class);
    }
    public function purchase()
    {
        return $this->belongsTo(Purchase::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function cashTransactions()
    {
        return $this->morphMany(CashTransaction::class, 'reference');
    }
}
