<?php

namespace App\Http\Requests\admin\episode;

use App\Enums\ProductTypeEnum;
use App\Rules\TmpFileExists;
use Illuminate\Foundation\Http\FormRequest;
use Spatie\Enum\Laravel\Rules\EnumRule;

class StoreEpisodeRequest extends FormRequest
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
            'course_id'=>['required','numeric','exists:courses,id'],
            'episode_number'=>['required','numeric'],
            'type'=>['required',new EnumRule(ProductTypeEnum::class)],
            'title'=>['required','string','max:255'],
            'filename'=>['required',new TmpFileExists],
            'description'=>['sometimes','string']
        ];
    }
}
