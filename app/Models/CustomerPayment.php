<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerPayment extends Model
{
    protected $fillable = [
        'sale_id',
        'cashbox_id',
        'user_id',
        'amount',
        'payment_date',
        'payment_method',
        'reference_number',
        'notes',
    ];

    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }
    public function cashbox()
    {
        return $this->belongsTo(Cashbox::class);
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
