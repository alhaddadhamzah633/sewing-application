<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CostCenter extends Model
{
    protected $table = 'cost_centers';

    protected $fillable = [
        'name',
        'code',
        'description',
        'parent_id',
        'active',
        'created_by',
        'updated_by'
    ];

    // علاقة المركز الأب
    public function parent()
    {
        return $this->belongsTo(CostCenter::class, 'parent_id');
    }

    // علاقة المراكز الأبناء
    public function children()
    {
        return $this->hasMany(CostCenter::class, 'parent_id');
    }

    // المستخدم الذي أنشأ السجل
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // المستخدم الذي عدل السجل
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
