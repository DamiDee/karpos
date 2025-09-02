<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreGroupRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Authorization for creating groups (e.g., only admins or ministry leaders)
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
            'name' => 'required|string|unique:groups|max:255', // Group names should be unique
            'description' => 'nullable|string',
            'group_type' => 'nullable|string|max:255', // e.g., 'Ministry', 'Age Group'
        ];
    }
}