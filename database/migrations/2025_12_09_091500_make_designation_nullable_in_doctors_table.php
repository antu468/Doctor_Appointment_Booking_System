<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Schema\Blueprint;

class MakeDesignationNullableInDoctorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * Use raw statements to avoid requiring doctrine/dbal for column changes.
     */
    public function up()
    {
        // Make `designation` allow NULL so inserts that don't provide it won't fail.
        DB::statement("ALTER TABLE `doctors` MODIFY `designation` VARCHAR(255) NULL");
    }

    /**
     * Reverse the migrations.
     *
     * Note: reverting to NOT NULL will set a default empty string.
     */
    public function down()
    {
        DB::statement("ALTER TABLE `doctors` MODIFY `designation` VARCHAR(255) NOT NULL DEFAULT ''");
    }
}
