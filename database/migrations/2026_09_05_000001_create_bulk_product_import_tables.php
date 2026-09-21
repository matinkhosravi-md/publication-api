<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBulkProductImportTables extends Migration
{
    public function up()
    {
        Schema::create('bulk_product_imports', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->unsignedBigInteger('user_id')->index();
            $table->string('archive_name');
            $table->string('status')->default('preparing');
            $table->unsignedInteger('revision')->default(1);
            $table->longText('preview')->nullable();
            $table->text('error')->nullable();
            $table->timestamps();
        });
        Schema::create('bulk_product_import_tasks', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('import_id')->index();
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('course_id');
            $table->unsignedBigInteger('episode_id')->unique();
            $table->string('type');
            $table->text('source');
            $table->string('status')->default('queued');
            $table->text('error')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('bulk_product_import_tasks');
        Schema::dropIfExists('bulk_product_imports');
    }
}
