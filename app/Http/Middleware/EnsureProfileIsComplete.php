<?php

namespace App\Http\Middleware;

use App\Services\UserService;
use Closure;
use Illuminate\Http\Request;

class EnsureProfileIsComplete
{
    /**
     * Handle an incoming request.
     *
     * @param Request $request
     * @param Closure $next
     * @param string|null
     *
     * @return mixed
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    public function handle($request, Closure $next)
    {
        $userService=app()->make(UserService::class);
        if (!$request->user() || !$userService->hasProfile(request()->user()->id)) {
            return failed('User profile is not complete.', 403);
        }

        return $next($request);
    }
}
