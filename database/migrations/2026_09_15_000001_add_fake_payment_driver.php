<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddFakePaymentDriver extends Migration
{
    public function up()
    {
        if (DB::getDriverName() !== 'mysql') return;
        $column = DB::selectOne("SHOW COLUMNS FROM payments LIKE 'driver'");
        if (!$column) return;
        // String-based installations already accept an additive provider.
        if (strpos($column->Type, 'enum(') !== 0 || strpos($column->Type, "'fake'") !== false) return;
        $type = substr($column->Type, 0, -1).",'fake')";
        $nullable = $column->Null === 'YES' ? ' NULL' : ' NOT NULL';
        $default = $column->Default === null ? '' : ' DEFAULT '.DB::getPdo()->quote($column->Default);
        DB::statement('ALTER TABLE payments MODIFY driver '.$type.$nullable.$default);
    }

    public function down()
    {
        // Preserve historical fake payments and any providers added subsequently.
        // Disable with FAKE_PAYMENT_ENABLED=false; do not truncate enum values.
    }
}
