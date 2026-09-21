<?php
/**
 * Created by PhpStorm.
 * User: HP
 * Date: 08/01/2022
 * Time: 11:46 AM
 */

namespace App\Services;


use App\Models\Ticketing;
use App\Repositories\Ticketing\TicketingRepositoryInterface;
use Illuminate\Http\Request;
use Kalnoy\Nestedset\Collection;

class TicketingService extends BaseService
{
    /**
     * CategoryService constructor.
     *
     * @param TicketingRepositoryInterface $repository
     */
    public function __construct(TicketingRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    /**
     * @param Request $request
     * @return Collection
     */
    public function getRootTickets(Request $request): Collection
    {
        return $this->repository->getRootTickets($request);
    }

    /**
     * @param int $ticketId
     * @return Collection|null
     */
    public function getTicketChildren(int $ticketId): ?Collection
    {
        return $this->repository->getTicketChildren($ticketId);
    }

    /**
     * @param int $ticketId
     * @return Ticketing|null
     */
    public function findTicketParent(int $ticketId): ?Ticketing
    {
        return $this->repository->findTicketParent($ticketId);
    }

    /**
     * @param  $ticketId
     * @return Collection|null
     */
    public function getTicketDescendants($ticketId)
    {
        return $this->repository->getTicketDescendants($ticketId);
    }

    /**
     * @param int $ticketId
     * @return mixed
     */
    public function getTicketAncestors(int $ticketId)
    {
        return $this->repository->getTicketAncestors($ticketId);
    }

    public function readAll()
    {
        return $this->repository->readAll();
    }

    public function getDashboardInformation(Request $request)
    {
        return $this->repository->getDashboardInformation($request);
    }
}