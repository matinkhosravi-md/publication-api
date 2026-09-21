<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Arr;
use Tests\TestCase;

class PanelLoginTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config([
            'database.default' => 'panel_test',
            'database.connections.panel_test' => ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => ''],
            'jwt.secret' => 'isolated-panel-login-test-secret-not-for-production',
            'cache.default' => 'array',
        ]);
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('email');
            $table->string('phone');
            $table->string('password');
            $table->string('role');
            $table->softDeletes();
        });
        // Subscription accessors are unrelated to authentication.
        User::retrieved(function (User $user) { $user->setAppends([]); });
        foreach (['admin', 'publisher', 'user', 'creator'] as $index => $role) {
            DB::table('users')->insert([
                'id' => $index + 1, 'email' => $role . '@example.com',
                'phone' => '0912000000' . $index, 'role' => $role,
                'password' => Hash::make('correct-password'),
            ]);
        }
        Route::get('/panel-test/admin', function () { return response()->json(['ok' => true]); })
            ->middleware(['auth:api', 'admin']);
        Route::get('/panel-test/publisher', function () { return response()->json(['ok' => true]); })
            ->middleware(['auth:api', 'publisher']);
    }

    protected function tearDown(): void
    {
        User::flushEventListeners();
        DB::purge('panel_test');
        parent::tearDown();
    }

    private function login($username, $extra = [], $path = '/api/v1/panel/login')
    {
        Auth::forgetGuards();
        return $this->postJson($path, array_merge([
            'username' => $username, 'password' => 'correct-password',
        ], $extra));
    }

    public function test_both_roles_and_identifier_types_use_existing_jwt_guards(): void
    {
        foreach (['admin' => 'admin@example.com', 'publisher' => '09120000001'] as $role => $username) {
            $response = $this->login($username, ['role' => $role === 'admin' ? 'publisher' : 'admin']);
            $response->assertOk()->assertJsonPath('data.user.role', $role)
                ->assertJsonPath('data.token_type', 'Bearer');
            $this->assertFalse(Arr::has($response->json(), 'data.user.password'));
            $token = $response->json('data.access_token');
            $this->assertNotEmpty($token);
            Auth::forgetGuards();
            $this->withToken($token)->getJson('/panel-test/publisher')->assertOk();
            Auth::forgetGuards();
            $this->withToken($token)->getJson('/panel-test/admin')->assertStatus($role === 'admin' ? 200 : 403);
            $this->flushHeaders();
        }
    }

    public function test_invalid_credentials_and_unsupported_roles_receive_no_token(): void
    {
        $response = $this->login('admin@example.com', ['password' => 'wrong'])->assertUnauthorized();
        $this->assertFalse(Arr::has($response->json(), 'data.access_token'));
        $this->login('missing@example.com')->assertUnauthorized();
        $this->login('not-an-email-or-phone')->assertUnauthorized();
        foreach (['user', 'creator'] as $role) {
            $response = $this->login($role . '@example.com', ['role' => 'admin'])->assertForbidden();
            $this->assertFalse(Arr::has($response->json(), 'data.access_token'));
        }
        $this->login('admin@example.com', ['password' => ''])->assertUnprocessable();
        $this->login(['unexpected'])->assertUnprocessable();
    }

    public function test_legacy_password_endpoints_remain_compatible(): void
    {
        $this->login('admin@example.com', [], '/api/v1/admin/loginAdmin')
            ->assertOk()->assertJsonPath('data.user.role', 'admin');
        $this->login('publisher@example.com', [], '/api/v1/publisher/login')
            ->assertOk()->assertJsonPath('data.user.role', 'publisher');
    }

    public function test_protected_routes_reject_missing_and_invalid_tokens(): void
    {
        $this->getJson('/panel-test/admin')->assertUnauthorized();
        Auth::forgetGuards();
        $this->withToken('invalid-token')->getJson('/panel-test/publisher')->assertUnauthorized();
    }
}
