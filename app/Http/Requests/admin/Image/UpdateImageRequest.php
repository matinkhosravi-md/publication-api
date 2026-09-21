<?php

namespace App\Http\Requests\admin\Image;

use Illuminate\Foundation\Http\FormRequest;

class UpdateImageRequest extends FormRequest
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
            'image_id'=>['required','numeric','exists:images,id'],
            'file'=>['required','image','mimes:jpg,bmp,png,jpeg,svg']
        ];
    }
}
