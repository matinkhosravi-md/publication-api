<?php

namespace App\Services\BulkImport;

use Illuminate\Support\Facades\Storage;

/** Adapter to Pnashr's existing tmp mover/converters, not a second media store. */
class MediaWorkflow
{
    public function convert(array $input): void
    {
        $class = ['book' => \App\Jobs\ConvertBook::class, 'video' => \App\Jobs\ConvertVideo::class,
            'sound' => \App\Jobs\ConvertSound::class][$input['type']];
        app()->call([new $class($input), 'handle']);
    }

    public function stage(string $source, string $relative): void
    {
        if (!is_file($source) || is_link($source)) {
            throw new \RuntimeException('Extracted media is unavailable.');
        }
        $stream = fopen($source, 'rb');
        if (!$stream) throw new \RuntimeException('Cannot open extracted media.');
        try {
            $disk = Storage::disk('remote-sftp');
            if (!$disk->put($relative, $stream) || $disk->size($relative) !== filesize($source)) {
                throw new \RuntimeException('Remote media staging failed.');
            }
        } finally {
            fclose($stream);
        }
    }

    public function validate(string $type, int $episodeId, $media): void
    {
        if (!$media || !$media->file_name || !$media->sample_file_name) {
            throw new \RuntimeException('Converter did not create main and sample metadata.');
        }
        if ($type !== 'video' && $media->file_name === $media->sample_file_name) {
            throw new \RuntimeException('Main and sample must be separate files.');
        }
        $directory = ['book' => 'books', 'sound' => 'sounds', 'video' => 'videos'][$type];
        $base = $directory . '/' . $episodeId . '/';
        foreach (['main' => $media->file_name, 'sample' => $media->sample_file_name] as $kind => $filename) {
            if (!Archive::safePath($filename) || basename($filename) !== $filename) {
                throw new \RuntimeException('Unsafe converter output filename.');
            }
            $path = $base . ($type === 'video' ? 'hls/' . $kind . '/' : '') . $filename;
            $visited = [];
            $this->validateFile($path, $visited);
        }
    }

    private function validateFile(string $path, array &$visited): void
    {
        if (isset($visited[$path])) return;
        if (count($visited) >= 20000) throw new \RuntimeException('Too many HLS dependencies.');
        $visited[$path] = true;
        $disk = Storage::disk('remote-sftp');
        if (!$disk->exists($path) || $disk->size($path) <= 0) {
            throw new \RuntimeException('Remote main/sample output is missing or empty: ' . $path);
        }
        if (strtolower(pathinfo($path, PATHINFO_EXTENSION)) !== 'm3u8') return;
        if ($disk->size($path) > 5 * 1024 * 1024) throw new \RuntimeException('HLS playlist is too large.');
        $manifest = $disk->get($path);
        if (!str_starts_with(ltrim($manifest), '#EXTM3U')) throw new \RuntimeException('Invalid HLS playlist.');
        $references = [];
        foreach (preg_split('/\r?\n/', $manifest) as $line) {
            $line = trim($line);
            if ($line !== '' && $line[0] !== '#') $references[] = $line;
            if (preg_match_all('/URI="([^"]+)"/', $line, $matches)) {
                $references = array_merge($references, $matches[1]);
            }
        }
        if (!$references) throw new \RuntimeException('Empty HLS playlist.');
        foreach (array_unique($references) as $reference) {
            if (!Archive::safePath($reference) || strpbrk($reference, '?#%') !== false) {
                throw new \RuntimeException('Unsafe HLS dependency.');
            }
            $this->validateFile(dirname($path) . '/' . $reference, $visited);
        }
    }

    public function discardStaged(string $relative): void
    {
        Storage::disk('remote-sftp')->delete($relative);
    }
}
