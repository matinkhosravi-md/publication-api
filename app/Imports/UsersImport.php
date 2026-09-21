<?php

namespace App\Imports;

use App\Models\WebinarUser;
use Illuminate\Database\Eloquent\Model;
use Maatwebsite\Excel\Concerns\ToModel;

class UsersImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return Model|WebinarUser|null
    */
    public function model(array $row): Model|WebinarUser|null
    {
        return new WebinarUser([
            'name' => $row[0],
            'email' => $row[1],
            'webinar_id' => $row[2],
        ]);
    }
}
