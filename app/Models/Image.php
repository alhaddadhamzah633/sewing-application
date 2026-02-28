<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Image extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'model_id',
        'path',
         'name',   // ✅ أضفنا الحقل الجديد
        'active'
    ];

    protected $casts = [
        'active' => 'boolean'
    ];

    public function model()
    {
        return $this->belongsTo(Model_Type::class, 'model_id'); // تحديد المفتاح الخارجي
    }
}