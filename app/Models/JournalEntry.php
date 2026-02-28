<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class JournalEntry extends Model
{
    use HasFactory;

    protected $table = 'journal_entries';

    protected $fillable = [
        'entry_number',
        'entry_date',
        'entry_type',

        'operation_type_id',
        'source_type',
        'source_id',
        'cost_center_id',

        'currency_id',
        'exchange_rate',

        'description',

        'total_debit',
        'total_credit',

        'posted',
        'posted_at',
        'posted_by',
'fiscal_year_id',
        'cancelled',
        'cancelled_at',
        'cancelled_by',
        'cancel_reason',

        'reversal_of_id',
        'reversal_entry_id',
        'reversed_at',
        'reversed_by',
        'reversal_reason',

        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'entry_date'   => 'date',
        'posted'       => 'boolean',
        'cancelled'    => 'boolean',
        'reversed_at'  => 'datetime',
        'posted_at'    => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | علاقات
    |--------------------------------------------------------------------------
    */

    // سطور القيد
    public function lines()
    {
        return $this->hasMany(JournalEntryLine::class, 'journal_entry_id');
    }

    // نوع العملية المحاسبية
    public function operationType()
    {
        return $this->belongsTo(OperationType::class, 'operation_type_id');
    }

    // مركز التكلفة
    public function costCenter()
    {
        return $this->belongsTo(CostCenter::class, 'cost_center_id');
    }

    // القيد الذي عكسه هذا القيد
    public function reversedEntry()
    {
        return $this->belongsTo(JournalEntry::class, 'reversal_of_id');
    }

    // القيد الناتج عن العكس
    public function reversalEntry()
    {
        return $this->belongsTo(JournalEntry::class, 'reversal_entry_id');
    }
public function fiscalYear()
{
    return $this->belongsTo(FiscalYear::class, 'fiscal_year_id');
}
    // مصدر القيد (ديناميكي)
    public function source()
    {
        return $this->morphTo();
    }
}
