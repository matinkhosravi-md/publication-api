<?php

namespace App\Http\Requests\User;

use App\Enums\GenderTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Spatie\Enum\Laravel\Rules\EnumRule;

class EditProfileRequest extends FormRequest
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
            'name' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'string', 'email',Rule::unique('users')->ignore(auth()->id())],
            'date_of_birth' => ['nullable' , 'date_format:Y/m/d'],
            'gender' => ['nullable',new EnumRule(GenderTypeEnum::class)],
            'file' => ['nullable']
        ];
    }
}
