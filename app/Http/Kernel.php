<?php

namespace App\Http;

use App\Http\Middleware\AddPublisherIdToRequest;
use App\Http\Middleware\Cors;
use App\Http\Middleware\EnsureAddressCountIsLegal;
use App\Http\Middleware\EnsureAdvertiseCanUpdate;
use App\Http\Middleware\EnsureContactIsVerified;
use App\Http\Middleware\EnsureDeviceLimitIsVerified;
use App\Http\Middleware\EnsureProfileIsComplete;
use App\Http\Middleware\EnsureUserCanCommentOnProduct;
use App\Http\Middleware\EnsureUserIsAccountant;
use App\Http\Middleware\EnsureUserIsAdmin;
use App\Http\Middleware\EnsureUserIsBuyingProduct;
use App\Http\Middleware\EnsureUserIsCreator;
use App\Http\Middleware\EnsureUserIsMarketer;
use App\Http\Middleware\EnsureUserIsPm;
use App\Http\Middleware\EnsureUserIsPublisher;
use App\Http\Middleware\EnsureUserIsSupporter;
use App\Http\Middleware\UserDeleteDevicePermission;
use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    /**
     * The application's global HTTP middleware stack.
     *
     * These middleware are run during every request to your application.
     *
     * @var array
     */
    protected $middleware = [
        // \App\Http\Middleware\TrustHosts::class,
        \App\Http\Middleware\TrustProxies::class,
        \Fruitcake\Cors\HandleCors::class,
        \App\Http\Middleware\PreventRequestsDuringMaintenance::class,
        \Illuminate\Foundation\Http\Middleware\ValidatePostSize::class,
        \App\Http\Middleware\TrimStrings::class,
        \Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull::class,
    ];

    /**
     * The application's route middleware groups.
     *
     * @var array
     */
    protected $middlewareGroups = [
        'web' => [
            \App\Http\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            // \Illuminate\Session\Middleware\AuthenticateSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \App\Http\Middleware\VerifyCsrfToken::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ],

        'api' => [
            // \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
//            'throttle:api',
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ],
    ];

    /**
     * The application's route middleware.
     *
     * These middleware may be assigned to groups or used individually.
     *
     * @var array
     */
    protected $routeMiddleware = [
        'auth' => \App\Http\Middleware\Authenticate::class,
        'auth.basic' => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
        'cache.headers' => \Illuminate\Http\Middleware\SetCacheHeaders::class,
        'can' => \Illuminate\Auth\Middleware\Authorize::class,
        'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
        'password.confirm' => \Illuminate\Auth\Middleware\RequirePassword::class,
        'signed' => \Illuminate\Routing\Middleware\ValidateSignature::class,
        'throttle' => \Illuminate\Routing\Middleware\ThrottleRequests::class,
        'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,
        'verifiedPhone' =>EnsureContactIsVerified::class,
        'has.profile' => EnsureProfileIsComplete::class,
        'deviceLimit' => EnsureDeviceLimitIsVerified::class,
        'admin' => EnsureUserIsAdmin::class,
        'pm' => EnsureUserIsPm::class,
        'accountant' => EnsureUserIsAccountant::class,
        'marketer' => EnsureUserIsMarketer::class,
        'supporter' => EnsureUserIsSupporter::class,
        'publisher' => EnsureUserIsPublisher::class,
        'creator' => EnsureUserIsCreator::class,
        'canComment' => EnsureUserCanCommentOnProduct::class,
        'addressAddLimit' => EnsureAddressCountIsLegal::class,
        'cors'          => Cors::class,
        'userIsBuyingProduct'          => EnsureUserIsBuyingProduct::class,
        'userDeleteDevice'          => UserDeleteDevicePermission::class,
        'addPublisherIdToRequest'          => AddPublisherIdToRequest::class,
        'canUpdateAdvertise'          => EnsureAdvertiseCanUpdate::class,
    ];
}
