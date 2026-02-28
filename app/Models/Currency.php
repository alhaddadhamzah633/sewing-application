<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Currency extends Model
{
    use SoftDeletes, HasFactory;

    protected $fillable = [
        'name',
        'code',
        'symbol',
        'is_local',
        'is_default',
        'active',
    ];

    protected $casts = [
        'is_local'   => 'boolean',
        'is_default' => 'boolean',
        'active'     => 'boolean',
    ];

    /**
     * الشركات التي تستخدم هذه العملة كعملة افتراضية.
     */
    public function companies(): HasMany
    {
        return $this->hasMany(Company::class);
    }
    public function exchangeRate()
{
    return $this->hasOne(ExchangeRate::class);
}

/**
 * سعر الصرف عند التحويل إلى العملة الرئيسية
 */
public function convertToMain($amount)
{
    if ($this->is_default) {
        return $amount;
    }

    if (!$this->exchangeRate) {
        return $amount;
    }

    return $amount / $this->exchangeRate->rate;
}

}
