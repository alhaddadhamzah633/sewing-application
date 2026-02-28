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
       Schema::create('partner_types', function (Blueprint $table) {
    $table->id();
    $table->string('code')->unique(); // customer, supplier, employee, tailor, cutter
    $table->string('name');
    
    // حساب أب/تحكم في شجرة الحسابات (مثلاً: العملاء/الموردين..)
    $table->foreignId('parent_account_id')
          ->nullable()
          ->constrained('accounts')
          ->nullOnDelete();

    // لو عندك تعدد شركات (اختياري)
    $table->foreignId('company_id')
          ->nullable()
          ->constrained('companies')
          ->nullOnDelete();

    $table->boolean('is_active')->default(true);

    $table->timestamps();
    $table->softDeletes();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partner_types');
    }
};
