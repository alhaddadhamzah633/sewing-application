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
        Schema::create('length_encodings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('detail_type_id')->constrained('detail_types')->onDelete('cascade');
            $table->decimal('from_length', 8, 2);
            $table->decimal('to_length', 8, 2);
            $table->decimal('single_width_fabric_consumption', 8, 2);
            $table->decimal('double_width_fabric_consumption', 8, 2);
            $table->softDeletes();
            $table->timestamps();
            
            // Add index for better performance
            $table->index(['detail_type_id', 'from_length', 'to_length']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('length_encodings');
    }
};
