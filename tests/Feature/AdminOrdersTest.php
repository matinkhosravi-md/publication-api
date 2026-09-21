<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\AdminOrderService;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AdminOrdersTest extends TestCase
{
    private $base = '/api/v1/admin/order/';

    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'orders_test', 'database.connections.orders_test' => [
            'driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '',
        ]]);
        // Existing test convention: schema-only fixtures, never the configured MySQL database.
        $sql = file_get_contents(base_path('tests/Fixtures/schema.sql'));
        foreach (['users', 'orders', 'payments', 'baskets', 'order_has_baskets', 'products', 'packages',
            'subscriptions', 'order_has_subscriptions', 'taxes', 'credit_codes', 'order_has_credit_codes', 'product_has_credit_codes'] as $table) {
            preg_match('/CREATE TABLE `'.$table.'` \((.*?)\n\) ENGINE=/s', $sql, $match);
            $columns = [];
            foreach (explode("\n", $match[1]) as $line) {
                if (!preg_match('/^\s*`/', $line)) continue;
                $line = trim($line, " \r\n,");
                $line = preg_replace('/COLLATE \w+|unsigned|USING BTREE|ON UPDATE CURRENT_TIMESTAMP/i', '', $line);
                $line = preg_replace('/enum\([^)]*\)/', 'TEXT', $line);
                if (strpos($line, 'AUTO_INCREMENT') !== false) $line = '`id` INTEGER PRIMARY KEY AUTOINCREMENT';
                $columns[] = $line;
            }
            DB::statement('CREATE TABLE `'.$table.'` ('.implode(',', $columns).')');
        }
        require_once base_path('database/migrations/2026_09_08_000001_add_book_format_to_products.php');
        (new \AddBookFormatToProducts())->up();
        require_once base_path('database/migrations/2026_09_16_000001_add_seen_at_to_orders.php');
        (new \AddSeenAtToOrders())->up();
        $this->insert('users', ['id' => 1, 'name' => 'مدیر', 'role' => 'admin', 'phone' => '09000000000']);
        $this->insert('users', ['id' => 2, 'name' => 'Sara', 'last_name' => 'Reader', 'phone' => '09121112233', 'email' => 'reader@example.test']);
        $this->insert('users', ['id' => 3, 'name' => 'Other', 'phone' => '09350000000']);
        $this->insert('products', ['id' => 1, 'title' => 'Digital geometry', 'type' => 'book', 'book_format' => 'electronic']);
        $this->insert('products', ['id' => 2, 'title' => 'Printed algebra', 'type' => 'book', 'book_format' => 'physical']);
        $this->insert('packages', ['id' => 1, 'title' => 'Science bundle']);
        $this->insert('subscriptions', ['id' => 1, 'name' => 'Annual membership']);
        foreach ([101 => 'completed', 102 => 'progress', 103 => 'canceled', 104 => 'progress', 105 => 'completed'] as $id => $status) {
            $this->insert('orders', ['id' => $id, 'user_id' => $id === 101 ? 2 : 3, 'full_price' => 200,
                'status' => $status, 'seen_at' => $id === 102 ? '2026-09-15 09:00:00' : null,
                'created_at' => '2026-09-15 08:00:00', 'updated_at' => '2026-09-15 08:00:00',
                'deleted_at' => $id === 105 ? '2026-09-15 10:00:00' : null]);
        }
        foreach ([101 => ['payed', 'fake'], 102 => ['pending', 'parsian'], 103 => ['canceled', 'digipay']] as $id => $payment) {
            $this->insert('payments', ['id' => $id, 'order_id' => $id, 'status' => $payment[0], 'driver' => $payment[1],
                'referenceId' => 'REF-'.$id, 'transactionId' => 'TX-'.$id, 'uuid' => 'SECRET-'.$id, 'ticket' => 'SECRET-TICKET', 'detail' => 'PRIVATE']);
        }
        foreach ([101 => 1, 102 => 2, 103 => null] as $id => $product) {
            $this->insert('baskets', ['id' => $id, 'user_id' => 2, 'product_id' => $product,
                'package_id' => $product ? null : 1, 'type' => $product ? 'product' : 'package', 'quantity' => 2, 'price' => 100]);
            $this->insert('order_has_baskets', ['order_id' => $id, 'basket_id' => $id]);
        }
        $this->insert('order_has_subscriptions', ['order_id' => 104, 'subscription_id' => 1]);
    }

    private function insert(string $table, array $values): void
    {
        foreach (DB::select('PRAGMA table_info('.$table.')') as $column) {
            if ($column->notnull && $column->dflt_value === null && !array_key_exists($column->name, $values)) {
                $values[$column->name] = stripos($column->type, 'int') !== false ? 1 : 'test';
            }
        }
        DB::table($table)->insert($values);
    }

    protected function tearDown(): void
    {
        DB::purge('orders_test');
        parent::tearDown();
    }

    private function admin(): void
    {
        config(['jwt.secret' => str_repeat('test', 16)]);
        $this->withToken(\Tymon\JWTAuth\Facades\JWTAuth::fromUser(User::find(1)));
    }

    private function ids(array $params = []): array
    {
        return array_column($this->getJson($this->base.'index?'.http_build_query($params))->assertOk()->json('data.data'), 'id');
    }

    public function test_list_pagination_and_safe_fake_payment_projection()
    {
        $this->admin();
        $response = $this->getJson($this->base.'index?perPage=2')->assertOk()->assertJsonPath('data.total', 4)->assertJsonPath('data.last_page', 2);
        $this->assertSame([104, 103], array_column($response->json('data.data'), 'id'));
        $this->assertSame([102, 101], $this->ids(['perPage' => 2, 'page' => 2]));
        $this->getJson($this->base.'index?gateway=fake')->assertOk()->assertJsonCount(1, 'data.data')
            ->assertJsonPath('data.data.0.payment.status', 'payed')->assertJsonPath('data.data.0.items_count', 2)
            ->assertDontSee('SECRET')->assertDontSee('PRIVATE')->assertDontSee('ticket');
    }

    public function test_search_customer_order_references_and_item_titles()
    {
        $this->admin();
        foreach (['101', '۱۰۱', 'Sara', 'Reader', '09121112233', 'reader@example.test', 'REF-101', 'TX-101', 'Digital geometry'] as $search) {
            $this->assertSame([101], $this->ids(['search' => $search]), $search);
        }
        $this->assertSame([103], $this->ids(['search' => 'Science bundle']));
        $this->assertSame([104], $this->ids(['search' => 'Annual membership']));
        $this->assertSame([], $this->ids(['search' => '%']));
        $this->assertSame([], $this->ids(['search' => "' OR 1=1 --"]));
    }

    public function test_seen_payment_order_gateway_filters_and_dates()
    {
        $this->admin();
        $this->assertSame([104, 103, 101], $this->ids(['seen' => 'false']));
        $this->assertSame([102], $this->ids(['seen' => 'true']));
        foreach (['payed' => 101, 'pending' => 102, 'canceled' => 103, 'none' => 104] as $state => $id) {
            $this->assertSame([$id], $this->ids(['payment_status' => $state]));
        }
        $this->assertSame([101], $this->ids(['order_status' => 'completed']));
        $this->assertSame([104, 102], $this->ids(['order_status' => 'progress']));
        $this->assertSame([103], $this->ids(['order_status' => 'canceled', 'gateway' => 'digipay']));
        $this->assertSame([], $this->ids(['seen' => 'true', 'gateway' => 'fake']));
        $this->assertCount(4, $this->ids(['date_from' => '2026-09-15', 'date_to' => '2026-09-15']));
        $this->assertSame([], $this->ids(['date_to' => '2026-09-14']));
        // Tehran midnight lies on the preceding UTC date.
        DB::table('orders')->where('id', 101)->update(['created_at' => '2026-09-14 21:00:00']);
        $this->assertContains(101, $this->ids(['date_from' => '2026-09-15']));
    }

    public function test_mark_seen_is_idempotent_can_be_reversed_and_does_not_change_business_state()
    {
        $this->admin();
        $this->getJson($this->base.'summary')->assertOk()->assertJsonPath('data.unseen_orders_count', 3);
        $before = (array) DB::table('orders')->find(101);
        $paymentBefore = (array) DB::table('payments')->find(101);
        $this->putJson($this->base.'seen', ['order_id' => 101, 'seen' => true, 'status' => 'canceled'])->assertOk();
        $first = DB::table('orders')->where('id', 101)->value('seen_at');
        $this->assertNotNull($first);
        $this->travel(10)->minutes();
        $this->putJson($this->base.'seen', ['order_id' => 101, 'seen' => true])->assertOk();
        $this->assertSame($first, DB::table('orders')->where('id', 101)->value('seen_at'));
        $this->getJson($this->base.'summary')->assertOk()->assertJsonPath('data.unseen_orders_count', 2);
        $this->putJson($this->base.'seen', ['order_id' => 101, 'seen' => false])->assertOk()->assertJsonPath('data.seen_at', null);
        $this->assertEquals($before, (array) DB::table('orders')->find(101));
        $this->assertEquals($paymentBefore, (array) DB::table('payments')->find(101));
        $this->getJson($this->base.'summary')->assertOk()->assertJsonPath('data.unseen_orders_count', 3);
    }

    public function test_detail_digital_physical_subscription_and_deleted_product()
    {
        $this->admin();
        $this->getJson($this->base.'show?order_id=101')->assertOk()->assertJsonPath('data.items.0.format', 'digital')
            ->assertJsonPath('data.items.0.line_total', 200)->assertJsonPath('data.final_amount', 200)->assertJsonPath('data.seen_at', null)
            ->assertDontSee('SECRET');
        $this->getJson($this->base.'show?order_id=102')->assertOk()->assertJsonPath('data.items.0.format', 'physical');
        $this->getJson($this->base.'show?order_id=104')->assertOk()->assertJsonPath('data.items.0.type', 'subscription')->assertJsonPath('data.items.0.unit_price', null);
        DB::table('products')->where('id', 1)->update(['deleted_at' => now()]);
        $this->getJson($this->base.'show?order_id=101')->assertOk()->assertJsonPath('data.items.0.title', 'Digital geometry');
        $this->getJson($this->base.'show?order_id=105')->assertNotFound();
        $this->putJson($this->base.'seen', ['order_id' => 999, 'seen' => true])->assertNotFound();
    }

    public function test_list_query_count_does_not_grow_per_order()
    {
        $service = app(AdminOrderService::class);
        DB::enableQueryLog();
        DB::flushQueryLog();
        json_encode($service->index(['perPage' => 1]));
        $one = count(DB::getQueryLog());
        DB::flushQueryLog();
        json_encode($service->index(['perPage' => 100]));
        $this->assertSame($one, count(DB::getQueryLog()));
        $this->assertLessThanOrEqual(4, $one);
        DB::disableQueryLog();
    }

    public function test_detail_uses_existing_order_discount_and_related_tax()
    {
        $this->admin();
        $this->insert('credit_codes', ['id' => 1, 'code' => 'TEST', 'discount_type' => 'amount', 'discount_amount' => 20]);
        $this->insert('order_has_credit_codes', ['order_id' => 101, 'credit_code_id' => 1]);
        $this->insert('taxes', ['id' => 1, 'title' => 'مالیات', 'price' => 10]);
        DB::table('orders')->where('id', 101)->update(['tax_id' => 1]);
        $this->getJson($this->base.'show?order_id=101')->assertOk()
            ->assertJsonPath('data.total', 200)->assertJsonPath('data.order_discount', 20)
            ->assertJsonPath('data.final_amount', 180)->assertJsonPath('data.tax.amount', 10);
        $this->assertSame(200, DB::table('orders')->where('id', 101)->value('full_price'));
    }

    public function test_authentication_and_all_non_admin_roles_are_denied_on_all_new_endpoints()
    {
        foreach (['index', 'summary', 'show?order_id=101'] as $path) $this->getJson($this->base.$path)->assertUnauthorized();
        $this->putJson($this->base.'seen', ['order_id' => 101, 'seen' => true])->assertUnauthorized();
        foreach (['publisher', 'user', 'creator', 'accountant', 'supporter', 'pm', 'marketer'] as $role) {
            DB::table('users')->where('id', 1)->update(['role' => $role]);
            config(['jwt.secret' => str_repeat('test', 16)]);
            $this->withToken(\Tymon\JWTAuth\Facades\JWTAuth::fromUser(User::find(1)));
            foreach (['index', 'summary', 'show?order_id=101'] as $path) $this->getJson($this->base.$path)->assertForbidden();
            $this->putJson($this->base.'seen', ['order_id' => 101, 'seen' => true])->assertForbidden();
        }
        $this->assertNull(DB::table('orders')->where('id', 101)->value('seen_at'));
    }

    public function test_invalid_filter_and_write_values_are_rejected()
    {
        $this->admin();
        foreach (['seen=unknown', 'payment_status=paid', 'order_status=failed', 'perPage=101', 'page=0', 'date_from=bad', 'date_from=2026-09-16&date_to=2026-09-15'] as $query) {
            $this->getJson($this->base.'index?'.$query)->assertUnprocessable();
        }
        $this->putJson($this->base.'seen', ['order_id' => 101, 'seen' => 'invalid'])->assertUnprocessable();
    }

    public function test_existing_admin_dashboard_contains_unseen_count()
    {
        $this->admin();
        $dashboard = \Mockery::mock(\App\Http\Controllers\api\v1\admin\DashboardController::class)->makePartial();
        foreach (['productInformation', 'commentInformation', 'ticketingInformation', 'paymentInformation', 'mostSaleInformation', 'viewsInformation'] as $method) {
            $dashboard->shouldReceive($method)->once()->andReturn([]);
        }
        $this->app->instance(\App\Http\Controllers\api\v1\admin\DashboardController::class, $dashboard);
        $this->getJson('/api/v1/admin/dashboard/index')->assertOk()->assertJsonPath('data.unseen_orders_count', 3);
    }
}
