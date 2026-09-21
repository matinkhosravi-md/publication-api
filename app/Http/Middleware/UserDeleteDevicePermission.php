<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class UserDeleteDevicePermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if (!$request->user() || $request->user()->device_change >= 2 )
            return failed('کاربر گرامی، مرتبه حذف و تعویض دیوایس های هر کاربر دو نوبت می باشد.از این دو نوبت شما استفاده کرده اید لطفا فقط با دیوایس های موجود وارد اپلیکیشن نشرپ شوید.',403);
        return $next($request);
    }
}
