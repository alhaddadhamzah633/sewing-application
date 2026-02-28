<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Model_Type extends Model
{
    use HasFactory, SoftDeletes;
    
    // تحديد اسم الجدول بشكل صريح
    protected $table = 'models';
    protected $fillable = [
        'name',
        'active'
    ];

    protected $casts = [
        'active' => 'boolean'
    ];

    public function images()
    {
        return $this->hasMany(Image::class, 'model_id'); // تحديد المفتاح الخارجي
    }
}