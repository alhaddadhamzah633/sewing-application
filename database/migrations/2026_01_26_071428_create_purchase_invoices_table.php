<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_invoices', function (Blueprint $table) {
            $table->id();

            $table->foreignId('company_id')
                ->nullable()
                ->constrained('companies')
                ->nullOnDelete();

            // عدّل الجدول إذا الموردين عندك partners
            $table->foreignId('supplier_id')
                ->nullable()
                ->constrained('suppliers')
                ->nullOnDelete();

            $table->string('invoice_number', 50)->index();
            $table->date('invoice_date')->index();

            // مستودع افتراضي للفاتورة (يمكن أن تكون كل السطور عليه)
            $table->foreignId('warehouse_id')
                ->nullable()
                ->constrained('warehouses')
                ->nullOnDelete();

            // العملة وسعر الصرف (لو تحتاج)
            $table->foreignId('currency_id')
                ->nullable()
                ->constrained('currencies')
                ->nullOnDelete();

            $table->decimal('exchange_rate', 18, 6)->default(1);

            // مجاميع
            $table->decimal('subtotal', 18, 2)->default(0);
            $table->decimal('discount', 18, 2)->default(0);
            $table->decimal('tax', 18, 2)->default(0);
            $table->decimal('total', 18, 2)->default(0);

            // حالة المستند
            // DRAFT | APPROVED | RECEIVED | CANCELLED
            $table->string('status', 30)->default('DRAFT')->index();

            // هل تم إنشاء حركة استلام مخزني؟
            $table->boolean('received')->default(false)->index();
            $table->timestamp('received_at')->nullable();

            // ربط بحركة الاستلام (اختياري لكن مفيد)
            $table->foreignId('inventory_transaction_id')
                ->nullable()
                ->constrained('inventory_transactions')
                ->nullOnDelete();

            $table->text('notes')->nullable();

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();

            // تمييز رقم الفاتورة داخل الشركة
            $table->unique(['company_id', 'invoice_number'], 'pur_inv_company_number_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_invoices');
    }
};
