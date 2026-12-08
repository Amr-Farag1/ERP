<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $fillable = [
        'cashbox_id',
        'user_id',
        'title',
        'category',
        'amount',
        'expense_date',
        'description',
        'notes',
        'is_cancelled',
        'cancelled_at',
    ];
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
