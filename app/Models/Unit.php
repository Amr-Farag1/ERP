<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    protected $fillable = [
        'name',
        'symbol',
        'is_active'
    ];
    public function productUnits()
    {
        return $this->hasMany(ProductUnit::class);
    }
}
