<?php

namespace App\Http\Requests\admin\episode;

use App\Enums\ProductTypeEnum;
use App\Rules\TmpFileExists;
use Illuminate\Foundation\Http\FormRequest;
use Spatie\Enum\Laravel\Rules\EnumRule;

class UploadFileForEpisodeRequest extends FormRequest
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
            'episode_id' => ['required', 'numeric', 'exists:episodes,id'],
            'type' => ['required', 'string', new EnumRule(ProductTypeEnum::class)],
            'filename' => ['required', new TmpFileExists],
            'product_id'=>['required','numeric','exists:products,id']
        ];
    }
}
