<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('invoice_payments', function (Blueprint $table) {
            $table->id();
            
            // رقم الدفع (يمكن أن يكون تلقائي أو يدوي)
            $table->string('payment_number')->unique();
            
            // العلاقة مع جدول فواتير التفصيل
            $table->foreignId('detail_invoice_id')
                  ->constrained('detail_invoices')
                  ->onDelete('cascade');
            
            // العلاقة مع جدول طرق الدفع
            $table->foreignId('payment_method_id')
                  ->constrained('payment_methods')
                  ->onDelete('restrict');
            
            // المبالغ المالية
            $table->decimal('orders_total', 15, 2)->default(0); // إجمالي الطلبات
            $table->decimal('accessories_total', 15, 2)->default(0); // إجمالي الإكسسوارات
            $table->decimal('subtotal', 15, 2)->default(0); // المجموع الفرعي
            $table->decimal('discount', 15, 2)->default(0); // الخصم
            $table->decimal('tax', 15, 2)->default(0); // القيمة المضافة (الضريبة)
            $table->decimal('invoice_value', 15, 2)->default(0); // قيمة الفاتورة
            $table->decimal('final_total', 15, 2)->default(0); // الإجمالي النهائي
            $table->decimal('paid_amount', 15, 2)->default(0); // المبلغ المدفوع
            $table->decimal('remaining_amount', 15, 2)->default(0); // المبلغ المتبقي
            
            // حالة الدفع
            $table->enum('status', ['معلق', 'مكتمل', 'ملغى'])->default('معلق');
            
            // تاريخ الدفع
            $table->date('payment_date');
            
            // ملاحظات
            $table->text('notes')->nullable();
            
            // المستخدم الذي قام بالدفع
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('cascade');
            
            // الحقول الزمنية
            $table->softDeletes();
            $table->timestamps();
            
            // فهارس لتحسين الأداء
            $table->index(['detail_invoice_id']);
            $table->index(['payment_method_id']);
            $table->index(['payment_number']);
            $table->index(['payment_date']);
            $table->index(['status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoice_payments');
    }
};
