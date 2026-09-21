<?php

namespace App\Http\Controllers\api\v1\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\admin\publisher\CreatePublisherRequest;
use App\Http\Requests\admin\publisher\DeletePublisherRequest;
use App\Http\Requests\admin\publisher\makePublisherVipRequest;
use App\Http\Requests\admin\publisher\SaleReportRequest;
use App\Http\Requests\admin\publisher\ShowPublisherRequest;
use App\Http\Requests\admin\publisher\UpdatePublisherRequest;
use App\Models\Order;
use App\Services\PublisherService;
use App\Traits\SaleReport;
use Illuminate\Http\Request;

class PublisherController extends Controller
{
    use SaleReport;
    protected $publisherService;

    public function __construct(PublisherService $publisherService)
    {
        $this->publisherService = $publisherService;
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
        return success('Publishers show successfully.', $this->publisherService->readAll($request, $type));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param CreatePublisherRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(CreatePublisherRequest $request)
    {
        $inputs = $request->only([
            'name',
            'meta_name'
        ]);
        $creators = $this->publisherService->create($inputs);
        if ($creators) {
            return success('Publisher show successfully.', $creators);
        } else {
            return failed('An Unknown Error is Happened.');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param ShowPublisherRequest $request
     * @return \Illuminate\Http\Response
     */
    public function show(ShowPublisherRequest $request)
    {
        return success('Show Publisher Successfully', $this->publisherService->showById(request('publisher_id')));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdatePublisherRequest $request
     * @return \Illuminate\Http\Response
     */
    public function update(UpdatePublisherRequest $request)
    {
        $inputs = request()->except('publisher_id');
        $update = $this->publisherService->updateAndFetch($request->input('publisher_id'), $inputs);
        if ($update) {
            return success('Update Publisher Successfully', $update);
        } else {
            return failed('An Unknown Error is happened');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DeletePublisherRequest $request
     * @return \Illuminate\Http\Response
     */
    public function destroy(DeletePublisherRequest $request)
    {
        $delete = $this->publisherService->delete($request->input('publisher_id'));
        if ($delete) {
            return success('Delete Publisher Successfully', $delete);
        } else {
            return failed('An Unknown Error is happened');
        }
    }

    public function makePublisherVip(makePublisherVipRequest $request)
    {
        return success('Publisher Is Vip', $this->publisherService->makePublisherVip($request->input('publisher_id')));
    }

    public function disablePublisherVip(makePublisherVipRequest $request)
    {
        return success('Publisher Is Not Vip Anymore', $this->publisherService->disablePublisherVip($request->input('publisher_id')));
    }

    public function saleReport(SaleReportRequest $request)
    {
        if (!$request->has('publisher_id') && $request->user()->role == 'publisher')
            $publisherId = $this->getPublisherId($request->user()->id);
        else
            $publisherId = $request->input('publisher_id');
        return success('Sale Report Is Ready', $this->saleReportPublisher($publisherId));
    }
}
