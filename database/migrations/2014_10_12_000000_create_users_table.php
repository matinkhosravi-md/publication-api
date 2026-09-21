<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('email')->unique()->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('phone')->unique()->nullable();

            $table->unsignedBigInteger('country_code_id');
            $table->foreign('country_code_id')->references('id')->on('country_codes')->cascadeOnDelete();

            $table->string('avatar')->nullable();
            $table->timestamp('phone_number_verified_at')->nullable();
            $table->string('username')->unique()->nullable();
            $table->date('date_of_birth')->nullable();
            $table->enum('gender', ['male', 'female'])->nullable();
            $table->unsignedTinyInteger('status')->default(0);
            $table->unsignedTinyInteger('device_limit')->default(0);
            $table->boolean('has_profile')->default(false);
            $table->unsignedBigInteger('credit')->default(0);
            $table->enum('role', ['admin', 'supporter', 'accountant', 'marketer', 'pm', 'publisher', 'user', 'creator'])->default('user');
            $table->softDeletes();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
}
