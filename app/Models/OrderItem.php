<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OrderItem extends Model
{
    use SoftDeletes, HasFactory;

    protected $fillable = [
        'order_number',
        'detail_invoice_id',
        'detail_type_id',
        'cutter_id',
        'tailor_id',
        'fabric_type',
        'item_id',
        'quantity',
        'price',
        'total',
        'service_price',
        'service_type',
        'order_status', // تم إضافة هذا الحقل
        'user_id' ,
           'note',         // ← حقل الملاحظة الجديد
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'total' => 'decimal:2',
        'service_price' => 'decimal:2',
    ];

    // القيم الممكنة لحالة الطلب
    const STATUS_DRAFT = 'مسودة';
    const STATUS_CUTTING = 'مرحلة القص';
    const STATUS_SEWING = 'مرحلة الخياطة';
    const STATUS_READY = 'جاهز';
    const STATUS_DELIVERED = 'مسلم';
    const STATUS_COMPLETED = 'منتهي';

    // العلاقات
    public function detailInvoice()
    {
        return $this->belongsTo(DetailInvoice::class);
    }

    public function detailType()
    {
        return $this->belongsTo(DetailType::class);
    }

    public function cutter()
    {
        return $this->belongsTo(Cutter::class);
    }

    public function tailor()
    {
        return $this->belongsTo(Tailor::class);
    }

    public function item()
{
    return $this->belongsTo(Item::class, 'item_id');
}

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // دالة للحصول على جميع الحالات الممكنة
    public static function getStatusOptions()
    {
        return [
            self::STATUS_DRAFT,
            self::STATUS_CUTTING,
            self::STATUS_SEWING,
            self::STATUS_READY,
            self::STATUS_DELIVERED,
            self::STATUS_COMPLETED
        ];
    }

    // دالة للتحقق إذا كانت الحالة صالحة
    public function isValidStatus($status)
    {
        return in_array($status, self::getStatusOptions());
    }
     /**
     * العلاقة مع جدول إكسسوارات الطلب
     */
    public function accessories(): HasMany
    {
        return $this->hasMany(OrderAccessory::class, 'order_item_id');
    }
    /**
     * العلاقة مع مقاسات الطلب
     */
    public function orderMeasurements(): HasMany
    {
        return $this->hasMany(OrderMeasurement::class, 'order_item_id');
    }

    /**
     * العلاقة مع صور الطلب
     */
    public function orderItemImages(): HasMany
    {
        return $this->hasMany(OrderItemImage::class, 'order_item_id');
    }

}