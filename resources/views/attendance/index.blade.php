@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Attendance Report</h1>

    {{-- Date Range Filter Form --}}
    <form action="{{ route('attendance.index') }}" method="GET" class="mb-4">
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="start_date">Start Date:</label>
                    <input type="date" class="form-control" id="start_date" name="start_date" value="{{ $reportStartDate->format('Y-m-d') }}">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="end_date">End Date:</label>
                    <input type="date" class="form-control" id="end_date" name="end_date" value="{{ $reportEndDate->format('Y-m-d') }}">
                </div>
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary">Generate Report</button>
            </div>
        </div>
    </form>

    {{-- Report Summary Table --}}
    @if (count($attendanceReport) > 0)
        <p>Report Period: {{ $reportStartDate->format('M d, Y') }} - {{ $reportEndDate->format('M d, Y') }}</p>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Event Name</th>
                    <th>Base Start Date</th>
                    <th>Recurrence Type</th>
                    <th>Expected Occurrences in Period</th>
                    <th>Actual Attendance Records (in period)</th>
                    <th>Attendance Rate</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($attendanceReport as $reportEntry)
                    <tr>
                        <td>
                            <a href="{{ route('events.show', $reportEntry->id) }}">
                                {{ $reportEntry->name }}
                            </a>
                        </td>
                        <td>{{ $reportEntry->start_date->format('Y-m-d H:i') }}</td>
                        <td>{{ ucfirst($reportEntry->recurrence_type) }}</td>
                        <td>{{ $reportEntry->total_occurrences_in_period }}</td>
                        <td>{{ $reportEntry->actual_attendance_records_count }}</td>
                        <td>{{ $reportEntry->attendance_rate }}%</td>
                        <td>
                            <a href="{{ route('events.show', $reportEntry->id) }}" class="btn btn-info btn-sm">View Base Event</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No events with occurrences or attendance records found within the selected period.</p>
    @endif
</div>
@endsection