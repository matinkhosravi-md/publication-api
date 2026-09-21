<?php

namespace App\Http\Middleware;

use App\Services\AddressService;
use Closure;
use Illuminate\Http\Request;

class EnsureAddressCountIsLegal
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \Closure $next
     * @return mixed
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    public function handle(Request $request, Closure $next)
    {
        $addressService= app()->make(AddressService::class);
        if (!$request->user() ||  $addressService->countAddress($request->user()->id) >= 3) {
            return failed('محدودیت اضافه کردن آدرس شما به پایان رسیده است، شما میتوانید به صورت همزمان سه آدرس ذخیره داشته باشید.', 403);
        }
        return $next($request);
    }
}
