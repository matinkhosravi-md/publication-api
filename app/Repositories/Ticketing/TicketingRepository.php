<?php
/**
 * Created by PhpStorm.
 * User: HP
 * Date: 08/01/2022
 * Time: 11:45 AM
 */

namespace App\Repositories\Ticketing;


use App\Enums\TicketingsEnumStatus;
use App\Models\Ticketing;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Kalnoy\Nestedset\Collection;

class TicketingRepository extends BaseRepository implements TicketingRepositoryInterface
{
    /**
     * CategoryRepository constructor.
     *
     * @param Ticketing $model
     */
    public function __construct(Ticketing $model)
    {
        parent::__construct($model);
    }

    /**
     * @inheritDoc
     */
    public function getRootTickets(Request $request): Collection
    {
        $ticketing = $this->model->with('department')->orderByDesc('id')->whereIsRoot();
        if ($request->user()->role != 'admin')
            $ticketing = $ticketing->where('user_id_from', $request->user()->id);
        return $ticketing->get();
    }

    /**
     * @inheritDoc
     */
    public function getTicketChildren(int $ticketId): ?Model
    {
        return $this->model->with(['children'])
            ->where('id', $ticketId)
            ->firstOrFail();
    }

    /**
     * @inheritDoc
     */
    public function findTicketParent(int $ticketId): ?Ticketing
    {
        return $this->model->with(['parent','department'])
            ->where('id', $ticketId)
            ->firstOrFail()
            ->parent;
    }

    /**
     * @inheritDoc
     */
    public function getTicketDescendants($ticketId)
    {
        return $this->model->with(['department','descendants.department'])
            ->where('id', '=', $ticketId)
//            ->get()->toTree();
            ->firstOrFail();
    }

    /**
     * @inheritDoc
     */
    public function getTicketAncestors(int $ticketId): ?Collection
    {
        return $this->model->with(['ancestors','department'])
            ->where('id', $ticketId)
            ->firstOrFail()
            ->ancestors->toTree();
    }

    public function readAll()
    {
        return $this->model->query()->get()->toTree();
    }

    public function getDashboardInformation(Request $request)
    {
        $ticketing=$this->model->query();
        if ($request->has('publisher_id'))
           $ticketing=$ticketing->where('user_id_to',$request->user()->id);
       return [
           "all_ticket"=>$ticketing->count(),
           "progress_ticket"=>$this->progressTicket(),
           "closed_ticket"=>$this->closedTicket(),
           "answered_ticket"=>$this->answeredTicket(),
       ];
    }

    protected function closedTicket()
    {
      return $this->model->query()->where('status',TicketingsEnumStatus::CLOSED()->value)->count();
    }

    protected function progressTicket()
    {
        return  $this->model->query()->where('status',TicketingsEnumStatus::PROGRESS()->value)->count();
    }

    protected function answeredTicket()
    {
        return  $this->model->query()->where('status',TicketingsEnumStatus::ANSWERED()->value)->count();
    }
}
