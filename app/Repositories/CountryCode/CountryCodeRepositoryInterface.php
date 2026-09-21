<?php


namespace App\Repositories\CountryCode;


interface CountryCodeRepositoryInterface
{
    /**
     * @return mixed
     */
    public function showAll();

    /**
     * @param string $code
     * @return mixed
     */
    public function getCodeFromId(string $code);
}
