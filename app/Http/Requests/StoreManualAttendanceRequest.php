<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth; // Import Auth facade
use Illuminate\Validation\Rule; // Import Rule for validation


class StoreManualAttendanceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Only administrators can store manual attendance
        return Auth::check() && Auth::user()->is_admin;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'members' => ['nullable', 'array'], // The 'members' input should be an array (can be empty if no one attended)
            'members.*' => [ // Validate each item within the 'members' array
                'integer', // Each item should be an integer (a member ID)
                 Rule::exists('members', 'id'), // Ensure the member ID exists in the 'members' table
            ],
        ];
    }

    /**
     * Get custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'members.array' => 'The selected attendees format is invalid.',
            'members.*.integer' => 'An invalid attendee ID was submitted.',
            'members.*.exists' => 'One or more selected attendees do not exist.',
        ];
    }
}