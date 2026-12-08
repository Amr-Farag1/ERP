<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cashbox extends Model
{
    protected $fillable = [
        'branch_id',
        'name',
        'code',
        'opening_balance',
        'current_balance',
        'is_active',
    ];
    protected $casts = [
        'is_active' => 'boolean',
    ];
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function supplierPayments()
    {
        return $this->hasMany(SupplierPayment::class);
    }

    public function customerPayments()
    {
        return $this->hasMany(CustomerPayment::class);
    }

    public function cashTransactions()
    {
        return $this->hasMany(CashTransaction::class);
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }
    public function purchaseReturns()
    {
        return $this->hasMany(
            PurchaseReturn::class,
            'settlement_cashbox_id'
        );
    }
    public function salesReturns()
    {
        return $this->hasMany(SalesReturn::class);
    }
}
