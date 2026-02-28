<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PartnerType extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'code','name','account_id','company_id','is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function account()
    {
        return $this->belongsTo(Account::class, 'account_id');
    }

    public function partners()
    {
        return $this->hasMany(Partner::class);
    }
}
