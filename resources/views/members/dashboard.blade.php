@extends('layouts.app') {{-- Extend the base layout --}}

@section('title', 'Admin Dashboard Overview') {{-- Set the page title for admin --}}

@push('styles')
    {{-- Custom CSS for dashboard aesthetics --}}
    <style>
        body {
            font-family: 'Inter', sans-serif; /* Apply Google Font */
            background-color: #f8fafd; /* Very light, subtle background */
            color: #344767; /* Darker gray for main text */
        }
        .dashboard-header {
            padding-bottom: 1.5rem;
            border-bottom: 1px solid #e0e0e0; /* Softer border */
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .dashboard-header h1 {
            font-size: 2.2rem; /* Slightly smaller, more refined */
            font-weight: 700;
            color: #344767; /* Consistent with body text */
        }
        .summary-card {
            border: none;
            border-radius: 0.75rem; /* Rounded corners */
            box-shadow: 0 4px 6px rgba(0,0,0,.08); /* More pronounced, soft shadow */
            transition: all 0.3s ease-in-out; /* Smooth transition for all properties */
            padding: 1.5rem; /* More padding inside cards */
            background-color: #ffffff; /* Explicitly white background */
            position: relative;
            overflow: hidden; /* Ensure nothing spills out of rounded corners */
            height: 100%; /* Ensure cards in a row have equal height */
        }
        .summary-card:hover {
            transform: translateY(-5px) scale(1.01); /* Lift more, subtle grow */
            box-shadow: 0 8px 12px rgba(0,0,0,.12); /* Enhanced shadow on hover */
        }
        .summary-card .card-title {
            font-size: 0.85rem; /* Slightly smaller for sub-text */
            text-transform: uppercase;
            color: #6c757d; /* Muted gray for titles */
            letter-spacing: 0.05em;
            margin-bottom: 1rem;
            font-weight: 600; /* Bolder for card titles */
        }
        .summary-card .display-5 {
            font-size: 2.8rem; /* Large number */
            font-weight: 700;
            color: #212529;
            line-height: 1; /* Tighter line height for numbers */
        }
        .summary-card .icon-wrapper {
            font-size: 4rem; /* Larger icon */
            color: rgba(0, 0, 0, 0.05); /* Very light icon for background */
            position: absolute;
            right: 1rem;
            bottom: 0.5rem;
            line-height: 1; /* Ensure icon doesn't affect card height */
            z-index: 1; /* Ensure icon is behind content */
        }
        .summary-card .card-body > *:not(.icon-wrapper) {
            position: relative; /* Bring content to front */
            z-index: 2;
        }
        .card-header {
            background-color: #ffffff !important; /* Ensure white background for headers */
            border-bottom: 1px solid #e0e0e0; /* Softer border for card headers */
            padding: 1rem 1.5rem; /* Consistent padding */
            font-weight: 600;
            color: #344767;
        }
        .card-body h4 {
            font-size: 1.3rem; /* Slightly smaller, more modern heading */
            margin-bottom: 1.25rem;
            color: #344767;
            font-weight: 600;
        }
        .list-group-item {
            border: none; /* Remove default list group borders */
            border-bottom: 1px solid #f0f2f5; /* Subtle separator */
            padding: 0.9rem 0; /* More vertical padding */
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.95rem; /* Slightly larger list item font */
            color: #5c677d; /* Softer text color */
        }
        .list-group-item:last-child {
            border-bottom: none; /* No border for the last item */
        }
        .list-group-item:hover {
            background-color: #f8fafd; /* Light background on hover */
            cursor: pointer;
        }
        .btn-primary {
            background-color: #6a1b9a; /* Deep purple, adjust to your brand */
            border-color: #6a1b9a;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #4a148c; /* Darker purple on hover */
            border-color: #4a148c;
        }
        .btn-info {
            background-color: #0d6efd; /* Standard Bootstrap info blue, or choose a custom blue */
            border-color: #0d6efd;
            transition: all 0.3s ease;
        }
        .btn-info:hover {
            background-color: #0a58ca;
            border-color: #0a58ca;
        }
        a {
            color: #6a1b9a; /* Consistent link color with primary button */
            text-decoration: none;
            transition: color 0.2s ease;
        }
        a:hover {
            color: #4a148c;
            text-decoration: underline;
        }
        .text-success-light {
            color: #28a745; /* Bootstrap success green */
        }
        .text-danger-light {
            color: #dc3545; /* Bootstrap danger red */
        }
    </style>
@endpush

@section('content')

    <div class="dashboard-header">
        <h1>Admin Dashboard Overview</h1>
        {{-- You can keep this or replace with general admin settings link --}}
        <a href="{{ route('member.editMyProfile') }}" class="btn btn-primary">My Profile</a>
    </div>

    {{-- --- Top Summary Cards (System-Wide) --- --}}
    <div class="row g-4 mb-4">

        {{-- Card 1: Total Members --}}
        <div class="col-xl-3 col-md-6 col-12">
            <div class="card summary-card">
                <div class="card-body">
                    <h5 class="card-title">Total Members</h5>
                    <p class="display-5 fw-bold mb-2">{{ $totalMembers }}</p>
                    <p class="text-muted small mb-0">Registered members in the system</p>
                    <div class="icon-wrapper"><i class="fas fa-users"></i></div>
                </div>
            </div>
        </div>

        {{-- Card 2: Total Groups --}}
        <div class="col-xl-3 col-md-6 col-12">
            <div class="card summary-card">
                <div class="card-body">
                    <h5 class="card-title">Total Groups</h5>
                    <p class="display-5 fw-bold mb-2">{{ $totalGroups }}</p>
                    <p class="text-muted small mb-0">Active groups in the system</p>
                    <div class="icon-wrapper"><i class="fas fa-layer-group"></i></div>
                </div>
            </div>
        </div>

        {{-- Card 3: Total Events --}}
        <div class="col-xl-3 col-md-6 col-12">
            <div class="card summary-card">
                <div class="card-body">
                    <h5 class="card-title">Total Events</h5>
                    <p class="display-5 fw-bold mb-2">{{ $totalEvents }}</p>
                    <p class="text-muted small mb-0">Events created to date</p>
                    <div class="icon-wrapper"><i class="fas fa-calendar-alt"></i></div>
                </div>
            </div>
        </div>

        {{-- Card 4: New Members This Month --}}
        <div class="col-xl-3 col-md-6 col-12">
            <div class="card summary-card">
                <div class="card-body">
                    <h5 class="card-title">New Members This Month</h5>
                    <p class="display-5 fw-bold mb-2">{{ $newMembersThisMonth }}</p>
                    <p class="text-muted small mb-0">Newly registered members</p>
                    <div class="icon-wrapper"><i class="fas fa-user-plus"></i></div>
                </div>
            </div>
        </div>

    </div>
    {{-- --- End Top Summary Cards --- --}}


    <div class="row g-4 mb-4">
        {{-- Left Column: Quick Actions & Recent Activity --}}
        <div class="col-lg-6 col-12">
            {{-- Quick Actions Card --}}
            <div class="card mb-4 summary-card">
                <div class="card-header">
                    <h4>Quick Actions</h4>
                </div>
                <div class="card-body pt-3">
                    <div class="d-grid gap-2">
                        <a href="{{ route('members.create') }}" class="btn btn-primary btn-lg"><i class="fas fa-user-plus me-2"></i> Add New Member</a>
                        <a href="{{ route('groups.create') }}" class="btn btn-info btn-lg"><i class="fas fa-layer-group me-2"></i> Create New Group</a>
                        <a href="{{ route('events.create') }}" class="btn btn-warning btn-lg text-dark"><i class="fas fa-calendar-plus me-2"></i> Create New Event</a>
                        <hr class="my-3">
                        <a href="{{ route('members.index') }}" class="btn btn-outline-secondary"><i class="fas fa-users me-2"></i> View All Members</a>
                        <a href="{{ route('groups.index') }}" class="btn btn-outline-secondary"><i class="fas fa-sitemap me-2"></i> View All Groups</a>
                        <a href="{{ route('events.index') }}" class="btn btn-outline-secondary"><i class="fas fa-calendar-check me-2"></i> View All Events</a>
                        <a href="{{ route('attendance.reports.dateRangeForm') }}" class="btn btn-outline-secondary"><i class="fas fa-chart-bar me-2"></i> View Attendance Reports</a>
                    </div>
                </div>
            </div>

            {{-- Recent System Activity Card --}}
            <div class="card summary-card">
                <div class="card-header">
                    <h4>Recent System Activity</h4>
                </div>
                <div class="card-body pt-0">
                    @if ($recentActivities->count() > 0)
                        <ul class="list-group list-group-flush">
                            @foreach ($recentActivities as $activity)
                                <li class="list-group-item">
                                    <div>
                                        <i class="fas fa-{{ $activity->icon }} me-2 {{ $activity->type === 'new_member' ? 'text-success-light' : ($activity->type === 'deleted_event' ? 'text-danger-light' : '') }}"></i>
                                        <strong>{{ $activity->title }}</strong>
                                        <br><small class="text-muted">{{ $activity->description }}</small>
                                    </div>
                                    <small class="text-muted">{{ $activity->timeAgo }}</small>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted">No recent system activity to display.</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Right Column: Overall Trends & Upcoming Events (System-Wide) --}}
        <div class="col-lg-6 col-12">
             {{-- Upcoming Events (System-wide) --}}
            <div class="card mb-4 summary-card">
                <div class="card-header">
                    <h4>Upcoming Events</h4>
                </div>
                <div class="card-body pt-0">
                    @if ($upcomingEvents->count() > 0)
                        <ul class="list-group list-group-flush">
                            @foreach ($upcomingEvents as $event)
                                <li class="list-group-item">
                                    <div>
                                        <strong class="text-dark">{{ $event->name }}</strong> <span class="text-muted small">({{ $event->type }})</span><br>
                                        <small class="text-muted">
                                            Starts: {{ $event->start_date?->format('l, F j, Y H:i') ?? 'N/A' }}
                                            @if ($event->duration)
                                                <br>Duration: {{ \App\Helpers\DurationHelper::formatMinutes($event->duration) }}
                                            @endif
                                            @if ($event->recurrence_type !== 'none')
                                                <br>Recurring: {{ ucfirst($event->recurrence_type) }}
                                            @endif
                                        </small>
                                    </div>
                                    <div>
                                        <a href="{{ route('events.show', $event->id) }}" class="btn btn-info btn-sm">Details</a>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted">No upcoming events scheduled across the system.</p>
                    @endif
                </div>
            </div>

            {{-- Chart 1: Overall Monthly Attendance Trend --}}
            <div class="card mb-4 summary-card">
                <div class="card-header">
                    <h4>Overall Monthly Attendance Trend</h4>
                </div>
                <div class="card-body">
                    <canvas id="overallMonthlyAttendanceChart" style="max-height: 300px; min-height: 250px;"></canvas>
                </div>
            </div>

            {{-- Chart 2: Event Type Distribution (System-wide) --}}
            <div class="card summary-card">
                <div class="card-header">
                    <h4>Overall Event Type Distribution</h4>
                </div>
                <div class="card-body">
                    <canvas id="overallEventTypeChart" style="max-height: 300px;"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- CHART.JS SCRIPTS --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Chart 1: Overall Monthly Attendance Trend
            const overallMonthlyAttendanceCtx = document.getElementById('overallMonthlyAttendanceChart');
            if (overallMonthlyAttendanceCtx) {
                new Chart(overallMonthlyAttendanceCtx, {
                    type: 'line',
                    data: {
                        labels: @json($overallMonthlyAttendanceLabels),
                        datasets: [{
                            label: 'Total Check-ins',
                            data: @json($overallMonthlyAttendanceCounts),
                            fill: true,
                            backgroundColor: 'rgba(106, 27, 154, 0.1)', /* Lighter purple */
                            borderColor: '#6a1b9a', /* Deep purple */
                            tension: 0.3,
                            pointBackgroundColor: '#6a1b9a',
                            pointBorderColor: '#fff',
                            pointHoverBackgroundColor: '#fff',
                            pointHoverBorderColor: '#6a1b9a'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    stepSize: 1,
                                    color: '#6c757d' // Muted tick color
                                },
                                grid: {
                                    color: '#e0e0e0' // Lighter grid lines
                                }
                            },
                            x: {
                                ticks: {
                                    color: '#6c757d' // Muted tick color
                                },
                                grid: {
                                    color: '#e0e0e0' // Lighter grid lines
                                }
                            }
                        }
                    }
                });
            } else { console.error('Overall Monthly Attendance Chart canvas not found!'); }

            // Chart 2: Overall Event Type Distribution
            const overallEventTypeCtx = document.getElementById('overallEventTypeChart');
            if (overallEventTypeCtx) {
                new Chart(overallEventTypeCtx, {
                    type: 'doughnut',
                    data: {
                        labels: @json($overallEventTypeLabels),
                        datasets: [{
                            data: @json($overallEventTypeData),
                            backgroundColor: [
                                '#6a1b9a',      // Primary purple
                                '#0d6efd',      // Info blue
                                '#fd7e14',      // Orange
                                '#20c997',      // Teal
                                '#6f42c1',      // Darker purple
                                '#dc3545'       // Danger red
                            ],
                            hoverOffset: 8
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'right',
                                labels: {
                                    boxWidth: 15,
                                    padding: 20,
                                    font: {
                                        size: 13,
                                        family: 'Inter',
                                        weight: '500'
                                    },
                                    color: '#344767'
                                }
                            }
                        }
                    }
                });
            } else { console.error('Overall Event Type Chart canvas not found!'); }
        });
    </script>

@endsection