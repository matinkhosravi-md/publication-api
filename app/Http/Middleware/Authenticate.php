<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Contracts\Auth\Factory as Auth;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Exceptions\TokenBlacklistedException;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Tymon\JWTAuth\Facades\JWTAuth;

class Authenticate
{
    /**
     * The authentication guard factory instance.
     *
     * @var Auth
     */
    protected $auth;

    /**
     * Create a new middleware instance.
     *
     * @param Auth $auth
     *
     * @return void
     */
    public function __construct(Auth $auth)
    {
        $this->auth = $auth;
    }

    /**
     * Handle an incoming request.
     *
     * @param Request $request
     * @param Closure $next
     * @param string|null $guard
     *
     * @return mixed
     */
    public function handle(Request $request, Closure $next, $guard = null)
    {
        try {
            JWTAuth::parseToken()->authenticate();
        } catch (TokenExpiredException $error) {
            try {
                $refreshedToken = JWTAuth::refresh(JWTAuth::getToken());
            } catch (TokenBlacklistedException | TokenExpiredException $error) {
                return failed($error->getMessage(), 401);
            }

            $data = [
                'success' => false,
                'message' => 'Access token has expired and is refreshed.',
                'data' => [
                    'access_token' => $refreshedToken,
                    'token_type' => 'Bearer',
                    'token_expires_in' => (int)env('JWT_TTL') * 60
                ]
            ];

            return response()->json($data, 401);
        } catch (TokenInvalidException | JWTException $error) {
            return failed($error->getMessage(), 401);
        }

        return $next($request);
    }
}
