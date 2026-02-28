<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CashBox extends Model
{
    use HasFactory, SoftDeletes;
    
    protected $fillable = [
        'name',
        'name_en',
        'type',
        'is_default',
        'active',
        'account_id',   // ← أضفناه هنا
    ];

    protected $casts = [
        'is_default' => 'boolean',
        'active' => 'boolean',
    ];

    /**
     * علاقة الصندوق مع حسابه المحاسبي
     */
    public function account()
    {
        return $this->belongsTo(Account::class, 'account_id');
    }
}
