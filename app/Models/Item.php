<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Item extends Model
{
    use SoftDeletes, HasFactory;
    
    protected $fillable = [
        'name',
        'image',
        'barcode',
        'item_group_id',
        'active'
    ];
    
    protected $casts = [
        'active' => 'boolean'
    ];

    public function group()
    {
        return $this->belongsTo(ItemGroup::class, 'item_group_id');
    }
}