<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Customer extends Model
{
    use SoftDeletes,HasFactory;
    

    protected $fillable = [
        'name',
        'phone',
        'email',
        'address',
        'active'
    ];
    
    protected $casts = [
        'active' => 'boolean'
    ];
    // في App\Models\Customer.php
public function detailInvoices()
{
    return $this->hasMany(DetailInvoice::class);
}
}