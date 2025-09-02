<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateGroupMembersRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Authorization for syncing group members (e.g., only admins or group leaders)
        return true; // Placeholder - implement proper auth later
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // The 'members' field is an array, and each item in the array
            // should exist as an 'id' in the 'members' table.
            'members' => 'nullable|array', // The 'members' field can be null or an array
            'members.*' => 'exists:members,id', // Each item in the 'members' array must exist in the members table
        ];
    }
}