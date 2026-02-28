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
        Schema::create('order_accessories', function (Blueprint $table) {
            $table->id();
            
            // العلاقة مع جدول أنواع التطريز
            $table->foreignId('embroidery_type_id')
                  ->nullable()
                  ->constrained('embroidery_types')
                  ->onDelete('restrict');
            
            // العلاقة مع جدول أنواع الإكسسوارات
            $table->foreignId('accessory_type_id')
                  ->nullable()
                  ->constrained('accessory_types')
                  ->onDelete('restrict');
            
            // العلاقة مع جدول طلبات الفواتير
            $table->foreignId('order_item_id')
                  ->constrained('order_items')
                  ->onDelete('cascade');
            
            // العدد والكمية
            $table->integer('quantity')->default(1);
            
            // السعر والإجمالي
            $table->decimal('price', 10, 2)->default(0);
            $table->decimal('total', 10, 2)->default(0);
            
            // الحقول الزمنية
            $table->softDeletes();
            $table->timestamps();
            
            // فهارس لتحسين الأداء
            $table->index(['embroidery_type_id']);
            $table->index(['accessory_type_id']);
            $table->index(['order_item_id']);
            $table->index(['created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_accessories');
    }
};