<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class InvoicePayment extends Model
{
    use SoftDeletes, HasFactory;

    protected $fillable = [
        'payment_number',
        'detail_invoice_id',
        'payment_method_id',
        'orders_total',
        'accessories_total',
        'subtotal',
        'discount',
        'tax',
        'invoice_value',
        'final_total',
        'paid_amount',
        'remaining_amount',
        'status',
        'payment_date',
        'notes',
        'user_id'
    ];

    protected $casts = [
        'orders_total' => 'decimal:2',
        'accessories_total' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'discount' => 'decimal:2',
        'tax' => 'decimal:2',
        'invoice_value' => 'decimal:2',
        'final_total' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
        'payment_date' => 'date',
    ];

    // حالات الدفع
    const STATUS_PENDING = 'معلق';
    const STATUS_COMPLETED = 'مكتمل';
    const STATUS_CANCELLED = 'ملغى';

    /**
     * العلاقة مع جدول فواتير التفصيل
     */
    public function detailInvoice(): BelongsTo
    {
        return $this->belongsTo(DetailInvoice::class);
    }

    /**
     * العلاقة مع جدول طرق الدفع
     */
    public function paymentMethod(): BelongsTo
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    /**
     * العلاقة مع المستخدم الذي قام بالدفع
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * الحصول على جميع حالات الدفع الممكنة
     */
    public static function getStatusOptions(): array
    {
        return [
            self::STATUS_PENDING,
            self::STATUS_COMPLETED,
            self::STATUS_CANCELLED
        ];
    }

    /**
     * التحقق إذا كانت حالة الدفع صالحة
     */
    public function isValidStatus(string $status): bool
    {
        return in_array($status, self::getStatusOptions());
    }

    /**
     * نطاق الاستعلام للمدفوعات المعلقة
     */
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    /**
     * نطاق الاستعلام للمدفوعات المكتملة
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', self::STATUS_COMPLETED);
    }

    /**
     * نطاق الاستعلام للمدفوعات الملغاة
     */
    public function scopeCancelled($query)
    {
        return $query->where('status', self::STATUS_CANCELLED);
    }

    /**
     * نطاق الاستعلام للمدفوعات حسب التاريخ
     */
    public function scopeByDate($query, $startDate, $endDate = null)
    {
        if ($endDate === null) {
            return $query->whereDate('payment_date', $startDate);
        }

        return $query->whereBetween('payment_date', [$startDate, $endDate]);
    }

    /**
     * حدث يتم تشغيله عند إنشاء النموذج
     */
    protected static function booted()
    {
        static::creating(function ($invoicePayment) {
            // حساب القيم تلقائياً إذا لم يتم توفيرها
            if (empty($invoicePayment->subtotal)) {
                $invoicePayment->subtotal = $invoicePayment->orders_total + $invoicePayment->accessories_total;
            }

            if (empty($invoicePayment->invoice_value)) {
                $invoicePayment->invoice_value = $invoicePayment->subtotal - $invoicePayment->discount;
            }

            if (empty($invoicePayment->final_total)) {
                $invoicePayment->final_total = $invoicePayment->invoice_value + $invoicePayment->tax;
            }

            if (empty($invoicePayment->remaining_amount)) {
                $invoicePayment->remaining_amount = $invoicePayment->final_total - $invoicePayment->paid_amount;
            }

            // تعيين حالة الدفع بناءً على المبلغ المتبقي
            if ($invoicePayment->remaining_amount <= 0) {
                $invoicePayment->status = self::STATUS_COMPLETED;
            } elseif ($invoicePayment->paid_amount > 0) {
                $invoicePayment->status = self::STATUS_PENDING;
            }
        });

        static::updating(function ($invoicePayment) {
            // إعادة الحساب عند تحديث الحقول المالية
            if ($invoicePayment->isDirty(['orders_total', 'accessories_total'])) {
                $invoicePayment->subtotal = $invoicePayment->orders_total + $invoicePayment->accessories_total;
            }

            if ($invoicePayment->isDirty(['subtotal', 'discount'])) {
                $invoicePayment->invoice_value = $invoicePayment->subtotal - $invoicePayment->discount;
            }

            if ($invoicePayment->isDirty(['invoice_value', 'tax'])) {
                $invoicePayment->final_total = $invoicePayment->invoice_value + $invoicePayment->tax;
            }

            if ($invoicePayment->isDirty(['final_total', 'paid_amount'])) {
                $invoicePayment->remaining_amount = $invoicePayment->final_total - $invoicePayment->paid_amount;
                
                // تحديث حالة الدفع بناءً على المبلغ المتبقي
                if ($invoicePayment->remaining_amount <= 0) {
                    $invoicePayment->status = self::STATUS_COMPLETED;
                } elseif ($invoicePayment->paid_amount > 0) {
                    $invoicePayment->status = self::STATUS_PENDING;
                }
            }
        });
    }

    /**
     * التحقق إذا كان الدفع مكتملاً
     */
    public function isCompleted(): bool
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    /**
     * التحقق إذا كان الدفع معلقاً
     */
    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * التحقق إذا كان الدفع ملغى
     */
    public function isCancelled(): bool
    {
        return $this->status === self::STATUS_CANCELLED;
    }

    /**
     * الحصول على المبلغ المتبقي للدفع
     */
    public function getRemainingAmountAttribute(): float
    {
        return max(0, $this->final_total - $this->paid_amount);
    }

    /**
     * الحصول على نسبة الدفع
     */
    public function getPaymentPercentageAttribute(): float
    {
        if ($this->final_total <= 0) {
            return 0;
        }

        return ($this->paid_amount / $this->final_total) * 100;
    }

    /**
 * إنشاء رقم دفعة فريد (دالة ثابتة)
 */
/**
 * إنشاء رقم دفعة فريد باستخدام UUID
 */
public static function generatePaymentNumber()
{
    return 'PAY-' . \Illuminate\Support\Str::uuid()->toString();
}
}