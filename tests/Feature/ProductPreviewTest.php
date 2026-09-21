<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductPreviewTest extends TestCase
{
    private $base = '/api/v1/admin/product/1/preview';

    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'preview_test', 'database.connections.preview_test' => [
            'driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '',
        ]]);
        $sql = file_get_contents(base_path('tests/Fixtures/schema.sql'));
        foreach (['users', 'products', 'courses', 'products_has_courses', 'episodes', 'videos', 'sounds', 'books', 'images', 'product_has_images'] as $table) {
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
        Storage::fake('remote-sftp');
        $this->insert('users', ['id' => 1, 'role' => 'admin']);
        $this->insert('products', ['id' => 1, 'title' => 'Samples', 'type' => 'video']);
        $this->insert('products', ['id' => 2, 'title' => 'Empty', 'type' => 'video']);
        foreach ([2, 1] as $id) {
            $this->insert('courses', ['id' => $id, 'title' => 'Course '.$id]);
            $this->insert('products_has_courses', ['product_id' => 1, 'course_id' => $id]);
        }
        foreach ([1 => 'video', 2 => 'sound', 3 => 'book', 4 => 'article', 5 => 'sound', 6 => 'unknown'] as $id => $type) {
            $this->insert('episodes', ['id' => $id, 'course_id' => 1, 'type' => $type, 'title' => 'Episode '.$id, 'episode_number' => 10 - $id]);
        }
        $this->insert('videos', ['episode_id' => 1, 'file_name' => 'index.m3u8', 'sample_file_name' => 'index.m3u8']);
        $this->insert('sounds', ['episode_id' => 2, 'file_name' => 'paid.mp3', 'sample_file_name' => 'sample.mp3']);
        $this->insert('books', ['episode_id' => 3, 'file_name' => 'paid.pdf', 'sample_file_name' => 'sample.pdf', 'password' => 'PAID-SECRET']);
        $this->insert('books', ['episode_id' => 4, 'file_name' => 'paid.pdf', 'sample_file_name' => '']);
        Storage::disk('remote-sftp')->put('videos/1/hls/sample/index.m3u8', "#EXTM3U\nsegment.ts\n");
        Storage::disk('remote-sftp')->put('videos/1/hls/sample/segment.ts', 'SAMPLE-VIDEO');
        Storage::disk('remote-sftp')->put('videos/1/hls/main/index.m3u8', 'PAID-VIDEO');
        Storage::disk('remote-sftp')->put('sounds/2/sample.mp3', 'SAMPLE-AUDIO');
        Storage::disk('remote-sftp')->put('sounds/2/paid.mp3', 'PAID-AUDIO');
        Storage::disk('remote-sftp')->put('books/3/sample.pdf', '%PDF-SAMPLE');
        Storage::disk('remote-sftp')->put('books/3/paid.pdf', 'PAID-PDF');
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

    private function login(): void
    {
        config(['jwt.secret' => str_repeat('test', 16)]);
        $this->withToken(\Tymon\JWTAuth\Facades\JWTAuth::fromUser(User::find(1)));
    }

    protected function tearDown(): void
    {
        DB::purge('preview_test');
        parent::tearDown();
    }

    public function test_admin_hierarchy_order_and_sample_only_projection(): void
    {
        $this->login();
        $response = $this->getJson($this->base)->assertOk()->assertJsonPath('data.product.title', 'Samples')
            ->assertJsonCount(2, 'data.courses')->assertJsonCount(0, 'data.courses.1.episodes')
            ->assertDontSee('paid.mp3')->assertDontSee('paid.pdf')->assertDontSee('PAID-SECRET')->assertDontSee('file_name');
        $courses = $response->json('data.courses');
        $this->assertSame([1, 2], array_column($courses, 'id'));
        $this->assertSame([6, 5, 4, 3, 2, 1], array_column($courses[0]['episodes'], 'id'));
        $episodes = array_column($courses[0]['episodes'], null, 'id');
        foreach ([4, 5, 6] as $id) $this->assertNull($episodes[$id]['sample_url']);
        foreach ([1, 2, 3] as $id) $this->assertStringContainsString('/preview/'.$id.'/sample/', $episodes[$id]['sample_url']);
        $this->getJson('/api/v1/admin/product/2/preview')->assertOk()->assertJsonCount(0, 'data.courses');
        $this->getJson('/api/v1/admin/product/999/preview')->assertNotFound();
    }

    public function test_auth_required_for_hierarchy_and_files(): void
    {
        foreach (['', '/3/sample/sample.pdf'] as $path) $this->getJson($this->base.$path)->assertUnauthorized();
        foreach (['publisher', 'user', 'supporter'] as $role) {
            DB::table('users')->where('id', 1)->update(['role' => $role]);
            $this->login();
            foreach (['', '/3/sample/sample.pdf'] as $path) $this->getJson($this->base.$path)->assertForbidden();
        }
    }

    public function test_only_existing_samples_can_be_served(): void
    {
        $this->login();
        foreach ([1 => 'index.m3u8', 2 => 'sample.mp3', 3 => 'sample.pdf'] as $id => $file) {
            $response = $this->get($this->base.'/'.$id.'/sample/'.$file)->assertOk();
            if ($id === 1) $response->assertSee('segment.ts')->assertDontSee('PAID');
            else $this->assertStringNotContainsString('PAID', $response->streamedContent());
        }
        $this->get($this->base.'/1/sample/segment.ts')->assertOk();
        foreach (['/2/sample/paid.mp3', '/3/sample/paid.pdf', '/4/sample/paid.pdf', '/5/sample/sample.mp3', '/1/sample/missing.ts', '/1/sample/..%2Fmain%2Findex.m3u8'] as $path) {
            $this->getJson($this->base.$path)->assertNotFound();
        }
        $this->getJson('/api/v1/admin/product/2/preview/3/sample/sample.pdf')->assertNotFound();
        DB::table('books')->where('episode_id', 3)->update(['sample_file_name' => 'paid.pdf']);
        $this->getJson($this->base.'/3/sample/paid.pdf')->assertNotFound();
    }

    public function test_manifest_cannot_reference_external_or_main_files(): void
    {
        $this->login();
        foreach (["#EXTM3U\n../main/segment.ts", "#EXTM3U\nhttps://other.test/file.ts", '#EXT-X-KEY:URI="../main/key"'] as $manifest) {
            Storage::disk('remote-sftp')->put('videos/1/hls/sample/index.m3u8', $manifest);
            $this->getJson($this->base.'/1/sample/index.m3u8')->assertStatus(422);
        }
    }

    public function test_physical_book_uses_android_linked_electronic_sample(): void
    {
        DB::table('products')->where('id', 1)->update(['type' => 'book', 'book_format' => 'electronic', 'status' => 'enable']);
        DB::table('products')->where('id', 2)->update(['type' => 'book', 'book_format' => 'physical', 'parent_id' => 1]);
        $this->login();
        $this->getJson('/api/v1/admin/product/2/preview')->assertOk()->assertJsonPath('data.product.id', 2)->assertJsonCount(2, 'data.courses');
        $this->get('/api/v1/admin/product/2/preview/3/sample/sample.pdf')->assertOk();
    }
}
