<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AccountType extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'account_types';

    protected $fillable = [
        'name',
        'nature',
        'description',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    /**
     * label عربي لطبيعة الحساب
     */
    public function getNatureLabelAttribute(): string
    {
        return $this->nature === 'debit' ? 'مدين' : 'دائن';
    }
}
