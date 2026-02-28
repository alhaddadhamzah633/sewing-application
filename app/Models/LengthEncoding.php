<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LengthEncoding extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'detail_type_id',
        'from_length',
        'to_length',
        'single_width_fabric_consumption',
        'double_width_fabric_consumption'
    ];

    protected $casts = [
        'from_length' => 'decimal:2',
        'to_length' => 'decimal:2',
        'single_width_fabric_consumption' => 'decimal:2',
        'double_width_fabric_consumption' => 'decimal:2'
    ];

    public function detailType()
    {
        return $this->belongsTo(DetailType::class);
    }
}