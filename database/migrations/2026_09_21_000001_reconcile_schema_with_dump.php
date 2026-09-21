<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Reconcile the schema produced by the historical migrations with
 * pnashr_schema.sql.
 *
 * The original schema was also changed directly in production over time,
 * so a number of columns in the dump do not have a corresponding migration.
 * Keep this migration at the end of the chain rather than rewriting the old
 * migrations: existing installations can migrate forward and new
 * installations get the same final schema.
 */
class ReconcileSchemaWithDump extends Migration
{
    public function up()
    {
        // The reference schema is a MySQL 5.7 dump. The statements below use
        // MySQL column/enum syntax and must not be attempted on other drivers.
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        // The historical migration files are intentionally kept usable for
        // clean installs, while this migration remains safe for databases
        // that already contain the table from the dump.
        $this->createMissingTables();
        $this->dropForeignKeys();

        // Tables/columns which existed in the dump but were absent from the
        // migration chain.
        $this->addColumnIfMissing('users', 'device_change', "TINYINT(4) NOT NULL DEFAULT '0'", 'has_profile');
        $this->addColumnIfMissing('annotations', 'user_id', 'BIGINT NULL DEFAULT NULL', 'updated_at');
        $this->addColumnIfMissing('bank_accounts', 'status', "TINYINT(3) UNSIGNED NULL DEFAULT '0'", 'sheba');
        $this->addColumnIfMissing('episodes', 'disable', "INT(11) NOT NULL DEFAULT '1'", 'episode_number');
        $this->addColumnIfMissing('books', 'sample_size', 'BIGINT NULL DEFAULT NULL', 'pages_number');
        $this->addColumnIfMissing('books', 'file_size', 'BIGINT NULL DEFAULT NULL', 'sample_size');
        $this->addColumnIfMissing('books', 'deleted_at', 'TIMESTAMP NULL DEFAULT NULL', 'updated_at');
        $this->addColumnIfMissing('sounds', 'deleted_at', 'TIMESTAMP NULL DEFAULT NULL', 'updated_at');
        $this->addColumnIfMissing('subscriptions', 'icon', 'VARCHAR(255) NULL DEFAULT NULL', 'discount');
        $this->addColumnIfMissing('subscriptions', 'hex_color', 'VARCHAR(255) NULL DEFAULT NULL', 'icon');

        // These publisher-registration fields were present in the dump but
        // were accidentally omitted from the create/alter migrations.
        $this->addColumnIfMissing('publishers', 'international_id', 'VARCHAR(10) NULL DEFAULT NULL', 'share');
        $this->addColumnIfMissing('publishers', 'registry_number', 'VARCHAR(255) NULL DEFAULT NULL', 'international_id');
        $this->addColumnIfMissing('publishers', 'type', "ENUM('real_personality','legal_personality') NULL DEFAULT NULL", 'registry_number');
        $this->addColumnIfMissing('publishers', 'address', 'VARCHAR(255) NULL DEFAULT NULL', 'type');
        $this->addColumnIfMissing('publishers', 'zip_code', 'VARCHAR(11) NULL DEFAULT NULL', 'address');
        $this->addColumnIfMissing('publishers', 'economy_code', 'VARCHAR(255) NULL DEFAULT NULL', 'zip_code');
        $this->addColumnIfMissing('publishers', 'is_active', 'TINYINT(4) NULL DEFAULT NULL', 'economy_code');
        $this->addColumnIfMissing('publishers', 'file_upload', 'VARCHAR(255) NULL DEFAULT NULL', 'is_active');

        // payments was historically only a skeleton migration. Recreate the
        // complete table definition represented by the dump.
        $this->addColumnIfMissing('payments', 'transactionId', 'VARCHAR(255) NULL DEFAULT NULL', 'id');
        $this->addColumnIfMissing('payments', 'uuid', 'VARCHAR(255) NOT NULL', 'transactionId');
        $this->addColumnIfMissing('payments', 'order_id', 'BIGINT UNSIGNED NOT NULL', 'uuid');
        $this->addColumnIfMissing('payments', 'detail', 'LONGTEXT NOT NULL', 'order_id');
        $this->addColumnIfMissing('payments', 'driver', "ENUM('behpardakht','saman','pasargad','parsian','digipay','fake') NOT NULL", 'detail');
        $this->modifyColumn('payments', 'driver', "ENUM('behpardakht','saman','pasargad','parsian','digipay','fake') NOT NULL");
        $this->addColumnIfMissing('payments', 'status', "ENUM('payed','canceled','pending') NOT NULL DEFAULT 'pending'", 'driver');
        $this->addColumnIfMissing('payments', 'referenceId', 'VARCHAR(191) NULL DEFAULT NULL', 'status');
        $this->addColumnIfMissing('payments', 'ticket', 'VARCHAR(255) NULL DEFAULT NULL', 'referenceId');
        $this->addColumnIfMissing('payments', 'full_price', 'VARCHAR(191) NULL DEFAULT NULL', 'ticket');
        $this->addColumnIfMissing('payments', 'deleted_at', 'TIMESTAMP NULL DEFAULT NULL', 'full_price');

        $this->renameColumnIfNeeded('credit_codes', 'expired_at', 'expire_at', 'TIMESTAMP NULL DEFAULT NULL');
        $this->renameColumnIfNeeded('devices', 'mac_address', 'ip_address', 'VARCHAR(255) NULL DEFAULT NULL');
        $this->dropColumnIfExists('credit_codes', 'expired_at');
        $this->dropColumnIfExists('devices', 'mac_address');
        $this->modifyColumn('devices', 'fcm_token', 'LONGTEXT NULL');
        if (Schema::hasColumn('banners', 'category_id ')) {
            if (Schema::hasColumn('banners', 'category_id')) {
                $this->dropColumnIfExists('banners', 'category_id ');
            } else {
                $this->renameColumnIfNeeded('banners', 'category_id ', 'category_id', 'BIGINT UNSIGNED NULL DEFAULT NULL');
            }
        }

        // Columns retained by the dump but with a different definition in the
        // migration chain.
        $this->modifyColumn('addresses', 'title', 'VARCHAR(255) NULL DEFAULT NULL');
        $this->modifyColumn('addresses', 'priority', 'TINYINT(1) NOT NULL');
        $this->dropColumnIfExists('addresses', 'zip_code');

        $this->modifyColumn('users', 'email', 'VARCHAR(255) NULL DEFAULT NULL');
        $this->modifyColumn('users', 'phone', 'VARCHAR(255) NULL DEFAULT NULL');
        $this->modifyColumn('users', 'username', 'VARCHAR(255) NULL DEFAULT NULL');
        $this->modifyColumn('users', 'date_of_birth', 'VARCHAR(191) NULL DEFAULT NULL');
        $this->modifyColumn('users', 'country_code_id', 'BIGINT UNSIGNED NULL DEFAULT NULL');
        $this->modifyColumn('users', 'credit', "BIGINT NOT NULL DEFAULT '0'");

        $this->modifyColumn('field_orientation', 'orientation_id', 'BIGINT UNSIGNED NOT NULL');
        $this->modifyColumn('orientation_user', 'orientation_id', 'BIGINT UNSIGNED NOT NULL');
        $this->modifyColumn('orders', 'seen_at', 'TIMESTAMP NULL DEFAULT NULL');

        // Values removed from the final enums need to be mapped before the
        // ALTER TABLE, otherwise MySQL strict mode rejects the migration.
        // First add the replacement values to the existing enums; an UPDATE
        // cannot write a value that is not yet part of the current enum.
        $this->modifyColumn('products', 'type', "ENUM('video','book','e-book','podcast','sound','all') NOT NULL");
        $this->modifyColumn('episodes', 'type', "ENUM('sound','video','e-book','book') NOT NULL");
        $this->modifyColumn('bookmarks', 'type', "ENUM('book','e-book','podcast','sound','article','video','package') NOT NULL");
        $this->modifyColumn('search_histories', 'type', "ENUM('video','book','e-book','podcast','sound') NULL DEFAULT NULL");
        $this->modifyColumn('packages', 'discount_type', "ENUM('amount','type','percent') NULL DEFAULT NULL");

        $this->updateIfColumnExists('products', 'type', 'podcast', 'sound');
        $this->updateIfColumnExists('episodes', 'type', 'e-book', 'book');
        $this->updateIfColumnExists('bookmarks', 'type', 'e-book', 'book');
        $this->updateIfColumnExists('bookmarks', 'type', 'podcast', 'sound');
        $this->updateIfColumnExists('search_histories', 'type', 'e-book', 'book');
        $this->updateIfColumnExists('search_histories', 'type', 'podcast', 'sound');
        $this->updateIfColumnExists('packages', 'discount_type', 'type', 'percent');

        $this->modifyColumn('products', 'type', "ENUM('video','book','e-book','sound','all') NOT NULL");
        $this->modifyColumn('products', 'windows_player', "TINYINT(4) NULL DEFAULT '0'");
        $this->modifyColumn('products', 'status', "ENUM('enable','disable','non-consumer','') NULL DEFAULT 'enable'");
        $this->modifyColumn('products', 'isbn', 'BIGINT NULL DEFAULT NULL');
        $this->modifyColumn('products', 'isbn13', 'BIGINT NULL DEFAULT NULL');
        $this->modifyColumn('products', 'printing_number', 'TINYINT(4) NULL DEFAULT NULL');
        $this->modifyColumn('products', 'parent_id', 'BIGINT NULL DEFAULT NULL');
        $this->modifyColumn('products', 'vip_product', "TINYINT(4) NULL DEFAULT '0'");

        $this->modifyColumn('packages', 'windows_player', "TINYINT(4) NULL DEFAULT '0'");
        $this->modifyColumn('packages', 'video_count', 'INT UNSIGNED NULL DEFAULT NULL');
        $this->modifyColumn('packages', 'discount_type', "ENUM('amount','percent') NULL DEFAULT NULL");

        $this->modifyColumn('episodes', 'type', "ENUM('sound','video','book') NOT NULL");
        $this->modifyColumn('comments', 'reply', "INT(11) NOT NULL DEFAULT '0'");
        $this->modifyColumn('orders', 'transfer_id', 'INT(11) NULL DEFAULT NULL');
        $this->modifyColumn('orders', 'tax_id', 'INT(11) NULL DEFAULT NULL');
        $this->modifyColumn('orders', 'address_id', 'INT(11) NULL DEFAULT NULL');
        $this->modifyColumn('orders', 'full_price', 'BIGINT NOT NULL');
        $this->modifyColumn('orders', 'is_used_credit_code', "TINYINT(1) NULL DEFAULT '0'");
        $this->modifyColumn('baskets', 'quantity', 'TINYINT(4) UNSIGNED NOT NULL');
        $this->modifyColumn('baskets', 'price', 'BIGINT NOT NULL');
        $this->modifyColumn('baskets', 'is_used_windows_player', "TINYINT(4) NULL DEFAULT '0'");
        $this->dropColumnIfExists('baskets', 'subscription_id');

        $this->modifyColumn('bookmarks', 'type', "ENUM('book','sound','article','video','package') NOT NULL");
        $this->modifyColumn('search_histories', 'key', 'VARCHAR(255) NULL DEFAULT NULL');
        $this->modifyColumn('search_histories', 'type', "ENUM('video','book','sound') NULL DEFAULT NULL");
        $this->modifyColumn('settings', 'setting_value', 'LONGTEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL');
        $this->modifyColumn('settings', 'type', "ENUM('site','app') NULL DEFAULT NULL");
        $this->modifyColumn('product_has_creators', 'role', "ENUM('writer','author','translator','teacher','speaker','cameraman','compiled_by','narrator','') NOT NULL");

        $this->modifyColumn('sales_representatives', 'slug', 'VARCHAR(255) NULL DEFAULT NULL');
        $this->modifyColumn('sales_representatives', 'file', 'VARCHAR(255) NULL DEFAULT NULL');
        $this->modifyColumn('sales_representatives', 'state', 'VARCHAR(255) NULL DEFAULT NULL');
        $this->modifyColumn('sales_representatives', 'city', 'VARCHAR(255) NULL DEFAULT NULL');
        $this->modifyColumn('sales_representatives', 'address', 'VARCHAR(255) NULL DEFAULT NULL');

        $this->modifyColumn('scratch_products', 'product_id', 'BIGINT UNSIGNED NULL DEFAULT NULL');
        $this->modifyColumn('scratch_products', 'package_id', 'BIGINT UNSIGNED NULL DEFAULT NULL');
        $this->modifyColumn('scratch_products', 'expiration', "TIMESTAMP NOT NULL DEFAULT '2023-04-20 07:33:14'");

        $this->modifyColumn('transactions', 'id', 'BIGINT UNSIGNED NOT NULL');
        $this->dropPrimaryKeyIfExists('transactions');

        $this->modifyColumn('user_has_products', 'vip_customer', "TINYINT(4) NULL DEFAULT '0'");
        $this->modifyColumn('user_is_subscribed', 'expired_at', 'TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP');
        $this->modifyColumn('wordpress_syncs', 'wordpress_id', 'BIGINT UNSIGNED NULL DEFAULT NULL');
        $this->modifyColumn('wordpress_syncs', 'product_id', 'BIGINT UNSIGNED NULL DEFAULT NULL');
        $this->modifyColumn('wordpress_syncs', 'type', "ENUM('lms','shop') NULL DEFAULT 'shop'");
        $this->modifyColumn('windows_player_sync', 'course_windows_player', 'VARCHAR(255) NOT NULL');
        $this->modifyColumn('windows_player_sync', 'product_id', 'BIGINT UNSIGNED NOT NULL');
        DB::statement('ALTER TABLE `windows_player_sync` CONVERT TO CHARACTER SET utf8 COLLATE utf8_general_ci');

        // Several historical ALTER TABLE migrations appended columns to the
        // end of a table. Reposition those columns to the order represented
        // by the reference dump as well.
        $this->moveColumnAfter('users', 'country_code_id', 'BIGINT UNSIGNED NULL DEFAULT NULL', 'gender');
        $this->moveColumnAfter('users', 'password', 'VARCHAR(255) NULL DEFAULT NULL', 'username');
        $this->moveColumnAfter('banners', 'category_id', 'BIGINT UNSIGNED NULL DEFAULT NULL', 'package_id');
        $this->moveColumnAfter('baskets', 'is_used_windows_player', "TINYINT(4) NULL DEFAULT '0'", 'price');
        $this->moveColumnAfter('packages', 'windows_player', "TINYINT(4) NULL DEFAULT '0'", 'description');
        $this->moveColumnAfter('packages', 'video_count', 'INT UNSIGNED NULL DEFAULT NULL', 'windows_player');
        $this->moveColumnAfter('products', 'windows_player', "TINYINT(4) NULL DEFAULT '0'", 'type');
        $this->moveColumnAfter('products', 'is_free', "TINYINT(1) NOT NULL DEFAULT '0'", 'status');
        $this->moveColumnAfter('products', 'isbn', 'BIGINT NULL DEFAULT NULL', 'is_free');
        $this->moveColumnAfter('products', 'isbn13', 'BIGINT NULL DEFAULT NULL', 'isbn');
        $this->moveColumnAfter('products', 'printing_number', 'TINYINT(4) NULL DEFAULT NULL', 'isbn13');
        $this->moveColumnAfter('products', 'parent_id', 'BIGINT NULL DEFAULT NULL', 'printing_number');
        $this->moveColumnAfter('products', 'vip_product', "TINYINT(4) NULL DEFAULT '0'", 'parent_id');
        $this->moveColumnAfter('products', 'deleted_at', 'TIMESTAMP NULL DEFAULT NULL', 'vip_product');
        $this->moveColumnAfter('products', 'created_at', 'TIMESTAMP NULL DEFAULT NULL', 'deleted_at');
        $this->moveColumnAfter('products', 'updated_at', 'TIMESTAMP NULL DEFAULT NULL', 'created_at');
        $this->moveColumnAfter('products', 'book_format', 'VARCHAR(16) NULL DEFAULT NULL', 'updated_at');
        $this->moveColumnAfter('bookmarks', 'deleted_at', 'TIMESTAMP NULL DEFAULT NULL', 'updated_at');
        $this->moveColumnAfter('credit_codes', 'deleted_at', 'TIMESTAMP NULL DEFAULT NULL', 'updated_at');
        $this->moveColumnAfter('devices', 'deleted_at', 'TIMESTAMP NULL DEFAULT NULL', 'updated_at');
        $this->moveColumnAfter('credit_codes', 'expire_at', 'TIMESTAMP NULL DEFAULT NULL', 'discount_percent');
        $this->moveColumnAfter('credit_codes', 'expire', "TINYINT(1) NOT NULL DEFAULT '0'", 'expire_at');
        $this->moveColumnAfter('payments', 'created_at', 'TIMESTAMP NULL DEFAULT NULL', 'deleted_at');
        $this->moveColumnAfter('payments', 'updated_at', 'TIMESTAMP NULL DEFAULT NULL', 'created_at');
        $this->moveColumnAfter('creators', 'meta_name', 'VARCHAR(255) NOT NULL', 'extra_fields');
        $this->moveColumnAfter('ticketings', 'text', 'TEXT NULL DEFAULT NULL', 'title');
        $this->moveColumnAfter('ticketings', 'file', 'VARCHAR(255) NULL DEFAULT NULL', 'text');
        $this->moveColumnAfter('ticketings', 'status', "ENUM('progress','closed','answered') NULL DEFAULT NULL", 'file');
        $this->moveColumnAfter('user_has_products', 'license', 'VARCHAR(255) NULL DEFAULT NULL', 'product_id');
        $this->moveColumnAfter('user_has_products', 'vip_customer', "TINYINT(4) NULL DEFAULT '0'", 'license');
        $this->moveColumnAfter('windows_player_sync', 'created_at', 'TIMESTAMP NULL DEFAULT NULL', 'product_id');
        $this->moveColumnAfter('windows_player_sync', 'updated_at', 'TIMESTAMP NULL DEFAULT NULL', 'created_at');
        $this->moveColumnAfter('windows_player_sync', 'deleted_at', 'TIMESTAMP NULL DEFAULT NULL', 'updated_at');
        $this->moveColumnAfter('wordpress_syncs', 'created_at', 'TIMESTAMP NULL DEFAULT NULL', 'type');
        $this->moveColumnAfter('wordpress_syncs', 'updated_at', 'TIMESTAMP NULL DEFAULT NULL', 'created_at');
        $this->moveColumnAfter('wordpress_syncs', 'deleted_at', 'TIMESTAMP NULL DEFAULT NULL', 'updated_at');

        $this->dropColumnIfExists('field_has_categories', 'created_at');
        $this->dropColumnIfExists('field_has_categories', 'updated_at');
        $this->dropColumnIfExists('order_has_baskets', 'deleted_at');

        // The dump uses a different order for these composite primary keys.
        $this->reorderPrimaryKey('product_has_images', ['product_id', 'image_id']);
        $this->reorderPrimaryKey('package_has_images', ['package_id', 'image_id']);
        $this->reorderPrimaryKey('order_has_baskets', ['basket_id', 'order_id']);

        // Rebuild secondary indexes so names and coverage are the same as the
        // supplied dump. Foreign keys were removed above, so it is safe to
        // replace the automatically-created historical indexes here.
        $this->reconcileIndexes();
        $this->addForeignKeys();

        // This table is not part of the reference schema. It was created by a
        // historical migration but is unused by the current application.
        Schema::dropIfExists('push_notifications');
    }

    public function down()
    {
        // The reconciliation intentionally preserves data and includes
        // irreversible enum/type changes. Do not attempt a lossy rollback.
    }

    private function createMissingTables()
    {
        if (!Schema::hasTable('navbars')) {
            Schema::create('navbars', function (Blueprint $table) {
                $table->id();
                $table->nestedSet();
                $table->unsignedInteger('priority');
                $table->string('title');
                $table->string('slug');
                $table->string('href');
                $table->string('icon')->nullable();
                $table->string('class_name')->nullable();
                $table->softDeletes();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('order_has_subscriptions')) {
            Schema::create('order_has_subscriptions', function (Blueprint $table) {
                $table->unsignedBigInteger('subscription_id');
                $table->unsignedBigInteger('order_id');
                $table->primary(['order_id', 'subscription_id']);
            });
        }
    }

    private function addColumnIfMissing($table, $column, $definition, $after = null)
    {
        if (!Schema::hasColumn($table, $column)) {
            $sql = "ALTER TABLE `{$table}` ADD COLUMN `{$column}` {$definition}";
            if ($after !== null) {
                $sql .= " AFTER `{$after}`";
            }
            DB::statement($sql);
        }
    }

    private function renameColumnIfNeeded($table, $from, $to, $definition)
    {
        if (Schema::hasColumn($table, $from) && !Schema::hasColumn($table, $to)) {
            DB::statement("ALTER TABLE `{$table}` CHANGE COLUMN `{$from}` `{$to}` {$definition}");
        }
    }

    private function modifyColumn($table, $column, $definition)
    {
        if (Schema::hasColumn($table, $column)) {
            DB::statement("ALTER TABLE `{$table}` MODIFY COLUMN `{$column}` {$definition}");
        }
    }

    private function moveColumnAfter($table, $column, $definition, $after)
    {
        if (Schema::hasColumn($table, $column) && Schema::hasColumn($table, $after)) {
            DB::statement("ALTER TABLE `{$table}` MODIFY COLUMN `{$column}` {$definition} AFTER `{$after}`");
        }
    }

    private function updateIfColumnExists($table, $column, $from, $to)
    {
        if (Schema::hasColumn($table, $column)) {
            DB::table($table)->where($column, $from)->update([$column => $to]);
        }
    }

    private function dropColumnIfExists($table, $column)
    {
        if (Schema::hasColumn($table, $column)) {
            DB::statement("ALTER TABLE `{$table}` DROP COLUMN `{$column}`");
        }
    }

    private function dropPrimaryKeyIfExists($table)
    {
        $rows = DB::select("SHOW INDEX FROM `{$table}` WHERE Key_name = 'PRIMARY'");
        if (!empty($rows)) {
            DB::statement("ALTER TABLE `{$table}` DROP PRIMARY KEY");
        }
    }

    private function reorderPrimaryKey($table, array $columns)
    {
        $rows = DB::select("SHOW INDEX FROM `{$table}` WHERE Key_name = 'PRIMARY' ORDER BY Seq_in_index");
        $current = array_map(function ($row) {
            return $row->Column_name;
        }, $rows);

        if ($current !== $columns) {
            $this->dropPrimaryKeyIfExists($table);
            $quoted = implode(',', array_map(function ($column) {
                return "`{$column}`";
            }, $columns));
            DB::statement("ALTER TABLE `{$table}` ADD PRIMARY KEY ({$quoted})");
        }
    }

    private function dropForeignKeys()
    {
        // Drop every historical foreign key first. The dump intentionally
        // contains only a subset of the relationships declared by the old
        // migrations, so maintaining a hand-picked drop list is unsafe.
        $tables = array_map(function ($row) {
            return $row->TABLE_NAME;
        }, DB::select('SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE()'));

        foreach ($tables as $table) {
            if (!Schema::hasTable($table)) {
                continue;
            }

            $rows = DB::select(
                'SELECT CONSTRAINT_NAME FROM information_schema.REFERENTIAL_CONSTRAINTS ' .
                'WHERE CONSTRAINT_SCHEMA = DATABASE() AND TABLE_NAME = ?',
                [$table]
            );

            foreach ($rows as $row) {
                DB::statement("ALTER TABLE `{$table}` DROP FOREIGN KEY `{$row->CONSTRAINT_NAME}`");
            }
        }
    }

    private function reconcileIndexes()
    {
        foreach ($this->targetIndexes() as $table => $indexes) {
            if (!Schema::hasTable($table)) {
                continue;
            }

            $this->dropNonPrimaryIndexes($table);
            foreach ($indexes as $index) {
                $this->addIndexIfMissing($table, $index[0], $index[1], $index[2]);
            }
        }
    }

    private function dropNonPrimaryIndexes($table)
    {
        $rows = DB::select("SHOW INDEX FROM `{$table}`");
        $names = [];
        foreach ($rows as $row) {
            if ($row->Key_name !== 'PRIMARY') {
                $names[$row->Key_name] = true;
            }
        }

        foreach (array_keys($names) as $name) {
            DB::statement("ALTER TABLE `{$table}` DROP INDEX `{$name}`");
        }
    }

    private function dropIndexIfExists($table, $name)
    {
        if (!Schema::hasTable($table)) {
            return;
        }

        $rows = DB::select(
            'SELECT 1 FROM information_schema.STATISTICS ' .
            'WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND INDEX_NAME = ? LIMIT 1',
            [$table, $name]
        );

        if (!empty($rows)) {
            DB::statement("ALTER TABLE `{$table}` DROP INDEX `{$name}`");
        }
    }

    private function addIndexIfMissing($table, $name, array $columns, $unique = false)
    {
        $rows = DB::select(
            'SELECT 1 FROM information_schema.STATISTICS ' .
            'WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND INDEX_NAME = ? LIMIT 1',
            [$table, $name]
        );

        if (!empty($rows)) {
            return;
        }

        $quoted = implode(',', array_map(function ($column) {
            return "`{$column}`";
        }, $columns));
        $kind = $unique ? 'UNIQUE INDEX' : 'INDEX';
        DB::statement("ALTER TABLE `{$table}` ADD {$kind} `{$name}` ({$quoted})");
    }

    private function addForeignKeys()
    {
        foreach ($this->targetForeignKeys() as $table => $foreignKeys) {
            if (!Schema::hasTable($table)) {
                continue;
            }

            foreach ($foreignKeys as $foreignKey) {
                list($name, $column, $referencedTable, $referencedColumn, $onUpdate) = array_pad($foreignKey, 5, null);
                $exists = DB::select(
                    'SELECT 1 FROM information_schema.REFERENTIAL_CONSTRAINTS ' .
                    'WHERE CONSTRAINT_SCHEMA = DATABASE() AND TABLE_NAME = ? AND CONSTRAINT_NAME = ? LIMIT 1',
                    [$table, $name]
                );

                if (!empty($exists)) {
                    continue;
                }

                $sql = "ALTER TABLE `{$table}` ADD CONSTRAINT `{$name}` " .
                    "FOREIGN KEY (`{$column}`) REFERENCES `{$referencedTable}` (`{$referencedColumn}`) ON DELETE CASCADE";
                if ($onUpdate !== null) {
                    $sql .= " ON UPDATE {$onUpdate}";
                }
                DB::statement($sql);
            }
        }
    }

    private function targetIndexes()
    {
        return [
            'addresses' => [['addresses_user_id_foreign', ['user_id'], false]],
            'advertisement_banners' => [
                ['advertisement_banners_advertisement_id_foreign', ['advertisement_id'], false],
                ['advertisement_banners_field_id_foreign', ['field_id'], false],
            ],
            'advertisement_videos' => [['advertisement_videos_advertisement_id_foreign', ['advertisement_id'], false]],
            'advertisement_videos_has_products' => [['advertisement_videos_has_products_product_id_foreign', ['product_id'], false]],
            'advertisements' => [['advertisements_user_id_foreign', ['user_id'], false]],
            'annotations' => [['annotations_episode_id_foreign', ['episode_id'], false]],
            'bank_accounts' => [
                ['bank_accounts_user_id_foreign', ['user_id'], false],
                ['bank_accounts_bank_id_foreign', ['bank_id'], false],
            ],
            'banners' => [
                ['banners_product_id_foreign', ['product_id'], false],
                ['banners_package_id_foreign', ['package_id'], false],
                ['banners_category_id_foreign', ['category_id'], false],
            ],
            'baskets' => [
                ['baskets_user_id_foreign', ['user_id'], false],
                ['baskets_product_id_foreign', ['product_id'], false],
                ['baskets_package_id_foreign', ['package_id'], false],
            ],
            'bookmarks' => [
                ['bookmarks_user_id_foreign', ['user_id'], false],
                ['bookmarks_product_id_foreign', ['product_id'], false],
                ['bookmarks_package_id_foreign', ['package_id'], false],
            ],
            'books' => [['books_episode_id_foreign', ['episode_id'], false]],
            'bulk_product_import_tasks' => [
                ['bulk_product_import_tasks_episode_id_unique', ['episode_id'], true],
                ['bulk_product_import_tasks_import_id_index', ['import_id'], false],
            ],
            'bulk_product_imports' => [['bulk_product_imports_user_id_index', ['user_id'], false]],
            'categories' => [['categories__lft__rgt_parent_id_index', ['_lft', '_rgt', 'parent_id'], false]],
            'checkouts' => [
                ['checkouts_user_id_foreign', ['user_id'], false],
                ['checkouts_account_id_foreign', ['account_id'], false],
            ],
            'comments' => [
                ['comments__lft__rgt_parent_id_index', ['_lft', '_rgt', 'parent_id'], false],
                ['comments_product_id_foreign', ['product_id'], false],
                ['comments_user_id_foreign', ['user_id'], false],
            ],
            'country_codes' => [['country_codes_code_unique', ['code'], true]],
            'courses' => [['courses_product_id_foreign', ['product_id'], false]],
            'coworkers' => [['coworkers_slug_unique', ['slug'], true]],
            'credit_codes' => [],
            'devices' => [],
            'episodes' => [['episodes_course_id_foreign', ['course_id'], false]],
            'failed_jobs' => [],
            'field_has_categories' => [['field_has_categories_category_id_foreign', ['category_id'], false]],
            'field_orientation' => [],
            'field_user' => [],
            'orientation_user' => [],
            'navbars' => [['navbars__lft__rgt_parent_id_index', ['_lft', '_rgt', 'parent_id'], false]],
            'password_resets' => [],
            'order_has_credit_codes' => [
                ['order_has_credit_codes_order_id_foreign', ['order_id'], false],
                ['order_has_credit_codes_credit_code_id_foreign', ['credit_code_id'], false],
            ],
            'order_has_baskets' => [],
            'order_has_subscriptions' => [['order_has_subscriptions_subscription_id_foreign', ['subscription_id'], false]],
            'orders' => [['orders_seen_lookup', ['seen_at', 'deleted_at', 'id'], false]],
            'payments' => [['payments_order_id_foreign', ['order_id'], false]],
            'product_has_creators' => [['product_has_creators_creator_id_foreign', ['creator_id'], false]],
            'product_has_credit_codes' => [
                ['product_has_credit_codes_product_id_foreign', ['product_id'], false],
                ['product_has_credit_codes_credit_code_id_foreign', ['credit_code_id'], false],
            ],
            'product_has_categories' => [],
            'product_has_images' => [],
            'product_has_tags' => [],
            'products_has_courses' => [['products_has_courses_product_id_foreign', ['product_id'], false]],
            'package_has_images' => [],
            'package_has_products' => [],
            'package_has_tags' => [],
            'packages' => [],
            'products' => [],
            'publisher_has_fields' => [['publisher_has_fields_field_id_foreign', ['field_id'], false]],
            'publisher_has_images' => [['publisher_has_images_publisher_id_foreign', ['publisher_id'], false]],
            'publishers' => [],
            'ratings' => [
                ['ratings_user_id_foreign', ['user_id'], false],
                ['ratings_product_id_foreign', ['product_id'], false],
            ],
            'sales_representatives' => [['sales_representatives_slug_unique', ['slug'], true]],
            'scratch_products' => [['scratch_products_code_unique', ['code'], true]],
            'search_histories' => [['search_histories_user_id_foreign', ['user_id'], false]],
            'sounds' => [['sounds_episode_id_foreign', ['episode_id'], false]],
            'tags' => [],
            'jobs' => [],
            'ticketings' => [
                ['ticketings__lft__rgt_parent_id_index', ['_lft', '_rgt', 'parent_id'], false],
                ['ticketings_department_id_foreign', ['department_id'], false],
                ['ticketings_user_id_to_foreign', ['user_id_to'], false],
                ['ticketings_user_id_from_foreign', ['user_id_from'], false],
            ],
            'transactions' => [],
            'user_has_notifications' => [['user_has_notifications_notification_id_foreign', ['notification_id'], false]],
            'user_has_credit_codes' => [],
            'user_has_products' => [['user_has_products_product_id_foreign', ['product_id'], false]],
            'user_has_watchlist' => [['user_has_watchlist_product_id_foreign', ['product_id'], false]],
            'user_is_creator' => [
                ['user_is_creator_user_id_foreign', ['user_id'], false],
                ['user_is_creator_creator_id_foreign', ['creator_id'], false],
            ],
            'user_is_publisher' => [
                ['user_is_publisher_user_id_foreign', ['user_id'], false],
                ['user_is_publisher_publisher_id_foreign', ['publisher_id'], false],
            ],
            'user_is_subscribed' => [['user_is_subscribed_subscription_id_foreign', ['subscription_id'], false]],
            'user_use_scratches' => [['user_use_scratches_scratch_product_id_foreign', ['scratch_product_id'], false]],
            'user_watch_last_positions' => [
                ['user_watch_last_positions_user_id_foreign', ['user_id'], false],
                ['user_watch_last_positions_episode_id_foreign', ['episode_id'], false],
            ],
            'users' => [['foreign_key', ['country_code_id'], false]],
            'videos' => [['videos_episode_id_foreign', ['episode_id'], false]],
            'webinar_has_users' => [['webinar_has_users_webinar_id_foreign', ['webinar_id'], false]],
            'webinars' => [],
            'windows_player_sync' => [['windows_player_sync_product_id', ['product_id'], false]],
            'wordpress_syncs' => [['wordpress_syncs_product_id_foreign', ['product_id'], false]],
        ];
    }

    private function targetForeignKeys()
    {
        return [
            'advertisement_banners' => [
                ['advertisement_banners_advertisement_id_foreign', 'advertisement_id', 'advertisements', 'id'],
                ['advertisement_banners_field_id_foreign', 'field_id', 'fields', 'id'],
            ],
            'advertisement_videos' => [['advertisement_videos_advertisement_id_foreign', 'advertisement_id', 'advertisements', 'id']],
            'advertisement_videos_has_products' => [
                ['advertisement_videos_has_products_advertisement_video_id_foreign', 'advertisement_video_id', 'advertisement_videos', 'id'],
                ['advertisement_videos_has_products_product_id_foreign', 'product_id', 'products', 'id'],
            ],
            'advertisements' => [['advertisements_user_id_foreign', 'user_id', 'users', 'id']],
            'annotations' => [['annotations_episode_id_foreign', 'episode_id', 'episodes', 'id']],
            'bank_accounts' => [
                ['bank_accounts_bank_id_foreign', 'bank_id', 'banks', 'id'],
                ['bank_accounts_user_id_foreign', 'user_id', 'users', 'id'],
            ],
            'banners' => [['category_id', 'category_id', 'categories', 'id']],
            'checkouts' => [
                ['checkouts_account_id_foreign', 'account_id', 'bank_accounts', 'id'],
                ['checkouts_user_id_foreign', 'user_id', 'users', 'id'],
            ],
            'comments' => [
                ['comments_product_id_foreign', 'product_id', 'products', 'id'],
                ['comments_user_id_foreign', 'user_id', 'users', 'id'],
            ],
            'order_has_credit_codes' => [
                ['order_has_credit_codes_credit_code_id_foreign', 'credit_code_id', 'credit_codes', 'id'],
                ['order_has_credit_codes_order_id_foreign', 'order_id', 'orders', 'id'],
            ],
            'order_has_subscriptions' => [
                ['order_has_subscriptions_order_id_foreign', 'order_id', 'orders', 'id'],
                ['order_has_subscriptions_subscription_id_foreign', 'subscription_id', 'subscriptions', 'id'],
            ],
            'payments' => [['payments_order_id_foreign', 'order_id', 'orders', 'id']],
            'product_has_creators' => [
                ['product_has_creators_creator_id_foreign', 'creator_id', 'creators', 'id'],
                ['product_has_creators_product_id_foreign', 'product_id', 'products', 'id'],
            ],
            'product_has_credit_codes' => [
                ['product_has_credit_codes_credit_code_id_foreign', 'credit_code_id', 'credit_codes', 'id'],
                ['product_has_credit_codes_product_id_foreign', 'product_id', 'products', 'id'],
            ],
            'products_has_courses' => [
                ['products_has_courses_course_id_foreign', 'course_id', 'courses', 'id'],
                ['products_has_courses_product_id_foreign', 'product_id', 'products', 'id'],
            ],
            'publisher_has_fields' => [
                ['publisher_has_fields_field_id_foreign', 'field_id', 'fields', 'id'],
                ['publisher_has_fields_publisher_id_foreign', 'publisher_id', 'publishers', 'id'],
            ],
            'ratings' => [
                ['ratings_product_id_foreign', 'product_id', 'products', 'id'],
                ['ratings_user_id_foreign', 'user_id', 'users', 'id'],
            ],
            'search_histories' => [['search_histories_user_id_foreign', 'user_id', 'users', 'id']],
            'sounds' => [['sounds_episode_id_foreign', 'episode_id', 'episodes', 'id']],
            'ticketings' => [
                ['ticketings_department_id_foreign', 'department_id', 'departments', 'id'],
                ['ticketings_user_id_from_foreign', 'user_id_from', 'users', 'id'],
                ['ticketings_user_id_to_foreign', 'user_id_to', 'users', 'id'],
            ],
            'user_has_notifications' => [
                ['user_has_notifications_notification_id_foreign', 'notification_id', 'notifications', 'id'],
                ['user_has_notifications_user_id_foreign', 'user_id', 'users', 'id'],
            ],
            'user_has_watchlist' => [
                ['user_has_watchlist_product_id_foreign', 'product_id', 'products', 'id'],
                ['user_has_watchlist_user_id_foreign', 'user_id', 'users', 'id'],
            ],
            'user_has_products' => [
                ['user_has_products_product_id_foreign', 'product_id', 'products', 'id'],
                ['user_has_products_user_id_foreign', 'user_id', 'users', 'id'],
            ],
            'user_is_creator' => [
                ['user_is_creator_creator_id_foreign', 'creator_id', 'creators', 'id'],
                ['user_is_creator_user_id_foreign', 'user_id', 'users', 'id'],
            ],
            'user_is_publisher' => [
                ['user_is_publisher_publisher_id_foreign', 'publisher_id', 'publishers', 'id'],
                ['user_is_publisher_user_id_foreign', 'user_id', 'users', 'id'],
            ],
            'user_is_subscribed' => [
                ['user_is_subscribed_subscription_id_foreign', 'subscription_id', 'subscriptions', 'id'],
                ['user_is_subscribed_user_id_foreign', 'user_id', 'users', 'id'],
            ],
            'user_use_scratches' => [
                ['user_use_scratches_scratch_product_id_foreign', 'scratch_product_id', 'scratch_products', 'id'],
                ['user_use_scratches_user_id_foreign', 'user_id', 'users', 'id'],
            ],
            'user_watch_last_positions' => [
                ['user_watch_last_positions_episode_id_foreign', 'episode_id', 'episodes', 'id'],
                ['user_watch_last_positions_user_id_foreign', 'user_id', 'users', 'id'],
            ],
            'users' => [['foreign_key', 'country_code_id', 'country_codes', 'id', 'CASCADE']],
            'videos' => [['videos_episode_id_foreign', 'episode_id', 'episodes', 'id']],
            'webinar_has_users' => [['webinar_has_users_webinar_id_foreign', 'webinar_id', 'webinars', 'id']],
            'wordpress_syncs' => [['wordpress_syncs_product_id_foreign', 'product_id', 'products', 'id']],
        ];
    }
}