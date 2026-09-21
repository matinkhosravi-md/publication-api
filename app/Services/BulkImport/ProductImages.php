<?php

namespace App\Services\BulkImport;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ProductImages
{
    private const TYPES = ['jpg' => IMAGETYPE_JPEG, 'jpeg' => IMAGETYPE_JPEG, 'png' => IMAGETYPE_PNG];

    public function validateUploads(array $uploads, array $selectedKeys): void
    {
        foreach ($uploads as $key => $upload) {
            if (!in_array($key, $selectedKeys, true)) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'product_images.' . $key => ['تصویر باید متعلق به محصول انتخاب‌شده باشد.'],
                ]);
            }
        }
        // The normal Base64 product helper supports these raster formats.
        // Bound memory used while encoding; existing gallery/ZIP rules remain unchanged.
        \Illuminate\Support\Facades\Validator::make(['product_images' => $uploads], [
            'product_images.*' => 'nullable|file|image|mimes:jpg,jpeg,png,webp|max:10240',
        ])->validate();
        foreach ($uploads as $key => $upload) {
            if ($upload === null) continue;
            $dimensions = @getimagesize($upload->getPathname());
            if (!$dimensions || !in_array($dimensions[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'product_images.' . $key => ['محتوای تصویر معتبر نیست.'],
                ]);
            }
        }
    }

    public function storeUpload(\Illuminate\Http\UploadedFile $upload, array &$createdFiles): int
    {
        $bytes = file_get_contents($upload->getPathname());
        if ($bytes === false) throw new \RuntimeException('خواندن تصویر محصول ناموفق بود.');
        $path = uploadFileBase64(null, 'data:' . $upload->getMimeType() . ';base64,' . base64_encode($bytes), $createdFiles);
        // Same image repository as normal ProductController::StoreUploadedImageInDataBase.
        return app(\App\Repositories\Image\ImageRepositoryInterface::class)->create(['path' => $path])->id;
    }

    public function discover(array $product, array $files): array
    {
        $images = [];
        $candidates = [];
        sort($files, SORT_STRING);
        foreach ($files as $file) {
            if (isset(self::TYPES[strtolower(pathinfo($file, PATHINFO_EXTENSION))])) {
                $candidates[substr($file, 0, strrpos($file, '.'))][] = $file;
            }
        }
        foreach ($product['courses'] as $course) foreach ($course['episodes'] as $episode) {
            if (!$episode['type'] || !Archive::safePath($episode['source']) || !in_array($episode['source'], $files, true)) continue;
            $stem = substr($episode['source'], 0, strrpos($episode['source'], '.'));
            foreach ($candidates[$stem] ?? [] as $file) $images[$file] = $file;
        }
        return array_values($images);
    }

    public function details(string $root, string $source): array
    {
        $path = $root . '/' . $source;
        $extension = strtolower(pathinfo($source, PATHINFO_EXTENSION));
        if (!Archive::safePath($source) || !isset(self::TYPES[$extension]) || !is_file($path) || is_link($path)) {
            throw new \RuntimeException("تصویر {$source} در دسترس نیست یا مسیر معتبر نیست.");
        }
        $dimensions = @getimagesize($path);
        if (!$dimensions || $dimensions[2] !== self::TYPES[$extension]) {
            throw new \RuntimeException("تصویر {$source} معتبر نیست یا محتوا با پسوند آن مطابقت ندارد.");
        }
        return ['extension' => $extension, 'dimension' => $dimensions[0] . '*' . $dimensions[1], 'size' => round(filesize($path) / 1000, 2) . ' KB'];
    }

    public function errors(string $root, array $sources): array
    {
        $errors = [];
        foreach ($sources as $source) {
            try { $this->details($root, $source); }
            catch (\RuntimeException $e) { $errors[] = $e->getMessage(); }
        }
        return $errors;
    }

    public function store(string $root, string $source, array &$createdFiles): int
    {
        $attributes = $this->details($root, $source);
        $directory = '/upload/files/gallery/' . now()->format('Y-n-j');
        File::ensureDirectoryExists(public_path($directory), 0755, true);
        $attributes['path'] = $directory . '/' . Str::uuid() . '.' . $attributes['extension'];
        $target = public_path($attributes['path']);
        $createdFiles[] = $target;
        if (!copy($root . '/' . $source, $target)) throw new \RuntimeException('ذخیره تصویر محصول ناموفق بود.');
        return DB::table('images')->insertGetId($attributes + ['created_at' => now(), 'updated_at' => now()]);
    }
}
