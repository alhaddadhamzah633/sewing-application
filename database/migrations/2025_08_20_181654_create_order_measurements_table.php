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
        Schema::create('order_measurements', function (Blueprint $table) {
            $table->id();
            
            // العلاقة مع جدول الطلبات (order_items)
            $table->foreignId('order_item_id')
                  ->constrained('order_items')
                  ->onDelete('cascade');
            
            // العلاقة مع جدول ترميز المقاسات (measurement_encodings)
            $table->foreignId('measurement_encoding_id')
                  ->constrained('measurement_encodings')
                  ->onDelete('restrict');
            
            // قيمة المقاس
            $table->decimal('value', 8, 2)->nullable();
            
            // فهارس لتحسين الأداء
            $table->index(['order_item_id']);
            $table->index(['measurement_encoding_id']);
            
            $table->softDeletes();
            $table->timestamps();
            
            // لمنع تكرار نفس المقاس لنفس الطلب
            $table->unique(['order_item_id', 'measurement_encoding_id'], 'order_measurement_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_measurements');
    }
};