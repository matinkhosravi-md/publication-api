<?php

namespace App\Http\Requests\admin\transfer;

use App\Enums\StatusTransferEnum;
use Illuminate\Foundation\Http\FormRequest;
use Spatie\Enum\Laravel\Rules\EnumRule;

class StoreTransferRequest extends FormRequest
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
            'title'=>['required','string','max:255'],
            'description'=>['sometimes','string'],
            'price'=>['required'],
            'file'=>['sometimes','image'],
            'status'=>['sometimes',new EnumRule(StatusTransferEnum::class)],
        ];
    }
}
