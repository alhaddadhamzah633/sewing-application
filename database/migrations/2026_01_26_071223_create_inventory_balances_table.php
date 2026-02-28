<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_balances', function (Blueprint $table) {
            $table->id();

            $table->foreignId('warehouse_id')
                ->constrained('warehouses')
                ->restrictOnDelete();

            $table->foreignId('item_id')
                ->constrained('items')
                ->restrictOnDelete();

            // الرصيد الحالي
            $table->decimal('qty_on_hand', 18, 3)->default(0);

            // متوسط التكلفة Moving Average
            $table->decimal('avg_cost', 18, 6)->default(0);

            // إجمالي تكلفة المخزون
            $table->decimal('total_cost', 18, 6)->default(0);

            $table->timestamps();

            // سطر واحد لكل (مستودع + صنف)
            $table->unique(['warehouse_id', 'item_id'], 'inv_bal_wh_item_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_balances');
    }
};
