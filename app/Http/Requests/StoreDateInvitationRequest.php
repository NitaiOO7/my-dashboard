<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDateInvitationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'forever_response' => ['required', Rule::in(['yes', 'no'])],
            'date_type' => ['required', Rule::in(['dinner', 'lunch'])],
            'preferred_date' => ['required', 'date'],
            'preferred_time' => ['required', 'string', 'max:50'],
            'dining_preference' => ['required', 'string', 'max:150'],
            'guest_name' => ['nullable', 'string', 'max:100'],
            'message' => ['nullable', 'string', 'max:1500'],
        ];
    }

    public function messages(): array
    {
        return [
            'preferred_date.required' => 'Please pick a preferred date for our little celebration.',
            'preferred_time.required' => 'Please choose a preferred time.',
            'dining_preference.required' => 'Please choose what kind of meal or spot sounds nicest.',
        ];
    }
}
