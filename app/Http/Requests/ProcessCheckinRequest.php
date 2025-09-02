<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth; // Import Auth facade

class ProcessCheckinRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // The user must be logged in to process check-in
        return Auth::check(); // This is also handled by the 'auth' middleware on the route
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // Validate that the submitted user_id matches the ID of the currently authenticated user
            // and that a user with this ID exists.
            'user_id' => [
                'required',
                'integer',
                'exists:users,id',
                 // Optional: Add a rule to ensure the submitted user_id matches the authenticated user's ID
                 function ($attribute, $value, $fail) {
                     if (Auth::id() != $value) {
                         $fail('The submitted user ID does not match the logged in user.');
                     }
                 },
            ],
        ];
    }
}