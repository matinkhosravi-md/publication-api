<?php

namespace Tests\Unit;

use App\Models\User;
use App\Services\ChatbotReferenceResolver;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ChatbotReferenceResolverTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config([
            'database.default' => 'chatbot_reference_test',
            'database.connections.chatbot_reference_test' => [
                'driver' => 'sqlite',
                'database' => ':memory:',
                'prefix' => '',
            ],
        ]);

        Schema::create('user_has_products', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('product_id');
            $table->boolean('vip_customer')->nullable();
        });
        Schema::create('user_is_subscribed', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id');
            $table->timestamp('expired_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
        });
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_free')->default(false);
            $table->unsignedBigInteger('price')->nullable();
            $table->string('status');
            $table->boolean('vip_product')->default(false);
            $table->timestamp('deleted_at')->nullable();
        });
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('products');
        Schema::dropIfExists('user_is_subscribed');
        Schema::dropIfExists('user_has_products');
        DB::purge('chatbot_reference_test');
        parent::tearDown();
    }

    public function test_it_resolves_direct_purchases_free_products_and_active_vip_products_only(): void
    {
        $this->insertProduct(1, false, 100, 'disable'); // direct purchase, unpublished
        $this->insertProduct(2, true, 0, 'enable'); // public/free
        $this->insertProduct(3, false, 100, 'enable'); // paid and unavailable
        $this->insertProduct(4, false, 100, 'enable', true); // VIP
        $this->insertProduct(5, false, 100, 'enable', true); // VIP

        DB::table('user_has_products')->insert([
            ['user_id' => 10, 'product_id' => 1, 'vip_customer' => 0],
            ['user_id' => 10, 'product_id' => 5, 'vip_customer' => 1],
        ]);
        DB::table('user_is_subscribed')->insert(['user_id' => 10, 'expired_at' => now()->addDay(), 'deleted_at' => null]);

        $user = new User();
        $user->setAttribute('id', 10);
        $ids = app(ChatbotReferenceResolver::class)->resolve($user);

        sort($ids);
        $this->assertSame([1, 2, 4, 5], $ids);
        $this->assertNotContains(3, $ids);
    }

    public function test_expired_subscription_does_not_grant_vip_references(): void
    {
        $this->insertProduct(1, false, 100, 'enable', true);
        DB::table('user_is_subscribed')->insert(['user_id' => 10, 'expired_at' => now()->subDay(), 'deleted_at' => null]);
        DB::table('user_has_products')->insert(['user_id' => 10, 'product_id' => 1, 'vip_customer' => 1]);

        $user = new User();
        $user->setAttribute('id', 10);

        $this->assertSame([], app(ChatbotReferenceResolver::class)->resolve($user));
    }

    public function test_soft_deleted_subscription_does_not_grant_vip_references(): void
    {
        $this->insertProduct(1, false, 100, 'enable', true);
        DB::table('user_is_subscribed')->insert([
            'user_id' => 10,
            'expired_at' => now()->addDay(),
            'deleted_at' => now(),
        ]);
        DB::table('user_has_products')->insert(['user_id' => 10, 'product_id' => 1, 'vip_customer' => 1]);

        $user = new User();
        $user->setAttribute('id', 10);

        $this->assertSame([], app(ChatbotReferenceResolver::class)->resolve($user));
    }

    private function insertProduct(int $id, bool $free, int $price, string $status, bool $vip = false): void
    {
        DB::table('products')->insert([
            'id' => $id,
            'is_free' => $free,
            'price' => $price,
            'status' => $status,
            'vip_product' => $vip,
        ]);
    }
}