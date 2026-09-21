<?php

namespace App\Jobs;

use App\Services\BulkImport\ImportService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PrepareBulkProductImport implements ShouldQueue
{
    use Queueable;

    public $tries = 1;
    public $timeout = 600;
    public $failOnTimeout = true;
    public $importId;

    public function __construct(string $importId)
    {
        $this->importId = $importId;
    }

    public function handle(ImportService $service)
    {
        $service->prepare($this->importId);
    }

    public function failed(\Throwable $exception)
    {
        Log::error('Bulk import preparation failed', ['import_id' => $this->importId, 'exception' => $exception]);
        DB::table('bulk_product_imports')->where('id', $this->importId)->where('status', 'preparing')->update([
            'status' => 'failed',
            'error' => get_class($exception) === \RuntimeException::class ? mb_substr($exception->getMessage(), 0, 1000) : 'استخراج یا خواندن اکسل ناموفق بود؛ فایل و گزارش سرور را بررسی کنید.',
            'updated_at' => now(),
        ]);
    }
}
