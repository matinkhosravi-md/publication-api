<?php

namespace App\Http\Requests\admin\Advertisement;

use App\Enums\AdvertisementStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use Spatie\Enum\Laravel\Rules\EnumRule;

class AdvertisementUpdateRequest extends FormRequest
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
            'advertisement_id' => ['required', 'numeric', 'exists:advertisements,id'],
            'status' => ['required', new EnumRule(AdvertisementStatusEnum::class)],
            'price' => ['sometimes']
        ];
    }
}
