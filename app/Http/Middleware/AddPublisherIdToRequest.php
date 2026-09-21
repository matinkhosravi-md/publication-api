<?php

namespace App\Http\Middleware;

use App\Enums\UserTypeEnum;
use App\Services\UserService;
use Closure;
use Illuminate\Http\Request;

class AddPublisherIdToRequest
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
        if (!$request->has('publisher_id') && $request->user()->role == UserTypeEnum::PUBLISHER()->value) {
            $userService = app()->make(UserService::class);
            $publisher_id = $userService->find($request->user()->id);
            $publisher = $publisher_id->publisher()->first();
            $request->merge(['publisher_id' => $publisher->id,'share'=>$publisher->share]);
        }
        return $next($request);
    }
}
