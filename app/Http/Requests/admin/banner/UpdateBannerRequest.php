<?php

namespace App\Http\Requests\admin\banner;

use App\Enums\StatusBannerEnum;
use App\Enums\TypeBannerEnum;
use Illuminate\Foundation\Http\FormRequest;
use Spatie\Enum\Laravel\Rules\EnumRule;

class UpdateBannerRequest extends FormRequest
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
            'product_id' => ['sometimes', 'numeric', 'exists:products,id'],
            'package_id' => ['sometimes', 'numeric', 'exists:packages,id'],
            'href' => ['sometimes', 'url'],
            'status' => ['sometimes', new EnumRule(StatusBannerEnum::class)],
            'type' => ['sometimes', new EnumRule(TypeBannerEnum::class)],
            'page' => ['sometimes', 'string'],
            'priority' => ['sometimes', 'numeric'],
            'file' => ['sometimes', 'image'],
            'category_id' => ['sometimes', 'integer', 'exists:categories,id'],
            'banner_id' => ['required', 'numeric', 'exists:banners,id'],
        ];
    }
}
