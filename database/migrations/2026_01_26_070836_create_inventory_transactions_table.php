<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_transactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('company_id')
                ->nullable()
                ->constrained('companies')
                ->nullOnDelete();

            $table->string('tx_number', 50)->unique();     // رقم الحركة
            $table->date('tx_date')->index();             // تاريخ الحركة

            // نوع الحركة: PURCHASE_RECEIPT, SALE_ISSUE, ADJUST_IN, ADJUST_OUT, TRANSFER, PRODUCTION_ISSUE, PRODUCTION_RECEIPT ...
            $table->string('tx_type', 50)->index();

            // ربط بالمصدر (PurchaseInvoice / SalesInvoice / ProductionOrder ...)
            $table->string('source_type')->nullable()->index();
            $table->unsignedBigInteger('source_id')->nullable()->index();

            // حالة الاعتماد
            $table->boolean('posted')->default(false)->index();
            $table->timestamp('posted_at')->nullable();
            $table->foreignId('posted_by')->nullable()->constrained('users')->nullOnDelete();

            // إلغاء بدل الحذف
            $table->boolean('cancelled')->default(false)->index();
            $table->timestamp('cancelled_at')->nullable();
            $table->foreignId('cancelled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('cancel_reason', 255)->nullable();

            $table->text('notes')->nullable();

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();

            // index مفيد للمورف
            $table->index(['source_type', 'source_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_transactions');
    }
};
