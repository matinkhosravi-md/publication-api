<?php

namespace App\Http\Controllers\api\v1\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\admin\address\DeleteAddressRequest;
use App\Http\Requests\admin\address\ShowAddressRequest;
use App\Http\Requests\admin\address\StoreAddressRequest;
use App\Http\Requests\admin\address\UpdateAddressRequest;
use App\Services\AddressService;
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
     * Store a newly created resource in storage.
     *
     * @param StoreAddressRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreAddressRequest $request)
    {
        $inputs = $request->all();
        $store = $this->addressService->create($inputs);
        if ($store) {
            return success('Address Create Successfully', $store);
        } else {
            return failed('An Unknown Error Happened');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param ShowAddressRequest $request
     * @return \Illuminate\Http\Response
     */
    public function show(ShowAddressRequest $request)
    {
        return success('Address Showed Successfully', $this->addressService->showById($request->input('address_id')));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateAddressRequest $request
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateAddressRequest $request)
    {
        $inputs = $request->only([
            'title',
            'address'
        ]);
        $address = $this->addressService->updateAndFetch(request('address_id'), $inputs);
        if ($address) {
            return success('Update address successfully completed.', $address);
        }
        return failed('An unknown error occurred while Update the Address.', 500);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DeleteAddressRequest $request
     * @return \Illuminate\Http\Response
     */
    public function destroy(DeleteAddressRequest $request)
    {
        $address = $this->addressService->delete(request('id'));
        if ($address) {
            return success('Delete address successfully completed.', $address);
        }
        return failed('An unknown error occurred while delete the Address.', 500);
    }
}
