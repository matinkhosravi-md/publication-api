<?php

namespace App\Http\Controllers\api\v1\admin;

use App\Enums\TicketingSubjectEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\admin\Ticket\ShowTicketRequest;
use App\Http\Requests\admin\Ticket\StoreTicketRequest;
use App\Http\Requests\admin\Ticket\UpdateTicketRequest;
use App\Models\Ticketing;
use App\Services\TicketingService;
use App\Services\UserService;
use Illuminate\Http\Request;

class TicketingController extends Controller
{
    protected $ticketService;
    protected $userService;

    public function __construct(TicketingService $ticketingService, UserService $userService)
    {
        $this->ticketService = $ticketingService;
        $this->userService = $userService;
    }

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        return success('Ticket Index Successfully', $this->ticketService->getRootTickets($request));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreTicketRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreTicketRequest $request)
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
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(ShowTicketRequest $request)
    {
        return success('Show Ticket With Desc', $this->ticketService->getTicketDescendants($request->input('ticket_id')));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateTicketRequest $request
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateTicketRequest $request)
    {
        $inputs = $request->except('ticket_id');
        return success('Ticketing Update Successfully', $this->ticketService->updateAndFetch($request->input('ticket_id'), $inputs));
    }

    public function subjects()
    {
        return success('Index Subject Successfully', TicketingSubjectEnum::toArray());
    }

}
