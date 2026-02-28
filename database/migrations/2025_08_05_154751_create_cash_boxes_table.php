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
        Schema::create('cash_boxes', function (Blueprint $table) {
            $table->id();
             $table->string('name'); // الاسم بالعربية
            $table->string('name_en'); // الاسم بالإنجليزية
            $table->string('type'); // النوع (صندوق أو بنك)
            $table->boolean('is_default')->default(false); // الحساب الافتراضي
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cash_boxes');
    }
};
