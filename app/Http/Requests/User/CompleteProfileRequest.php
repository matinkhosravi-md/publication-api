<?php

namespace App\Http\Requests\User;

use App\Enums\GenderTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Spatie\Enum\Laravel\Rules\EnumRule;

class CompleteProfileRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
            'email' => ['sometimes', 'string', 'email', Rule::unique('users')->ignore(auth()->id())],
            'date_of_birth' => ['required'],
            'gender' => ['required', new EnumRule(GenderTypeEnum::class)],
            'file' => ['nullable']
        ];
    }
}
