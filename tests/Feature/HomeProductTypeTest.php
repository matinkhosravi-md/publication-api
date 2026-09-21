<?php

namespace Tests\Feature;

use App\Http\Controllers\api\v1\HomeProductTypeController;
use App\Models\Product;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class HomeProductTypeTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        // Only isolated memory tables; never migrate the configured database.
        config(['database.default' => 'home_test', 'database.connections.home_test' => [
            'driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '',
        ]]);
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('type');
            $table->string('book_format')->nullable();
            $table->string('status')->default('enable');
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('images', function (Blueprint $table) {
            $table->id();
            $table->string('path')->nullable();
            $table->softDeletes();
        });
        Schema::create('product_has_images', function (Blueprint $table) {
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('image_id');
            $table->timestamps();
        });
        // Pricing/library accessors require user tables and are outside this filter test.
        Product::retrieved(function (Product $product) { $product->setAppends([]); });
        $this->insert(1, 'book', '2026-01-01');
        $this->insert(2, 'book', '2025-01-01');
        $this->insert(3, 'video', '2026-01-01');
        $this->insert(4, 'sound', '2026-01-01');
        $this->insert(5, 'book', '2026-02-01', ['parent_id' => 1]);
        $this->insert(6, 'book', '2026-03-01', ['status' => 'disable']);
        $this->insert(7, 'book', '2026-03-01', ['deleted_at' => '2026-04-01']);
        $this->insert(8, 'book', '2026-01-01');
        $this->insert(9, 'e-book', '2026-03-01');
    }

    protected function tearDown(): void
    {
        Product::flushEventListeners();
        DB::purge('home_test');
        parent::tearDown();
    }

    private function insert($id, $type, $date, array $extra = []): void
    {
        DB::table('products')->insert(array_merge([
            'id' => $id, 'type' => $type, 'created_at' => $date,
            'updated_at' => '2026-09-01',
        ], $extra));
    }

    private function products($type, $page = 1): array
    {
        \Illuminate\Pagination\Paginator::currentPageResolver(function () use ($page) { return $page; });
        $request = Request::create('/api/v1/users/product/byType', 'GET', ['type' => $type, 'page' => $page]);
        return app(HomeProductTypeController::class)->index($request)->getData(true)['data'];
    }

    public function test_types_dates_visibility_and_optional_fields(): void
    {
        foreach (['electronic_book' => [9, 8, 1, 2], 'video' => [3], 'sound' => [4], 'physical_book' => [5]] as $type => $ids) {
            $data = $this->products($type);
            $this->assertSame($ids, array_column($data['data'], 'id'));
            $this->assertSame([], $data['data'][0]['images']);
        }
        $this->assertSame(1, $this->products('physical_book')['data'][0]['parent_id']);
    }

    public function test_empty_and_paginated_results(): void
    {
        DB::table('products')->where('type', 'sound')->delete();
        $this->assertSame([], $this->products('sound')['data']);
        for ($id = 10; $id < 30; $id++) $this->insert($id, 'video', '2026-03-01');
        $data = $this->products('video');
        $this->assertCount(15, $data['data']);
        $this->assertSame(21, $data['total']);
        $this->assertSame(2, $data['last_page']);
        $second = $this->products('video', 2);
        $this->assertCount(6, $second['data']);
        $this->assertSame([], array_values(array_intersect(
            array_column($data['data'], 'id'), array_column($second['data'], 'id'))));
        $this->assertNull($second['next_page_url']);
    }

    public function test_unknown_type_is_rejected(): void
    {
        $this->expectException(ValidationException::class);
        $this->products('e-book');
    }
}
