<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\admin\publisher\SaleReportPublisherRequest;
use App\Http\Requests\publisher\IndexPublisherRequest;
use App\Http\Requests\publisher\ShowFieldOfPublisherRequest;
use App\Http\Requests\publisher\ShowPublisherRequest;
use App\Services\PublisherService;
use App\Traits\FieldCategoryRelationForPublisher;
use App\Traits\PublisherShowProductType;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Http\Request;

class PublisherController extends Controller
{
    use FieldCategoryRelationForPublisher, PublisherShowProductType;
    protected $publisherService;

    public function __construct(PublisherService $publisherService)
    {
        $this->publisherService = $publisherService;
    }

    /**
     * Display a listing of the resource.
     *
     * @param IndexPublisherRequest $request
     * @return \Illuminate\Http\Response
     */
    public function index(IndexPublisherRequest $request)
    {
        $type = "user";
        return success('Publisher Showed Successfully', $this->publisherService->readAll($request, $type));
    }

    /**
     * Display the specified resource.
     *
     * @param ShowPublisherRequest $request
     * @return \Illuminate\Http\Response
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    public function show(ShowPublisherRequest $request)
    {
        $limit=null;
        if ($request->has('limit'))
            $limit = $request->input('limit');
        $categoriesId = [];
        $inputs = $request->only([
            'id',
        ]);
        if ($request->has('field_id')) {
            $inputs["field_id"] = $request->input('field_id');
            $categoriesId = $this->findCategoryRelatedToField($inputs["field_id"]);
        } else {
            $inputs["field_id"] = 0;
        }
        if ($request->has('type'))
            $inputs["type"] = $request->input('type');
        else
            $inputs["type"] = '';
        $publishers = $this->publisherService->show($inputs, $categoriesId,$limit);
//        $publishers=$this->showByPublisherId($inputs,$categoriesId);
        $productTypes = $this->productType();
        return success('Product For Publisher Showed Successfully', compact('publishers', 'productTypes'));
    }

    /**
     * @param ShowFieldOfPublisherRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function showFieldOfPublisher(ShowFieldOfPublisherRequest $request)
    {
        return success('Show Field Of Publisher Successfully', $this->publisherService->showFieldOfPublisher($request->input('id')));
    }

}
