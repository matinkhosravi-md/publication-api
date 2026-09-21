<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTicketingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ticketings', function (Blueprint $table) {
            $table->id();
            $table->nestedSet();
            $table->unsignedBigInteger('user_id_to');
            $table->unsignedBigInteger('user_id_from');
            $table->unsignedBigInteger('department_id');
            $table->enum('subject',['product','financial','performance','package','order','tracking_post']);
            $table->string('title')->nullable();
            $table->string('file')->nullable();
            $table->text('text')->nullable();
            $table->foreign('department_id')->references('id')->on('departments')->cascadeOnDelete();
            $table->foreign('user_id_to')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('user_id_from')->references('id')->on('users')->cascadeOnDelete();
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
        Schema::dropIfExists('ticketings');
    }
}
