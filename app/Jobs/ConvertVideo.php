<?php

namespace App\Jobs;

use App\Models\Video;
use App\Services\CourseService;
use App\Services\EpisodeService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Morilog\Jalali\Jalalian;

class ConvertVideo implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $input;
    protected $episodeService;
    protected $courseService;

    public function __construct($attribute)
    {
        $this->input = (array) $attribute;
        $this->episodeService = app()->make(EpisodeService::class);
        $this->courseService  = app()->make(CourseService::class);
    }

    public function handle()
    {
        Log::info("Job Started");

        $episodeId = (int) ($this->input['episode_id'] ?? 0);
        $courseId  = (int) ($this->input['course_id'] ?? 0);

        if ($episodeId <= 0) {
            throw new \RuntimeException('episode_id is missing/invalid');
        }

        // 1) Remote move tmp -> videos/{episode_id}/<newname>.mp4
        $fileName = moveOutFileFromTmp($this->input);
        Log::info("File moved from tmp: " . $fileName);

        // 2) Remote ffmpeg convert on storage
        $storageUser = env('SFTP_USERNAME', 'usr_dev');
        $storageHost = env('SFTP_HOST');
        $sshKey      = env('STORAGE_SSH_KEY', '/home/webserver/.ssh/pnashr_storage');

        if (!$storageHost) {
            throw new \RuntimeException('SFTP_HOST is not set');
        }

        $target = $storageUser . '@' . $storageHost;

        // expected output example:
        // OK:main=index.m3u8 sample=index.m3u8 duration=123
        $cmd = sprintf(
            'ssh -o LogLevel=ERROR -o IdentitiesOnly=yes -i %s -o StrictHostKeyChecking=no -o UserKnownHostsFile=/dev/null -o BatchMode=yes %s %s %d %s',
            escapeshellarg($sshKey),
            $target,
            escapeshellarg('/usr/local/bin/pnashr_convert_video.sh'),
            $episodeId,
            escapeshellarg($fileName)
        );

        exec($cmd . ' 2>&1', $out, $code);
        $output = trim(implode("\n", $out));
        Log::info('remote_ffmpeg_output: ' . $output);
        if ($code !== 0 || stripos($output, 'OK:') === false) {
            throw new \RuntimeException("remote_ffmpeg_failed: code=$code output=$output");
        }

        // 3) Parse output
        $main = null;
        $sample = null;
        $duration = null;

        if (preg_match('/main=([^\s]+)/i', $output, $m)) {
            $main = isset($m[1]) ? $m[1] : null;
        }
        if (preg_match('/sample=([^\s]+)/i', $output, $m)) {
            $sample = isset($m[1]) ? $m[1] : null;
        }
        if (preg_match('/duration=([0-9]{2}:[0-9]{2}:[0-9]{2})/i', $output, $m)) {
            $duration = $m[1];
        }

        // fallback اگر اسکریپت فقط OK داد
        $main   = $main   ?: 'index.m3u8';
        $sample = $sample ?: 'index.m3u8';

        // 4) Upsert video row (idempotent برای retry)
        $videoData = [
            'year'             => (string) Jalalian::now()->getYear(),
            'file_name'        => $main,
            'sample_file_name' => $sample,
            'duration'         => $duration ?: '',
        ];

        $videoRow = Video::updateOrCreate(
            ['episode_id' => $episodeId],
            $videoData
        );

        // 5) Enable episode (اگر فیلد disable دارید)
        $this->episodeService->updateAndFetch($episodeId, ['disable' => 0]);

        // 6) Update course episode_count فقط اگر تازه ساخته شده
        if ($courseId > 0 && $videoRow && $videoRow->wasRecentlyCreated) {
            $course = $this->courseService->show($courseId);
            if ($course && isset($course->episode_count)) {
                $this->courseService->updateAndFetch($courseId, [
                    'episode_count' => ((int) $course->episode_count) + 1,
                ]);
            }
        }

        Log::info("ConvertVideo done for episode_id={$episodeId}");
    }
}