<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_transaction_lines', function (Blueprint $table) {
            $table->id();

            $table->foreignId('inventory_transaction_id')
                ->constrained('inventory_transactions')
                ->cascadeOnDelete();

            $table->foreignId('warehouse_id')
                ->constrained('warehouses')
                ->restrictOnDelete();

            $table->foreignId('item_id')
                ->constrained('items')
                ->restrictOnDelete();

            $table->string('description', 255)->nullable();

            // كميات
            $table->decimal('qty_in', 18, 3)->default(0);
            $table->decimal('qty_out', 18, 3)->default(0);

            // تكلفة (بالعملة الأساسية للشركة)
            $table->decimal('unit_cost', 18, 6)->default(0);
            $table->decimal('total_cost', 18, 6)->default(0);

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
// بدل هذا:
// $table->index(['warehouse_id', 'item_id']);
// $table->index(['inventory_transaction_id', 'warehouse_id']);

$table->index(['warehouse_id', 'item_id'], 'itl_wh_item_idx');
$table->index(['inventory_transaction_id', 'warehouse_id'], 'itl_trx_wh_idx');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_transaction_lines');
    }
};
