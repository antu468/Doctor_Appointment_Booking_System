<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');

            // Extra fields for appointment system
            $table->string('phone')->nullable();
            $table->string('gender')->nullable(); // male, female, other
            $table->date('dob')->nullable();
            $table->text('address')->nullable();

            // Role: patient / doctor / admin
            $table->enum('role', ['patient', 'doctor', 'admin'])->default('patient');

            // Only for doctors
            $table->string('specialization')->nullable();
            $table->string('qualification')->nullable();
            $table->integer('experience')->nullable(); // years
            $table->string('profile_photo')->nullable();

            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('users');
    }
};
