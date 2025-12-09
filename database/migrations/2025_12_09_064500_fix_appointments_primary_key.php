<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Fix an incorrect schema where `user_id` was created as the primary auto-increment key.
        // Steps: drop primary key, remove AUTO_INCREMENT from user_id, add proper `id` column as PK.

        // Ensure user_id is a regular unsigned bigint (remove AUTO_INCREMENT if present)
        DB::statement('ALTER TABLE appointments MODIFY user_id BIGINT(20) UNSIGNED NOT NULL');

        // Drop primary key (which is currently on user_id) — remove AUTO_INCREMENT first then drop PK
        DB::statement('ALTER TABLE appointments DROP PRIMARY KEY');

        // Add the proper id primary key as the first column
        DB::statement('ALTER TABLE appointments ADD COLUMN id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY FIRST');

        // (Re)create foreign keys if desired — wrap in try so migration won't fail if constraints already exist
        try {
            DB::statement('ALTER TABLE appointments ADD CONSTRAINT fk_appointments_doctor FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE');
        } catch (\Exception $e) {
            // ignore if constraint exists or cannot be added
        }

        try {
            DB::statement('ALTER TABLE appointments ADD CONSTRAINT fk_appointments_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE');
        } catch (\Exception $e) {
            // ignore
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // reversing this automatically is risky; leave as no-op
    }
};
