<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;


class DetailInvoice extends Model
{
    use SoftDeletes, HasFactory;

    protected $fillable = [
        'invoice_number',
        'date',
        'sewing_type',
        'clothes_count',
        'customer_id',
        'transferred',
        'delivery_date',
        'sewing_date',
        'status',
        'payment_status',
        'user_id',
        'note'
    ];

    protected $casts = [
        'date' => 'date',
        'delivery_date' => 'date',
        'sewing_date' => 'date',
        'issued_at' => 'datetime',
        'transferred' => 'boolean',
        'note' => 'string',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    /**
     * العلاقة مع طلبات الفاتورة (OrderItems)
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'detail_invoice_id');
    }

    /**
     * العلاقة مع مدفوعات الفاتورة
     */
    public function payments(): HasMany
    {
        return $this->hasMany(InvoicePayment::class, 'detail_invoice_id');
    }

    /**
     * دالة لحساب إجمالي الفاتورة
     */
    public function getTotalAmountAttribute()
    {
        $ordersTotal = $this->orderItems->sum('total');
        $accessoriesTotal = $this->orderItems->flatMap->accessories->sum('total');
        
        return $ordersTotal + $accessoriesTotal;
    }

    /**
     * دالة لحساب المبلغ المدفوع
     */
    public function getPaidAmountAttribute()
    {
        return $this->payments()
            ->where('status', '!=', InvoicePayment::STATUS_CANCELLED)
            ->sum('paid_amount');
    }

    /**
     * دالة لحساب المبلغ المتبقي
     */
    public function getRemainingAmountAttribute()
    {
        return $this->total_amount - $this->paid_amount;
    }

    /**
     * دالة للتحقق من اكتمال الدفع
     */
    public function getIsFullyPaidAttribute()
    {
        return $this->remaining_amount <= 0;
    }
    public function salesInvoice()
{
    return $this->hasOne(\App\Models\SalesInvoice::class, 'detail_invoice_id');
}

}

