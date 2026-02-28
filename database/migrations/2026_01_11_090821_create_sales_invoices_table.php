<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('sales_invoices', function (Blueprint $table) {
            $table->id();

            // مصدرها فاتورة المقاسات (واحدة مقابل واحدة)
            $table->foreignId('detail_invoice_id')
                ->unique()
                ->constrained('detail_invoices')
                ->cascadeOnDelete();

            // رقم وتاريخ فاتورة البيع
            $table->string('invoice_number')->unique();
            $table->date('invoice_date');

            // العميل
            $table->foreignId('customer_id')->constrained('customers');

            // الشركة + العملة (حسب نظامك متعدد الشركات)
            $table->foreignId('company_id')->nullable()->constrained('companies');
            $table->foreignId('currency_id')->nullable()->constrained('currencies');

            // مبالغ الفاتورة (Snapshot)
            $table->decimal('orders_total', 18, 2)->default(0);
            $table->decimal('accessories_total', 18, 2)->default(0);

            // subtotal = orders_total + accessories_total (حسب منطقك الحالي)
            $table->decimal('subtotal', 18, 2)->default(0);

            $table->decimal('discount', 18, 2)->default(0);
            $table->decimal('tax', 18, 2)->default(0);

            // total = subtotal - discount + tax
            $table->decimal('total', 18, 2)->default(0);

            // المدفوع والمتبقي
            $table->decimal('paid_amount', 18, 2)->default(0);
            $table->decimal('remaining_amount', 18, 2)->default(0);

            // حالات عامة
            $table->string('status')->default('DRAFT'); // DRAFT / POSTED / CANCELLED .. حسب رغبتك
            $table->boolean('transferred')->default(false); // هل تم ترحيلها محاسبيًا؟

            // ربط اختياري بالقيدين الناتجين (ليس شرط، لكن مفيد)
            $table->foreignId('sales_journal_entry_id')->nullable()
                ->constrained('journal_entries')
                ->nullOnDelete();

            $table->foreignId('cogs_journal_entry_id')->nullable()
                ->constrained('journal_entries')
                ->nullOnDelete();

            // Audit
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['invoice_date']);
            $table->index(['customer_id']);
            $table->index(['detail_invoice_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales_invoices');
    }
};
