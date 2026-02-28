<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Account extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'accounts';

    protected $fillable = [
        'code',
        'name',
        'account_type_id',
        'parent_id',
        'level',
        'is_leaf',
        'is_active',
        'currency_id',
        'company_id',
        'description',
    ];

    protected $casts = [
        'is_leaf'   => 'boolean',
        'is_active' => 'boolean',
    ];

    /*
     |----------------------------------------
     | علاقات
     |----------------------------------------
     */

    // نوع الحساب (أصل، خصم، إيراد، مصروف…)
    public function type()
    {
        return $this->belongsTo(AccountType::class, 'account_type_id');
    }

    // الحساب الأب في الشجرة
    public function parent()
    {
        return $this->belongsTo(Account::class, 'parent_id');
    }

    // الأبناء المباشرون في الشجرة
    public function children()
    {
        return $this->hasMany(Account::class, 'parent_id');
    }

    // الأبناء بشكل متكرر (شجرة كاملة)
    public function childrenRecursive()
    {
        return $this->children()->with('childrenRecursive');
    }

    // العملة (اختياري)
    public function currency()
    {
        return $this->belongsTo(Currency::class, 'currency_id');
    }

    // الشركة (اختياري)
    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }
public function cashBoxes()
{
    return $this->hasMany(CashBox::class, 'account_id');
}

    /*
     |----------------------------------------
     | Scopes / خصائص مساعدة
     |----------------------------------------
     */

    // الحسابات الجذرية (بدون أب)
    public function scopeRoots($query)
    {
        return $query->whereNull('parent_id');
    }

    // اسم كامل: الكود + الاسم
    public function getFullNameAttribute(): string
    {
        return trim($this->code . ' - ' . $this->name);
    }
    
     // علاقة واحد لكثير مع ItemGroups
    public function itemGroups()
    {
        return $this->hasMany(ItemGroup::class);
    }

    // علاقة واحد لكثير مع ExpenseTypes
    public function expenseTypes()
    {
        return $this->hasMany(ExpenseType::class);
    }
}
