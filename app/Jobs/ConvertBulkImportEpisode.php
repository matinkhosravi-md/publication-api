<?php

namespace App\Jobs;

use App\Services\BulkImport\ImportService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/** Wrap existing converters without changing the manual episode workflow. */
class ConvertBulkImportEpisode implements ShouldQueue
{
    use Queueable;

    public $tries = 1;
    public $timeout = 3600;
    public $failOnTimeout = true;
    public $taskId;

    public function __construct(int $taskId)
    {
        $this->taskId = $taskId;
    }

    public function handle(ImportService $service)
    {
        $claimed = DB::table('bulk_product_import_tasks')->where('id', $this->taskId)->where('status', 'queued')
            ->update(['status' => 'processing', 'updated_at' => now()]);
        if (!$claimed) return;
        $task = DB::table('bulk_product_import_tasks')->where('id', $this->taskId)->first();
        $relative = null;
        $workflow = app(\App\Services\BulkImport\MediaWorkflow::class);
        try {
            $extension = ['book' => 'pdf', 'video' => 'mp4', 'sound' => 'mp3'][$task->type] ?? null;
            if (!$extension || !\App\Services\BulkImport\Archive::safePath($task->source)) {
                throw new \RuntimeException('Invalid bulk media task.');
            }
            DB::table('bulk_product_imports')->where('id', $task->import_id)->where('status', 'queued')
                ->update(['status' => 'processing', 'updated_at' => now()]);
            // Flat ASCII tmp name matches the production SSH mover's existing contract.
            $relative = 'tmp/bulk-' . $task->id . '-' . Str::uuid() . '.' . $extension;
            $workflow->stage($service->directory($task->import_id) . '/extracted/' . $task->source, $relative);
            $input = ['type' => $task->type, 'filename' => $relative, 'course_id' => $task->course_id,
                'episode_id' => $task->episode_id, 'password' => Str::random(20)];
            // Keep converter metadata/episode enabling invisible until remote validation succeeds.
            DB::transaction(function () use ($task, $input, $workflow) {
                $workflow->convert($input);
                $table = ['book' => 'books', 'video' => 'videos', 'sound' => 'sounds'][$task->type];
                $media = DB::table($table)->where('episode_id', $task->episode_id)->first();
                $workflow->validate($task->type, (int) $task->episode_id, $media);
            });
            $this->finish('completed');
        } catch (\Throwable $exception) {
            $this->finish('failed');
            throw $exception;
        } finally {
            if ($relative !== null) {
                try { $workflow->discardStaged($relative); }
                catch (\Throwable $cleanupError) {
                    Log::warning('Bulk tmp cleanup failed', ['task_id' => $this->taskId, 'path' => $relative]);
                }
            }
        }
    }

    public function failed(\Throwable $exception)
    {
        Log::error('Bulk import conversion failed', ['task_id' => $this->taskId, 'exception' => $exception]);
        $this->finish('failed');
    }

    private function finish(string $status): void
    {
        $found = DB::table('bulk_product_import_tasks')->where('id', $this->taskId)->first();
        if (!$found) return;
        DB::transaction(function () use ($status, $found) {
            // Lock before any snapshot reads: MySQL REPEATABLE READ must see sibling commits.
            DB::table('bulk_product_imports')->where('id', $found->import_id)->lockForUpdate()->first();
            $task = DB::table('bulk_product_import_tasks')->where('id', $this->taskId)->lockForUpdate()->first();
            if (!$task || $task->status === 'completed') return;
            DB::table('bulk_product_import_tasks')->where('id', $this->taskId)->update([
                'status' => $status, 'error' => $status === 'failed' ? 'تبدیل فایل یا ساخت دمو ناموفق بود؛ گزارش سرور را بررسی کنید.' : null, 'updated_at' => now(),
            ]);
            DB::table('episodes')->where('id', $task->episode_id)->update(['disable' => $status === 'completed' ? 0 : 1]);
            DB::table('courses')->where('id', $task->course_id)->lockForUpdate()->first();
            DB::table('courses')->where('id', $task->course_id)->update(['episode_count' => DB::table('episodes')->where('course_id', $task->course_id)->whereNull('deleted_at')->where('disable', 0)->count()]);
            $tasks = DB::table('bulk_product_import_tasks')->where('import_id', $task->import_id);
            if (!(clone $tasks)->whereIn('status', ['queued', 'processing'])->exists()) {
                DB::table('bulk_product_imports')->where('id', $task->import_id)->update([
                    'status' => (clone $tasks)->where('status', 'failed')->exists() ? 'completed_with_errors' : 'completed', 'updated_at' => now(),
                ]);
            }
        });
    }
}
