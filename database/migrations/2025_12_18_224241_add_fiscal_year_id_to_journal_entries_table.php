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
       Schema::table('journal_entries', function (Blueprint $table) {
    if (!Schema::hasColumn('journal_entries', 'fiscal_year_id')) {
        $table->foreignId('fiscal_year_id')->nullable()->after('entry_type')
            ->constrained('fiscal_years')
            ->nullOnDelete();

        $table->index('fiscal_year_id');
    }
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('journal_entries', function (Blueprint $table) {
            //
        });
    }
};
