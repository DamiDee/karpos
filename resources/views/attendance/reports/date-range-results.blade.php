@extends('layouts.app')

@section('title', 'Attendance Report Results')

@section('content')

    <h1>Attendance Report Results ({{ $startDate->format('Y-m-d') }} to {{ $endDate->format('Y-m-d') }})</h1>

    <p>Here is the attendance summary for events within the selected date range.</p>

    {{-- Optional: Link back to the report form --}}
     <a href="{{ route('attendance.reports.dateRangeForm', request()->query()) }}" class="btn btn-secondary mb-3">Back to Report Form</a> {{-- Pass current query for pre-filling --}}


    @if ($eventsWithAttendanceCount->count() > 0)
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Event Name</th>
                    <th>Date & Time</th>
                    <th>Type</th>
                    <th>Total Attendees</th>
                    <th>Actions</th> {{-- Link to event show page --}}
                </tr>
            </thead>
            <tbody>
                @foreach ($eventsWithAttendanceCount as $event)
                    <tr>
                        <td>{{ $event->name }}</td>
                         <td>{{ $event->type ?? 'N/A' }}</td>
                        <td>{{ $event->attendance_records_count }}</td> {{-- Display the count from withCount() --}}
                        <td>
                            <a href="{{ route('events.show', $event->id) }}" class="btn btn-info btn-sm">View Event</a>
                             {{-- Link to manual attendance page if admin --}}
                            @auth
                                @if (Auth::user()->is_admin)
                                    <a href="{{ route('attendance.showManualForm', $event->id) }}" class="btn btn-primary btn-sm">Manage Attendance</a>
                                @endif
                            @endauth
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No events found within the selected date range, or no attendance recorded for events in this range.</p>
    @endif

@endsection