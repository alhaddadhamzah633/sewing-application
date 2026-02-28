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
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
           $table->string('order_number')->unique();
            $table->foreignId('detail_invoice_id')->constrained('detail_invoices')->onDelete('cascade');
            $table->foreignId('detail_type_id')->constrained('detail_types')->onDelete('restrict');
            $table->foreignId('cutter_id')->nullable()->constrained('cutters')->onDelete('set null');
            $table->foreignId('tailor_id')->nullable()->constrained('tailors')->onDelete('set null');
            $table->string('fabric_type');
            $table->foreignId('item_id')->constrained('items')->onDelete('restrict');
            $table->integer('quantity')->default(1);
            $table->decimal('price', 10, 2);
            $table->decimal('total', 10, 2);
            $table->decimal('service_price', 10, 2)->nullable();
            $table->string('service_type')->nullable();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->softDeletes();
            $table->timestamps();
            
            // فهارس إضافية لتحسين الأداء
            $table->index(['detail_invoice_id']);
            $table->index(['detail_type_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
