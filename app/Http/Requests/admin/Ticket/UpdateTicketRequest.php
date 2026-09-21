<?php

namespace App\Http\Requests\admin\Ticket;

use App\Enums\TicketingsEnumStatus;
use App\Enums\TicketingSubjectEnum;
use Illuminate\Foundation\Http\FormRequest;
use Spatie\Enum\Laravel\Rules\EnumRule;

class UpdateTicketRequest extends FormRequest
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
            "title" => ['sometimes', 'string'],
            'text' => ['sometimes', 'string'],
            "department_id" => ['sometimes', 'numeric', 'exists:departments,id'],
            "parent_id" => ['sometimes', 'numeric', 'exists:ticketings,id'],
            "ticket_id" => ['required', 'numeric', 'exists:ticketings,id'],
            "subject" => ['sometimes', new EnumRule(TicketingSubjectEnum::class)],
            "status" => ['sometimes', new EnumRule(TicketingsEnumStatus::class)]
        ];
    }
}
