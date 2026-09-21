<?php

namespace App\Http\Controllers\Api2;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductActivationController extends Controller
{
    public function activate(Request $request)
    {
        // Shared secret

        $sharedSecret = env('SHARED_SECRET_KEY');
        return $sharedSecret;
    }
    public function search(Request $request)
    {
        // Shared secret

        $sharedSecret = env('SHARED_SECRET_KEY');
        return $sharedSecret."skdfjakjfharfj";
    }
}
