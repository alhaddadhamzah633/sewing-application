<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItemImage extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'image_id',
        'order_item_id',
        'model_id',
        'value',
        'note',          // ← جديد
    ];

    protected $casts = [
        'note' => 'string', // اختياري
    ];

    public function image(): BelongsTo { return $this->belongsTo(Image::class); }
    public function orderItem(): BelongsTo { return $this->belongsTo(OrderItem::class); }
    public function model(): BelongsTo { return $this->belongsTo(Model_Type::class); }
}
