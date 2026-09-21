<?php

namespace App\Http\Controllers\api\v1\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\admin\package\DeletePackageRequest;
use App\Http\Requests\admin\package\ShowPackageRequest;
use App\Http\Requests\admin\package\StorePackageRequest;
use App\Http\Requests\admin\package\UpdatePackageRequest;
use App\Services\PackageService;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    protected $packageService;

    public function __construct(PackageService $packageService)
    {
        $this->packageService = $packageService;
    }

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $type = '';
        return success('Package index successfully', $this->packageService->readAll($request, $type));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StorePackageRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(StorePackageRequest $request)
    {
        $attributes = $request->except([
            'tags',
            'products'
        ]);
        $tags = [];
        if ($request->has('tags'))
            $tags = $request->input('tags');
        $attributes["user_id"] = $request->user()->id;
        $create = $this->packageService->createWithRelations($attributes, $tags, $request->input('products'));
        if ($create) {
            return success('Package Create Successfully', $create);
        } else {
            return failed('An Unknown Error Happened');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param ShowPackageRequest $request
     * @return \Illuminate\Http\Response
     */
    public function show(ShowPackageRequest $request)
    {
        return success('Package Show Successfully', $this->packageService->show($request->input('package_id')));

    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdatePackageRequest $request
     * @return \Illuminate\Http\Response
     */
    public function update(UpdatePackageRequest $request)
    {
        $attributes = $request->except([
            'tags',
            'package_id'
        ]);
        $tags = [];
        $products = [];
        if ($request->has('tags'))
            $tags = $request->input('tags');
        if ($request->has('products'))
            $products = $request->input('products');
        $update = $this->packageService->updateWithRelations($request->input('package_id'), $attributes, $tags, $products);
        if ($update) {
            return success('update Product Successfully', $update);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DeletePackageRequest $request
     * @return \Illuminate\Http\Response
     */
    public function destroy(DeletePackageRequest $request)
    {
        return success('Package Deleted Successfully', $this->packageService->delete($request->input('package_id')));
    }
}
