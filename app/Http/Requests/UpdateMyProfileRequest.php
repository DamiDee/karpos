<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth; // Import Auth facade
use Illuminate\Validation\Rule; // Import Rule for unique validation


class UpdateMyProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // A user can only update their own profile if they are logged in
        // AND linked to a member profile.
        $loggedInUser = Auth::user();

        if (!$loggedInUser || !$loggedInUser->member) {
            return false; // Not authorized if not logged in or not linked to a member
        }

        // The user is authorized if they are trying to update *their* linked member profile.
        // Since the route is '/my-profile' and doesn't have a member ID parameter,
        // we implicitly know they are trying to update their own linked profile.
        // We just need to ensure they *are* linked to *a* member.
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // Get the logged-in member's ID to ignore it in unique email checks
        $memberId = Auth::user()->member->id ?? null;

        return [
            // Define validation rules only for fields members are allowed to edit
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            // If you allow email editing, you need a unique rule, ignoring the current member's email
            // For now, email is read-only in the form, so we might not validate it here,
            // or make it nullable/sometimes if the field is sent but should be ignored.
            // If it's read-only, it shouldn't be in $fillable or validated.
            'phone_number' => ['nullable', 'string', 'max:20'],
            // Add rules for other fields you allow members to edit (e.g., address fields)
            // 'address' => ['nullable', 'string', 'max:255'],
            // 'city' => ['nullable', 'string', 'max:255'],
            // 'state' => ['nullable', 'string', 'max:255'],
            // 'country' => ['nullable', 'string', 'max:255'],

            // IMPORTANT: Do NOT include rules for fields members should NOT edit (e.g., status, join_date, is_admin)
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
            // Custom messages if needed
        ];
    }
}