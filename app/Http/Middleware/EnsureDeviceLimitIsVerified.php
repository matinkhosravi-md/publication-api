<?php

namespace App\Http\Middleware;

use App\Services\UserService;
use Closure;
use Illuminate\Http\Request;

class EnsureDeviceLimitIsVerified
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
        $userService=app()->make(UserService::class);
        if (!$request->user() || !$userService->deviceLimitExpire($request->user()->id)) {
            return failed('تعداد دیوایس های استفاده شده از حد مجاز گذشته است لطفا با پشتیبانی تماس بگیرید.', 403);
        }
        return $next($request);
    }
}
