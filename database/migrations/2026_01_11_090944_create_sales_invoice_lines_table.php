<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('sales_invoice_lines', function (Blueprint $table) {
            $table->id();

            $table->foreignId('sales_invoice_id')
                ->constrained('sales_invoices')
                ->cascadeOnDelete();

            // من أين جاء السطر؟ (طلب/إكسسوار/خدمة)
            $table->string('line_type')->default('ITEM'); // ITEM | ACCESSORY | SERVICE

            // ربط اختياري بالمصادر الأصلية
            $table->unsignedBigInteger('order_item_id')->nullable();
            $table->unsignedBigInteger('order_accessory_id')->nullable();

            // ربط اختياري بالصنف
            $table->unsignedBigInteger('item_id')->nullable();

            $table->string('description')->nullable();

            // الكمية والسعر والإجمالي
            $table->decimal('quantity', 18, 3)->default(0);
            $table->decimal('unit_price', 18, 2)->default(0);
            $table->decimal('total', 18, 2)->default(0);

            // تكلفة اختيارية لو عندك
            $table->decimal('cost_total', 18, 2)->nullable();

            // Audit
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();

            $table->timestamps();

            $table->index(['sales_invoice_id']);
            $table->index(['line_type']);
            $table->index(['item_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales_invoice_lines');
    }
};
