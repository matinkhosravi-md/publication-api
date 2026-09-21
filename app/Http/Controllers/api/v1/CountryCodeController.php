<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Services\CountryCodeService;
use Illuminate\Http\Request;

class CountryCodeController extends Controller
{
    protected $countryCodeService;

    public function __construct(CountryCodeService $countryCodeService)
    {
        $this->countryCodeService = $countryCodeService;
    }

    /**
     * @return mixed
     */
    public function index()
    {
        return success('Country Code :',$this->countryCodeService->index());
    }
}
