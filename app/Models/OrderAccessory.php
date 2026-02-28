<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OrderAccessory extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * الحقول التي يمكن تعبئتها جماعياً.
     *
     * @var array<string>
     */
    protected $fillable = [
        'embroidery_type_id',
        'accessory_type_id',
        'order_item_id',
        'quantity',
        'price',
        'total',
    ];

    /**
     * الحقول التي يجب إخفاؤها عند التحويل إلى مصفوفة أو JSON.
     *
     * @var array<string>
     */
    protected $hidden = [
        'deleted_at',
    ];

    /**
     * الحقول التي يجب تحويلها إلى أنواع بيانات محددة.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'quantity' => 'integer',
        'price' => 'decimal:2',
        'total' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * القيم الافتراضية لسمات النموذج.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'quantity' => 1,
        'price' => 0,
        'total' => 0,
    ];

    /**
     * العلاقة مع جدول أنواع التطريز.
     */
    public function embroideryType(): BelongsTo
    {
        return $this->belongsTo(EmbroideryType::class);
    }

    /**
     * العلاقة مع جدول أنواع الإكسسوارات.
     */
    public function accessoryType(): BelongsTo
    {
        return $this->belongsTo(AccessoryType::class);
    }

    /**
     * العلاقة مع جدول طلبات الفواتير.
     */
    public function orderItem(): BelongsTo
    {
        return $this->belongsTo(OrderItem::class);
    }

    /**
     * نطاق الاستعلام للعناصر النشطة فقط.
     */
    public function scopeActive($query)
    {
        return $query->whereNull('deleted_at');
    }

    /**
     * نطاق الاستعلام للعناصر المحذوفة.
     */
    public function scopeTrashed($query)
    {
        return $query->whereNotNull('deleted_at');
    }

    /**
     * نطاق الاستعلام للعناصر المرتبطة بنوع تطريز معين.
     */
    public function scopeWithEmbroideryType($query, $embroideryTypeId)
    {
        return $query->where('embroidery_type_id', $embroideryTypeId);
    }

    /**
     * نطاق الاستعلام للعناصر المرتبطة بنوع إكسسوار معين.
     */
    public function scopeWithAccessoryType($query, $accessoryTypeId)
    {
        return $query->where('accessory_type_id', $accessoryTypeId);
    }

    /**
     * نطاق الاستعلام للعناصر المرتبطة بطلب معين.
     */
    public function scopeWithOrderItem($query, $orderItemId)
    {
        return $query->where('order_item_id', $orderItemId);
    }

    /**
     * حدث "تم الإنشاء" للنموذج.
     */
    protected static function booted()
    {
        static::creating(function ($orderAccessory) {
            // حساب الإجمالي تلقائياً إذا لم يتم توفيره
            if (empty($orderAccessory->total)) {
                $orderAccessory->total = $orderAccessory->price * $orderAccessory->quantity;
            }
        });

        static::updating(function ($orderAccessory) {
            // إعادة حساب الإجمالي إذا تغير السعر أو الكمية
            if ($orderAccessory->isDirty(['price', 'quantity'])) {
                $orderAccessory->total = $orderAccessory->price * $orderAccessory->quantity;
            }
        });
    }
}