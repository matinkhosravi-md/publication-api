<?php

namespace App\Http\Controllers\api\v1;

use App\Enums\TicketingSubjectEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Ticket\ShowTicketRequest;
use App\Http\Requests\Ticket\StoreTicketRequest;
use App\Http\Requests\Ticket\UpdateTicketRequest;
use App\Services\TicketingService;
use App\Services\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    protected TicketingService $ticketService;
    protected UserService $userService;
    public function __construct(TicketingService $ticketingService,UserService $userService)
    {
        $this->ticketService = $ticketingService;
        $this->userService = $userService;

    }

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        return success('Ticket Index Successfully', $this->ticketService->getRootTickets($request));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreTicketRequest $request
     * @return JsonResponse
     */
    public function store(StoreTicketRequest $request): JsonResponse
    {

        $inputs = $request->all();
        $inputs["user_id_from"] = $request->user()->id;
        if ($request->user()->role == 'publisher')
            $inputs["user_id_to"] = $this->userService->supportUser()->id;
        if ($request->has('parent_id') && $request->user()->role != 'publisher')
            $inputs["user_id_to"] = $this->ticketService->find($request->input('parent_id'))->user_id_from;
        if ($request->has('file'))
            $inputs['file'] = uploadFileBase64();
        return success('Ticketing Store Successfully', $this->ticketService->create($inputs));
    }

    /**
     * Display the specified resource.
     *
     * @param ShowTicketRequest $request
     * @return JsonResponse
     */
    public function show(ShowTicketRequest $request): JsonResponse
    {
        return success('Show Ticket With Desc', $this->ticketService->getTicketDescendants($request->input('ticket_id')));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateTicketRequest $request
     * @return JsonResponse
     */
    public function update(UpdateTicketRequest $request): JsonResponse
    {
        $inputs = $request->except('ticket_id');
        return success('Ticketing Update Successfully', $this->ticketService->updateAndFetch($request->input('ticket_id'), $inputs));
    }

    /**
     * @return JsonResponse
     */
    public function subjects(): JsonResponse
    {
        return success('Index Subject Successfully', TicketingSubjectEnum::toArray());
    }
}
