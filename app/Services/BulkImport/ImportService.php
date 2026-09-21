<?php

namespace App\Services\BulkImport;

use App\Jobs\PrepareBulkProductImport;
use App\Jobs\ConvertBulkImportEpisode;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ImportService
{
    public const METADATA = ['title', 'description', 'price', 'publisher_id', 'creators', 'categories', 'tags', 'images', 'isbn', 'isbn13', 'printing_number'];

    public function directory(string $id): string
    {
        abort_unless(Str::isUuid($id), 404);
        return storage_path('app/bulk-imports/' . $id);
    }

    public function find(string $id, int $userId, bool $lock = false)
    {
        $query = DB::table('bulk_product_imports')->where('id', $id)->where('user_id', $userId);
        if ($lock) $query->lockForUpdate();
        $batch = $query->first();
        abort_unless($batch, 404);
        return $batch;
    }

    public function create(string $archiveName, int $userId, array $defaults): string
    {
        abort_unless(basename($archiveName) === $archiveName && Archive::safePath($archiveName) && strtolower(pathinfo($archiveName, PATHINFO_EXTENSION)) === 'zip', 422, 'نام ZIP معتبر نیست.');
        $source = \Illuminate\Support\Facades\Storage::disk('products')->path('tmp/' . $archiveName);
        abort_unless(is_file($source) && !is_link($source), 404, 'ZIP پیدا نشد.');
        abort_if(filesize($source) > config('bulk_import.max_upload_kb') * 1024, 422, 'حجم ZIP بیش از حد مجاز است.');
        $id = (string) Str::uuid();
        $directory = $this->directory($id);
        if (!mkdir($directory, 0700, true) || !copy($source, $directory . '/archive.zip')) {
            throw new \RuntimeException('ذخیره ZIP ناموفق بود.');
        }
        try {
            DB::transaction(function () use ($id, $userId, $archiveName, $defaults) {
                DB::table('bulk_product_imports')->insert([
                    'id' => $id, 'user_id' => $userId, 'archive_name' => $archiveName,
                    'status' => 'preparing', 'revision' => 1,
                    'preview' => json_encode(['defaults' => $defaults], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
                    'created_at' => now(), 'updated_at' => now(),
                ]);
                Queue::connection('bulk-import')->push(new PrepareBulkProductImport($id));
            });
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\File::deleteDirectory($directory);
            throw $e;
        }
        return $id;
    }

    public function prepare(string $id): void
    {
        $batch = DB::table('bulk_product_imports')->where('id', $id)->first();
        if (!$batch || $batch->status !== 'preparing') return;
        $root = $this->directory($id);
        $files = (new Archive())->extract($root . '/archive.zip', $root . '/extracted');
        $preview = (new Spreadsheet())->read($root . '/extracted', $files);
        $defaults = json_decode($batch->preview, true)['defaults'] ?? [];
        foreach ($preview['products'] as &$product) {
            $raw = $product['metadata'];
            $metadata = array_intersect_key($defaults, array_flip(self::METADATA));
            foreach (self::METADATA as $key) {
                if (isset($raw[$key]) && $raw[$key] !== '') $metadata[$key] = $raw[$key];
            }
            foreach (['price', 'printing_number', 'isbn', 'isbn13'] as $key) {
                if (isset($metadata[$key])) $metadata[$key] = Spreadsheet::numbers($metadata[$key]);
            }
            $product['extracted_metadata'] = $raw;
            $product['resolution_errors'] = [];
            foreach (['publisher_name' => ['publishers', 'publisher_id'], 'category_names' => ['categories', 'categories'], 'tag_names' => ['tags', 'tags'], 'creator_names' => ['creators', 'creators']] as $column => $mapping) {
                if (empty($raw[$column])) continue;
                [$table, $target] = $mapping;
                $resolved = [];
                $names = $column === 'publisher_name' ? [$raw[$column]] : Spreadsheet::split($raw[$column]);
                foreach ($names as $name) {
                    $ids = DB::table($table)->where('name', $name)->whereNull('deleted_at')->pluck('id');
                    if ($ids->count() !== 1) {
                        $product['resolution_errors'][$target][] = "{$name}: تطبیق یکتا پیدا نشد؛ رکورد موجود را در پیش‌نمایش انتخاب کنید.";
                        continue;
                    }
                    $role = !empty($raw['role']) ? $raw['role'] : (['book' => 'author', 'video' => 'teacher', 'sound' => 'speaker'][$product['type']] ?? 'author');
                    $role = ['نویسنده' => 'author', 'مترجم' => 'translator', 'مدرس' => 'teacher', 'گوینده' => 'speaker', 'راوی' => 'narrator'][$role] ?? $role;
                    $resolved[] = $column === 'creator_names' ? ['creator_id' => $ids[0], 'role' => $role] : $ids[0];
                }
                $metadata[$target] = $column === 'publisher_name' ? ($resolved[0] ?? null) : $resolved;
            }
            $product['metadata'] = array_merge(['description' => '', 'tags' => [], 'images' => [], 'creators' => [], 'categories' => []], $metadata);
            $product['image_files'] = (new ProductImages())->discover($product, $files);
            $product['image_errors'] = (new ProductImages())->errors($root . '/extracted', $product['image_files']);
        }
        unset($product);
        DB::table('bulk_product_imports')->where('id', $id)->where('status', 'preparing')->update([
            'status' => 'preview', 'preview' => json_encode($preview, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR), 'updated_at' => now(),
        ]);
    }

    public function issues(array $product): array
    {
        $exists = function ($table) { return Rule::exists($table, 'id')->whereNull('deleted_at'); };
        $rules = [
            'title' => 'required|string|max:255', 'description' => 'required|string',
            'price' => 'required|integer|min:0|max:999999999999',
            'publisher_id' => ['required', 'integer', $exists('publishers')],
            'creators' => 'required|array|min:1', 'creators.*.creator_id' => ['required', 'integer', $exists('creators')],
            'creators.*.role' => 'required|in:writer,author,translator,teacher,speaker,cameraman,compiled_by,narrator',
            'categories' => 'required|array|min:1', 'categories.*' => ['integer', 'distinct', $exists('categories')],
            'tags' => 'array', 'tags.*' => ['integer', 'distinct', $exists('tags')],
            'images' => 'array', 'images.*' => ['integer', 'distinct', $exists('images')],
            'isbn' => ($product['type'] === 'book' ? 'required' : 'nullable') . '|regex:/^[0-9]{1,13}$/',
            'isbn13' => ($product['type'] === 'book' ? 'required' : 'nullable') . '|regex:/^[0-9]{1,13}$/',
            'printing_number' => ($product['type'] === 'book' ? 'required' : 'nullable') . '|integer|min:1|max:127',
        ];
        $errors = Validator::make($product['metadata'], $rules)->errors()->toArray();
        if (!empty($product['image_errors'])) $errors['images'] = array_merge($errors['images'] ?? [], $product['image_errors']);
        if ($product['errors']) $errors['files'] = $product['errors'];
        foreach ($product['resolution_errors'] ?? [] as $key => $messages) $errors[$key] = array_merge($errors[$key] ?? [], $messages);
        foreach ($product['courses'] as $course) {
            if (trim($course['title']) === '' || mb_strlen($course['title']) > 255) $errors['titles'][] = 'عنوان سرفصل معتبر نیست.';
            foreach ($course['episodes'] as $episode) {
                if (trim($episode['title']) === '' || mb_strlen($episode['title']) > 255) $errors['titles'][] = 'عنوان اپیزود معتبر نیست.';
            }
        }
        return $errors;
    }

    public function show(string $id, int $userId): array
    {
        $batch = $this->find($id, $userId);
        $preview = json_decode($batch->preview ?? '{}', true);
        foreach ($preview['products'] ?? [] as $i => $product) {
            $preview['products'][$i]['issues'] = $this->issues($product);
            $preview['products'][$i]['ready'] = empty($preview['products'][$i]['issues']);
        }
        unset($preview['defaults']);
        $tasks = DB::table('bulk_product_import_tasks')->where('import_id', $id)
            ->get(['id', 'product_id', 'course_id', 'episode_id', 'type', 'status', 'error']);
        return ['id' => $id, 'status' => $batch->status, 'revision' => $batch->revision, 'archive_name' => $batch->archive_name, 'error' => $batch->error, 'preview' => $preview, 'tasks' => $tasks];
    }

    public function edit(string $id, int $userId, int $revision, array $changes): void
    {
        DB::transaction(function () use ($id, $userId, $revision, $changes) {
            $batch = $this->find($id, $userId, true);
            abort_unless($batch->status === 'preview' && (int) $batch->revision === $revision, 409, 'پیش‌نمایش تغییر کرده یا تأیید شده است.');
            $preview = json_decode($batch->preview, true);
            foreach ($changes as $change) {
                $found = false;
                foreach ($preview['products'] as &$product) {
                    if ($product['key'] !== $change['key']) continue;
                    $found = true;
                    $metadata = array_intersect_key($change['metadata'] ?? [], array_flip(self::METADATA));
                    foreach (array_keys($metadata) as $key) unset($product['resolution_errors'][$key]);
                    $product['metadata'] = array_replace($product['metadata'], $metadata);
                    foreach ($product['courses'] as &$course) {
                        if (isset($change['course_titles'][$course['key']])) $course['title'] = $change['course_titles'][$course['key']];
                        foreach ($course['episodes'] as &$episode) {
                            if (isset($change['episode_titles'][$episode['key']])) $episode['title'] = $change['episode_titles'][$episode['key']];
                        }
                        unset($episode);
                    }
                    unset($course);
                }
                unset($product);
                abort_unless($found, 422, 'کلید محصول ناشناخته است.');
            }
            DB::table('bulk_product_imports')->where('id', $id)->update(['preview' => json_encode($preview, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR), 'revision' => $revision + 1, 'updated_at' => now()]);
        });
    }

    public function confirm(string $id, int $userId, int $revision, array $keys, array $uploads = []): void
    {
        $createdImageFiles = [];
        try {
            DB::transaction(function () use ($id, $userId, $revision, $keys, $uploads, &$createdImageFiles) {
                $batch = $this->find($id, $userId, true);
                $preview = json_decode($batch->preview, true);
                sort($keys);
                if (in_array($batch->status, ['queued', 'processing', 'completed', 'completed_with_errors'])) {
                    abort_unless(($preview['selected_keys'] ?? []) === $keys, 409, 'این بسته قبلاً با انتخاب دیگری تأیید شده است.');
                    return;
                }
                abort_unless($batch->status === 'preview' && (int) $batch->revision === $revision, 409, 'پیش‌نمایش آماده نیست یا تغییر کرده است.');
                $selected = array_filter($preview['products'], function ($p) use ($keys) { return in_array($p['key'], $keys, true); });
                abort_unless(count($selected) === count($keys) && count($keys) > 0, 422, 'انتخاب محصول معتبر نیست.');
                (new ProductImages())->validateUploads($uploads, $keys);
                $errors = [];
                foreach ($selected as $product) {
                    $issues = $this->issues($product);
                    $imageErrors = (new ProductImages())->errors($this->directory($id) . '/extracted', $product['image_files'] ?? []);
                    if ($imageErrors) $issues['images'] = array_merge($issues['images'] ?? [], $imageErrors);
                    foreach ($product['courses'] as $course) foreach ($course['episodes'] as $episode) {
                        if (!is_file($this->directory($id) . '/extracted/' . $episode['source'])) $issues['files'][] = 'فایل استخراج‌شده در دسترس نیست.';
                    }
                    if ($issues) $errors[$product['key']] = $issues;
                }
                if ($errors) {
                    $messages = [];
                    foreach ($errors as $key => $issues) foreach ($issues as $field => $values) $messages['products.' . $key . '.' . $field] = $values;
                    throw ValidationException::withMessages($messages);
                }
                foreach ($preview['products'] as &$product) {
                    if (!in_array($product['key'], $keys, true)) continue;
                    $m = $product['metadata'];
                    if (isset($uploads[$product['key']])) {
                        $m['images'][] = (new ProductImages())->storeUpload($uploads[$product['key']], $createdImageFiles);
                    }
                    foreach ($product['image_files'] ?? [] as $source) {
                        $m['images'][] = (new ProductImages())->store($this->directory($id) . '/extracted', $source, $createdImageFiles);
                    }
                    $product['metadata']['images'] = $m['images'] ?? [];
                    $attributes = array_intersect_key($m, array_flip(['title', 'description', 'price', 'publisher_id', 'isbn', 'isbn13', 'printing_number']));
                    $attributes = array_merge($attributes, ['user_id' => $userId, 'type' => $product['type'], 'status' => 'disable', 'discount_type' => 'amount', 'discount' => 0, 'is_free' => (int) $m['price'] === 0, 'created_at' => now(), 'updated_at' => now()]);
                    $productId = DB::table('products')->insertGetId($attributes);
                    $product['product_id'] = $productId;
                    foreach (['categories' => ['product_has_categories', 'category_id'], 'tags' => ['product_has_tags', 'tag_id'], 'images' => ['product_has_images', 'image_id']] as $key => $mapping) {
                        foreach (array_unique($m[$key] ?? []) as $relatedId) DB::table($mapping[0])->insert(['product_id' => $productId, $mapping[1] => $relatedId]);
                    }
                    $creators = [];
                    foreach ($m['creators'] as $creator) $creators[$creator['creator_id'] . ':' . $creator['role']] = ['product_id' => $productId, 'creator_id' => $creator['creator_id'], 'role' => $creator['role']];
                    DB::table('product_has_creators')->insert(array_values($creators));
                    foreach ($product['courses'] as $course) {
                        $courseId = DB::table('courses')->insertGetId(['product_id' => $productId, 'title' => $course['title'], 'description' => '', 'episode_count' => 0, 'created_at' => now(), 'updated_at' => now()]);
                        DB::table('products_has_courses')->insert(['product_id' => $productId, 'course_id' => $courseId]);
                        foreach ($course['episodes'] as $episode) {
                            $episodeId = DB::table('episodes')->insertGetId(['course_id' => $courseId, 'title' => $episode['title'], 'type' => $episode['type'], 'episode_number' => $episode['number'], 'description' => '', 'disable' => 1, 'created_at' => now(), 'updated_at' => now()]);
                            $taskId = DB::table('bulk_product_import_tasks')->insertGetId(['import_id' => $id, 'product_id' => $productId, 'course_id' => $courseId, 'episode_id' => $episodeId, 'type' => $episode['type'], 'source' => $episode['source'], 'status' => 'queued', 'created_at' => now(), 'updated_at' => now()]);
                            Queue::connection('bulk-import')->push(new ConvertBulkImportEpisode($taskId));
                        }
                    }
                }
                unset($product);
                $preview['selected_keys'] = $keys;
                DB::table('bulk_product_imports')->where('id', $id)->update(['preview' => json_encode($preview, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR), 'status' => 'queued', 'updated_at' => now()]);
            });
        } catch (\Throwable $e) {
            foreach ($createdImageFiles as $path) \Illuminate\Support\Facades\File::delete($path);
            throw $e;
        }
    }

    public function delete(string $id, int $userId): void
    {
        DB::transaction(function () use ($id, $userId) {
            $batch = $this->find($id, $userId, true);
            abort_if(in_array($batch->status, ['preparing', 'queued', 'processing']), 409, 'بسته در حال پردازش است.');
            $directory = $this->directory($id);
            if (is_dir($directory) && !\Illuminate\Support\Facades\File::deleteDirectory($directory)) {
                throw new \RuntimeException('پاک‌سازی فایل‌های موقت ناموفق بود.');
            }
            DB::table('bulk_product_import_tasks')->where('import_id', $id)->delete();
            DB::table('bulk_product_imports')->where('id', $id)->delete();
        });
    }
}
