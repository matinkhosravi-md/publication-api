<?php

use App\Models\Advertisement;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdvertisementBannersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('advertisement_banners', function (Blueprint $table) {
            $table->id();
            $table->string('file');
            $table->enum('page', ['home_slider', 'home_footer', 'field_category']);
            $table->unsignedInteger('priority')->default(0);
            $table->unsignedBigInteger('field_id')->nullable();
            $table->unsignedBigInteger('advertisement_id');
            $table->foreign('advertisement_id')->references('id')->on('advertisements')->cascadeOnDelete();
            $table->foreign('field_id')->references('id')->on('fields')->cascadeOnDelete();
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
        Schema::dropIfExists('advertisement_banners');
    }
}
