@extends('layouts.app') {{-- Extend the base layout --}}

@section('title', 'Event Details: ' . $event->name) {{-- Set the page title --}}

@section('content') {{-- Define the content section --}}

    <h1>Event Details: {{ $event->name }}</h1>

    <div class="card">
        <div class="card-header">
            {{ $event->name }}
        </div>
        <div class="card-body">
            <p><strong>Type:</strong> {{ $event->type ?? 'N/A' }}</p>
            <p><strong>Date & Time:</strong> {{ $event->start_date?->format('Y-m-d H:i') ?? 'N/A' }}</p>
            <p><strong>Description:</strong> {{ $event->description ?? 'N/A' }}</p>

            {{-- NEW: Display Duration and Recurrence Details --}}
            @if ($event->duration)
                <p><strong>Duration:</strong> {{ $event->duration }} minutes</p>
            @endif

            @if ($event->recurrence_type !== 'none')
                <p><strong>Recurrence:</strong> {{ ucfirst($event->recurrence_type) }}
                    @if ($event->recurrence_interval)
                        every {{ $event->recurrence_interval }} {{ Str::plural($event->recurrence_type, $event->recurrence_interval) }}
                    @endif
                    @if ($event->recurrence_type === 'weekly' && !empty($event->recurrence_days))
                        on {{ implode(', ', array_map(function($day) {
                            // Ensure recurrence_days is decoded if stored as JSON string
                            $days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
                            return $days[$day];
                        }, is_array($event->recurrence_days) ? $event->recurrence_days : json_decode($event->recurrence_days ?? '[]', true))) }}
                    @endif
                    @if ($event->recurrence_until)
                        until {{ $event->recurrence_until->format('F d, Y') }}
                    @endif
                </p>
            @endif
            {{-- END NEW: Duration and Recurrence Details --}}

            {{-- NEW: Display Associated Groups --}}
            <div class="mb-3">
                <strong>Associated Groups:</strong>
                @if ($event->groups->isNotEmpty())
                    <ul>
                        @foreach ($event->groups as $group)
                            <li>{{ $group->name }}</li>
                        @endforeach
                    </ul>
                @else
                    <p>No groups associated with this event.</p>
                @endif
            </div>
            {{-- END NEW: Display Associated Groups --}}

            <h5 class="mt-4">Attendees:</h5>
            @if ($event->attendanceRecords->count() > 0)
                <table class="table table-striped"> {{-- Added table-striped for better readability --}}
                    <thead>
                        <tr>
                            <th>Member Name</th>
                            <th>Check-in Time</th>
                            
                            <th>Method</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($event->attendanceRecords as $attendance)
                            <tr>
                                <td>
                                     @if ($attendance->member && $attendance->member->user)
                                        <a href="{{ route('members.show', $attendance->member->id) }}">
                                            {{ $attendance->member->user->name }}
                                        </a>
                                    @else
                                        Member Not Found (ID: {{ $attendance->member_id }})
                                    @endif
                                </td>
                                <td>{{ $attendance->attended_at ? $attendance->attended_at->format('Y-m-d H:i:s') : 'N/A' }}</td>
                                <td>{{ $attendance->check_in_method ?? 'N/A' }}</td>
                                <td>{{ $attendance->notes ?? 'N/A' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p>No attendance records for this event yet.</p>
            @endif

        </div> {{-- End card-body --}}
        <div class="card-footer">
             {{-- Back to list link --}}
             <a href="{{ route('events.index') }}" class="btn btn-secondary">Back to List</a>

             {{-- Only show admin actions if user is logged in AND is admin --}}
             @auth
                @if (Auth::user()->is_admin)
                    <a href="{{ route('events.edit', $event->id) }}" class="btn btn-warning">Edit Event</a>

                    {{-- Link to Manual Attendance Management (Admin only) --}}
                     <a href="{{ route('attendance.showManualForm', $event->id) }}" class="btn btn-primary">Manage Attendance</a>


                    <form action="{{ route('events.destroy', $event->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this event?')">Delete</button>
                    </form>
                @endif
             @endauth

             {{-- Keep Check-in button visible to any authenticated user --}}
             @auth
                 <a href="{{ route('attendance.showCheckin', $event->id) }}" class="btn btn-success">Check In for this Event</a>
             @endauth

        </div> {{-- End card-footer --}}
    </div> {{-- End card --}}

@endsection {{-- End the content section --}}