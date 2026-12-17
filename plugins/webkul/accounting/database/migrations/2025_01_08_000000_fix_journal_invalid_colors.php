<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('accounting_journals')) {
            DB::table('accounting_journals')
                ->where('color', '11')
                ->update(['color' => '#3b82f6']);

            DB::table('accounting_journals')
                ->where('color', '0')
                ->update(['color' => null]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No rollback needed as we are fixing invalid data to valid data
    }
};
