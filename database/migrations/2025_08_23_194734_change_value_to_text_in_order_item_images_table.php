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
        Schema::table('order_item_images', function (Blueprint $table) {
            // تغيير نوع الحقل من decimal إلى text
            $table->text('value')->nullable()->change()->comment('القيمة المرتبطة بالصورة (نص)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_item_images', function (Blueprint $table) {
            // التراجع عن التغيير وإعادة الحقل إلى decimal
            $table->decimal('value', 10, 2)->nullable()->change()->comment('القيمة المرتبطة بالصورة');
        });
    }
};