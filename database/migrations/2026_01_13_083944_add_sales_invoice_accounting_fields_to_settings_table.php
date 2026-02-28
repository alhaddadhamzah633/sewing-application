<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {

            // حسابات قيود فاتورة البيع
            if (!Schema::hasColumn('settings', 'sales_revenue_account_id')) {
                $table->foreignId('sales_revenue_account_id')
                    ->nullable()
                    ->constrained('accounts')
                    ->nullOnDelete();
            }

            if (!Schema::hasColumn('settings', 'vat_output_account_id')) {
                $table->foreignId('vat_output_account_id')
                    ->nullable()
                    ->constrained('accounts')
                    ->nullOnDelete();
            }

            if (!Schema::hasColumn('settings', 'inventory_account_id')) {
                $table->foreignId('inventory_account_id')
                    ->nullable()
                    ->constrained('accounts')
                    ->nullOnDelete();
            }

            if (!Schema::hasColumn('settings', 'cogs_account_id')) {
                $table->foreignId('cogs_account_id')
                    ->nullable()
                    ->constrained('accounts')
                    ->nullOnDelete();
            }

            if (!Schema::hasColumn('settings', 'sales_discount_account_id')) {
                $table->foreignId('sales_discount_account_id')
                    ->nullable()
                    ->constrained('accounts')
                    ->nullOnDelete();
            }

            // خيارات التحكم بالمنطق
            if (!Schema::hasColumn('settings', 'allow_zero_cogs')) {
                $table->boolean('allow_zero_cogs')->default(false);
            }

            // poly = ربط القيود عبر source_type/source_id فقط
            // hybrid = poly + تخزين sales_journal_entry_id و cogs_journal_entry_id داخل SalesInvoice (إن وجدت الأعمدة)
            if (!Schema::hasColumn('settings', 'sales_invoice_link_mode')) {
                $table->string('sales_invoice_link_mode', 20)->default('poly');
            }
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {

            if (Schema::hasColumn('settings', 'sales_revenue_account_id')) {
                $table->dropForeign(['sales_revenue_account_id']);
                $table->dropColumn('sales_revenue_account_id');
            }

            if (Schema::hasColumn('settings', 'vat_output_account_id')) {
                $table->dropForeign(['vat_output_account_id']);
                $table->dropColumn('vat_output_account_id');
            }

            if (Schema::hasColumn('settings', 'inventory_account_id')) {
                $table->dropForeign(['inventory_account_id']);
                $table->dropColumn('inventory_account_id');
            }

            if (Schema::hasColumn('settings', 'cogs_account_id')) {
                $table->dropForeign(['cogs_account_id']);
                $table->dropColumn('cogs_account_id');
            }

            if (Schema::hasColumn('settings', 'sales_discount_account_id')) {
                $table->dropForeign(['sales_discount_account_id']);
                $table->dropColumn('sales_discount_account_id');
            }

            if (Schema::hasColumn('settings', 'allow_zero_cogs')) {
                $table->dropColumn('allow_zero_cogs');
            }

            if (Schema::hasColumn('settings', 'sales_invoice_link_mode')) {
                $table->dropColumn('sales_invoice_link_mode');
            }
        });
    }
};
