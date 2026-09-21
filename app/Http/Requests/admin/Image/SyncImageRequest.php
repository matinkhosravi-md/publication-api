<?php

namespace App\Http\Requests\admin\Image;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SyncImageRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'image_ids' => ['required', 'array', 'exists:images,id'],
            'type' => ['required', Rule::in('package', 'product', 'publisher')],
            'product_id' => ['numeric', 'exists:products,id', 'required_if:type,product',
                Rule::unique('product_has_images')->where(function ($query) {
                    return $query->whereIn('image_id', $this->input('image_ids'))
                        ->where('product_id', $this->input('product_id'));
            }),
                ],
            'package_id' => ['numeric', 'exists:packages,id', 'required_if:type,package',
                Rule::unique('package_has_images')->where(function ($query) {
                    return $query->whereIn('image_id', $this->input('image_ids'))
                        ->where('package_id', $this->input('package_id'));
                }),
                ],
            'publisher_id' => ['numeric', 'exists:publishers,id', 'required_if:type,publisher',
                Rule::unique('publisher_has_images')->where(function ($query) {
                    return $query->whereIn('image_id', $this->input('image_ids'))
                        ->where('publisher_id', $this->input('publisher_id'));
                }),
                ]
        ];
    }
}
