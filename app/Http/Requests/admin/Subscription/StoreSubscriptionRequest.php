<?php

namespace App\Http\Requests\admin\Subscription;

use Illuminate\Foundation\Http\FormRequest;

class StoreSubscriptionRequest extends FormRequest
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
            'name' => ['required', 'string'],
            'description' => ['sometimes', 'string'],
            'price' => ['required', 'numeric'],
            'duration' => ['required', 'numeric'],
            'discount' => ['required', 'numeric'],
            'file' => ['required', 'image'],
            'hex_color' => ['required', 'string'],
        ];
    }
}
