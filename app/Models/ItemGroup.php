<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ItemGroup extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'active',
            'account_id', // الربط بالحساب
    ];

    protected $casts = [
        'active' => 'boolean'
    ];

      // علاقة عكسية إلى الحساب
    public function account()
    {
        return $this->belongsTo(Account::class);
    }
}