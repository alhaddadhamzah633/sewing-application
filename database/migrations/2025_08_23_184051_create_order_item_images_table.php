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
        Schema::create('order_item_images', function (Blueprint $table) {
            $table->id();
            
            // العلاقة مع جدول الصور
            $table->foreignId('image_id')->constrained()->cascadeOnDelete();
            
            // العلاقة مع جدول عناصر الطلب
            $table->foreignId('order_item_id')->constrained()->cascadeOnDelete();
            
            // العلاقة مع جدول الموديلات
            $table->foreignId('model_id')->constrained()->cascadeOnDelete();
            
            // القيمة المرتبطة بالصورة
            $table->decimal('value', 10, 2)->nullable()->comment('القيمة المرتبطة بالصورة');
            
            // التواريخ القياسية
            $table->softDeletes();
            $table->timestamps();
            
            // فهارس لتحسين الأداء
            $table->index(['image_id', 'order_item_id']);
            $table->index(['model_id']);
            $table->index(['order_item_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_item_images');
    }
};
