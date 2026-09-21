<?php

namespace App\Http\Requests\admin\user;

use App\Enums\GenderTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Spatie\Enum\Laravel\Rules\EnumRule;

class UpdateUserRequest extends FormRequest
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
            'name' => ['sometimes', 'string', 'max:255'],
            'user_id'=>['required','numeric','exists:users,id'],
            'email' => ['sometimes', 'string', 'email', 'unique:users,email,'.$this->input('user_id')],
            'date_of_birth' => ['sometimes', 'string'],
            'gender' => ['sometimes', new EnumRule(GenderTypeEnum::class)],
            'file' => ['sometimes','image'],

        ];
    }
}
