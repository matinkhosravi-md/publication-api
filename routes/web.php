<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('invoice');
});

 Route::any('api/testtt',function (){
     dd('here');
 });

Route::prefix('payment/fake')->name('payment.fake.')->group(function () {
    Route::get('entry/{order}', [\App\Http\Controllers\api\v1\FakePaymentController::class, 'entry'])->name('entry');
    Route::post('checkout/{order}', [\App\Http\Controllers\api\v1\FakePaymentController::class, 'start'])->name('start');
    Route::get('{reference}', [\App\Http\Controllers\api\v1\FakePaymentController::class, 'show'])->where('reference', '[A-Za-z0-9]{64}')->name('show');
    Route::post('{reference}/success', [\App\Http\Controllers\api\v1\FakePaymentController::class, 'success'])->where('reference', '[A-Za-z0-9]{64}')->name('success');
    Route::post('{reference}/fail', [\App\Http\Controllers\api\v1\FakePaymentController::class, 'fail'])->where('reference', '[A-Za-z0-9]{64}')->name('fail');
});

Route::get('payment/result/failure', [\App\Http\Controllers\api\v1\PaymentResultController::class, 'failure'])->name('payment.result.failure');
Route::get('payment/result/{payment}', [\App\Http\Controllers\api\v1\PaymentResultController::class, 'show'])->whereNumber('payment')->name('payment.result');
