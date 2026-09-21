<?php


namespace App\Repositories\CountryCode;


use App\Models\CountryCode;
use App\Repositories\BaseRepository;

class CountryCodeRepository extends BaseRepository implements CountryCodeRepositoryInterface
{
    /**
     * CountryCodeRepository constructor.
     * @param CountryCode $model
     */
    public function __construct(CountryCode $model)
    {
        parent::__construct($model);
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function showAll()
    {
        return $this->model->query()->get();
    }

    /**
     * @param string $code
     * @return \Illuminate\Database\Eloquent\HigherOrderBuilderProxy|mixed
     */
    public function getCodeFromId(string $code)
    {
        return $this->model->query()->where('code' , $code)->first()->id;
    }
}
