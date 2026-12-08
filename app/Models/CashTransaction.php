<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CashTransaction extends Model
{
    protected $fillable = [
        'cashbox_id',
        'user_id',
        'type',
        'transaction_kind',
        'amount',
        'reference_type',
        'reference_id',
        'transaction_date',
        'description',
    ];
    public function reference()
    {
        return $this->morphTo();
    }

    public function cashbox()
    {
        return $this->belongsTo(Cashbox::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
