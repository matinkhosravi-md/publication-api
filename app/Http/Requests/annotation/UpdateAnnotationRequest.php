<?php

namespace App\Http\Requests\annotation;

use App\Enums\AnnotationTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Spatie\Enum\Laravel\Rules\EnumRule;

class UpdateAnnotationRequest extends FormRequest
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
            'note'=>['sometimes','string'],
            'type'=>['sometimes',new EnumRule(AnnotationTypeEnum::class)],
            'start_position'=>['sometimes','integer'],
            'end_position'=>['sometimes','integer'],
            'annotation_id'=>['required','numeric','exists:annotations,id']
        ];
    }
}
