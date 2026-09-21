<?php

namespace App\Http\Requests\admin\banner;

use App\Enums\StatusBannerEnum;
use App\Enums\TypeBannerEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\RequiredIf;
use Spatie\Enum\Laravel\Rules\EnumRule;

class CreateBannerRequest extends FormRequest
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
            'product_id' => [new RequiredIf($this->type == 'entity' && $this->page == 'homepage_firstBanner' && !$this->has('package_id')), 'numeric', 'exists:products,id'],
            'package_id' => [new RequiredIf($this->type == 'entity' && $this->page == 'homepage_firstBanner' && !$this->has('product_id')), 'numeric', 'exists:packages,id'],
            'href' => [new RequiredIf($this->type == 'link'), 'url'],
            'status' => ['required', new EnumRule(StatusBannerEnum::class)],
            'type' => ['required', new EnumRule(TypeBannerEnum::class)],
            'page' => ['required', 'string'],
            'priority' => ['required', 'numeric'],
            'file' => ['required'],
            'category_id' => [new RequiredIf($this->type == 'entity' && $this->page == 'category_specific'), 'integer', 'exists:categories,id']
        ];
    }
}
