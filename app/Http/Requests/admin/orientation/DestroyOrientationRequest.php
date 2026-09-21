<?php

namespace App\Http\Requests\admin\orientation;

use Illuminate\Foundation\Http\FormRequest;

class DestroyOrientationRequest extends FormRequest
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
            'orientation_id'=>'required|numeric|exists:orientations,id'
        ];
    }


}
