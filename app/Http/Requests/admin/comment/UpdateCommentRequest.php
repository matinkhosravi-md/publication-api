<?php

namespace App\Http\Requests\admin\comment;

use App\Enums\CommentStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use Spatie\Enum\Laravel\Rules\EnumRule;

class UpdateCommentRequest extends FormRequest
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
            'comment_id' => ['required', 'numeric', 'exists:comments,id'],
            'status'=>['required',new EnumRule(CommentStatusEnum::class)]
        ];
    }
}
