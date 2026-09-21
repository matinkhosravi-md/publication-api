<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use App\Repositories\Product\ProductRepository;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ScopedSearchTest extends TestCase
{
    private $endpoint = '/api/v1/users/search/searchKey';

    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'search_test', 'database.connections.search_test' => [
            'driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '',
        ], 'jwt.secret' => str_repeat('test', 16)]);
        // Follow existing feature tests: schema-only fixtures, no configured application data.
        $sql = file_get_contents(base_path('tests/Fixtures/schema.sql'));
        foreach (['users', 'products', 'creators', 'categories', 'publishers', 'tags', 'packages',
            'product_has_creators', 'product_has_categories', 'product_has_tags', 'package_has_products',
            'images', 'product_has_images', 'search_histories'] as $table) {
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
        $this->insert('users', ['id' => 1, 'name' => 'Search user', 'phone' => '09120000000', 'has_profile' => 1, 'phone_number_verified_at' => now()]);
        foreach (range(1, 11) as $id) {
            $this->insert('products', ['id' => $id, 'title' => in_array($id, [1, 8, 9, 10, 11]) ? 'needle title' : 'Other title',
                'description' => in_array($id, [2, 8, 9, 10]) ? 'needle description' : 'Other description',
                'type' => in_array($id, [4, 10]) ? 'video' : 'book', 'book_format' => $id === 11 ? 'physical' : 'electronic',
                'status' => $id === 8 ? 'disable' : 'enable', 'parent_id' => in_array($id, [10, 11]) ? 1 : null,
                'deleted_at' => $id === 9 ? now() : null, 'publisher_id' => $id === 6 ? 1 : 2]);
        }
        $this->insert('creators', ['id' => 1, 'name' => 'needle creator', 'meta_name' => 'unsearched alias']);
        foreach ([3, 4, 8, 9, 10, 11] as $id) $this->insert('product_has_creators', ['product_id' => $id, 'creator_id' => 1, 'role' => $id === 3 ? 'translator' : 'author']);
        $this->insert('product_has_creators', ['product_id' => 3, 'creator_id' => 1, 'role' => 'writer']);
        $this->insert('categories', ['id' => 1, 'name' => 'needle category']);
        $this->insert('product_has_categories', ['product_id' => 5, 'category_id' => 1]);
        $this->insert('publishers', ['id' => 1, 'name' => 'needle publisher']);
        $this->insert('tags', ['id' => 1, 'name' => 'needle tag']);
        $this->insert('product_has_tags', ['product_id' => 7, 'tag_id' => 1]);
        // Unrelated computed license/ownership accessors are outside this query test.
        Product::retrieved(function ($product) { $product->setAppends([]); });
        $this->withToken(\Tymon\JWTAuth\Facades\JWTAuth::fromUser(User::find(1)));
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
        Product::flushEventListeners();
        DB::purge('search_test');
        parent::tearDown();
    }

    private function ids(array $body): array
    {
        return array_column($this->postJson($this->endpoint, $body)->assertOk()->json('data'), 'id');
    }

    public function test_missing_all_null_empty_and_invalid_preserve_exact_legacy_results()
    {
        $legacy = $this->postJson($this->endpoint, ['key' => 'needle'])->assertOk()->json('data');
        // Legacy related-name search returns the first matching product per related record.
        $this->assertSame([11, 2, 1, 5, 3, 6, 7], array_column($legacy, 'id'));
        foreach (['all', null, '', 'invalid', [], 12] as $scope) {
            $this->assertEquals($legacy, $this->postJson($this->endpoint, ['key' => 'needle', 'search_in' => $scope])->assertOk()->json('data'));
        }
    }

    public function test_title_and_description_only_match_their_own_product_fields()
    {
        $this->assertSame([11, 1], $this->ids(['key' => 'needle', 'search_in' => 'title']));
        $this->assertSame([2], $this->ids(['key' => 'needle', 'search_in' => 'description']));
        $this->assertSame([], $this->ids(['key' => 'needle creator', 'search_in' => 'title']));
        $this->assertSame([], $this->ids(['key' => 'needle category', 'search_in' => 'description']));
    }

    public function test_creators_matches_all_roles_and_products_without_duplicates()
    {
        $this->assertSame([11, 4, 3], $this->ids(['key' => 'needle', 'search_in' => 'creators']));
        $this->assertSame([], $this->ids(['key' => 'unsearched alias', 'search_in' => 'creators']));
        DB::table('creators')->where('id', 1)->update(['deleted_at' => now()]);
        $this->assertSame([], $this->ids(['key' => 'needle', 'search_in' => 'creators']));
    }

    public function test_physical_filter_combines_with_search_scopes_and_trends()
    {
        DB::table('products')->whereIn('id', [8, 9])->update(['book_format' => 'physical']);
        $this->assertSame([11], array_values(array_unique($this->ids(['type' => 'physical_book']))));
        foreach (['all', 'title', 'creators'] as $scope) {
            $this->assertSame([11], array_values(array_unique($this->ids(['key' => 'needle', 'search_in' => $scope, 'type' => 'physical_book']))));
        }
        $this->assertSame([], $this->ids(['key' => 'needle', 'search_in' => 'description', 'type' => 'physical_book']));
        $this->insert('tags', ['id' => 2, 'name' => 'Mixed trend', 'meta_name' => 'trend']);
        foreach ([1, 4, 8, 9, 11] as $id) {
            $this->insert('product_has_tags', ['product_id' => $id, 'tag_id' => 2]);
        }
        $this->postJson('/api/v1/users/search/searchByTrend', ['id' => 2, 'type' => 'physical_book'])
            ->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.id', 11);
    }

    public function test_scopes_keep_type_visibility_soft_delete_and_catalog_parent_filters()
    {
        $this->assertSame([3], $this->ids(['key' => 'needle', 'search_in' => 'creators', 'type' => 'book']));
        $this->assertSame([4], $this->ids(['key' => 'needle', 'search_in' => 'creators', 'type' => 'video']));
        $this->assertSame([1], $this->ids(['key' => 'needle', 'search_in' => 'title', 'type' => 'book']));
        $this->assertSame([], $this->ids(['key' => 'needle', 'search_in' => 'description', 'type' => 'video']));
        // The existing endpoint supports category-name matching in all, not a category_id filter.
        $this->assertSame([5], $this->ids(['key' => 'needle category', 'type' => 'book']));
        $this->postJson($this->endpoint, ['key' => 'needle category', 'type' => 'video'])->assertStatus(500);
    }

    public function test_query_parameter_and_repeated_requests_keep_scope_and_existing_array_contract()
    {
        foreach ([1, 2] as $page) {
            // This endpoint was never paginated: page remains ignored, response is still a list.
            $response = $this->postJson($this->endpoint.'?search_in=creators&page='.$page, ['key' => 'needle', 'type' => 'book'])->assertOk();
            $this->assertSame([3], array_column($response->json('data'), 'id'));
            $this->assertArrayNotHasKey('current_page', $response->json('data'));
        }
        $this->assertDatabaseHas('search_histories', ['user_id' => 1, 'key' => 'needle', 'type' => 'book']);
    }

    public function test_scoped_no_matches_returns_empty_list_and_legacy_error_contract_is_unchanged()
    {
        $this->postJson($this->endpoint.'?search_in=title', ['key' => 'not present'])->assertOk()->assertJsonPath('data', []);
        foreach ([[], ['search_in' => 'all'], ['search_in' => 'invalid']] as $scope) {
            $this->postJson($this->endpoint, $scope + ['key' => 'not present'])->assertStatus(500)->assertJsonPath('success', false);
        }
    }

    public function test_creator_search_uses_exists_without_loading_creators_or_per_product_queries()
    {
        DB::enableQueryLog();
        DB::flushQueryLog();
        app(ProductRepository::class)->search('needle', 'book', 'creators');
        $one = count(DB::getQueryLog());
        DB::flushQueryLog();
        $result = app(ProductRepository::class)->search('needle', '', 'creators');
        $queries = DB::getQueryLog();
        $this->assertCount(3, $result);
        $this->assertCount($one, $queries);
        $this->assertStringContainsString('exists', strtolower($queries[0]['query']));
        $this->assertArrayNotHasKey('creators', $result[0]);
        DB::disableQueryLog();
    }
}
