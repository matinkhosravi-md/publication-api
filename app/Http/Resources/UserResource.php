<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;

class UserResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'phone' => $this->phone,
            'name' => $this->name,
            'last_name' => $this->last_name,

//            'creators' => $this->whenLoaded('creators', function () {
//                return $this->creators->map(function ($creator) {
//                    return [
//                        'id' => $creator->id,
//                        'name' => $creator->name
//                    ];
//                });
//            }),
        ];
    }

    protected function formatDateTime($date)
    {
        if (is_string($date)) {
            return Carbon::parse($date)->toDateTimeString();
        }

        if ($date instanceof \DateTime || $date instanceof Carbon) {
            return $date->toDateTimeString();
        }

        return $date;
    }
}
