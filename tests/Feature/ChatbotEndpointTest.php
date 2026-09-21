<?php

namespace Tests\Feature;

use App\Exceptions\ChatbotException;
use App\Models\User;
use App\Services\ChatbotService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ChatbotEndpointTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config([
            'database.default' => 'chatbot_endpoint_test',
            'database.connections.chatbot_endpoint_test' => [
                'driver' => 'sqlite',
                'database' => ':memory:',
                'prefix' => '',
            ],
            'jwt.secret' => str_repeat('test', 16),
        ]);

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('phone')->nullable();
            $table->boolean('has_profile')->default(true);
            $table->timestamp('phone_number_verified_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
            $table->timestamps();
        });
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
        Schema::create('chat_messages', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->text('prompt');
            $table->text('response')->nullable();
            $table->json('reference_ids');
            $table->string('status');
            $table->text('error')->nullable();
            $table->timestamps();
        });
    }

    protected function tearDown(): void
    {
        foreach (['chat_messages', 'products', 'user_is_subscribed', 'user_has_products', 'users'] as $table) {
            Schema::dropIfExists($table);
        }
        DB::purge('chatbot_endpoint_test');
        parent::tearDown();
    }

    public function test_chatbot_endpoint_requires_jwt_authentication(): void
    {
        $this->postJson('/api/v1/users/chatbot/chat', ['prompt' => 'Question'])
            ->assertUnauthorized();
    }

    public function test_it_validates_prompt_and_never_accepts_frontend_reference_ids(): void
    {
        $this->authenticate();

        $this->postJson('/api/v1/users/chatbot/chat', ['reference_ids' => [999]])
            ->assertStatus(422);

        $service = \Mockery::mock(ChatbotService::class);
        $service->shouldReceive('chat')->once()->withArgs(function (User $user, string $prompt) {
            return $user->id === 1 && $prompt === 'Question';
        })->andReturn('Answer');
        $this->app->instance(ChatbotService::class, $service);

        $this->postJson('/api/v1/users/chatbot/chat', [
            'prompt' => 'Question',
            'reference_ids' => [999],
        ])->assertOk()->assertJsonPath('data.response', 'Answer');
    }

    public function test_private_service_failure_is_returned_as_a_stable_gateway_error(): void
    {
        $this->authenticate();
        $service = \Mockery::mock(ChatbotService::class);
        $service->shouldReceive('chat')->once()->andThrow(new ChatbotException('private endpoint details'));
        $this->app->instance(ChatbotService::class, $service);

        $this->postJson('/api/v1/users/chatbot/chat', ['prompt' => 'Question'])
            ->assertStatus(502)
            ->assertJsonPath('success', false)
            ->assertJsonMissing(['message' => 'private endpoint details']);
    }

    public function test_it_sends_only_the_authenticated_users_available_product_ids_and_logs_the_exchange(): void
    {
        $this->authenticate();
        config(['services.chatbot.url' => 'http://private-chat.test/completions']);
        DB::table('products')->insert([
            ['id' => 1, 'is_free' => false, 'price' => 100, 'status' => 'enable', 'vip_product' => false],
            ['id' => 2, 'is_free' => true, 'price' => 0, 'status' => 'enable', 'vip_product' => false],
            ['id' => 3, 'is_free' => false, 'price' => 100, 'status' => 'enable', 'vip_product' => false],
        ]);
        DB::table('user_has_products')->insert(['user_id' => 1, 'product_id' => 1, 'vip_customer' => 0]);
        Http::fake([
            '*' => Http::response(['response' => 'Answer'], 200),
        ]);

        $this->postJson('/api/v1/users/chatbot/chat', [
            'prompt' => 'Question',
            'reference_ids' => [3, 999],
        ])->assertOk()->assertJsonPath('data.response', 'Answer');

        Http::assertSent(function ($request) {
            return $request->data() === [
                'prompt' => 'Question',
                'reference_ids' => [1, 2],
            ];
        });
        $this->assertDatabaseHas('chat_messages', [
            'user_id' => 1,
            'prompt' => 'Question',
            'response' => 'Answer',
            'status' => 'completed',
        ]);
    }

    public function test_verified_phone_and_profile_are_not_required_for_the_chatbot_route(): void
    {
        $user = User::query()->create([
            'id' => 1,
            'name' => 'Incomplete chat user',
            'phone' => '09120000000',
            'has_profile' => false,
            'phone_number_verified_at' => null,
        ]);
        $this->withToken(\Tymon\JWTAuth\Facades\JWTAuth::fromUser($user));
        $service = \Mockery::mock(ChatbotService::class);
        $service->shouldReceive('chat')->once()->andReturn('Answer');
        $this->app->instance(ChatbotService::class, $service);

        $this->postJson('/api/v1/users/chatbot/chat', ['prompt' => 'Question'])
            ->assertOk()->assertJsonPath('data.response', 'Answer');
    }

    private function authenticate(): void
    {
        $user = User::query()->create([
            'id' => 1,
            'name' => 'Chat user',
            'phone' => '09120000000',
            'has_profile' => true,
            'phone_number_verified_at' => now(),
        ]);
        $this->withToken(\Tymon\JWTAuth\Facades\JWTAuth::fromUser($user));
    }
}