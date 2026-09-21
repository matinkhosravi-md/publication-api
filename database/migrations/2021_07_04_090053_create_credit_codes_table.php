<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCreditCodesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('credit_codes', function (Blueprint $table) {
            $table->id();
            $table->string('code',12)->unique();
            $table->unsignedBigInteger('discount_amount')->nullable();
            $table->enum('discount_type',['amount','percent']);
            $table->unsignedInteger('discount_percent')->nullable();
            $table->timestamp('expired_at')->nullable();
            $table->boolean('expire')->default(0);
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
        Schema::dropIfExists('credit_codes');
    }
}
