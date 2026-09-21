<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddBookFormatToProducts extends Migration
{
    public function up()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('book_format', 16)->nullable();
        });
        // Include soft-deleted legacy editions; retain all existing relationships.
        DB::table('products')->where('type', 'book')->whereNotNull('parent_id')->update(['book_format' => 'physical']);
        DB::table('products')->whereIn('type', ['book', 'e-book'])->whereNull('book_format')->update(['book_format' => 'electronic']);
    }

    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('book_format');
        });
    }
}
