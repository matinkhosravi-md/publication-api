<?php

namespace App\Http\Requests\admin\Ticket;

use App\Enums\TicketingsEnumStatus;
use App\Enums\TicketingSubjectEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\RequiredIf;
use Spatie\Enum\Laravel\Rules\EnumRule;

class StoreTicketRequest extends FormRequest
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
            "title" => ['required', 'string'],
            'text' => ['required', 'string'],
            "department_id" => ['required', 'numeric', 'exists:departments,id'],
            "parent_id" => ['sometimes', 'numeric', 'exists:ticketings,id'],
            "subject" => ['required', new EnumRule(TicketingSubjectEnum::class)],
            "status" => [new EnumRule(TicketingsEnumStatus::class)],
            'file'=>['sometimes'],
        ];
    }
}
