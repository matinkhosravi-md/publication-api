<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAddToPublishersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('publishers', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->unsignedInteger('share')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('publishers', function (Blueprint $table) {
            $table->dropColumn('international_id');
            $table->dropColumn('registry_number');
            $table->dropColumn('type', ['real_personality', 'legal_personality']);
            $table->dropColumn('address');
            $table->dropColumn('zip_code');
            $table->dropColumn('economy_code');
            $table->dropColumn('is_active');
            $table->dropColumn('file_upload');
            $table->dropColumn('user_id');
        });
    }
}
