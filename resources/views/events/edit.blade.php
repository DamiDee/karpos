@extends('layouts.app')

@section('title', 'Edit Event: ' . $event->name)

@section('content')

    <h1>Edit Event: {{ $event->name }}</h1>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- The form action points to the update route for this specific event --}}
    <form action="{{ route('events.update', $event->id) }}" method="POST">
        @csrf {{-- CSRF protection --}}
        @method('PUT') {{-- Spoof PUT request for updates --}}

        <div class="mb-3">
            <label for="name" class="form-label">Event Name:</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $event->name) }}" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="type" class="form-label">Event Type:</label>
            <input type="text" class="form-control @error('type') is-invalid @enderror" id="type" name="type" value="{{ old('type', $event->type) }}">
            @error('type')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="start_date" class="form-label">Start Date & Time:</label>
            {{-- Format the existing start_date for datetime-local input (YYYY-MM-DDTHH:mm) --}}
            <input type="datetime-local" class="form-control @error('start_date') is-invalid @enderror" id="start_date" name="start_date" value="{{ old('start_date', $event->start_date ? $event->start_date->format('Y-m-d\TH:i') : '') }}" required>
            @error('start_date')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description:</label>
            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description', $event->description) }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- --- New Fields for Duration and Recurrence --- --}}

        <div class="mb-3">
            <label for="duration" class="form-label">Duration:</label>
             {{-- Change type from number to text --}}
             {{-- When editing, display the existing duration (in minutes) or old input --}}
            <input type="text" class="form-control @error('duration') is-invalid @enderror" id="duration" name="duration" value="{{ old('duration', $event->duration) }}" placeholder="e.g., 90, 1h 30m, 1.5 hours">
             @error('duration')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>


        <div class="mb-3">
            <label for="recurrence_type" class="form-label">Recurrence:</label>
            <select class="form-select @error('recurrence_type') is-invalid @enderror" id="recurrence_type" name="recurrence_type">
                <option value="none" {{ old('recurrence_type', $event->recurrence_type) == 'none' ? 'selected' : '' }}>Does not recur</option>
                <option value="daily" {{ old('recurrence_type', $event->recurrence_type) == 'daily' ? 'selected' : '' }}>Daily</option>
                <option value="weekly" {{ old('recurrence_type', $event->recurrence_type) == 'weekly' ? 'selected' : '' }}>Weekly</option>
                <option value="monthly" {{ old('recurrence_type', $event->recurrence_type) == 'monthly' ? 'selected' : '' }}>Monthly</option>
                <option value="yearly" {{ old('recurrence_type', $event->recurrence_type) == 'yearly' ? 'selected' : '' }}>Yearly</option>
            </select>
            @error('recurrence_type')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Container for recurrence options that will be shown/hidden --}}
        <div id="recurrence-options" style="display: none;">

            <div class="mb-3">
                <label for="recurrence_interval" class="form-label">Repeat Every:</label>
                <div class="input-group">
                     <input type="number" class="form-control @error('recurrence_interval') is-invalid @enderror" id="recurrence_interval" name="recurrence_interval" value="{{ old('recurrence_interval', $event->recurrence_interval ?? 1) }}" min="1"> {{-- Use ?? 1 for default if null --}}
                     <span class="input-group-text" id="interval-unit"></span>
                      @error('recurrence_interval')
                         <div class="invalid-feedback">{{ $message }}</div>
                     @enderror
                </div>
            </div>

            {{-- Recurrence Days options (e.g., for Weekly) --}}
            <div id="recurrence-days-options" class="mb-3" style="display: none;">
                <label class="form-label">Repeat On:</label>
                 <div>
                    {{-- Checkboxes for days of the week (0=Sun, 1=Mon, ..., 6=Sat) --}}
                    @php
                        $daysOfWeek = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
                         // Get existing recurrence_days from event or old input
                        $existingRecurrenceDays = old('recurrence_days', $event->recurrence_days ?? []);
                    @endphp
                    @foreach ($daysOfWeek as $key => $day)
                         <div class="form-check form-check-inline">
                            <input class="form-check-input @error('recurrence_days') is-invalid @enderror" type="checkbox" id="day_{{ $key }}" name="recurrence_days[]" value="{{ $key }}"
                                    {{ is_array($existingRecurrenceDays) && in_array($key, $existingRecurrenceDays) ? 'checked' : '' }}> {{-- Check against existing data or old input --}}
                            <label class="form-check-label" for="day_{{ $key }}">{{ $day }}</label>
                         </div>
                    @endforeach
                    {{-- Error message for recurrence_days array --}}
                     @error('recurrence_days')
                         <div class="text-danger mt-1" style="font-size: 0.875em;">{{ $message }}</div>
                     @enderror
                 </div>
            </div>


            <div class="mb-3">
                <label for="recurrence_until" class="form-label">Ends On (Optional):</label>
                 {{-- Format the existing recurrence_until for date input (YYYY-MM-DD) --}}
                <input type="date" class="form-control @error('recurrence_until') is-invalid @enderror" id="recurrence_until" name="recurrence_until" value="{{ old('recurrence_until', $event->recurrence_until ? $event->recurrence_until->format('Y-m-d') : '') }}">
                 @error('recurrence_until')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

        </div> {{-- End recurrence-options container --}}

        {{-- --- End New Fields --- --}}

        ---

        {{-- NEW: Groups multi-select dropdown --}}
        <div class="mb-4">
            <label for="groups" class="form-label">Groups:</label>
            <select name="groups[]" id="groups" class="form-control @error('groups') is-invalid @enderror" multiple>
                @php
                    // Get the IDs of groups currently associated with this event
                    $eventGroupIds = $event->groups->pluck('id')->toArray();
                    // Combine with old input for form re-population on validation error
                    $selectedGroups = old('groups', $eventGroupIds);
                @endphp
                @foreach ($groups as $group)
                    <option value="{{ $group->id }}" {{ in_array($group->id, $selectedGroups) ? 'selected' : '' }}>
                        {{ $group->name }}
                    </option>
                @endforeach
            </select>
            <small class="form-text text-muted">Hold Ctrl (Windows) or Command (Mac) to select multiple groups.</small>
            @error('groups')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            @error('groups.*') {{-- For individual group ID validation errors --}}
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Update Event</button>
        <a href="{{ route('events.show', $event->id) }}" class="btn btn-secondary">Cancel</a>
    </form>

@endsection

@section('scripts') {{-- Section for page-specific JavaScript --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const recurrenceTypeSelect = document.getElementById('recurrence_type');
        const recurrenceOptionsDiv = document.getElementById('recurrence-options');
        const intervalUnitSpan = document.getElementById('interval-unit');
        const recurrenceDaysOptionsDiv = document.getElementById('recurrence-days-options');
        // Add references to other recurrence option divs/fields here if you add more

        function toggleRecurrenceFields() {
            const selectedType = recurrenceTypeSelect.value;

            if (selectedType === 'none') {
                recurrenceOptionsDiv.style.display = 'none';
            } else {
                recurrenceOptionsDiv.style.display = 'block';

                // Update the interval unit text
                switch (selectedType) {
                    case 'daily':
                        intervalUnitSpan.textContent = 'Days';
                        break;
                    case 'weekly':
                        intervalUnitSpan.textContent = 'Weeks';
                        break;
                    case 'monthly':
                        intervalUnitSpan.textContent = 'Months';
                        break;
                    case 'yearly':
                        intervalUnitSpan.textContent = 'Years';
                        break;
                    default:
                        intervalUnitSpan.textContent = '';
                }

                // Show/hide specific options based on type
                if (selectedType === 'weekly') {
                    recurrenceDaysOptionsDiv.style.display = 'block';
                } else {
                    recurrenceDaysOptionsDiv.style.display = 'none';
                    // TODO: Hide/show options for Monthly/Yearly here
                }
            }
        }

        recurrenceTypeSelect.addEventListener('change', toggleRecurrenceFields);

        // Call the function once on page load to set initial state based on existing data or old input
        toggleRecurrenceFields();

        // Ensure fields are visible if there were validation errors or existing data on load
        @if ($errors->hasAny(['duration', 'recurrence_type', 'recurrence_interval', 'recurrence_days', 'recurrence_until', 'groups']) || $event->recurrence_type !== 'none')
             document.getElementById('recurrence-options').style.display = 'block';
             // Re-check which specific options should be visible based on old input or existing data on error/load
              const currentRecurrenceType = "{{ old('recurrence_type', $event->recurrence_type ?? 'none') }}"; // Use $event->recurrence_type
              if (currentRecurrenceType === 'weekly') {
                   document.getElementById('recurrence-days-options').style.display = 'block';
              }
              // TODO: Add logic for other recurrence types on error/load
        @endif

    });
</script>
@endsection