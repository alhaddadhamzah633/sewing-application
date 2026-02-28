<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EmbroideryType extends Model
{
    use SoftDeletes, HasFactory;
    
    protected $fillable = [
        'type',
        'active'
    ];
    
    protected $casts = [
        'active' => 'boolean'
    ];
}