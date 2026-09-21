<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class ExtendProductHasCreatorsRoleEnum extends Migration
{
    public function up()
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        $column = DB::selectOne("
            SHOW COLUMNS
            FROM product_has_creators
            LIKE 'role'
        ");

        if (!$column) {
            return;
        }

        $type = $column->Type;

        if (strpos($type, 'enum(') !== 0) {
            return;
        }

        $required = [
            'compiled_by',
            'narrator',
            '',
        ];

        foreach ($required as $value) {
            $quoted = "'" . str_replace("'", "\\'", $value) . "'";

            if (strpos($type, $quoted) === false) {
                $type = substr($type, 0, -1) . ',' . $quoted . ')';
            }
        }

        DB::statement("
            ALTER TABLE product_has_creators
            MODIFY role {$type} NOT NULL
        ");
    }

    public function down()
    {
        // عمداً rollback انجام نمی‌دهیم.
        // حذف enum value ممکن است داده‌های موجود را نامعتبر یا از بین ببرد.
    }
}
