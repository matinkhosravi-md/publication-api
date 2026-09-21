<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSeenAtToOrders extends Migration
{
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->timestamp('seen_at')->nullable();
            $table->index(['seen_at', 'deleted_at', 'id'], 'orders_seen_lookup');
        });
    }

    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex('orders_seen_lookup');
            $table->dropColumn('seen_at');
        });
    }
}
