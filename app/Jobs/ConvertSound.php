<?php

namespace App\Jobs;

use App\Models\Sound;
use App\Services\CourseService;
use App\Services\EpisodeService;
use App\Services\SoundService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Morilog\Jalali\Jalalian;

class ConvertSound implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    protected $input;
    protected $soundService;
    protected $episodeService;
    protected $courseService;

    /**
     * Create a new job instance.
     *
     * @param $attribute
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    public function __construct($attribute)
    {
        $this->input = $attribute;
        $this->soundService = app()->make(SoundService::class);
        $this->episodeService = app()->make(EpisodeService::class);
        $this->courseService = app()->make(CourseService::class);
    }

    /**
     * Execute the job.
     *
     * @return mixed
     */
    public function handle()
    {
        $episodeId = (int) ($this->input['episode_id'] ?? 0);
        $courseId = (int) ($this->input['course_id'] ?? 0);
        if ($episodeId <= 0) {
            throw new \RuntimeException('episode_id is missing/invalid');
        }

        $sourceName = normalizeTmpFilename((string) ($this->input['filename'] ?? ''));
        $extension = strtolower((string) pathinfo($sourceName, PATHINFO_EXTENSION));
        if ($extension === '') {
            $extension = 'mp3';
        }

        $mainName = date('YmdHis') . uniqid() . '.' . $extension;
        $sampleName = date('YmdHis') . uniqid() . '.' . $extension;

        $output = runStorageScript('/usr/local/bin/pnashr_convert_sound.sh', [
            $episodeId,
            $sourceName,
            $mainName,
            $sampleName,
            90,
        ]);

        $fields = $this->parseOkFields($output);
        $mainFile = (string) ($fields['main'] ?? '');
        $sampleFile = (string) ($fields['sample'] ?? '');
        $duration = (string) ($fields['duration'] ?? '');

        if ($mainFile === '' || $sampleFile === '' || !preg_match('/^\d{2}:\d{2}:\d{2}$/', $duration)) {
            throw new \RuntimeException('Sound converter returned invalid metadata.');
        }

        $soundData = [
            'file_name' => $mainFile,
            'sample_file_name' => $sampleFile,
            'duration' => $duration,
            'episode_id' => $episodeId,
            'year' => Jalalian::now()->getYear(),
        ];

        $sound = Sound::query()->where('episode_id', $episodeId)->whereNull('deleted_at')->orderByDesc('id')->first();
        if ($sound) {
            $sound->fill($soundData)->save();
            $created = false;
        } else {
            $this->soundService->create($soundData);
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

        return $soundData;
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
            throw new \RuntimeException('Sound converter output is missing OK line.');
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
