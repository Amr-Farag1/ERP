<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $fillable = [
        'name',
        'company_name',
        'phone',
        'email',
        'address',
        'tax_number',
        'is_active',
        'notes',
    ];
    public function purchases()
    {
        return $this->hasMany(Purchase::class);
    }
    public function supplierPayments()
    {
        return $this->hasMany(SupplierPayment::class);
    }
    public function purchaseReturns()
    {
        return $this->hasMany(PurchaseReturn::class);
    }
}
