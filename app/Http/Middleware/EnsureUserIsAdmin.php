<?php

namespace App\Http\Middleware;

use App\Enums\UserTypeEnum;
use App\Services\UserService;
use Closure;
use Illuminate\Http\Request;

class EnsureUserIsAdmin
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
        if (!$request->user() || !$userService->hasRole(request()->user()->id,UserTypeEnum::ADMIN()->value)) {
            return failed('نقش شما برای دسترسی خواسته شده کافی نمیباشد.', 403);
        }

        return $next($request);
    }
}
