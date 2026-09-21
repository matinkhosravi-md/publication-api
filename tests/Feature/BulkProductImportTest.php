<?php

namespace Tests\Feature;

use App\Jobs\ConvertBulkImportEpisode;
use App\Services\BulkImport\Archive;
use App\Services\BulkImport\ImportService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Schema;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Tests\TestCase;
use ZipArchive;

class BulkProductImportTest extends TestCase
{
    private $temporary;

    public function createApplication()
    {
        $app = parent::createApplication();
        $this->temporary = $app->storagePath();
        $app['config']->set('database.default', 'import_test');
        $app['config']->set('database.connections.import_test', ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '', 'foreign_key_constraints' => true]);
        $app['config']->set('filesystems.disks.products', ['driver' => 'local', 'root' => $this->temporary . '/app/products']);
        $app['config']->set('logging.default', 'single');
        $app['config']->set('logging.channels.single.path', $this->temporary . '/test.log');
        $app['config']->set('jwt.secret', str_repeat('test', 16));
        $app['config']->set('app.debug', false);
        return $app;
    }

    protected function setUp(): void
    {
        parent::setUp();
        foreach (['publishers', 'creators', 'categories', 'tags', 'users'] as $table) {
            Schema::create($table, function (Blueprint $t) use ($table) {
                $t->bigIncrements('id'); $t->string('name'); $t->softDeletes();
                if ($table === 'users') $t->string('role');
            });
            DB::table($table)->insert(array_merge(['id' => 1, 'name' => 'Existing'], $table === 'users' ? ['role' => 'admin'] : []));
        }
        // Derive relevant schemas from the provided dump, not from production migrations.
        $sql = file_get_contents(base_path('tests/Fixtures/schema.sql'));
        foreach (['images', 'products', 'courses', 'episodes', 'products_has_courses', 'product_has_creators', 'product_has_categories', 'product_has_tags', 'product_has_images', 'jobs'] as $table) {
            preg_match('/CREATE TABLE `' . $table . '` \((.*?)\n\) ENGINE=/s', $sql, $match);
            $lines = explode("\n", $match[1]);
            $columns = [];
            foreach ($lines as $line) {
                if (!preg_match('/^\s*`/', $line)) continue;
                $line = trim($line, " \r\n,");
                $line = preg_replace('/COLLATE \w+|unsigned|USING BTREE/i', '', $line);
                $line = preg_replace("/enum\([^)]*\)/", 'TEXT', $line);
                if (strpos($line, 'AUTO_INCREMENT') !== false) $line = '`id` INTEGER PRIMARY KEY AUTOINCREMENT';
                $columns[] = $line;
            }
            DB::statement('CREATE TABLE `' . $table . '` (' . implode(',', $columns) . ')');
        }
        require_once base_path('database/migrations/2026_09_05_000001_create_bulk_product_import_tables.php');
        (new \CreateBulkProductImportTables())->up();
    }

    protected function tearDown(): void
    {
        parent::tearDown();
        if ($this->temporary) (new \Illuminate\Filesystem\Filesystem())->deleteDirectory($this->temporary);
    }

    private function defaults(): array
    {
        return ['publisher_id' => 1, 'description' => 'Description', 'price' => 100,
            'creators' => [['creator_id' => 1, 'role' => 'author']], 'categories' => [1],
            'isbn' => '1234567890', 'isbn13' => '1234567890123', 'printing_number' => 1];
    }

    private function prepare(?array $rows = null, array $extraFiles = []): array
    {
        $book = new Spreadsheet();
        $book->getActiveSheet()->fromArray($rows ?? [
            ['نام محصول', 'سرفصل', 'نام فایل‌ها'], ['Book', '', 'a.pdf'],
            ['Video', 'First', 'b.mp4,c.mp4'], ['', '۲', 'd.mp4'],
        ]);
        $xlsx = $this->temporary . '/products.xlsx';
        (new Xlsx($book))->save($xlsx);
        $book->disconnectWorksheets();
        mkdir($this->temporary . '/app/products/tmp', 0700, true);
        $zip = new ZipArchive();
        $zip->open($this->temporary . '/app/products/tmp/input.zip', ZipArchive::CREATE);
        $zip->addFile($xlsx, 'folder/products.xlsx');
        foreach (['a.pdf', 'b.mp4', 'c.mp4', 'd.mp4'] as $name) $zip->addFromString('folder/' . $name, 'test media');
        foreach ($extraFiles as $name => $contents) $zip->addFromString($name, $contents);
        $zip->close();
        $service = app(ImportService::class);
        $id = $service->create('input.zip', 1, $this->defaults());
        $this->assertSame(0, DB::table('products')->count());
        $this->assertSame(1, DB::table('jobs')->count());
        $job = Queue::connection('bulk-import')->pop('bulk-import');
        $job->fire();
        $job->delete();
        return [$service, $id];
    }

    public function test_preview_selection_confirmation_and_idempotency()
    {
        [$service, $id] = $this->prepare();
        $preview = $service->show($id, 1);
        $this->assertSame('preview', $preview['status']);
        $this->assertTrue($preview['preview']['products'][0]['ready']);
        $this->assertSame(0, DB::table('episodes')->count());
        $key = $preview['preview']['products'][1]['key'];
        $service->confirm($id, 1, 1, [$key]);
        $this->assertSame(1, DB::table('products')->count());
        $this->assertSame(2, DB::table('courses')->count());
        $this->assertSame(2, DB::table('products_has_courses')->count());
        $this->assertSame(3, DB::table('episodes')->count());
        $this->assertSame('disable', DB::table('products')->value('status'));
        $this->assertSame(3, DB::table('bulk_product_import_tasks')->where('status', 'queued')->count());
        $this->assertSame(3, DB::table('jobs')->where('queue', 'bulk-import')->count());
        $service->confirm($id, 1, 1, [$key]);
        $this->assertSame(1, DB::table('products')->count());
        $this->assertSame(3, DB::table('jobs')->count());
    }

    public function test_edits_increment_revision_and_stale_confirm_does_not_write()
    {
        [$service, $id] = $this->prepare();
        $service->edit($id, 1, 1, [['key' => 'p2', 'metadata' => ['title' => 'Edited'], 'episode_titles' => ['e2-1' => 'Episode']]]);
        $this->assertSame(2, $service->show($id, 1)['revision']);
        try { $service->confirm($id, 1, 1, ['p2']); $this->fail('Stale confirmation accepted'); }
        catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) { $this->assertSame(409, $e->getStatusCode()); }
        $this->assertSame(0, DB::table('products')->count());
        $service->confirm($id, 1, 2, ['p2']);
        $this->assertSame('Edited', DB::table('products')->value('title'));
        $this->assertSame('Episode', DB::table('episodes')->value('title'));
    }

    public function test_queue_failure_rolls_back_products_and_import_confirmation()
    {
        [$service, $id] = $this->prepare(null, ['folder/a.jpg' => $this->jpeg()]);
        $queue = \Mockery::mock();
        $queue->shouldReceive('push')->once()->andThrow(new \RuntimeException('queue unavailable'));
        Queue::shouldReceive('connection')->with('bulk-import')->andReturn($queue);
        try { $service->confirm($id, 1, 1, ['p2']); $this->fail('Expected queue error'); }
        catch (\RuntimeException $e) { $this->assertSame('queue unavailable', $e->getMessage()); }
        $this->assertSame(0, DB::table('products')->count());
        $this->assertSame(0, DB::table('bulk_product_import_tasks')->count());
        $this->assertSame('preview', DB::table('bulk_product_imports')->value('status'));
        $this->assertSame(0, DB::table('images')->count());
        $this->assertSame([], File::allFiles(public_path()));
    }

    private function jpeg(): string
    {
        $file = \Illuminate\Http\UploadedFile::fake()->image('cover.jpg', 20, 30);
        return file_get_contents($file->getPathname());
    }

    public function test_matching_images_are_private_until_selected_confirmation_and_survive_cleanup()
    {
        [$service, $id] = $this->prepare(null, ['folder/a.jpg' => $this->jpeg(), 'folder/b.jpg' => $this->jpeg()]);
        $products = $service->show($id, 1)['preview']['products'];
        $this->assertSame(['folder/a.jpg'], $products[0]['image_files']);
        $this->assertTrue($products[0]['ready']);
        $this->assertSame(0, DB::table('images')->count());
        $this->assertDirectoryDoesNotExist(public_path());
        $service->confirm($id, 1, 1, ['p2']);
        $image = DB::table('images')->sole();
        $this->assertSame('20*30', $image->dimension);
        $this->assertFileExists(public_path($image->path));
        $this->assertSame($image->id, DB::table('product_has_images')->sole()->image_id);
        $this->assertSame([$image->id], $service->show($id, 1)['preview']['products'][0]['metadata']['images']);
        $service->confirm($id, 1, 1, ['p2']);
        $this->assertSame(1, DB::table('images')->count());
        DB::table('bulk_product_imports')->where('id', $id)->update(['status' => 'completed']);
        $service->delete($id, 1);
        $this->assertFileExists(public_path($image->path));
        $this->assertSame(1, DB::table('images')->count());
    }

    public function test_invalid_image_blocks_only_its_product()
    {
        [$service, $id] = $this->prepare(null, ['folder/a.jpg' => 'not an image']);
        $products = $service->show($id, 1)['preview']['products'];
        $this->assertFalse($products[0]['ready']);
        $this->assertArrayHasKey('images', $products[0]['issues']);
        $this->assertTrue($products[1]['ready']);
        $service->confirm($id, 1, 1, ['p3']);
        $this->assertSame(0, DB::table('images')->count());
    }

    public function test_automatic_images_preserve_manual_images_and_repeated_media_does_not_duplicate_image()
    {
        [$service, $id] = $this->prepare([
            ['title', 'chapter', 'files'], ['Book', '', 'a.pdf,a.pdf'],
        ], ['folder/a.jpg' => $this->jpeg()]);
        $existing = DB::table('images')->insertGetId(['path' => '/existing.jpg']);
        $service->edit($id, 1, 1, [['key' => 'p2', 'metadata' => ['images' => [$existing]]]]);
        $service->confirm($id, 1, 2, ['p2']);
        $this->assertSame(2, DB::table('images')->count());
        $this->assertSame(2, DB::table('product_has_images')->count());
        $this->assertTrue(DB::table('product_has_images')->where('image_id', $existing)->exists());
        $this->assertCount(1, File::allFiles(public_path()));
    }

    public function test_image_is_revalidated_at_confirmation()
    {
        [$service, $id] = $this->prepare(null, ['folder/a.jpg' => $this->jpeg()]);
        unlink($service->directory($id) . '/extracted/folder/a.jpg');
        try { $service->confirm($id, 1, 1, ['p2']); $this->fail('Missing image accepted'); }
        catch (\Illuminate\Validation\ValidationException $e) { $this->assertArrayHasKey('products.p2.images', $e->errors()); }
        $this->assertSame(0, DB::table('products')->count());
        $this->assertSame(0, DB::table('images')->count());
    }

    public function test_other_admin_cannot_read_or_confirm_a_batch()
    {
        [$service, $id] = $this->prepare();
        $this->expectException(\Symfony\Component\HttpKernel\Exception\NotFoundHttpException::class);
        $service->confirm($id, 2, 1, ['p2']);
    }

    public function test_missing_related_record_is_revalidated_at_confirmation()
    {
        [$service, $id] = $this->prepare();
        DB::table('creators')->where('id', 1)->update(['deleted_at' => now()]);
        try { $service->confirm($id, 1, 1, ['p2']); $this->fail('Deleted creator accepted'); }
        catch (\Illuminate\Validation\ValidationException $e) { $this->assertArrayHasKey('products.p2.creators.0.creator_id', $e->errors()); }
        $this->assertSame(0, DB::table('products')->count());
    }

    public function test_failed_conversion_is_visible_and_episode_remains_disabled()
    {
        [$service, $id] = $this->prepare();
        $service->confirm($id, 1, 1, ['p2']);
        $task = DB::table('bulk_product_import_tasks')->first();
        (new ConvertBulkImportEpisode($task->id))->failed(new \RuntimeException('test failure'));
        $this->assertSame('completed_with_errors', $service->show($id, 1)['status']);
        $this->assertSame('failed', DB::table('bulk_product_import_tasks')->value('status'));
        $this->assertSame(1, DB::table('episodes')->value('disable'));
    }

    public function test_archive_rejects_traversal_and_expansion_limit()
    {
        $path = $this->temporary . '/bad.zip';
        $zip = new ZipArchive(); $zip->open($path, ZipArchive::CREATE); $zip->addFromString('../escape', 'bad'); $zip->close();
        try { (new Archive())->extract($path, $this->temporary . '/out'); $this->fail('Traversal accepted'); }
        catch (\RuntimeException $e) { $this->assertFileDoesNotExist($this->temporary . '/escape'); }
        unlink($path);
        $zip->open($path, ZipArchive::CREATE); $zip->addFromString('big', str_repeat('x', 100)); $zip->close();
        config(['bulk_import.max_uncompressed_bytes' => 10]);
        $this->expectException(\RuntimeException::class);
        (new Archive())->extract($path, $this->temporary . '/out');
    }

    public function test_new_routes_require_authentication_and_admin_role()
    {
        $this->getJson('/api/v1/admin/bulk-product-imports/archives')->assertStatus(401);
        $routes = collect(app('router')->getRoutes())->filter(function ($route) { return strpos($route->uri(), 'api/v1/admin/bulk-product-imports') === 0; });
        $this->assertCount(9, $routes);
        foreach ($routes as $route) {
            $this->assertContains('auth:api', $route->middleware());
            $this->assertContains('admin', $route->middleware());
        }
    }

    public function test_http_preview_edit_confirm_and_regular_user_denial()
    {
        [$service, $id] = $this->prepare();
        $user = \App\Models\User::find(1);
        $token = \Tymon\JWTAuth\Facades\JWTAuth::fromUser($user);
        $headers = ['Authorization' => 'Bearer ' . $token];
        $base = '/api/v1/admin/bulk-product-imports/' . $id;
        $this->getJson($base, $headers)->assertOk()->assertJsonPath('data.status', 'preview');
        $this->putJson($base, ['revision' => 1, 'products' => [['key' => 'p2', 'metadata' => ['title' => 'HTTP title']]]], $headers)
            ->assertOk()->assertJsonPath('data.revision', 2);
        $this->postJson($base . '/confirm', ['revision' => 2, 'product_keys' => ['p2']], $headers)->assertStatus(202);
        $this->assertSame('HTTP title', DB::table('products')->value('title'));
        DB::table('users')->where('id', 1)->update(['role' => 'user']);
        $this->getJson($base, $headers)->assertStatus(403);
    }

    public function test_delete_preview_cleans_private_files_without_deleting_uploaded_zip()
    {
        [$service, $id] = $this->prepare(null, ['folder/a.jpg' => $this->jpeg()]);
        $service->delete($id, 1);
        $this->assertDirectoryDoesNotExist($service->directory($id));
        $this->assertFileExists(storage_path('app/products/tmp/input.zip'));
        $this->assertSame(0, DB::table('bulk_product_imports')->count());
        $this->assertSame(0, DB::table('images')->count());
        $this->assertDirectoryDoesNotExist(public_path());
    }

    public function test_unresolved_names_block_only_the_affected_product_and_can_be_corrected()
    {
        [$service, $id] = $this->prepare([
            ['نام محصول', 'سرفصل', 'نام فایل‌ها', 'پدیدآورنده', 'نقش'],
            ['Book', '', 'a.pdf', 'Missing,Existing', 'مترجم'],
            ['Video', '', 'b.mp4', 'Existing', 'مدرس'],
        ]);
        $preview = $service->show($id, 1)['preview']['products'];
        $this->assertFalse($preview[0]['ready']);
        $this->assertSame('translator', $preview[0]['metadata']['creators'][0]['role']);
        $this->assertTrue($preview[1]['ready']);
        $service->edit($id, 1, 1, [['key' => 'p2', 'metadata' => ['creators' => [['creator_id' => 1, 'role' => 'author']]]]]);
        $this->assertTrue($service->show($id, 1)['preview']['products'][0]['ready']);
    }

    public function test_authenticated_zip_upload_listing_and_template_download()
    {
        [$service, $id] = $this->prepare();
        $token = \Tymon\JWTAuth\Facades\JWTAuth::fromUser(\App\Models\User::find(1));
        $headers = ['Authorization' => 'Bearer ' . $token, 'Accept' => 'application/json'];
        $base = '/api/v1/admin/bulk-product-imports';
        $upload = new \Illuminate\Http\UploadedFile(storage_path('app/products/tmp/input.zip'), 'books.zip', 'application/zip', null, true);
        $this->post($base . '/archives', ['file' => $upload], $headers)->assertStatus(201)->assertJsonPath('data.original_name', 'books.zip');
        $this->getJson($base . '/archives', $headers)->assertOk()->assertJsonCount(2, 'data');
        $this->get($base . '/template', $headers)->assertOk()->assertDownload('bulk-product-import-template.xlsx');
    }

    public function test_symlinks_in_zip_are_rejected()
    {
        $path = $this->temporary . '/link.zip';
        $zip = new ZipArchive();
        $zip->open($path, ZipArchive::CREATE);
        $zip->addFromString('link', '/etc/passwd');
        $zip->setExternalAttributesName('link', ZipArchive::OPSYS_UNIX, 0120777 << 16);
        $zip->close();
        $this->expectException(\RuntimeException::class);
        (new Archive())->extract($path, $this->temporary . '/out');
    }
    private function confirmWithUploads(string $id, array $keys, array $uploads = [])
    {
        $token = \Tymon\JWTAuth\Facades\JWTAuth::fromUser(\App\Models\User::find(1));
        return $this->post('/api/v1/admin/bulk-product-imports/' . $id . '/confirm', [
            'revision' => 1, 'product_keys' => $keys, 'product_images' => $uploads,
        ], ['Authorization' => 'Bearer ' . $token, 'Accept' => 'application/json']);
    }

    public function test_manual_images_map_by_key_with_reordered_selection_and_optional_rows()
    {
        [$service, $id] = $this->prepare([
            ['title', 'chapter', 'files'], ['First', '', 'a.pdf'],
            ['Second', '', 'a.pdf'], ['Third', '', 'a.pdf'],
        ]);
        $first = \Illuminate\Http\UploadedFile::fake()->image('same-name.jpg', 20, 30);
        $third = \Illuminate\Http\UploadedFile::fake()->image('same-name.png', 40, 50);
        $contents = ['p2' => file_get_contents($first->getPathname()), 'p4' => file_get_contents($third->getPathname())];
        $this->confirmWithUploads($id, ['p4', 'p3', 'p2'], ['p4' => $third, 'p2' => $first])->assertStatus(202);
        foreach ($service->show($id, 1)['preview']['products'] as $product) {
            $images = DB::table('images')->join('product_has_images', 'images.id', '=', 'product_has_images.image_id')
                ->where('product_id', $product['product_id'])->get();
            if ($product['key'] === 'p3') { $this->assertCount(0, $images); continue; }
            $this->assertCount(1, $images);
            $this->assertSame($contents[$product['key']], file_get_contents(public_path($images[0]->path)));
            $this->assertSame([$images[0]->image_id], $product['metadata']['images']);
        }
        $this->assertSame(2, DB::table('images')->count());
        $service->confirm($id, 1, 1, ['p2', 'p3', 'p4'], ['p2' => $first]);
        $this->assertSame(2, DB::table('images')->count());
    }

    public function test_one_manual_image_preserves_existing_and_zip_images()
    {
        [$service, $id] = $this->prepare(null, ['folder/a.jpg' => $this->jpeg()]);
        $existing = DB::table('images')->insertGetId(['path' => '/existing.jpg']);
        $service->edit($id, 1, 1, [['key' => 'p2', 'metadata' => ['images' => [$existing]]]]);
        $service->confirm($id, 1, 2, ['p2'], ['p2' => \Illuminate\Http\UploadedFile::fake()->image('manual.png')]);
        $this->assertSame(1, DB::table('products')->count());
        $this->assertSame(3, DB::table('images')->count());
        $this->assertSame(3, DB::table('product_has_images')->count());
        $this->assertCount(2, File::allFiles(public_path()));
    }

    public function test_unselected_and_unknown_upload_keys_are_rejected_without_persistence()
    {
        [$service, $id] = $this->prepare();
        foreach (['p3', 'unknown'] as $key) {
            $this->confirmWithUploads($id, ['p2'], [$key => \Illuminate\Http\UploadedFile::fake()->image('cover.png')])
                ->assertStatus(422)->assertJsonValidationErrors('product_images.' . $key);
            $this->assertSame(0, DB::table('images')->count());
            $this->assertSame(0, DB::table('products')->count());
            $this->assertDirectoryDoesNotExist(public_path());
        }
        $this->confirmWithUploads($id, ['p2'], ['p2' => null])->assertStatus(202);
        $this->assertSame(0, DB::table('images')->count());
    }

    public function test_invalid_empty_oversized_and_failed_uploads_reject_confirmation()
    {
        [$service, $id] = $this->prepare();
        $files = [
            \Illuminate\Http\UploadedFile::fake()->createWithContent('bad.png', 'not an image'),
            \Illuminate\Http\UploadedFile::fake()->createWithContent('empty.png', ''),
            \Illuminate\Http\UploadedFile::fake()->image('large.png')->size(10241),
            new \Illuminate\Http\UploadedFile('/missing', 'partial.png', 'image/png', UPLOAD_ERR_PARTIAL, true),
        ];
        foreach ($files as $file) {
            $response = $this->confirmWithUploads($id, ['p2'], ['p2' => $file]);
            $this->assertSame(422, $response->status(), $file->getClientOriginalName());
            $response->assertJsonValidationErrors('product_images.p2');
            $this->assertSame(0, DB::table('products')->count());
            $this->assertSame(0, DB::table('images')->count());
        }
        $this->assertDirectoryDoesNotExist(public_path());
    }

    public function test_queue_failure_after_manual_image_storage_cleans_files_and_database()
    {
        [$service, $id] = $this->prepare(null, ['folder/a.jpg' => $this->jpeg()]);
        $queue = \Mockery::mock();
        $queue->shouldReceive('push')->once()->andThrow(new \RuntimeException('queue unavailable'));
        Queue::shouldReceive('connection')->with('bulk-import')->andReturn($queue);
        try {
            $service->confirm($id, 1, 1, ['p2'], ['p2' => \Illuminate\Http\UploadedFile::fake()->image('manual.png')]);
            $this->fail('Expected failure');
        } catch (\RuntimeException $e) { $this->assertSame('queue unavailable', $e->getMessage()); }
        foreach (['products', 'images', 'product_has_images', 'bulk_product_import_tasks'] as $table) $this->assertSame(0, DB::table($table)->count());
        $this->assertSame('preview', DB::table('bulk_product_imports')->value('status'));
        $this->assertSame([], File::allFiles(public_path()));
    }

    public function test_partial_manual_image_write_is_cleaned_up()
    {
        [$service, $id] = $this->prepare();
        File::partialMock()->shouldReceive('put')->once()->andReturnUsing(function ($path, $bytes) {
            file_put_contents($path, 'x');
            return 1;
        });
        try {
            $service->confirm($id, 1, 1, ['p2'], ['p2' => \Illuminate\Http\UploadedFile::fake()->image('manual.png')]);
            $this->fail('Expected write failure');
        } catch (\RuntimeException $e) { $this->assertSame('ذخیره تصویر محصول ناموفق بود.', $e->getMessage()); }
        $this->assertSame(0, DB::table('images')->count());
        $this->assertSame(0, DB::table('products')->count());
        $this->assertSame([], File::allFiles(public_path()));
    }

    public function test_normal_product_controller_still_uses_original_image_payload_and_attachment()
    {
        $bytes = $this->jpeg();
        $data = $this->defaults() + ['title' => 'Normal product', 'type' => 'book', 'status' => 'disable',
            'tags' => [], 'images' => ['data:image/jpeg;base64,' . base64_encode($bytes)]];
        $request = \App\Http\Requests\admin\product\StoreProductRequest::create('/normal-product', 'POST', $data);
        app()->instance('request', $request);
        $request->setUserResolver(function () { return \App\Models\User::find(1); });
        // Avoid unrelated price/library accessors during JSON serialization only.
        // Supply mandatory non-image fields absent from the legacy model's fillable list
        // in this strict SQLite dump fixture; do not change production creation code.
        \App\Models\Product::creating(function ($product) {
            $product->discount_type = 'amount';
            $product->discount = 0;
        });
        \App\Models\Product::created(function ($product) { $product->setAppends([]); });
        try {
            $response = app(\App\Http\Controllers\api\v1\admin\ProductController::class)->store($request);
            $this->assertTrue($response->getData(true)['success']);
            $product = DB::table('products')->sole();
            $image = DB::table('images')->sole();
            $this->assertSame($bytes, file_get_contents(public_path($image->path)));
            $this->assertStringEndsWith('.jpg', $image->path);
            $this->assertSame($product->id, DB::table('product_has_images')->sole()->product_id);
            $this->assertSame($image->id, DB::table('product_has_images')->sole()->image_id);
        } finally { \App\Models\Product::flushEventListeners(); }
    }
    public function test_missing_multipart_file_is_detected_by_image_key_manifest()
    {
        [$service, $id] = $this->prepare();
        $token = \Tymon\JWTAuth\Facades\JWTAuth::fromUser(\App\Models\User::find(1));
        $this->post('/api/v1/admin/bulk-product-imports/' . $id . '/confirm', [
            'revision' => 1, 'product_keys' => ['p2'], 'image_keys' => ['p2'],
        ], ['Authorization' => 'Bearer ' . $token, 'Accept' => 'application/json'])
            ->assertStatus(422)->assertJsonValidationErrors('product_images');
        $this->assertSame(0, DB::table('products')->count());
        $this->assertSame(0, DB::table('images')->count());
    }
}
