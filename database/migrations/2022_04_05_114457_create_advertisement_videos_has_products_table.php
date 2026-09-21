<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdvertisementVideosHasProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('advertisement_videos_has_products', function (Blueprint $table) {
            $table->unsignedBigInteger('advertisement_video_id');
            $table->unsignedBigInteger('product_id');
            $table->foreign('advertisement_video_id')->references('id')->on('advertisement_videos')->cascadeOnDelete();
            $table->foreign('product_id')->references('id')->on('products')->cascadeOnDelete();
            $table->primary(['advertisement_video_id', 'product_id'], 'advertisement_has_products_advertisement_id_product_id_primary');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('advertisement_videos_has_products');
    }
}
