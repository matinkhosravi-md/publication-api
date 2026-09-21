<?php

namespace App\Http\Middleware;

use App\Enums\UserTypeEnum;
use App\Services\UserService;
use Closure;
use Illuminate\Http\Request;

class EnsureUserIsSupporter
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure $next
     * @return mixed
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    public function handle(Request $request, Closure $next)
    {
        if (!$request->user() && $request->user()->role != UserTypeEnum::SUPPORTER()->value &&
            $request->user()->role != UserTypeEnum::PUBLISHER()->value
            && $request->user()->role != UserTypeEnum::ADMIN()->value) {
            return failed('User is not Allowed.', 403);
        }

        return $next($request);
    }
}
