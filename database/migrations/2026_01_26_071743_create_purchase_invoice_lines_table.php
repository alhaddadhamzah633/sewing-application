<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_invoice_lines', function (Blueprint $table) {
            $table->id();

            $table->foreignId('purchase_invoice_id')
                ->constrained('purchase_invoices')
                ->cascadeOnDelete();

            // إذا لم يُحدد في السطر، نأخذ warehouse_id من رأس الفاتورة
            $table->foreignId('warehouse_id')
                ->nullable()
                ->constrained('warehouses')
                ->nullOnDelete();

            $table->foreignId('item_id')
                ->constrained('items')
                ->restrictOnDelete();

            $table->string('description', 255)->nullable();

            $table->decimal('quantity', 18, 3)->default(0);

            // سعر الشراء بعملة الفاتورة
            $table->decimal('unit_price', 18, 2)->default(0);
            $table->decimal('total', 18, 2)->default(0);

            // تكلفة الوحدة بالعملة الأساسية (unit_price * exchange_rate)
            $table->decimal('base_unit_cost', 18, 6)->default(0);
            $table->decimal('base_total_cost', 18, 6)->default(0);

            $table->unsignedInteger('line_no')->default(1);

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();

            $table->index(['purchase_invoice_id', 'line_no']);
            $table->index(['warehouse_id', 'item_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_invoice_lines');
    }
};
