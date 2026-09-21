<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePublisherHasImagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('publisher_has_images', function (Blueprint $table) {
            $table->unsignedBigInteger('publisher_id');
            $table->unsignedBigInteger('image_id');
            $table->primary(['image_id','publisher_id'],'publisher_has_images_publisher_id_image_id_primary');
            $table->foreign('publisher_id')->references('id')->on('publishers')->cascadeOnDelete();
            $table->foreign('image_id')->references('id')->on('images')->cascadeOnDelete();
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
        Schema::dropIfExists('publisher_has_images');
    }
}
