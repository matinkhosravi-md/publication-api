<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('publisher_id');
            $table->unsignedBigInteger('price')->nullable();
            $table->string('title')->nullable();
            $table->longText('description')->nullable();
            $table->enum('type',['video','book','e-book','podcast','all']);
            $table->unsignedBigInteger('views')->default(0);
            $table->unsignedBigInteger('like')->default(0);
            $table->unsignedBigInteger('dislike')->default(0);
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->enum('discount_type',['amount','percent']);
            $table->unsignedBigInteger('discount')->default(0);
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('publisher_id')->references('id')->on('publishers')->cascadeOnDelete();
            $table->foreign('parent_id')->references('id')->on('products')->cascadeOnDelete();
            $table->enum('status',['disable', 'enable', 'non-consumer']);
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
        Schema::dropIfExists('products');
    }
}
