<?php

namespace App\Http\Requests\admin\Notification;

use Illuminate\Foundation\Http\FormRequest;

class StoreNotificationRequest extends FormRequest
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
            // لیست آی‌دی کاربران
            'user_ids'      => ['required', 'array'],
            'user_ids.*'    => ['integer', 'exists:users,id'],

            // متن نوتیفیکیشن
            'title'         => ['required', 'string', 'max:255'],
            'message'       => ['required', 'string'],

            // مقصد نوتیفیکیشن (مثلا route name یا type)
            'destination'   => ['nullable', 'string', 'max:255'],

            // آرگومان‌های مقصد (مثلا برای route parameters)
            'args'          => ['nullable', 'array'],

            // فایل ضمیمه (اگر داشته باشید)
            'file'          => ['nullable', 'file'], // می‌تونی mimes / max هم اضافه کنی

            // اولویت
            'priority'      => ['nullable', 'in:low,normal,high'],
        ];
    }

}
