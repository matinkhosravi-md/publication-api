<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBooksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('episode_id')->nullable();
            $table->string('password')->nullable();
            $table->string('file_name')->nullable();
            $table->string('sample_file_name')->nullable();
            $table->string('ISBN')->nullable();
            $table->string('ISBN13')->nullable();
            $table->string('printing_number')->nullable();
            $table->string('edition_number')->nullable();
            $table->string('pages_number')->nullable();
            $table->foreign('episode_id')->references('id')->on('episodes')->cascadeOnDelete();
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
        Schema::dropIfExists('books');
    }
}
