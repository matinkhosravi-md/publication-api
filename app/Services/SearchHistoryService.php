<?php


namespace App\Services;


use App\Repositories\SearchHistory\SearchHistoryRepository;

class SearchHistoryService extends BaseService
{

    /**
     * SearchHistoryService constructor.
     * @param SearchHistoryRepository $repository
     */
    public function __construct(SearchHistoryRepository $repository)
    {
        parent::__construct($repository);
    }

    public function ShowHistory(int $userId)
    {
        return $this->repository->showHistory($userId);
    }
}
