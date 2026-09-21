<?php

namespace App\Http\Requests\product;

use Illuminate\Foundation\Http\FormRequest;

class RecommendedProductsRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'n' => [
                'sometimes',
                'integer',
                'min:1',
                'max:' . (int) $this->configured('recommendations.endpoint.max_limit', 100),
            ],
        ];
    }

    public function limit(): int
    {
        return (int) $this->input('n', $this->configured('recommendations.endpoint.default_limit', 5));
    }

    private function configured(string $key, $default)
    {
        return function_exists('config') ? config($key, $default) : $default;
    }
}