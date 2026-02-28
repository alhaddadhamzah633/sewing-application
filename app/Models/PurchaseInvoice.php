<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseInvoice extends Model
{
    protected $table = 'purchase_invoices';

    public const STATUS_DRAFT    = 'DRAFT';
    public const STATUS_APPROVED = 'APPROVED';
    public const STATUS_RECEIVED = 'RECEIVED';
    public const STATUS_CANCELLED= 'CANCELLED';

    protected $fillable = [
        'company_id',
        'supplier_id',
        'invoice_number',
        'invoice_date',
        'warehouse_id',
        'currency_id',
        'exchange_rate',
        'subtotal',
        'discount',
        'tax',
        'total',
        'status',
        'received',
        'received_at',
        'inventory_transaction_id',
        'notes',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'invoice_date'   => 'date',
        'exchange_rate'  => 'decimal:6',
        'subtotal'       => 'decimal:2',
        'discount'       => 'decimal:2',
        'tax'            => 'decimal:2',
        'total'          => 'decimal:2',
        'received'       => 'boolean',
        'received_at'    => 'datetime',
    ];

    // ---------------- Relations ----------------

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * ⚠️ عدّل هذا لو المورد عندك Partner بدل Supplier
     */
    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
        // أو:
        // return $this->belongsTo(Partner::class, 'supplier_id');
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class, 'currency_id');
    }

    public function lines()
    {
        return $this->hasMany(PurchaseInvoiceLine::class, 'purchase_invoice_id');
    }

    public function inventoryTransaction()
    {
        return $this->belongsTo(InventoryTransaction::class, 'inventory_transaction_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // ---------------- Helper (اختياري) ----------------
    public function recalcTotals(): void
    {
        $subtotal = (float)$this->lines()->sum('total');
        $discount = (float)($this->discount ?? 0);
        $tax      = (float)($this->tax ?? 0);

        $this->subtotal = $subtotal;
        $this->total    = max(0, $subtotal - $discount + $tax);
    }
}
