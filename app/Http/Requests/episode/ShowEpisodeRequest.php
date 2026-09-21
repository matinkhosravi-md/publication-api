<?php

namespace App\Http\Requests\episode;

use Illuminate\Foundation\Http\FormRequest;

class ShowEpisodeRequest extends FormRequest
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
            'episode_id'=>['required','numeric','exists:episodes,id']
        ];
    }
}
