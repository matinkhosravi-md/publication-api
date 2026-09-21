<?php

namespace App\Http\Requests\admin\Subscription;

use App\Enums\SubscriptionDurationEnum;
use Illuminate\Foundation\Http\FormRequest;
use Spatie\Enum\Laravel\Rules\EnumRule;

class UpdateSubscriptionRequest extends FormRequest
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
            'id' => ['required', 'numeric', 'exists:subscriptions,id'],
            'name'=> ['sometimes', 'string'],
            'description'=> ['sometimes', 'string'],
            'price'=> ['sometimes', 'numeric'],
            'duration' => ['sometimes','numeric'],
            'discount' => ['sometimes','numeric'],
            'file' => ['sometimes', 'image'],
            'hex_color' => ['sometimes', 'string'],
        ];
    }
}
