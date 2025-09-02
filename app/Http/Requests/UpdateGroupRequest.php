<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule; // Import Rule

class UpdateGroupRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Authorization for updating groups
        return true; // Placeholder - implement proper auth later
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // Get the group ID from the route parameters
        $groupId = $this->route('group')->id;

        return [
            // Ignore the current group's name when checking for uniqueness
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('groups', 'name')->ignore($groupId),
            ],
            'description' => 'nullable|string',
            'group_type' => 'nullable|string|max:255',
        ];
    }
}