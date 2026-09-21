<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\address\CreateAddressRequest;
use App\Http\Requests\address\DeleteAddressRequest;
use App\Http\Requests\address\ShowAddressRequest;
use App\Http\Requests\address\UpdateAddressRequest;
use App\Services\AddressService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    private $addressService;

    /**
     * UserController constructor.
     * @param AddressService $addressService
     */

    public function __construct(AddressService $addressService)
    {
        $this->addressService = $addressService;
    }

    /**
     * @param CreateAddressRequest $request
     * @return JsonResponse
     */
    public function createAddress(CreateAddressRequest $request)
    {
        $inputs = $request->only([
            'title',
            'address',
            'priority',
            'zip_code'
        ]);
        $inputs["user_id"] = request()->user()->id;
        $inputs["priority"] = 1;
        $address = $this->addressService->create($inputs);
        if ($address) {
            return success('آدرس با موفقیت ایجاد شد.', $address);
        }
        return failed('خطایی رخ داده است.');
    }

    /**
     * @param UpdateAddressRequest $request
     * @return JsonResponse
     */
    public function updateAddress(UpdateAddressRequest $request)
    {
        $inputs = $request->only([
            'title',
            'address',
            'zip_code'
        ]);
        $address = $this->addressService->updateAndFetch($request->input('address_id'), $inputs);
        if ($address) {
            return success('آدرس با موفقیت آپدیت شد.', $address);
        }
        return failed('خطایی رخ داده است.');
    }

    /**
     * @param DeleteAddressRequest $request
     * @return JsonResponse
     */
    public function deleteAddress(DeleteAddressRequest $request)
    {
        $address = $this->addressService->delete(request('address_id'));
        if ($address) {
            return success('حذف آدرس با موفقیت انجام شد.', $address);
        }
        return failed('خطایی رخ داده است.', 500);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function indexAddress(Request $request)
    {
        return success('نمایش تمام آدرس های کاربر با موفقیت انجام شد.', $this->addressService->readByUserId($request->user()->id));
    }

    /**
     * @param ShowAddressRequest $request
     * @return JsonResponse
     */
    public function showAddress(ShowAddressRequest $request)
    {
        return success('نمایش ادرس کاربر با موفقیت انجام شد.', $this->addressService->show($request->input('address_id'), $request->user()->id));
    }
}
