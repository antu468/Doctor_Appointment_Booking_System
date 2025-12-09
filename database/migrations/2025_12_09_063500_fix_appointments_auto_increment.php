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
        // Only run if the `id` column exists (some installs had wrong schema)
        if (Schema::hasColumn('appointments', 'id')) {
            $max = DB::table('appointments')->max('id') ?: 0;
            $next = $max + 1;
            DB::statement("ALTER TABLE appointments AUTO_INCREMENT = {$next}");
        } else {
            // skip — primary key isn't `id` yet; another migration will fix schema
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // no-op
    }
};
