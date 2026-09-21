<?php

namespace App\Http\Middleware;

use App\Services\AdvertisementService;
use App\Enums\AdvertisementStatusEnum;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EnsureAdvertiseCanUpdate
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return JsonResponse|\Illuminate\Http\RedirectResponse
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    public function handle(Request $request, Closure $next)
    {
        $advertisementService = app()->make(AdvertisementService::class);
        if ($advertisementService->find($request->input('advertisement_id'))->status == AdvertisementStatusEnum::REJECTED()->value) {
            return $next($request);
        }
        return failed('شما اجازه ویرایش این تبلیغ را ندارید', 403);
    }
}
