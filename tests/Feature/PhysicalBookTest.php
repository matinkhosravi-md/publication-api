<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Basket;
use App\Http\Controllers\api\v1\ProductController;
use App\Http\Controllers\api\v1\BasketController;
use App\Http\Requests\product\ShowProductRequest;
use App\Http\Requests\basket\StoreBasketRequest;
use App\Http\Requests\basket\UpdateBasketRequest;
use App\Http\Requests\admin\product\StoreProductRequest;
use App\Http\Requests\admin\product\UpdateProductRequest;
use App\Repositories\Product\ProductRepository;
use App\Repositories\Basket\BasketRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class PhysicalBookTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'physical_test', 'database.connections.physical_test' => [
            'driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '',
        ]]);
        $sql = file_get_contents(base_path('tests/Fixtures/schema.sql'));
        foreach (['products', 'baskets', 'orders', 'payments', 'order_has_baskets', 'images', 'product_has_images',
            'courses', 'episodes', 'books', 'videos', 'sounds', 'products_has_courses',
            'categories', 'tags', 'creators', 'publishers', 'product_has_categories', 'product_has_tags',
            'product_has_creators', 'users', 'user_has_products', 'bookmarks', 'subscriptions', 'user_is_subscribed'] as $table) {
            preg_match('/CREATE TABLE `' . $table . '` \((.*?)\n\) ENGINE=/s', $sql, $match);
            $columns = [];
            foreach (explode("\n", $match[1]) as $line) {
                if (!preg_match('/^\s*`/', $line)) continue;
                $line = trim($line, " \r\n,");
                $line = preg_replace('/COLLATE \w+|unsigned|USING BTREE|ON UPDATE CURRENT_TIMESTAMP/i', '', $line);
                $line = preg_replace('/enum\([^)]*\)/', 'TEXT', $line);
                if (strpos($line, 'AUTO_INCREMENT') !== false) $line = '`id` INTEGER PRIMARY KEY AUTOINCREMENT';
                $columns[] = $line;
            }
            DB::statement('CREATE TABLE `' . $table . '` (' . implode(',', $columns) . ')');
        }
        require_once base_path('database/migrations/2026_09_08_000001_add_book_format_to_products.php');
        $this->insertProduct(1);
        $this->insertProduct(2, ['parent_id' => 1]);
        (new \AddBookFormatToProducts())->up();
        $this->insertProduct(3, ['book_format' => 'physical']);
        $this->insertProduct(4, ['type' => 'video']);
        $user = new \App\Models\User();
        $user->id = 1;
        request()->setUserResolver(fn () => $user);
        // Keep pricing accessors real; unrelated license/library tables are empty fixtures.
        Product::retrieved(function ($product) { $product->setAppends(['book_format', 'price_after_discount', 'duration']); });
    }

    protected function tearDown(): void
    {
        Product::flushEventListeners();
        DB::purge('physical_test');
        parent::tearDown();
    }

    private function fixture($table, $values)
    {
        foreach (DB::select('PRAGMA table_info(' . $table . ')') as $column) {
            if ($column->notnull && $column->dflt_value === null && !isset($values[$column->name])) {
                $values[$column->name] = stripos($column->type, 'int') !== false ? 1 : 'Test';
            }
        }
        return $values;
    }

    private function insertProduct($id, $attributes = [])
    {
        DB::table('products')->insert(array_merge(['id' => $id, 'user_id' => 1, 'publisher_id' => 1,
            'title' => 'Book ' . $id, 'description' => 'Description', 'type' => 'book', 'price' => 100,
            'discount' => 0, 'discount_type' => 'amount', 'status' => 'enable'], $attributes));
    }

    public function test_migration_legacy_optional_relation_and_filters()
    {
        $this->assertSame('electronic', Product::find(1)->book_format);
        $this->assertSame('physical', Product::find(2)->book_format);
        $this->assertSame(1, Product::find(2)->parent_id);
        $this->assertSame(1, Product::find(2)->relatedBook()->id);
        $this->assertSame(2, Product::find(1)->relatedBook()->id);
        $this->assertNull(Product::find(3)->relatedBook());
        $this->assertSame([2, 3], Product::physicalBook()->orderBy('id')->pluck('id')->all());
        $this->assertSame([1], Product::electronicBook()->pluck('id')->all());
        DB::table('products')->where('id', 2)->update(['book_format' => null]);
        $this->assertTrue(Product::find(2)->isPhysicalBook());
        $this->assertSame([1, 2, 3, 4], Product::query()->parent()->orderBy('id')->pluck('id')->all());
    }

    public function test_admin_creation_and_relation_edit_validation_without_courses()
    {
        foreach (['publishers', 'creators', 'categories', 'tags'] as $table) {
            DB::table($table)->insert($this->fixture($table, ['id' => 1, 'name' => 'Test']));
        }
        $base = ['title' => 'New', 'description' => 'Description', 'type' => 'book', 'status' => 'enable',
            'publisher_id' => 1, 'price' => 100, 'isbn' => 123, 'isbn13' => 123, 'printing_number' => 1,
            'creators' => [['creator_id' => 1, 'role' => 'author']], 'categories' => [1], 'tags' => [1]];
        foreach ([['book_format' => 'electronic'], ['book_format' => 'physical'], ['book_format' => 'physical', 'parent_id' => 1]] as $extra) {
            $input = array_merge($base, $extra);
            $request = StoreProductRequest::create('/', 'POST', $input);
            $v = Validator::make($input, $request->rules()); $request->withValidator($v);
            $this->assertTrue($v->passes(), json_encode($v->errors()->all()));
            $product = app(ProductRepository::class)->createWithRelations($input + ['user_id' => 1], [1], $base['creators'], [1], []);
            $this->assertSame($extra['book_format'], $product->fresh()->book_format);
            $this->assertSame(0, $product->courses()->count());
        }
        foreach ([null, 1] as $parent) {
            $input = ['product_id' => 3, 'parent_id' => $parent];
            $request = UpdateProductRequest::create('/', 'POST', $input);
            $v = Validator::make($input, $request->rules()); $request->withValidator($v);
            $this->assertTrue($v->passes());
            app(ProductRepository::class)->updateWithRelations(3, ['parent_id' => $parent], [], [], [], []);
            $this->assertSame($parent, Product::find(3)->parent_id);
        }
        foreach ([['product_id' => 3, 'parent_id' => 3], ['product_id' => 3, 'parent_id' => 4], ['product_id' => 1, 'book_format' => 'physical']] as $input) {
            $request = UpdateProductRequest::create('/', 'POST', $input);
            $v = Validator::make($input, $request->rules()); $request->withValidator($v);
            $this->assertFalse($v->passes());
        }
    }

    public function test_standalone_detail_and_linked_sample_use_existing_file()
    {
        $request = ShowProductRequest::create('/', 'GET', ['id' => 3]);
        $response = app(ProductController::class)->show($request)->getData(true)['data'];
        $this->assertSame([], $response['product']['courses']);
        $this->assertNull($response['product']['sample_product_id']);
        $this->assertSame('', $response['filename']);
        DB::table('courses')->insert($this->fixture('courses', ['id' => 1, 'title' => 'Course', 'description' => 'Sample', 'product_id' => 1]));
        DB::table('products_has_courses')->insert(['product_id' => 1, 'course_id' => 1]);
        DB::table('episodes')->insert($this->fixture('episodes', ['id' => 1, 'course_id' => 1, 'title' => 'Preview', 'type' => 'book']));
        DB::table('books')->insert($this->fixture('books', ['id' => 1, 'episode_id' => 1, 'sample_file_name' => 'sample.pdf']));
        $this->assertSame(1, Product::find(2)->sampleProduct()->id);
        $detail = app(ProductController::class)->show(ShowProductRequest::create('/', 'GET', ['id' => 2]))->getData(true)['data'];
        $this->assertSame(1, $detail['product']['related_version']['id']);
        $this->assertSame(1, $detail['product']['sample_product_id']);
        $this->assertSame('sample.pdf', $detail['filename']);

        $request = ShowProductRequest::create('/', 'GET', ['id' => 2]);
        $response = app(ProductController::class)->showSampleOfProduct($request);
        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame('sample.pdf', $response->getData(true)['data']['filename']);
        $this->expectException(\Symfony\Component\HttpKernel\Exception\HttpException::class);
        app(ProductController::class)->showSampleOfProduct(ShowProductRequest::create('/', 'GET', ['id' => 3]));
    }

    public function test_catalog_search_category_admin_and_disabled_relations()
    {
        DB::table('categories')->insert($this->fixture('categories', ['id' => 1, 'name' => 'Books']));
        foreach ([1, 2, 3] as $id) DB::table('product_has_categories')->insert(['product_id' => $id, 'category_id' => 1]);
        $repo = app(ProductRepository::class);
        $this->assertSame([3, 2], array_column($repo->search('Book', 'physical_book'), 'id'));
        $this->assertSame([1], array_column($repo->search('Book', 'book'), 'id'));
        $this->assertSame([3, 2], $repo->filterByCategory(1, 'physical_book')->pluck('id')->all());
        $request = \Illuminate\Http\Request::create('/', 'GET', ['type' => 'physical_book']);
        $this->assertSame([3, 2], $repo->readAll($request, null)->pluck('id')->all());
        DB::table('products')->where('id', 1)->update(['status' => 'disable']);
        $this->assertNull(Product::find(2)->relatedBook());
        $this->assertNull(Product::find(2)->sampleProduct());
        $this->assertSame([], $repo->search('Book', 'book'));
    }

    private function basketRequest($class, array $input)
    {
        $request = $class::create('/', 'POST', $input);
        $request->setUserResolver(fn () => request()->user());
        $request->setContainer(app());
        $request->setValidator(Validator::make($input, $request->rules()));
        return $request;
    }

    public function test_quantity_persists_totals_and_digital_normalization()
    {
        $controller = app(BasketController::class);
        foreach ([3, 4] as $id) {
            $request = $this->basketRequest(StoreBasketRequest::class, ['product_id' => $id, 'quantity' => 3, 'type' => 'product']);
            $controller->store($request);
        }
        $physical = Basket::where('product_id', 3)->first();
        $digital = Basket::where('product_id', 4)->first();
        $this->assertSame(3, $physical->quantity);
        $this->assertSame(1, $digital->quantity);
        $controller->update($this->basketRequest(UpdateBasketRequest::class, ['id' => $physical->id, 'quantity' => 5]));
        $controller->update($this->basketRequest(UpdateBasketRequest::class, ['id' => $digital->id, 'quantity' => 5]));
        $this->assertSame(5, $physical->fresh()->quantity);
        $this->assertSame(1, $digital->fresh()->quantity);
        $this->assertEquals(600, app(BasketRepository::class)->getFullPriceOfUser([$physical->id, $digital->id]));
        $order = app(\App\Repositories\Order\OrderRepository::class)->createWithRelation(
            ['user_id' => 1, 'full_price' => 600, 'status' => 'progress'], [$physical->id, $digital->id], []);
        $this->assertEquals(600, $order->fresh()->full_price);
        DB::table('payments')->insert($this->fixture('payments', ['id' => 1, 'order_id' => $order->id, 'full_price' => 600]));
        $this->assertSame([4], app(\App\Repositories\Payment\PaymentRepository::class)->getProductIdOfPayment(1));

        $this->assertSame(5, $order->baskets()->where('product_id', 3)->first()->quantity);
        $controller->store($this->basketRequest(StoreBasketRequest::class, ['product_id' => 3, 'quantity' => 2, 'type' => 'product']));
        $this->assertSame(7, $physical->fresh()->quantity);
        $this->assertEquals(800, app(BasketRepository::class)->getFullPriceOfUser([$physical->id, $digital->id]));

        $this->assertSame(1, app(ProductRepository::class)->checkProductIsBook([3]));
        foreach ([0, -1, 1.5, 128] as $quantity) {
            $input = ['id' => $physical->id, 'quantity' => $quantity];
            $request = UpdateBasketRequest::create('/', 'POST', $input);
            $this->assertFalse(Validator::make($input, $request->rules())->passes());
        }
    }
}
