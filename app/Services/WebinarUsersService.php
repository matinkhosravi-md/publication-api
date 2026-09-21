<?php

namespace App\Services;

use App\Http\Requests\WebinarUsers\ImportWebinarUsersRequest;
use App\Imports\UsersImport;
use App\Repositories\WebinarUser\WebinarUserRepositoryInterface;
use Maatwebsite\Excel\Facades\Excel;

class WebinarUsersService extends BaseService
{
    protected $webinarUserRepository;

    public function __construct(WebinarUserRepositoryInterface $webinarUserRepository)
    {
        parent::__construct($webinarUserRepository);
    }

    /**
     * @param string $file
     * @return \Maatwebsite\Excel\Excel
     */
    public function import($file): \Maatwebsite\Excel\Excel
    {
        return Excel::import(new UsersImport, $file);
    }

    public function userHasWebinar($email)
    {
        return $this->repository->userHasWebinar($email);
    }

}
