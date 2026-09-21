<?php

namespace App\Http\Requests\annotation;

use App\Enums\AnnotationTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Spatie\Enum\Laravel\Rules\EnumRule;

class StoreAnnotationRequest extends FormRequest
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
            'note'=>['required','string'],
            'episode_id'=>['required','numeric','exists:episodes,id'],
            'type'=>['required',new EnumRule(AnnotationTypeEnum::class)],
            'start_position'=>['required','integer'],
            'end_position'=>['sometimes','integer'],
        ];
    }
}
