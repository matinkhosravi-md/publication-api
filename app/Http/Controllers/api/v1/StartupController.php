<?php

namespace App\Http\Controllers\api\v1;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class StartupController extends Controller
{
    public function index(Request $request)
    {
        // برای دیباگ اگر خواستی:
        // \Log::info('startup', $request->all());

        return response()->json([
            'result' => [
                'review_mode' => false,

                // اپ در SplashActivity می‌خونه
                'app_links' => [
                    'android' => 'https://pnashr.pub/',
                ],
                'share_text' => 'pnashr',

                // اگر این کلید هست اپ اول force_logout رو چک می‌کنه
                // 'force_logout' => false,

                'update' => [
                    'download' => false,
                    'optional' => false,
                    'optional_force' => false,
                    'download_force' => false,

                    'version_title' => null,
                    'feature' => null,
                    'title' => null,
                    'message' => null,
                    'download_url' => null,

                    // بعضی نسخه‌ها از url هم استفاده می‌کنن
                    'url' => 'https://pnashr.pub/',
                ],
            ],

            // مدل اندروید: APIResponseMessage(text, dialog, style)
            'message' => [
                'text' => '',
                'dialog' => false,
                'style' => 'success',
            ],

            // مدل اندروید: APIMeta(current_page,last_page,total_pages)
            'meta' => [
                'current_page' => 0,
                'last_page' => 0,
                'total_pages' => 0,
            ],
        ], 200);
    }
}
