<?php
/**
 * Created by PhpStorm.
 * User: HP
 * Date: 08/01/2022
 * Time: 11:45 AM
 */

namespace App\Repositories\Ticketing;


use App\Models\Ticketing;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Kalnoy\Nestedset\Collection;

interface TicketingRepositoryInterface
{
    /**
     * @param Request $request
     * @return Collection
     */
    public function getRootTickets(Request $request): Collection;

    /**
     * @param int $ticketId
     * @return Model|null
     */
    public function getTicketChildren(int $ticketId): ?Model;

    /**
     * @param int $ticketId
     * @return Ticketing|null
     */
    public function findTicketParent(int $ticketId): ?Ticketing;

    /**
     * @param int $ticketId
     * @return Collection|null
     */
    public function getTicketDescendants($ticketId);

    /**
     * @param int $ticketId
     * @return mixed
     */
    public function getTicketAncestors(int $ticketId);


    /**
     * @return mixed
     */
    public function readAll();
}
