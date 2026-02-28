<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class SalesInvoice extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'sales_invoices';

    protected $fillable = [
        'detail_invoice_id',
        'invoice_number',
        'invoice_date',
        'customer_id',
        'company_id',
        'currency_id',

        'orders_total',
        'accessories_total',
        'subtotal',
        'discount',
        'tax',
        'total',
        'paid_amount',
        'remaining_amount',

        'status',
        'transferred',

        'sales_journal_entry_id',
        'cogs_journal_entry_id',

        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'invoice_date' => 'date',
        'transferred'  => 'boolean',

        'orders_total'      => 'decimal:2',
        'accessories_total' => 'decimal:2',
        'subtotal'          => 'decimal:2',
        'discount'          => 'decimal:2',
        'tax'               => 'decimal:2',
        'total'             => 'decimal:2',
        'paid_amount'       => 'decimal:2',
        'remaining_amount'  => 'decimal:2',
    ];

    public function detailInvoice()
    {
        return $this->belongsTo(DetailInvoice::class, 'detail_invoice_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }

    public function lines()
    {
        return $this->hasMany(SalesInvoiceLine::class, 'sales_invoice_id');
    }

    /**
     * ✅ ربط القيود عبر polymorphic الموجود أصلًا في JournalEntry:
     * journal_entries.source_type/source_id
     */
    public function journalEntries()
    {
        return $this->morphMany(JournalEntry::class, 'source');
    }

    public function salesJournalEntry()
    {
        return $this->belongsTo(JournalEntry::class, 'sales_journal_entry_id');
    }

    public function cogsJournalEntry()
    {
        return $this->belongsTo(JournalEntry::class, 'cogs_journal_entry_id');
    }
}
