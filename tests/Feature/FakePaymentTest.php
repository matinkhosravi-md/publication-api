<?php

namespace Tests\Feature;

use App\Http\Controllers\api\v1\PaymentController;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class FakePaymentTest extends TestCase
{
    private $order;
    protected function setUp(): void
    {
        parent::setUp();
        config(['app.key' => 'base64:'.base64_encode(str_repeat('a', 32)), 'payment.fake_enabled' => true,
            'database.default' => 'fake_payment_test', 'database.connections.fake_payment_test' => [
                'driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '',
            ], 'session.driver' => 'array']);
        // Match the existing PhysicalBookTest: migrations are incomplete; use dump DDL only, never its data.
        $sql = file_get_contents(base_path('tests/Fixtures/schema.sql'));
        foreach (['users', 'orders', 'payments', 'baskets', 'order_has_baskets', 'products',
            'credit_codes', 'order_has_credit_codes', 'product_has_credit_codes', 'user_has_credit_codes',
            'subscriptions', 'order_has_subscriptions', 'user_is_subscribed', 'user_has_products', 'images', 'product_has_images'] as $table) {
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
        DB::table('users')->insert(['id' => 1, 'name' => 'Test', 'phone' => '09120000000']);
        DB::table('products')->insert(['id' => 1, 'user_id' => 1, 'publisher_id' => 1,
            'title' => 'Digital book', 'description' => 'Test', 'type' => 'book', 'price' => 100,
            'discount' => 0, 'discount_type' => 'amount', 'status' => 'enable']);
        DB::table('baskets')->insert(['id' => 1, 'user_id' => 1, 'product_id' => 1, 'type' => 'product', 'status' => 'pending', 'quantity' => 1, 'price' => 100]);
        $this->order = app(\App\Services\OrderService::class)->createWithRelation(
            ['user_id' => 1, 'full_price' => 100, 'status' => 'progress'], [1], []);
        Product::retrieved(function ($product) { $product->setAppends([]); });
    }

    protected function tearDown(): void
    {
        Product::flushEventListeners();
        DB::purge('fake_payment_test');
        parent::tearDown();
    }

    private function startUrl(): string
    {
        return URL::temporarySignedRoute('payment.fake.start', now()->addMinutes(30), [
            'order' => $this->order->id, 'user' => 1,
        ]);
    }

    public function test_signed_api_entry_hands_off_to_web_session_and_csrf_protected_post()
    {
        $url = URL::temporarySignedRoute('pay', now()->addMinutes(30), [
            'driver' => 'fake', 'order_id' => $this->order->id, 'user' => 1,
        ]);
        $this->get($url . '&user=2')->assertForbidden();
        $this->app['env'] = 'local'; // Exercise the actual CSRF middleware.
        $redirect = $this->get($url)->assertRedirect();
        $entryUrl = $redirect->headers->get('Location');
        $this->assertStringContainsString('/payment/fake/entry/', $entryUrl);
        $entry = $this->get($entryUrl)->assertOk();
        $this->assertNotEmpty($entry->headers->getCookies());
        $token = session()->token();
        $this->assertNotEmpty($token);
        $this->post($this->startUrl(), ['_token' => $token])->assertRedirect();
        $this->assertDatabaseCount('payments', 1);
    }

    private function begin(): Payment
    {
        $this->post($this->startUrl())->assertRedirect();
        return Payment::firstOrFail();
    }

    private function action(Payment $payment, string $action): string
    {
        return route('payment.fake.'.$action, ['reference' => $payment->uuid]);
    }

    public function test_driver_selection_issues_owned_signed_url_and_get_does_not_create_payment()
    {
        $request = Request::create('/', 'GET', ['order_id' => $this->order->id]);
        $request->setUserResolver(fn () => User::find(1));
        $drivers = app(PaymentController::class)->showDrivers($request)->getData(true)['data'];
        $fake = collect($drivers)->firstWhere('driver', 'fake');
        $this->assertNotNull($fake);
        $entry = $this->get($fake['payment_url'])->assertRedirect();
        $this->get($entry->headers->get('Location'))->assertOk()->assertSee('شروع پرداخت آزمایشی');
        $this->assertDatabaseCount('payments', 0);
        $payment = $this->begin();
        $this->assertSame('pending', $payment->status);
        $this->assertEquals(1000, $payment->full_price);
        $this->get($this->action($payment, 'show'))->assertOk()->assertSee('تست پرداخت موفق')->assertSee('تست پرداخت ناموفق')->assertDontSee('09120000000');
        $this->post($this->startUrl())->assertRedirect();
        $this->assertDatabaseCount('payments', 1);
    }

    public function test_success_uses_real_finalization_and_replay_cannot_duplicate_or_reverse_it()
    {
        $payment = $this->begin();
        $this->post($this->action($payment, 'success'), ['order_id' => 999, 'amount' => 1, 'user_id' => 999])->assertRedirect();
        $this->assertDatabaseHas('payments', ['id' => $payment->id, 'status' => 'payed', 'referenceId' => $payment->transactionId]);
        $this->assertDatabaseHas('orders', ['id' => $this->order->id, 'status' => 'completed']);
        $this->assertDatabaseHas('baskets', ['id' => 1, 'status' => 'ordered']);
        $this->assertDatabaseHas('user_has_products', ['user_id' => 1, 'product_id' => 1]);
        $this->post($this->action($payment, 'success'))->assertRedirect();
        $this->post($this->action($payment, 'fail'))->assertRedirect();
        $this->assertDatabaseCount('user_has_products', 1);
        $this->assertDatabaseCount('payments', 1);
        $this->assertSame('payed', $payment->fresh()->status);
        $return = $this->get($this->action($payment, 'show'))->assertRedirect();
        $this->get($return->headers->get('Location'))->assertOk()->assertSee('payment-pnashr://pnashr.pub/gateway/success?status=success', false);
        $this->assertSame('completed', app(\App\Services\OrderService::class)->show($this->order->id)->status);
        $this->assertSame('fake', app(PaymentService::class)->show($payment->id)->driver);
    }

    public function test_failure_never_finalizes_and_cannot_later_become_success()
    {
        $payment = $this->begin();
        $this->post($this->action($payment, 'fail'))->assertRedirect();
        $this->post($this->action($payment, 'success'))->assertRedirect();
        $this->assertSame('canceled', $payment->fresh()->status);
        $this->assertDatabaseHas('orders', ['id' => $this->order->id, 'status' => 'progress']);
        $this->assertDatabaseHas('baskets', ['id' => 1, 'status' => 'pending']);
        $this->assertDatabaseCount('user_has_products', 0);
        $return = $this->get($this->action($payment, 'show'))->assertRedirect();
        $this->get($return->headers->get('Location'))->assertOk()->assertSee('پرداخت ناموفق')->assertSee('payment-pnashr://pnashr.pub/gateway/failure?status=failure', false);
    }

    public function test_invalid_reference_and_non_fake_payment_are_rejected()
    {
        $this->get('/payment/fake/invalid')->assertNotFound();
        $this->post('/payment/fake/'.str_repeat('x', 64).'/success')->assertNotFound();
        $payment = $this->begin();
        $payment->update(['driver' => 'parsian']);
        $this->post($this->action($payment, 'success'))->assertNotFound();
        $this->assertSame('pending', $payment->fresh()->status);
        $this->assertDatabaseCount('user_has_products', 0);
    }

    public function test_disabled_provider_rejects_entry_initiation_and_existing_reference()
    {
        $payment = $this->begin();
        config(['payment.fake_enabled' => false]);
        $this->assertNotContains('fake', array_column(app(PaymentService::class)->types(), 'driver'));
        $this->assertContains('parsian', array_column(app(PaymentService::class)->types(), 'driver'));
        $this->post($this->startUrl())->assertNotFound();
        $this->post($this->action($payment, 'success'))->assertNotFound();
        $this->assertSame('pending', $payment->fresh()->status);
    }

    public function test_tampered_or_expired_initiation_is_rejected()
    {
        $this->post($this->startUrl().'&user=2')->assertForbidden();
        $this->post(URL::temporarySignedRoute('payment.fake.start', now()->subMinute(), ['order' => $this->order->id, 'user' => 1]))->assertForbidden();
        $this->assertDatabaseCount('payments', 0);
    }

    public function test_changed_amount_blocks_success_and_actions_require_post()
    {
        $payment = $this->begin();
        $this->get($this->action($payment, 'success'))->assertStatus(405);
        $this->order->update(['full_price' => 200]);
        $this->post($this->action($payment, 'success'))->assertStatus(409);
        $this->assertSame('pending', $payment->fresh()->status);
        $this->assertDatabaseCount('user_has_products', 0);
    }

    public function test_gateway_api_requires_authentication_and_checks_order_ownership()
    {
        $this->getJson('/api/v1/users/payment/showDrivers?order_id='.$this->order->id)->assertUnauthorized();
        DB::table('users')->where('id', 1)->update(['has_profile' => 1, 'phone_number_verified_at' => now()]);
        config(['jwt.secret' => str_repeat('test', 16)]);
        $this->withToken(\Tymon\JWTAuth\Facades\JWTAuth::fromUser(User::find(1)));
        $this->getJson('/api/v1/users/payment/showDrivers?order_id='.$this->order->id)->assertOk()->assertJsonFragment(['driver' => 'fake']);
        $this->order->update(['user_id' => 2]);
        $this->getJson('/api/v1/users/payment/showDrivers?order_id='.$this->order->id)->assertNotFound();
        $this->get('/api/v1/users/payment/pay?driver=fake&order_id='.$this->order->id)->assertForbidden();
    }

    public function test_subscription_finalization_is_idempotent()
    {
        DB::table('subscriptions')->insert(['id' => 1, 'name' => 'Test', 'description' => 'Test', 'price' => 100, 'duration' => 1, 'discount' => 0]);
        DB::table('order_has_subscriptions')->insert(['order_id' => $this->order->id, 'subscription_id' => 1]);
        DB::table('products')->where('id', 1)->update(['vip_product' => 1]);
        $payment = $this->begin();
        $this->post($this->action($payment, 'success'))->assertRedirect();
        $this->post($this->action($payment, 'success'))->assertRedirect();
        $this->assertDatabaseCount('user_is_subscribed', 1);
        $this->assertDatabaseHas('user_has_products', ['user_id' => 1, 'product_id' => 1, 'vip_customer' => 1]);
        $this->assertDatabaseCount('user_has_products', 1);
    }

    public function test_finalization_exception_rolls_back_all_database_effects()
    {
        $payment = $this->begin();
        $service = \Mockery::mock(\App\Services\OrderService::class)->makePartial();
        $service->shouldReceive('updateCreditCodeFlag')->once()->andThrow(new \RuntimeException('Test rollback'));
        $this->app->instance(\App\Services\OrderService::class, $service);
        $this->post($this->action($payment, 'success'))->assertStatus(500);
        $this->assertSame('pending', $payment->fresh()->status);
        $this->assertDatabaseHas('orders', ['id' => $this->order->id, 'status' => 'progress']);
        $this->assertDatabaseHas('baskets', ['id' => 1, 'status' => 'pending']);
        $this->assertDatabaseCount('user_has_products', 0);
    }

    public function test_real_parsian_callback_still_verifies_before_shared_finalization()
    {
        $payment = $this->begin();
        $payment->update(['driver' => 'parsian', 'transactionId' => 'REAL-TOKEN']);
        \Shetabit\Payment\Facade\Payment::shouldReceive('via')->once()->with('parsian')->andReturnSelf();
        \Shetabit\Payment\Facade\Payment::shouldReceive('amount')->once()->with(1000)->andReturnSelf();
        \Shetabit\Payment\Facade\Payment::shouldReceive('transactionId')->once()->with('REAL-TOKEN')->andReturnSelf();
        \Shetabit\Payment\Facade\Payment::shouldReceive('verify')->once()->andReturn(new \Shetabit\Multipay\Receipt('parsian', 'REAL-REF'));
        $this->get('/api/v1/users/payment/verify?Token=REAL-TOKEN')->assertOk()->assertSee('payment-pnashr://pnashr.pub/gateway/success', false);
        $this->get('/api/v1/users/payment/verify?Token=REAL-TOKEN')->assertOk();
        $this->assertSame('payed', $payment->fresh()->status);
        $this->assertSame('completed', $this->order->fresh()->status);
        $this->assertDatabaseCount('user_has_products', 1);
    }

    public function test_completed_order_and_already_ordered_baskets_cannot_be_finalized_again()
    {
        $payment = $this->begin();
        DB::table('baskets')->where('id', 1)->update(['status' => 'ordered']);
        $this->post($this->action($payment, 'success'))->assertStatus(409);
        $this->order->update(['status' => 'completed']);
        $this->post($this->action($payment, 'success'))->assertStatus(409);
        $this->post($this->startUrl())->assertStatus(409);
        $this->assertSame('pending', $payment->fresh()->status);
        $this->assertDatabaseCount('user_has_products', 0);
    }

    public function test_csrf_is_required_for_buttons()
    {
        $payment = $this->begin();
        // Laravel normally skips CSRF during tests; explicitly enable it for this assertion.
        $this->app->instance('env', 'local');
        $this->post($this->action($payment, 'success'))->assertStatus(419);
        $this->assertSame('pending', $payment->fresh()->status);
    }
    private function authenticateOwner(): void
    {
        DB::table('users')->where('id', 1)->update(['has_profile' => 1, 'phone_number_verified_at' => now()]);
        config(['jwt.secret' => str_repeat('test', 16)]);
        $this->withToken(\Tymon\JWTAuth\Facades\JWTAuth::fromUser(User::find(1)));
    }

    public function test_white_label_result_requires_signature_and_reads_database_not_query_status()
    {
        URL::forceRootUrl('http://api.teleskill.ir');
        $payment = $this->begin();
        $url = URL::temporarySignedRoute('payment.result', now()->addHour(), ['payment' => $payment->id]);
        $this->assertStringStartsWith('http://api.teleskill.ir/payment/result/', $url);
        $this->get($url)->assertOk()->assertSee('status=pending', false)->assertDontSee('status=success');
        $this->get($url.'&status=success')->assertForbidden();
        $this->get('/payment/result/'.$payment->id)->assertForbidden();
        $this->get('/payment/result/failure?status=success')->assertOk()->assertSee('status=failure', false);
        $this->assertSame('pending', $payment->fresh()->status);
        $this->assertDatabaseCount('user_has_products', 0);
        $this->post($this->action($payment, 'success'))->assertRedirect();
        $this->get($url)->assertOk()->assertSee('status=success', false);
        $this->get($url)->assertOk();
        $this->assertDatabaseCount('user_has_products', 1);
    }

    public function test_android_status_is_authenticated_owned_and_library_returns_purchase()
    {
        $payment = $this->begin();
        $url = '/api/v1/users/payment/result?reference='.$payment->uuid;
        $this->getJson($url)->assertUnauthorized();
        $this->authenticateOwner();
        $this->getJson($url.'&status=success')->assertOk()->assertJsonPath('data.status', 'pending');
        $this->getJson('/api/v1/users/library/index')->assertOk()->assertJsonCount(0, 'data');
        $this->post($this->action($payment, 'success'))->assertRedirect();
        $this->getJson($url)->assertOk()->assertJsonPath('data.status', 'success');
        $this->getJson('/api/v1/users/library/index')->assertOk()->assertJsonFragment(['id' => 1, 'title' => 'Digital book']);
        $this->getJson($url)->assertOk();
        $this->assertDatabaseCount('user_has_products', 1);
        $this->order->update(['user_id' => 2]);
        $this->getJson($url)->assertNotFound();
    }

    public function test_failed_payment_status_and_library_never_grant_ownership()
    {
        $payment = $this->begin();
        $this->post($this->action($payment, 'fail'))->assertRedirect();
        $this->authenticateOwner();
        $this->getJson('/api/v1/users/payment/result?reference='.$payment->uuid.'&status=success')
            ->assertOk()->assertJsonPath('data.status', 'failure');
        $this->getJson('/api/v1/users/library/index')->assertOk()->assertJsonCount(0, 'data');
    }

    public function test_existing_digital_ownership_and_license_are_preserved()
    {
        DB::table('user_has_products')->insert(['user_id' => 1, 'product_id' => 1, 'vip_customer' => 0, 'license' => 'existing-license']);
        $payment = $this->begin();
        $this->post($this->action($payment, 'success'))->assertRedirect();
        $this->post($this->action($payment, 'success'))->assertRedirect();
        $this->assertDatabaseCount('user_has_products', 1);
        $this->assertDatabaseHas('user_has_products', ['user_id' => 1, 'product_id' => 1, 'license' => 'existing-license']);
    }

    public function test_direct_purchase_upgrades_subscription_access_without_duplicating_ownership()
    {
        DB::table('user_has_products')->insert(['user_id' => 1, 'product_id' => 1, 'vip_customer' => 1, 'license' => 'existing-license']);
        $payment = $this->begin();
        $this->post($this->action($payment, 'success'))->assertRedirect();
        $this->assertDatabaseCount('user_has_products', 1);
        $this->assertDatabaseHas('user_has_products', ['user_id' => 1, 'product_id' => 1,
            'vip_customer' => 0, 'license' => 'existing-license']);
    }

    public function test_real_verification_failure_returns_to_api_without_ownership()
    {
        $payment = $this->begin();
        $payment->update(['driver' => 'parsian', 'transactionId' => 'REAL-TOKEN']);
        \Shetabit\Payment\Facade\Payment::shouldReceive('via')->with('parsian')->andReturnSelf();
        \Shetabit\Payment\Facade\Payment::shouldReceive('amount')->with(1000)->andReturnSelf();
        \Shetabit\Payment\Facade\Payment::shouldReceive('transactionId')->with('REAL-TOKEN')->andReturnSelf();
        \Shetabit\Payment\Facade\Payment::shouldReceive('verify')->once()->andThrow(new \Shetabit\Multipay\Exceptions\InvalidPaymentException('declined'));
        $this->get('/api/v1/users/payment/verify?Token=REAL-TOKEN')->assertOk()->assertSee('declined');
        $this->assertDatabaseCount('user_has_products', 0);
        $this->assertSame('progress', $this->order->fresh()->status);
    }

    public function test_digipay_verified_success_and_replayed_cancel_cannot_reverse_ownership()
    {
        $payment = $this->begin();
        $payment->update(['driver' => 'digipay']);
        $service = \Mockery::mock(\App\Services\DigipayService::class);
        $service->shouldReceive('verifyPayment')->once()->with('TRACK', $payment->uuid)->andReturn(['result' => ['status' => 0]]);
        $this->app->instance(\App\Services\DigipayService::class, $service);
        $url = '/api/v1/users/payment/digipay/verify?trackingCode=TRACK&providerId='.$payment->uuid;
        $return = $this->get($url.'&result=SUCCESS')->assertRedirect();
        $this->assertStringContainsString('/payment/success?ref=TRACK', $return->headers->get('Location'));
        $this->get($url.'&result=SUCCESS')->assertRedirect();
        $this->get($url.'&result=CANCEL')->assertRedirect();
        $this->assertSame('payed', $payment->fresh()->status);
        $this->assertSame('completed', $this->order->fresh()->status);
        $this->assertDatabaseCount('user_has_products', 1);
    }

}
