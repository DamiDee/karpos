@extends('layouts.app')

@section('title', 'Create New Event')

@push('styles')
    <style>
        /* General Body and Text Styling */
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafd; /* Even lighter background for an airy feel */
            color: #344767; /* Primary text color */
            line-height: 1.6;
        }

        /* Consistent Button and Link Styling */
        .btn-primary {
            background-color: #6a1b9a; /* Deep purple */
            border-color: #6a1b9a;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); /* Smoother cubic-bezier */
            box-shadow: 0 4px 8px rgba(106, 27, 154, 0.2);
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            border-radius: 0.65rem;
        }
        .btn-primary:hover {
            background-color: #4a148c;
            border-color: #4a148c;
            box-shadow: 0 6px 12px rgba(106, 27, 154, 0.3);
            transform: translateY(-2px);
        }
        .btn-secondary {
            background-color: #dee2e6; /* Lighter secondary button */
            border-color: #dee2e6;
            color: #495057;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            border-radius: 0.65rem;
        }
        .btn-secondary:hover {
            background-color: #ced4da;
            border-color: #ced4da;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            transform: translateY(-2px);
        }
        a {
            color: #6a1b9a;
            text-decoration: none;
            transition: color 0.2s ease;
        }
        a:hover {
            color: #4a148c;
            text-decoration: underline;
        }

        /* Card Styling (Super Sleek) */
        .summary-card {
            border: none;
            border-radius: 1.5rem; /* Even more rounded corners for extreme softness */
            box-shadow: 0 8px 25px rgba(0,0,0,.06); /* Lighter, more diffused shadow */
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            background-color: #ffffff;
            margin-bottom: 3rem; /* More space below card */
            overflow: hidden;
        }
        .summary-card:hover {
            transform: translateY(-10px); /* More pronounced, but smooth lift on hover */
            box-shadow: 0 12px 35px rgba(0,0,0,.1); /* Enhanced shadow on hover */
        }
        .card-header {
            background-color: #ffffff !important;
            border-bottom: 1px solid #f5f7f9; /* Even lighter, almost invisible border */
            padding: 2rem 3rem; /* Even more generous padding */
            font-weight: 700;
            color: #344767;
            font-size: 1.6rem; /* Slightly larger heading */
        }
        .card-body {
            padding: 3rem; /* More generous padding inside card body */
        }
        .card-footer { /* Not directly used here, but for consistency */
            background-color: #fbfdff;
            border-top: 1px solid #f5f7f9;
            padding: 2rem 3rem;
            display: flex;
            justify-content: flex-end;
            gap: 1.25rem;
        }

        /* Form Control Styling (inputs, selects, textareas) */
        .form-control,
        .form-select {
            background-color: #fdfefe; /* Extremely light background for inputs */
            border: 1px solid #e0e0e0; /* Subtle border by default */
            border-radius: 0.65rem; /* Consistent rounded corners */
            padding: 0.75rem 1.25rem;
            box-shadow: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            color: #344767;
            font-size: 1.0rem;
        }
        .form-control:focus,
        .form-select:focus {
            background-color: #ffffff; /* White background on focus for subtle pop */
            border-color: #6a1b9a; /* Primary color border on focus */
            box-shadow: 0 0 0 0.25rem rgba(106, 27, 154, 0.1); /* Subtle glow */
            transform: translateY(-1px); /* Subtle lift on focus */
        }
        .form-label {
            color: #5c677d; /* Muted label color */
            font-weight: 500;
            margin-bottom: 0.5rem; /* Standard spacing for labels */
        }
        .input-group-text {
            background-color: #f0f2f5; /* Light background for input group addon */
            border: 1px solid #e0e0e0;
            border-left: none; /* No border on the left to merge with input */
            border-radius: 0 0.65rem 0.65rem 0; /* Rounded only on the right */
            color: #5c677d;
            padding: 0.75rem 1.25rem;
        }

        /* Checkbox/Radio Styling */
        .form-check-input {
            border-radius: 0.35rem; /* Slightly rounded checkbox */
            border: 1px solid #ced4da;
            width: 1.15em; /* Match size with bootstrap standards */
            height: 1.15em;
            margin-top: 0.25em;
            vertical-align: top;
            background-color: #fff;
            appearance: none; /* Remove default browser styling */
            -webkit-appearance: none;
            color-adjust: exact;
            background-repeat: no-repeat;
            background-position: center;
            background-size: 65% 65%;
            transition: background-color 0.15s ease-in-out, border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }
        .form-check-input:checked {
            background-color: #6a1b9a; /* Deep purple on check */
            border-color: #6a1b9a;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20'%3e%3cpath fill='none' stroke='%23fff' stroke-linecap='round' stroke-linejoin='round' stroke-width='3' d='m6 10 3 3 6-6'/%3e%3c/svg%3e");
        }
        .form-check-input:focus {
            border-color: #6a1b9a;
            outline: 0;
            box-shadow: 0 0 0 0.25rem rgba(106, 27, 154, 0.25);
        }
        .form-check-label {
            color: #5c677d; /* Muted label color */
            font-size: 0.95rem;
        }


        /* Validation Feedback */
        .is-invalid {
            border-color: #e30000 !important; /* Red border for invalid inputs */
        }
        .invalid-feedback, .text-danger {
            font-size: 0.85em; /* Slightly smaller for compactness */
            color: #e30000 !important;
            margin-top: 0.4rem; /* Reduced margin */
            font-weight: 500;
        }

        /* Alert Styling (Enhanced) */
        .alert {
            border-radius: 1rem;
            padding: 1.5rem 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
        }
        .alert-success {
            background-color: #e6ffed; /* Very light green */
            border-color: #b7e8c3;
            color: #28a745;
        }
        .alert-danger {
            background-color: #fff0f0;
            border-color: #ffcccc;
            color: #cc0000;
        }

        /* Page Header - More Spacious */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 3rem; /* More space below header */
            padding-bottom: 1.25rem; /* More padding below text */
            border-bottom: 1px solid #f5f7f9; /* Lighter border */
        }
        .page-header h1 {
            font-size: 2.5rem; /* Larger, more dominant heading */
            font-weight: 700;
            color: #344767;
        }
    </style>
@endpush

@section('content')
    <div class="container">
        <div class="page-header">
            <h1 class="h2 text-dark">Create New Event</h1>
            <a href="{{ route('events.index') }}" class="btn btn-secondary">
                <i class="fas fa-list me-2"></i> Back to Events
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <h5 class="alert-heading"><i class="fas fa-exclamation-circle me-2"></i>Validation Errors</h5>
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card summary-card">
            <div class="card-body">
                <form action="{{ route('events.store') }}" method="POST">
                    @csrf {{-- CSRF protection --}}

                    <h4 class="mb-4 text-dark"><i class="fas fa-info-circle me-2"></i>Basic Information</h4>

                    <div class="mb-3">
                        <label for="name" class="form-label">Event Name:</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required placeholder="e.g., Sunday Service, Youth Fellowship">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-4"> {{-- Using g-3 for consistent 2-column spacing --}}
                        <div class="col-md-6">
                            <label for="type" class="form-label">Event Type:</label>
                            <input type="text" class="form-control @error('type') is-invalid @enderror" id="type" name="type" value="{{ old('type') }}" placeholder="e.g., Worship, Meeting, Outreach">
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="start_date" class="form-label">Start Date & Time:</label>
                            <input type="datetime-local" class="form-control @error('start_date') is-invalid @enderror" id="start_date" name="start_date" value="{{ old('start_date') }}" required>
                            @error('start_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label">Description:</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4" placeholder="A brief description of the event, its purpose, and what attendees can expect.">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <h4 class="mb-4 text-dark"><i class="fas fa-calendar-alt me-2"></i>Scheduling & Recurrence</h4>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="duration" class="form-label">Duration:</label>
                            <input type="text" class="form-control @error('duration') is-invalid @enderror" id="duration" name="duration" value="{{ old('duration') }}" placeholder="e.g., 90 minutes, 1h 30m, 2 hours">
                            <small class="form-text text-muted">Provide duration in minutes, hours, or "1h 30m" format.</small>
                            @error('duration')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="recurrence_type" class="form-label">Recurrence:</label>
                            <select class="form-select @error('recurrence_type') is-invalid @enderror" id="recurrence_type" name="recurrence_type">
                                <option value="none" {{ old('recurrence_type') == 'none' ? 'selected' : '' }}>Does not recur</option>
                                <option value="daily" {{ old('recurrence_type') == 'daily' ? 'selected' : '' }}>Daily</option>
                                <option value="weekly" {{ old('recurrence_type') == 'weekly' ? 'selected' : '' }}>Weekly</option>
                                <option value="monthly" {{ old('recurrence_type') == 'monthly' ? 'selected' : '' }}>Monthly</option>
                                <option value="yearly" {{ old('recurrence_type') == 'yearly' ? 'selected' : '' }}>Yearly</option>
                            </select>
                            @error('recurrence_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Container for recurrence options that will be shown/hidden --}}
                    <div id="recurrence-options" style="display: none;">
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="recurrence_interval" class="form-label">Repeat Every:</label>
                                <div class="input-group">
                                    <input type="number" class="form-control @error('recurrence_interval') is-invalid @enderror" id="recurrence_interval" name="recurrence_interval" value="{{ old('recurrence_interval', 1) }}" min="1">
                                    <span class="input-group-text" id="interval-unit"></span>
                                    @error('recurrence_interval')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="recurrence_until" class="form-label">Ends On (Optional):</label>
                                <input type="date" class="form-control @error('recurrence_until') is-invalid @enderror" id="recurrence_until" name="recurrence_until" value="{{ old('recurrence_until') }}">
                                @error('recurrence_until')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Recurrence Days options (e.g., for Weekly) --}}
                        <div id="recurrence-days-options" class="mb-4" style="display: none;">
                            <label class="form-label d-block mb-2">Repeat On:</label> {{-- d-block for better spacing --}}
                            <div class="row g-2"> {{-- New row for checkbox layout --}}
                                @php
                                    $daysOfWeek = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
                                    $oldRecurrenceDays = old('recurrence_days', []);
                                @endphp
                                @foreach ($daysOfWeek as $key => $day)
                                    <div class="col-auto"> {{-- col-auto to keep them inline but allow wrapping --}}
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input @error('recurrence_days') is-invalid @enderror" type="checkbox" id="day_{{ $key }}" name="recurrence_days[]" value="{{ $key }}"
                                                    {{ is_array($oldRecurrenceDays) && in_array($key, $oldRecurrenceDays) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="day_{{ $key }}">{{ $day }}</label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            @error('recurrence_days')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div> {{-- End recurrence-options container --}}

                    <h4 class="mb-4 text-dark"><i class="fas fa-users me-2"></i>Group Assignment</h4>

                    <div class="mb-4">
                        <label for="groups" class="form-label">Select Group(s) (Optional):</label>
                        <select name="groups[]" id="groups" class="form-select @error('groups') is-invalid @enderror" multiple>
                            @foreach ($groups as $group)
                                <option value="{{ $group->id }}" {{ in_array($group->id, old('groups', [])) ? 'selected' : '' }}>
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

                    <div class="d-flex justify-content-end gap-3 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-plus-circle me-2"></i> Create Event
                        </button>
                        <a href="{{ route('events.index') }}" class="btn btn-secondary">
                            <i class="fas fa-ban me-2"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts') {{-- Section for page-specific JavaScript --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const recurrenceTypeSelect = document.getElementById('recurrence_type');
        const recurrenceOptionsDiv = document.getElementById('recurrence-options');
        const intervalUnitSpan = document.getElementById('interval-unit');
        const recurrenceDaysOptionsDiv = document.getElementById('recurrence-days-options');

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
                        intervalUnitSpan.textContent = ''; // Should not happen if enum is used correctly
                }

                // Show/hide specific options based on type
                if (selectedType === 'weekly') {
                    recurrenceDaysOptionsDiv.style.display = 'block';
                } else {
                    recurrenceDaysOptionsDiv.style.display = 'none';
                    // TODO: Hide/show options for Monthly/Yearly here if needed in the future
                }
            }
        }

        // Add event listener for when the dropdown value changes
        recurrenceTypeSelect.addEventListener('change', toggleRecurrenceFields);

        // Call the function once on page load to set initial state
        toggleRecurrenceFields();

        // Ensure fields are visible if there were validation errors on recurrence fields
        @if ($errors->hasAny(['duration', 'recurrence_type', 'recurrence_interval', 'recurrence_days', 'recurrence_until', 'groups']))
             document.getElementById('recurrence-options').style.display = 'block';
             // Re-check which specific options should be visible based on old input on error
              const oldRecurrenceType = "{{ old('recurrence_type', 'none') }}";
              if (oldRecurrenceType === 'weekly') {
                   document.getElementById('recurrence-days-options').style.display = 'block';
              }
              // TODO: Add logic for other recurrence types on error if needed
        @endif
    });
</script>
@endsection