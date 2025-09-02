@extends('layouts.app') {{-- Extend the base layout --}}

@section('title', 'Manage Attendance for ' . $event->name) {{-- Set the page title --}}

@section('content') {{-- Define the content section --}}

    <h1>Manage Attendance for "{{ $event->name }}"</h1>
    <p><strong>Event Date:</strong> {{ $event->date->format('Y-m-d H:i') }}</p>

    <p>Select the members who attended this event.</p>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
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

    {{-- --- Search Form --- --}}
    {{-- This form uses GET method to filter the list without submitting the main attendance form --}}
    <form action="{{ route('attendance.showManualForm', $event->id) }}" method="GET" class="form-inline mb-3">
        <div class="form-group mr-2">
            {{-- Input field for search term, pre-filled with current search query --}}
            <input type="text" class="form-control" name="search" placeholder="Search members..." value="{{ request('search') }}">
        </div>
        <button type="submit" class="btn btn-outline-secondary">Search</button>
        {{-- Add a button to clear the search if a search term is present --}}
        @if(request('search'))
             <a href="{{ route('attendance.showManualForm', $event->id) }}" class="btn btn-outline-danger ml-2">Clear Search</a>
        @endif
    </form>
    {{-- --- End Search Form --- --}}

    <form action="{{ route('attendance.storeManual', $event->id) }}" method="POST">
        @csrf {{-- CSRF protection --}}

        <div class="card mb-3">
            <div class="card-header">
                Members
            </div>
            <div class="card-body" style="max-height: 400px; overflow-y: auto;"> {{-- Make the list scrollable if long --}}
                 @if ($members->count() > 0)
                     <ul class="list-group">
                         @foreach ($members as $member)
                             <li class="list-group-item">
                                 <div class="form-check">
                                     <input class="form-check-input" type="checkbox"
                                            value="{{ $member->id }}"
                                            id="member_{{ $member->id }}"
                                            name="members[]" {{-- Use array notation for multiple checkboxes --}}
                                            {{ in_array($member->id, $existingAttendance) ? 'checked' : '' }}> {{-- Pre-check if already attended --}}
                                     <label class="form-check-label" for="member_{{ $member->id }}">
                                         {{ $member->first_name }} {{ $member->last_name }} ({{ $member->email }})
                                     </label>
                                 </div>
                             </li>
                         @endforeach
                     </ul>
                 @else
                     <p>No members found in the database.</p>
                 @endif
            </div>
        </div>


        <button type="submit" class="btn btn-primary">Save Attendance</button>
         <a href="{{ route('events.show', $event->id) }}" class="btn btn-secondary">Cancel</a>
    </form>

@endsection {{-- End the content section --}}