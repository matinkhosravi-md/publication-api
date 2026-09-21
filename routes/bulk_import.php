<?php

use App\Http\Controllers\api\v1\admin\BulkProductImportController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1/admin/bulk-product-imports')->middleware(['auth:api', 'admin'])->group(function () {
    Route::get('template', [BulkProductImportController::class, 'template']);
    Route::get('archives', [BulkProductImportController::class, 'archives']);
    Route::post('archives', [BulkProductImportController::class, 'upload']);
    Route::get('/', [BulkProductImportController::class, 'index']);
    Route::post('/', [BulkProductImportController::class, 'store']);
    Route::get('{id}', [BulkProductImportController::class, 'show'])->whereUuid('id');
    Route::put('{id}', [BulkProductImportController::class, 'update'])->whereUuid('id');
    Route::post('{id}/confirm', [BulkProductImportController::class, 'confirm'])->whereUuid('id');
    Route::delete('{id}', [BulkProductImportController::class, 'destroy'])->whereUuid('id');
});
