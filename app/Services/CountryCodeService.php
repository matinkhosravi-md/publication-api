<?php


namespace App\Services;


use App\Repositories\CountryCode\CountryCodeRepositoryInterface;
use Illuminate\Http\Request;

class CountryCodeService extends BaseService
{
    /**
     * CountryCodeService constructor.
     * @param CountryCodeRepositoryInterface $repository
     */
    public function __construct(CountryCodeRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    /**
     * @return mixed
     */
    public function index()
    {
        return $this->repository->showAll();
    }

    /**
     * @param string $code
     * @return mixed
     */
    public function getIdCountryCode(string $code)
    {
        return $this->repository->getCodeFromId($code);
    }
}
