<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;

class ProductResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'price' => (float) $this->price,
            'status' => $this->status,
            'type' => $this->type,
            'book_format' => $this->book_format,
            'user_id' => $this->user_id,
            'created_at' => $this->formatDateTime($this->created_at),
            'updated_at' => $this->formatDateTime($this->updated_at),

            'categories' => $this->whenLoaded('categories', function () {
                return $this->categories->map(function ($category) {
                    return [
                        'id' => $category->id,
                        'name' => $category->name
                    ];
                });
            }),

            'creators' => $this->whenLoaded('creators', function () {
                return $this->creators->map(function ($creator) {
                    return [
                        'id' => $creator->id,
                        'name' => $creator->name
                    ];
                });
            }),

            'tags' => $this->whenLoaded('tags', function () {
                return $this->tags->map(function ($tag) {
                    return [
                        'id' => $tag->id,
                        'name' => $tag->name
                    ];
                });
            }),

            'images' => $this->whenLoaded('images', function () {
                return $this->images->map(function ($image) {
                    return [
                        'id' => $image->id,
                        'path' => $image->path,
                        'url' => asset('storage/' . $image->path)
                    ];
                });
            })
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
