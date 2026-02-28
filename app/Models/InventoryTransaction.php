<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryTransaction extends Model
{
    protected $table = 'inventory_transactions';

    // أنواع شائعة (اختياري)
    public const TYPE_PURCHASE_RECEIPT   = 'PURCHASE_RECEIPT';
    public const TYPE_SALE_ISSUE         = 'SALE_ISSUE';
    public const TYPE_ADJUST_IN          = 'ADJUST_IN';
    public const TYPE_ADJUST_OUT         = 'ADJUST_OUT';
    public const TYPE_TRANSFER           = 'TRANSFER';
    public const TYPE_PRODUCTION_ISSUE   = 'PRODUCTION_ISSUE';
    public const TYPE_PRODUCTION_RECEIPT = 'PRODUCTION_RECEIPT';

    protected $fillable = [
        'company_id',
        'tx_number',
        'tx_date',
        'tx_type',
        'source_type',
        'source_id',
        'posted',
        'posted_at',
        'posted_by',
        'cancelled',
        'cancelled_at',
        'cancelled_by',
        'cancel_reason',
        'notes',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'tx_date'       => 'date',
        'posted'        => 'boolean',
        'posted_at'     => 'datetime',
        'cancelled'     => 'boolean',
        'cancelled_at'  => 'datetime',
    ];

    // ---------------- Relations ----------------

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function lines()
    {
        return $this->hasMany(InventoryTransactionLine::class, 'inventory_transaction_id');
    }

    // ربط بالمصدر (PurchaseInvoice / SalesInvoice / ProductionOrder ...)
    public function source()
    {
        return $this->morphTo();
    }

    public function poster()
    {
        return $this->belongsTo(User::class, 'posted_by');
    }

    public function canceller()
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // لو تحب ربط عكسي مع فاتورة شراء (اختياري)
    public function purchaseInvoice()
    {
        return $this->hasOne(PurchaseInvoice::class, 'inventory_transaction_id');
    }
}
