<?php

namespace App\Http\Controllers\api\v1\admin;

use App\Http\Controllers\Controller;
use App\Services\BulkImport\ImportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BulkProductImportController extends Controller
{
    public function template()
    {
        return response()->download(base_path('docs/bulk-product-import-template.xlsx'), 'bulk-product-import-template.xlsx');
    }

    public function archives()
    {
        $disk = Storage::disk('products');
        $files = [];
        foreach ($disk->files('tmp') as $path) {
            if (strtolower(pathinfo($path, PATHINFO_EXTENSION)) === 'zip') {
                $files[] = ['saved_name' => basename($path), 'size' => $disk->size($path), 'modified_at' => $disk->lastModified($path)];
            }
        }
        return response()->json(['data' => $files]);
    }

    public function upload(Request $request)
    {
        $request->validate(['file' => 'required|file|mimes:zip|max:' . config('bulk_import.max_upload_kb')]);
        $file = $request->file('file');
        $name = Str::uuid() . '.zip';
        $path = $file->storeAs('tmp', $name, 'products');
        abort_unless($path, 500, 'آپلود ناموفق بود.');
        return response()->json(['data' => ['saved_name' => $name, 'original_name' => $file->getClientOriginalName(), 'path' => $path]], 201);
    }

    public function index(Request $request)
    {
        return response()->json(['data' => DB::table('bulk_product_imports')->where('user_id', $request->user()->id)
            ->orderByDesc('created_at')->paginate(20, ['id', 'archive_name', 'status', 'revision', 'created_at', 'updated_at'])]);
    }

    public function store(Request $request, ImportService $service)
    {
        $data = $request->validate(['archive_name' => 'required|string|max:255', 'defaults' => 'sometimes|array']);
        $this->validateMetadata($request, 'defaults');
        $id = $service->create($data['archive_name'], $request->user()->id, $data['defaults'] ?? []);
        return response()->json(['data' => $service->show($id, $request->user()->id)], 202);
    }

    public function show(Request $request, string $id, ImportService $service)
    {
        return response()->json(['data' => $service->show($id, $request->user()->id)]);
    }

    public function update(Request $request, string $id, ImportService $service)
    {
        $data = $request->validate([
            'revision' => 'required|integer|min:1', 'products' => 'required|array|min:1|max:2000',
            'products.*.key' => 'required|string|distinct', 'products.*.metadata' => 'sometimes|array',
            'products.*.course_titles' => 'sometimes|array', 'products.*.course_titles.*' => 'required|string|max:255',
            'products.*.episode_titles' => 'sometimes|array', 'products.*.episode_titles.*' => 'required|string|max:255',
        ]);
        $this->validateMetadata($request, 'products.*.metadata');
        $service->edit($id, $request->user()->id, $data['revision'], $data['products']);
        return response()->json(['data' => $service->show($id, $request->user()->id)]);
    }

    public function confirm(Request $request, string $id, ImportService $service)
    {
        $data = $request->validate(['revision' => 'required|integer|min:1', 'product_keys' => 'required|array|min:1|max:2000', 'product_keys.*' => 'required|string|distinct',
            'product_images' => 'sometimes|nullable|array|max:2000',
            'image_keys' => 'sometimes|array|max:2000', 'image_keys.*' => 'required|string|distinct']);
        if (isset($data['image_keys'])) {
            $expected = $data['image_keys'];
            $received = array_keys(array_filter($data['product_images'] ?? [], function ($file) { return $file !== null; }));
            sort($expected);
            sort($received);
            if ($expected !== $received) throw \Illuminate\Validation\ValidationException::withMessages([
                'product_images' => ['همه تصاویر انتخابی دریافت نشدند؛ محدودیت تعداد یا حجم آپلود سرور را بررسی کنید.'],
            ]);
        }
        $service->confirm($id, $request->user()->id, $data['revision'], $data['product_keys'], $data['product_images'] ?? []);
        return response()->json(['data' => $service->show($id, $request->user()->id)], 202);
    }

    private function validateMetadata(Request $request, string $prefix): void
    {
        $rules = [];
        foreach (['title', 'description', 'isbn', 'isbn13'] as $field) $rules[$prefix . '.' . $field] = 'sometimes|nullable|string';
        foreach (['price', 'printing_number', 'publisher_id'] as $field) $rules[$prefix . '.' . $field] = 'sometimes|nullable|integer|min:0';
        foreach (['categories', 'tags', 'images'] as $field) {
            $rules[$prefix . '.' . $field] = 'sometimes|array';
            $rules[$prefix . '.' . $field . '.*'] = 'integer|min:1';
        }
        $rules[$prefix . '.creators'] = 'sometimes|array';
        $rules[$prefix . '.creators.*.creator_id'] = 'required|integer|min:1';
        $rules[$prefix . '.creators.*.role'] = 'required|string';
        $request->validate($rules);
    }

    public function destroy(Request $request, string $id, ImportService $service)
    {
        $service->delete($id, $request->user()->id);
        return response()->noContent();
    }
}
