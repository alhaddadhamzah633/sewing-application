<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderMeasurement extends Model
{
    use SoftDeletes, HasFactory;

    protected $table = 'order_measurements';

    protected $fillable = [
        'order_item_id',
        'measurement_encoding_id',
        'value'
    ];

    protected $casts = [
        'value' => 'decimal:2'
    ];

    /**
     * العلاقة مع جدول الطلبات (OrderItem)
     */
    public function orderItem(): BelongsTo
    {
        return $this->belongsTo(OrderItem::class);
    }

    /**
     * العلاقة مع جدول ترميز المقاسات (MeasurementEncoding)
     */
    public function measurementEncoding(): BelongsTo
    {
        return $this->belongsTo(MeasurementEncoding::class);
    }

    /**
     * دالة للحصول على اسم المقاس مع القيمة
     */
    public function getMeasurementWithValueAttribute(): string
    {
        return "{$this->measurementEncoding->name}: {$this->value}";
    }

    /**
     * دالة للتحقق إذا كان المقاس مفعل
     */
    public function isActive(): bool
    {
        return $this->measurementEncoding->active;
    }

    /**
     * دالة للبحث عن مقاسات طلب معين
     */
    public static function getByOrderItem($orderItemId)
    {
        return static::with('measurementEncoding')
                    ->where('order_item_id', $orderItemId)
                    ->orderBy('measurement_encoding_id')
                    ->get();
    }

    /**
     * دالة للحصول على قيمة مقاس معين لطلب معين
     */
    public static function getMeasurementValue($orderItemId, $measurementEncodingId)
    {
        $measurement = static::where('order_item_id', $orderItemId)
                            ->where('measurement_encoding_id', $measurementEncodingId)
                            ->first();

        return $measurement ? $measurement->value : null;
    }
}