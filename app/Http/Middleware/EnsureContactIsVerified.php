<?php

namespace App\Http\Middleware;

use App\Services\UserService;
use Closure;
use Illuminate\Http\Request;

class EnsureContactIsVerified
{
    /**
     * Handle an incoming request.
     *
     * @param Request $request
     * @param Closure $next
     * @return mixed
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    public function handle($request, Closure $next)
    {
        $userService=app()->make(UserService::class);
        if (!$request->user() || !$userService->hasVerifiedContact(request()->user()->id)) {
            return failed('User contact is not verified.', 403);
        }

        return $next($request);
    }
}
