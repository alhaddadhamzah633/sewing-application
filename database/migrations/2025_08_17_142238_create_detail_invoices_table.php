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
        Schema::create('detail_invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique();
            $table->date('date');
            $table->enum('sewing_type', ['حباكة', 'دعسة', 'جينز']);
            $table->integer('clothes_count');
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            $table->boolean('transferred')->default(false);
            $table->date('delivery_date');
            $table->date('sewing_date')->nullable();
            $table->enum('status', ['مسودة', 'جاري', 'جاهز', 'منتهي'])->default('مسودة');
            $table->enum('payment_status', ['غير مدفوع', 'مدفوع جزئياً', 'مدفوع كلياً'])->default('غير مدفوع');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_invoices');
    }
};
