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
        Schema::create('partners', function (Blueprint $table) {
    $table->id();

    $table->foreignId('partner_type_id')
          ->constrained('partner_types')
          ->restrictOnDelete();

    $table->string('name');
    $table->string('phone')->nullable();
    $table->string('mobile')->nullable();     // للمورد وغيره
    $table->string('email')->nullable();
    $table->string('address')->nullable();
    $table->string('tax_number')->nullable(); // للمورد وغيره

    $table->foreignId('company_id')->nullable()
          ->constrained('companies')->nullOnDelete();

    $table->boolean('active')->default(true);

    $table->timestamps();
    $table->softDeletes();

    $table->index(['partner_type_id','active']);
});


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partners');
    }
};
