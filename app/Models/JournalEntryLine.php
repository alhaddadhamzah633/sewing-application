<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Partner;


class JournalEntryLine extends Model
{
    use HasFactory;

    protected $table = 'journal_entry_lines';

    protected $fillable = [
        'journal_entry_id',
        'account_id',
        'description',

        'debit',
        'credit',

        'base_debit',
        'base_credit',

        'cost_center_id',

        'partner_id',

        'due_date',

        'currency_code',
        'exchange_rate',

        'line_status',

        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'debit'         => 'float',
        'credit'        => 'float',
        'base_debit'    => 'float',
        'base_credit'   => 'float',
        'exchange_rate' => 'float',
        'due_date'      => 'date',
    ];

    /*
    |--------------------------------------------------------------------------
    | علاقات
    |--------------------------------------------------------------------------
    */

    // القيد الرئيسي
    public function journalEntry()
    {
        return $this->belongsTo(JournalEntry::class, 'journal_entry_id');
    }

    // الحساب
    public function account()
    {
        return $this->belongsTo(Account::class, 'account_id');
    }

    // مركز التكلفة
    public function costCenter()
    {
        return $this->belongsTo(CostCenter::class, 'cost_center_id');
    }

    public function partner()
    {
        return $this->belongsTo(Partner::class, 'partner_id');
    }

    /*
    |--------------------------------------------------------------------------
    | دوال مساعدة
    |--------------------------------------------------------------------------
    */

    // حساب تلقائي للقيم الأساسية
    public function calculateBaseAmounts()
    {
        $this->base_debit  = $this->debit  * $this->exchange_rate;
        $this->base_credit = $this->credit * $this->exchange_rate;
    }
}
