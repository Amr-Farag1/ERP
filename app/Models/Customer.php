<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'email',
        'address',
        'tax_number',
        'notes',
        'is_active',
    ];
    public function sales()
    {
        return $this->hasMany(Sale::class);
    }
    public function customerPayments()
    {
        return $this->hasManyThrough(
            CustomerPayment::class,
            Sale::class,'customer_id', 'sale_id', 'id', 'id');
    }
    public function salesReturns()
    {
        return $this->hasMany(SalesReturn::class);
    }
}
