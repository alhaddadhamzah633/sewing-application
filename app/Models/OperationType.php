<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OperationType extends Model
{
    protected $table = 'operation_types';

    protected $fillable = [
        'name',
        'description',
        'model_name',
        'active',
        'created_by',
        'updated_by'
    ];

    // علاقة المستخدم الذي أنشأ السجل
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // علاقة المستخدم الذي عدّل السجل
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
