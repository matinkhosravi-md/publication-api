<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDevicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('devices', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('device_id')->unique();
            $table->string('platform')->nullable();
            $table->string('app_ver')->nullable();
            $table->string('device_factory')->nullable();
            $table->string('device_model')->nullable();
            $table->string('device_product')->nullable();
            $table->string('os_ver')->nullable();
            $table->string('android_ver')->nullable();
            $table->string('store')->nullable();
            $table->string('mac_address')->nullable();
            $table->string('width')->nullable();
            $table->string('height')->nullable();
            $table->string('dpi')->nullable();
            $table->string('fcm_token')->nullable();
            $table->enum('status',['active','disable'])->default('active');
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->softDeletes();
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
        Schema::dropIfExists('devices');
    }
}
