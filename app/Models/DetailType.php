<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DetailType extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'notes',
        'active'
    ];

    protected $casts = [
        'active' => 'boolean'
    ];

     public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}