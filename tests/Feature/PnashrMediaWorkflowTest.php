<?php

namespace Tests\Feature;

use App\Jobs\ConvertBulkImportEpisode;
use App\Services\BulkImport\ImportService;
use App\Services\BulkImport\MediaWorkflow;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PnashrMediaWorkflowTest extends TestCase
{
    public function test_staging_uses_remote_disk_and_preserves_extracted_original(): void
    {
        $source = storage_path('original.mp4');
        file_put_contents($source, 'media-bytes');
        $workflow = new MediaWorkflow();
        $workflow->stage($source, 'tmp/bulk-safe.mp4');
        $this->assertSame('media-bytes', Storage::disk('remote-sftp')->get('tmp/bulk-safe.mp4'));
        $this->assertFalse(Storage::disk('products')->exists('tmp/bulk-safe.mp4'));
        $workflow->discardStaged('tmp/bulk-safe.mp4');
        $this->assertFileExists($source);
        $this->assertFalse(Storage::disk('remote-sftp')->exists('tmp/bulk-safe.mp4'));
    }

    public function test_final_validation_reads_remote_playlists_and_all_dependencies(): void
    {
        $disk = Storage::disk('remote-sftp');
        foreach (['main', 'sample'] as $kind) {
            $base = 'videos/1/hls/' . $kind . '/';
            $disk->put($base . 'index.m3u8', "#EXTM3U\n360p.m3u8\n");
            $disk->put($base . '360p.m3u8', "#EXTM3U\n#EXTINF:10,\nsegment.ts\n");
            $disk->put($base . 'segment.ts', 'remote-segment');
        }
        $media = (object) ['file_name' => 'index.m3u8', 'sample_file_name' => 'index.m3u8'];
        $workflow = new MediaWorkflow();
        $workflow->validate('video', 1, $media);
        $this->assertFalse(Storage::disk('products')->exists('videos/1/hls/main/index.m3u8'));
        $disk->delete('videos/1/hls/sample/segment.ts');
        $this->expectException(\RuntimeException::class);
        $workflow->validate('video', 1, $media);
    }

    public function test_local_files_cannot_mask_missing_remote_outputs(): void
    {
        Storage::disk('products')->put('books/1/main.pdf', 'local');
        Storage::disk('products')->put('books/1/sample.pdf', 'local');
        $this->expectException(\RuntimeException::class);
        (new MediaWorkflow())->validate('book', 1, (object) ['file_name' => 'main.pdf', 'sample_file_name' => 'sample.pdf']);
    }

    public function test_sound_validation_reads_remote_sftp_not_local_products_disk(): void
    {
        Storage::disk('remote-sftp')->put('sounds/2/main.mp3', 'remote-main');
        Storage::disk('remote-sftp')->put('sounds/2/sample.mp3', 'remote-sample');
        Storage::disk('products')->put('sounds/2/main.mp3', 'local-main');
        Storage::disk('products')->put('sounds/2/sample.mp3', 'local-sample');

        (new MediaWorkflow())->validate('sound', 2, (object) ['file_name' => 'main.mp3', 'sample_file_name' => 'sample.mp3']);

        Storage::disk('remote-sftp')->delete('sounds/2/sample.mp3');
        $this->expectException(\RuntimeException::class);
        (new MediaWorkflow())->validate('sound', 2, (object) ['file_name' => 'main.mp3', 'sample_file_name' => 'sample.mp3']);
    }

    public function test_unsafe_hls_references_are_rejected(): void
    {
        Storage::disk('remote-sftp')->put('videos/1/hls/main/index.m3u8', "#EXTM3U\n../../paid.ts\n");
        $this->expectException(\RuntimeException::class);
        (new MediaWorkflow())->validate('video', 1, (object) ['file_name' => 'index.m3u8', 'sample_file_name' => 'index.m3u8']);
    }

    private function jobFixture(bool $valid): ImportService
    {
        DB::statement('CREATE TABLE bulk_product_imports (id TEXT PRIMARY KEY, status TEXT, updated_at TEXT)');
        DB::statement('CREATE TABLE bulk_product_import_tasks (id INTEGER PRIMARY KEY, import_id TEXT, course_id INTEGER, episode_id INTEGER, type TEXT, source TEXT, status TEXT, error TEXT, updated_at TEXT)');
        DB::statement('CREATE TABLE courses (id INTEGER PRIMARY KEY, episode_count INTEGER)');
        DB::statement('CREATE TABLE episodes (id INTEGER PRIMARY KEY, course_id INTEGER, disable INTEGER, deleted_at TEXT)');
        DB::statement('CREATE TABLE books (id INTEGER PRIMARY KEY, episode_id INTEGER, file_name TEXT, sample_file_name TEXT)');
        $id = '12345678-1234-4234-8234-123456789012';
        DB::table('bulk_product_imports')->insert(['id' => $id, 'status' => 'queued']);
        DB::table('bulk_product_import_tasks')->insert(['id' => 1, 'import_id' => $id, 'course_id' => 1, 'episode_id' => 1, 'type' => 'book', 'source' => 'a.pdf', 'status' => 'queued']);
        DB::table('courses')->insert(['id' => 1, 'episode_count' => 0]);
        DB::table('episodes')->insert(['id' => 1, 'course_id' => 1, 'disable' => 1]);
        $service = new ImportService();
        mkdir($service->directory($id) . '/extracted', 0700, true);
        file_put_contents($service->directory($id) . '/extracted/a.pdf', 'source');
        $workflow = \Mockery::mock(MediaWorkflow::class)->makePartial();
        // Stub only the external converter: no SSH/process is ever invoked by this test.
        $workflow->shouldReceive('convert')->once()->andReturnUsing(function (array $input) use ($valid) {
            $this->assertArrayNotHasKey('storage_driver', $input);
            $this->assertMatchesRegularExpression('~^tmp/bulk-1-[a-f0-9-]+\.pdf$~', $input['filename']);
            $this->assertSame('processing', DB::table('bulk_product_imports')->value('status'));
            DB::table('books')->insert(['episode_id' => 1, 'file_name' => 'main.pdf', 'sample_file_name' => 'sample.pdf']);
            DB::table('episodes')->where('id', 1)->update(['disable' => 0]);
            Storage::disk('remote-sftp')->put('books/1/main.pdf', 'main');
            if ($valid) Storage::disk('remote-sftp')->put('books/1/sample.pdf', 'sample');
        });
        $this->app->instance(MediaWorkflow::class, $workflow);
        return $service;
    }

    public function test_job_completes_only_after_remote_validation_and_is_not_replayed(): void
    {
        $service = $this->jobFixture(true);
        $job = new ConvertBulkImportEpisode(1);
        $job->handle($service);
        $job->handle($service);
        $this->assertSame('completed', DB::table('bulk_product_imports')->value('status'));
        $this->assertSame('completed', DB::table('bulk_product_import_tasks')->value('status'));
        $this->assertEquals(1, DB::table('courses')->value('episode_count'));
        $this->assertEquals(0, DB::table('episodes')->value('disable'));
        $this->assertSame([], Storage::disk('remote-sftp')->files('tmp'));
    }

    public function test_failed_validation_rolls_back_metadata_and_disables_episode(): void
    {
        $service = $this->jobFixture(false);
        try {
            (new ConvertBulkImportEpisode(1))->handle($service);
            $this->fail('Expected missing remote sample to fail conversion.');
        } catch (\RuntimeException $exception) {
            $this->assertStringContainsString('missing or empty', $exception->getMessage());
        }
        $this->assertSame('completed_with_errors', DB::table('bulk_product_imports')->value('status'));
        $this->assertSame('failed', DB::table('bulk_product_import_tasks')->value('status'));
        $this->assertEquals(1, DB::table('episodes')->value('disable'));
        $this->assertEquals(0, DB::table('courses')->value('episode_count'));
        $this->assertDatabaseCount('books', 0);
        $this->assertSame([], Storage::disk('remote-sftp')->files('tmp'));
    }

    public function test_failed_remote_conversion_marks_task_failed_and_cleans_staged_tmp(): void
    {
        DB::statement('CREATE TABLE bulk_product_imports (id TEXT PRIMARY KEY, status TEXT, updated_at TEXT)');
        DB::statement('CREATE TABLE bulk_product_import_tasks (id INTEGER PRIMARY KEY, import_id TEXT, course_id INTEGER, episode_id INTEGER, type TEXT, source TEXT, status TEXT, error TEXT, updated_at TEXT)');
        DB::statement('CREATE TABLE courses (id INTEGER PRIMARY KEY, episode_count INTEGER)');
        DB::statement('CREATE TABLE episodes (id INTEGER PRIMARY KEY, course_id INTEGER, disable INTEGER, deleted_at TEXT)');
        DB::statement('CREATE TABLE sounds (id INTEGER PRIMARY KEY, episode_id INTEGER, file_name TEXT, sample_file_name TEXT)');
        $id = '12345678-1234-4234-8234-123456789013';
        DB::table('bulk_product_imports')->insert(['id' => $id, 'status' => 'queued']);
        DB::table('bulk_product_import_tasks')->insert(['id' => 2, 'import_id' => $id, 'course_id' => 1, 'episode_id' => 2, 'type' => 'sound', 'source' => 'b.mp3', 'status' => 'queued']);
        DB::table('courses')->insert(['id' => 1, 'episode_count' => 0]);
        DB::table('episodes')->insert(['id' => 2, 'course_id' => 1, 'disable' => 1]);

        $service = new ImportService();
        mkdir($service->directory($id) . '/extracted', 0700, true);
        file_put_contents($service->directory($id) . '/extracted/b.mp3', 'source');

        $workflow = \Mockery::mock(MediaWorkflow::class)->makePartial();
        $workflow->shouldReceive('convert')->once()->andThrow(new \RuntimeException('remote convert failed'));
        $this->app->instance(MediaWorkflow::class, $workflow);

        try {
            (new ConvertBulkImportEpisode(2))->handle($service);
            $this->fail('Expected remote conversion failure.');
        } catch (\RuntimeException $exception) {
            $this->assertStringContainsString('remote convert failed', $exception->getMessage());
        }

        $this->assertSame('completed_with_errors', DB::table('bulk_product_imports')->value('status'));
        $this->assertSame('failed', DB::table('bulk_product_import_tasks')->value('status'));
        $this->assertEquals(1, DB::table('episodes')->where('id', 2)->value('disable'));
        $this->assertEquals(0, DB::table('courses')->where('id', 1)->value('episode_count'));
        $this->assertSame([], Storage::disk('remote-sftp')->files('tmp'));
    }
}
