<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreAnnouncementRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Only allow admins to create/update announcements
        return Auth::check() && Auth::user()->is_admin;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'scheduled_at' => ['nullable', 'date', 'after_or_equal:now'], // Can be null (send immediately) or future
            'target_audience' => ['required', 'string', 'in:all,groups'],
            'groups' => ['array', 'nullable', 'required_if:target_audience,groups'], // Array of group IDs if target_audience is 'groups'
            'groups.*' => ['exists:groups,id'], // Each ID must exist in the groups table
        ];
    }
}
