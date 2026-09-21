<?php

namespace App\Http\Requests\admin\episode;

use App\Enums\ProductTypeEnum;
use App\Rules\TmpFileExists;
use Illuminate\Foundation\Http\FormRequest;
use Spatie\Enum\Laravel\Rules\EnumRule;

class UpdateEpisodeRequest extends FormRequest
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
            'course_id'=>['sometimes','numeric','exists:courses,id'],
            'episode_number'=>['sometimes','numeric'],
            'type'=>['sometimes',new EnumRule(ProductTypeEnum::class)],
            'title'=>['sometimes','string','max:255'],
            'description'=>['sometimes','string'],
            'filename'=>['sometimes',new TmpFileExists],
            'episode_id'=>['required','numeric','exists:episodes,id']
        ];
    }
}
