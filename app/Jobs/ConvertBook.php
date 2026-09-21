<?php

namespace App\Jobs;

use App\Models\Book;
use App\Services\BookService;
use App\Services\CourseService;
use App\Services\EpisodeService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ConvertBook implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    protected $input;
    protected $bookService;
    protected $episodeService;
    protected $courseService;

    /**
     * ConvertBook constructor.
     * @param $attribute
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    public function __construct($attribute)
    {
        $this->input = $attribute;
        $this->bookService = app()->make(BookService::class);
        $this->episodeService = app()->make(EpisodeService::class);
        $this->courseService = app()->make(CourseService::class);

    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $episodeId = (int) ($this->input['episode_id'] ?? 0);
        $courseId = (int) ($this->input['course_id'] ?? 0);
        if ($episodeId <= 0) {
            throw new \RuntimeException('episode_id is missing/invalid');
        }

        $sourceName = normalizeTmpFilename((string) ($this->input['filename'] ?? ''));
        $protectedName = date('YmdHis') . uniqid() . '.pdf';
        $finalSampleName = date('YmdHis') . uniqid() . '.pdf';

        $output = runStorageScript('/usr/local/bin/pnashr_convert_book.sh', [
            $episodeId,
            $sourceName,
            $protectedName,
            $finalSampleName,
            (string) ($this->input['password'] ?? ''),
            BookService::SAMPLE_FILE_PERCENTAGE,
            BookService::SAMPLE_FILE_MIN_PAGE,
            BookService::SAMPLE_FILE_MAX_PAGE,
        ]);

        $fields = $this->parseOkFields($output);
        $mainFile = (string) ($fields['main'] ?? '');
        $sampleFile = (string) ($fields['sample'] ?? '');
        $pageCount = (int) ($fields['pages'] ?? 0);
        $mainSize = (int) ($fields['size'] ?? 0);
        $sampleSize = (int) ($fields['sample_size'] ?? 0);

        if ($mainFile === '' || $sampleFile === '' || $pageCount < 1 || $mainSize < 1 || $sampleSize < 1) {
            throw new \RuntimeException('Book converter returned invalid metadata.');
        }

        $attributes = [
            'file_name' => $mainFile,
            'sample_file_name' => $sampleFile,
            'pages_number' => $pageCount,
            'sample_size' => $sampleSize,
            'password' => (string) ($this->input['password'] ?? ''),
            'file_size' => $mainSize,
            'episode_id' => $episodeId,
        ];

        $book = Book::query()->where('episode_id', $episodeId)->whereNull('deleted_at')->orderByDesc('id')->first();
        if ($book) {
            $book->fill($attributes)->save();
            $created = false;
        } else {
            $this->bookService->create($attributes);
            $created = true;
        }

        $this->episodeService->updateAndFetch($episodeId, ['disable' => 0]);
        if ($created && $courseId > 0) {
            $course = $this->courseService->show($courseId);
            if ($course && isset($course->episode_count)) {
                $this->courseService->updateAndFetch($courseId, [
                    'episode_count' => ((int) $course->episode_count) + 1,
                ]);
            }
        }
    }

    private function parseOkFields(string $output): array
    {
        $ok = null;
        foreach (preg_split('/\r?\n/', trim($output)) as $line) {
            $line = trim($line);
            if (str_starts_with($line, 'OK:')) {
                $ok = $line;
                break;
            }
        }

        if ($ok === null) {
            throw new \RuntimeException('Book converter output is missing OK line.');
        }

        $fields = [];
        foreach (preg_split('/\s+/', trim(substr($ok, 3))) as $part) {
            if (!str_contains($part, '=')) {
                continue;
            }
            [$key, $value] = explode('=', $part, 2);
            $fields[$key] = $value;
        }

        return $fields;
    }
}
