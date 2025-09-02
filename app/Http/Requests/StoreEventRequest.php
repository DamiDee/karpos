<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;


class StoreEventRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Only allow admins to create events
        return Auth::check() && Auth::user()->is_admin;
    }


    protected function prepareForValidation(): void
    {
        // Parse the duration string into minutes before validation
        $this->merge([
            'duration' => $this->parseDurationToMinutes($this->input('duration')),
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
   public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'type' => ['nullable', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'description' => ['nullable', 'string'],

            // --- Updated Validation Rule for Duration ---
            'duration' => ['nullable', 'integer', 'min:1'],
            // --- End Updated Validation Rule ---

            'recurrence_type' => ['required', 'in:none,daily,weekly,monthly,yearly'],

            'recurrence_interval' => [
                Rule::requiredIf($this->input('recurrence_type') !== 'none'),
                'nullable',
                'integer',
                'min:1'
            ],

            'recurrence_days' => [
                Rule::requiredIf($this->input('recurrence_type') === 'weekly'),
                'nullable',
                'array',
            ],
             'recurrence_days.*' => [
                 'integer',
                  'between:0,6',
             ],

            'recurrence_until' => [
                 'nullable',
                 'date',
                 'after_or_equal:start_date',
             ],
            // --- NEW: Validation rules for groups ---
            'groups' => ['nullable', 'array'],
            'groups.*' => ['exists:groups,id'],
            // --- END NEW ---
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
             'duration.integer' => 'The duration must be a valid number of minutes after parsing (e.g., 90, 1h 30m).',
             'duration.min' => 'The duration must be at least 1 minute.',
             'recurrence_interval.required_if' => 'The recurrence interval is required for recurring events.',
             'recurrence_days.required_if' => 'Please select at least one day for weekly recurrence.',
              'recurrence_days.array' => 'The selected days format is invalid.',
             'recurrence_days.*.integer' => 'Invalid day selected.',
             'recurrence_days.*.between' => 'Invalid day value selected.',
             'recurrence_until.date' => 'The recurrence end date must be a valid date.',
             'recurrence_until.after_or_equal' => 'The recurrence end date must be on or after the start date.',
             // --- NEW: Custom message for groups ---
             'groups.*.exists' => 'One or more selected groups do not exist.',
             // --- END NEW ---
         ];
     }

     private function parseDurationToMinutes(?string $durationString): ?int
    {
        if (empty($durationString)) {
            return null; // Duration is nullable
        }

        // Trim whitespace and convert to lowercase
        $durationString = Str::lower(trim($durationString));

        // Case 1: Simple number (assumed minutes)
        if (is_numeric($durationString)) {
            return (int) $durationString;
        }

        $totalMinutes = 0;

        // Case 2: Parse "X hours Y minutes" or "Xh Ym" formats
        // Look for hours (h, hr, hours) and minutes (m, min, mins, minutes)
        $hoursMatch = preg_match('/(\d+(\.\d+)?)\s*(h|hr|hours)/', $durationString, $hoursMatches);
        $minutesMatch = preg_match('/(\d+)\s*(m|min|mins|minutes)/', $durationString, $minutesMatches);

        if ($hoursMatch) {
            $totalMinutes += (int) ($hoursMatches[1] * 60);
        }

        if ($minutesMatch) {
             $totalMinutes += (int) $minutesMatches[1];
        }

        // If we found any matches and the total minutes is > 0
        if (($hoursMatch || $minutesMatch) && $totalMinutes > 0) {
             return $totalMinutes;
        }


        // If none of the above formats matched or resulted in 0 minutes, it's invalid
        // Return null or 0, depending on desired strictness. Returning 0 might pass min:1 validation.
        // Let's return null if parsing failed or resulted in 0, so the validation rule can handle it.
        return null;
    }

}