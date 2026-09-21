<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVideosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('videos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('episode_id')->nullable();
            $table->string('duration')->nullable();
            $table->string('file_name')->nullable();
            $table->string('sample_file_name')->nullable();
            $table->string('caption_file_name')->nullable();
            $table->string('year')->nullable();
            $table->foreign('episode_id')->references('id')->on('episodes')->cascadeOnDelete();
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
        Schema::dropIfExists('videos');
    }
}
