<?php

namespace App\Http\Controllers\api\v1\admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\EpisodeService;
use Illuminate\Support\Facades\Storage;

class ProductPreviewController extends Controller
{
    private function sample($episode): ?array
    {
        // The Android filename endpoint uses this exact resolver and sample field.
        $media = app(EpisodeService::class)->showFilenameByEpisodeId($episode->id);
        $filename = $media?->sample_file_name;
        if (!$filename || !$this->safeFilename($filename)) return null;
        $directory = match ($episode->type) {
            'video' => "videos/{$episode->id}/hls/sample/",
            'sound' => "sounds/{$episode->id}/",
            'book', 'article' => "books/{$episode->id}/",
            default => null,
        };
        if (!$directory) return null;
        // Video main/sample playlists can share a filename, but never a directory.
        if ($episode->type !== 'video' && $filename === $media->file_name) return null;
        return ['filename' => $filename, 'directory' => $directory];
    }

    private function safeFilename(string $filename): bool
    {
        return $filename !== '.' && $filename !== '..'
            && !preg_match('~[/\\\\\x00-\x1f?#:]~', $filename);
    }

    public function show(Product $product)
    {
        // Includes the same electronic-edition fallback used by Android's PDF sample.
        $source = $product->sampleProduct();
        $courses = $source ? $source->courses()->orderBy('courses.id')->with([
            'episodes' => fn ($query) => $query->orderBy('episode_number')->orderBy('id'),
        ])->get() : collect();

        return success('Product samples', [
            'product' => ['id' => $product->id, 'title' => $product->title],
            'courses' => $courses->values()->map(function ($course, $index) use ($product) {
                return [
                    'id' => $course->id, 'title' => $course->title, 'order' => $index + 1,
                    'episodes' => $course->episodes->map(function ($episode) use ($product) {
                        $sample = $this->sample($episode);
                        return [
                            'id' => $episode->id, 'title' => $episode->title,
                            'type' => $episode->type, 'order' => $episode->episode_number,
                            'sample_url' => $sample ? route('admin.product.preview.sample', [
                                'product' => $product->id, 'episode' => $episode->id,
                                'file' => $sample['filename'],
                            ], false) : null,
                        ];
                    })->values(),
                ];
            }),
        ]);
    }

    public function sampleFile(Product $product, int $episode, string $file)
    {
        $source = $product->sampleProduct();
        abort_unless($source && $this->safeFilename($file), 404);
        $item = \App\Models\Episode::whereKey($episode)->whereHas('course.products',
            fn ($query) => $query->where('products.id', $source->id))->firstOrFail();
        $sample = $this->sample($item);
        abort_unless($sample, 404);
        $hls = $item->type === 'video' && strtolower(pathinfo($sample['filename'], PATHINFO_EXTENSION)) === 'm3u8';
        // HLS dependencies stay strictly inside this episode's sample directory.
        abort_unless($file === $sample['filename'] || ($hls && in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)),
            ['m3u8', 'ts', 'm4s', 'mp4', 'aac', 'key'])), 404);
        $disk = Storage::disk('remote-sftp');
        $path = $sample['directory'].$file;
        abort_unless($disk->exists($path), 404);
        $headers = ['Cache-Control' => 'private, no-store'];
        if ($hls && strtolower(pathinfo($file, PATHINFO_EXTENSION)) === 'm3u8') {
            // Reject external/traversing references: all player requests must retain admin auth.
            $manifest = $disk->get($path);
            foreach (preg_split('/\r?\n/', $manifest) as $line) {
                $line = trim($line);
                if ($line !== '' && $line[0] !== '#') abort_unless($this->safeFilename($line), 422);
                if (preg_match_all('/URI="([^"]+)"/', $line, $matches)) {
                    foreach ($matches[1] as $uri) abort_unless($this->safeFilename($uri), 422);
                }
            }
            return response($manifest, 200, $headers + ['Content-Type' => 'application/vnd.apple.mpegurl']);
        }
        $mime = match ($item->type) {
            'sound' => 'audio/mpeg', 'book', 'article' => 'application/pdf',
            default => match (strtolower(pathinfo($file, PATHINFO_EXTENSION))) {
                'ts' => 'video/mp2t', 'mp4', 'm4s' => 'video/mp4',
                'aac' => 'audio/aac', default => 'application/octet-stream',
            },
        };
        return $disk->response($path, $file, $headers + ['Content-Type' => $mime]);
    }
}
