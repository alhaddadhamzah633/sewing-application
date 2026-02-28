<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $table = 'settings';

    protected $fillable = [
        // الحسابات العامة
        'customer_account_id',
        'supplier_account_id',
        'employee_account_id',
        'tailor_account_id',
        'cutter_account_id',

        // ✅ إعدادات فاتورة البيع (الجديدة)
        'sales_revenue_account_id',     // حساب المبيعات
        'inventory_account_id',         // حساب المخزون
        'cogs_account_id',              // حساب تكلفة المبيعات
        'sales_discount_account_id',    // حساب خصم المبيعات (اختياري)
        'vat_output_account_id',        // حساب ضريبة المخرجات (اختياري إذا tax=0)

        // إعدادات عامة
        'default_currency',
        'vat_percent',

        // خيارات الترحيل
        'allow_zero_cogs',              // يسمح بإنشاء قيد COGS بمبلغ 0
        'sales_invoice_link_mode',      // poly | hybrid
    ];

    protected $casts = [
        'vat_percent'      => 'decimal:2',
        'allow_zero_cogs'  => 'boolean',
    ];

    /**
     * ✅ ترجع سجل الإعدادات الوحيد.
     * إذا ما كان موجود: تنشئه بقيم افتراضية.
     */
    public static function current(): self
    {
        return static::query()->first() ?: static::query()->create([
            'default_currency'        => 'SAR',
            'vat_percent'             => 0,
            'allow_zero_cogs'         => false,
            'sales_invoice_link_mode' => 'poly',
        ]);
    }

    // ---------------- Relations ----------------

    public function customerAccount() {
        return $this->belongsTo(Account::class, 'customer_account_id');
    }

    public function supplierAccount() {
        return $this->belongsTo(Account::class, 'supplier_account_id');
    }

    public function employeeAccount() {
        return $this->belongsTo(Account::class, 'employee_account_id');
    }

    public function tailorAccount() {
        return $this->belongsTo(Account::class, 'tailor_account_id');
    }

    public function cutterAccount() {
        return $this->belongsTo(Account::class, 'cutter_account_id');
    }

    // ✅ علاقات الإعدادات الجديدة
    public function salesRevenueAccount() {
        return $this->belongsTo(Account::class, 'sales_revenue_account_id');
    }

    public function inventoryAccount() {
        return $this->belongsTo(Account::class, 'inventory_account_id');
    }

    public function cogsAccount() {
        return $this->belongsTo(Account::class, 'cogs_account_id');
    }

    public function salesDiscountAccount() {
        return $this->belongsTo(Account::class, 'sales_discount_account_id');
    }

    public function vatOutputAccount() {
        return $this->belongsTo(Account::class, 'vat_output_account_id');
    }
}
