@extends('layouts.app')

@section('title', 'Member Profile: ' . $member->first_name . ' ' . $member->last_name)

@push('styles')
    <style>
        :root {
            --primary: #5a2b8c;
            --primary-dark: #3f1e64;
            --secondary: #e2e8f0;
            --secondary-dark: #cbd5e1;
            --text-dark: #1e293b;
            --text-muted: #64748b;
            --success: #22c55e;
            --warning: #f59e0b;
            --danger: #ef4444;
            --card-bg: #ffffff;
            --shadow-sm: 0 2px 8px rgba(0,0,0,0.05);
            --shadow-md: 0 8px 20px rgba(0,0,0,0.08);
            --transition: all 0.3s cubic-bezier(0.3, 0, 0.3, 1);
        }

        body {
            font-family: 'Inter', -apple-system, sans-serif;
            background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);
            color: var(--text-dark);
            line-height: 1.6;
            margin: 0;
            padding: 2rem 0;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        /* Button Styling */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            font-weight: 500;
            border-radius: 0.75rem;
            transition: var(--transition);
            text-decoration: none;
            cursor: pointer;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
            border: none;
            box-shadow: var(--shadow-sm);
        }
        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .btn-secondary {
            background: var(--secondary);
            color: var(--text-dark);
            border: none;
            box-shadow: var(--shadow-sm);
        }
        .btn-secondary:hover {
            background: var(--secondary-dark);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .btn-warning {
            background: var(--warning);
            color: white;
            border: none;
        }
        .btn-warning:hover {
            background: #d97706;
        }

        .btn-danger {
            background: var(--danger);
            color: white;
            border: none;
        }
        .btn-danger:hover {
            background: #dc2626;
        }

        a {
            color: var(--primary);
            text-decoration: none;
            transition: color 0.2s ease;
        }
        a:hover {
            color: var(--primary-dark);
        }

        /* Card Styling */
        .card {
            background: var(--card-bg);
            border-radius: 1rem;
            box-shadow: var(--shadow-sm);
            overflow: hidden;
            transition: var(--transition);
            margin-bottom: 2.5rem;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-md);
        }

        .card-header {
            background: transparent;
            border-bottom: 1px solid #f1f5f9;
            padding: 1.5rem 2rem;
            font-size: 1.4rem;
            font-weight: 600;
            color: var(--text-dark);
        }

        .card-body {
            padding: 2rem;
        }

        .card-footer {
            background: #f8fafc;
            padding: 1.5rem 2rem;
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
            border-top: 1px solid #f1f5f9;
        }

        /* Avatar Styling */
        .member-avatar {
            width: 64px;
            height: 64px;
            background: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.8rem;
            font-weight: 600;
            box-shadow: var(--shadow-sm);
            overflow: hidden;
        }
        .member-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Typography */
        .text-muted {
            color: var(--text-muted);
            font-size: 0.9rem;
            font-weight: 500;
        }
        .fw-bold {
            font-weight: 600;
            color: var(--text-dark);
            font-size: 1rem;
        }
        .text-primary {
            color: var(--primary) !important;
        }
        .text-success {
            color: var(--success) !important;
        }

        /* Badges */
        .badge {
            padding: 0.4rem 0.75rem;
            border-radius: 0.5rem;
            font-size: 0.8rem;
            font-weight: 500;
        }
        .badge-success {
            background: #dcfce7;
            color: var(--success);
        }
        .badge-info {
            background: #e0f2fe;
            color: #3b82f6;
        }
        .badge-secondary {
            background: var(--secondary);
            color: var(--text-dark);
        }

        /* List Group */
        .list-group-item {
            background: transparent;
            border: none;
            border-bottom: 1px solid #f1f5f9;
            padding: 1rem 0;
            transition: var(--transition);
        }
        .list-group-item:last-child {
            border-bottom: none;
        }
        .list-group-item:hover {
            background: #f8fafc;
        }

        /* Progress Bar */
        .progress {
            height: 8px;
            border-radius: 4px;
            background: var(--secondary);
            overflow: hidden;
        }
        .progress-bar {
            background: var(--success);
            border-radius: 4px;
            transition: width 0.5s ease-in-out;
        }

        /* Page Header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #f1f5f9;
        }
        .page-header h1 {
            font-size: 2rem;
            font-weight: 700;
            color: var(--text-dark);
        }
    </style>
@endpush

@section('content')
    <div class="container">
        <div class="page-header">
            <h1>Member Profile</h1>
            <a href="{{ route('members.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Members
            </a>
        </div>

        <!-- Member Details Card -->
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center gap-3">
                    <div class="member-avatar">
                        <span>{{ strtoupper(substr($member->first_name, 0, 1)) }}{{ strtoupper(substr($member->last_name, 0, 1)) }}</span>
                    </div>
                    <div>
                        <h4 class="mb-0 fw-bold">{{ $member->first_name }} {{ $member->last_name }}</h4>
                        <p class="text-muted mb-0 mt-1"><i class="fas fa-envelope me-2"></i>{{ $member->user->email ?? 'Email Not Available' }}</p>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-6">
                        <p class="text-muted"><i class="fas fa-phone me-2"></i>Phone:</p>
                        <p class="fw-bold">{{ $member->phone_number ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted"><i class="fas fa-user-check me-2"></i>Status:</p>
                        <p class="fw-bold">
                            <span class="badge {{ $member->status == 'Active' ? 'badge-success' : 'badge-secondary' }}" style="text-transform: capitalize; color: {{ $member->status == 'Active' ? '#16a34a' : '#4b5563' }};">
                                {{ $member->status }}
                            </span>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted"><i class="fas fa-calendar-alt me-2"></i>Join Date:</p>
                        <p class="fw-bold">{{ $member->join_date ? $member->join_date->format('M d, Y') : 'N/A' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted"><i class="fas fa-birthday-cake me-2"></i>Date of Birth:</p>
                        <p class="fw-bold">{{ $member->date_of_birth ? $member->date_of_birth->format('M d, Y') : 'N/A' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted"><i class="fas fa-venus-mars me-2"></i>Gender:</p>
                        <p class="fw-bold">{{ $member->gender ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-12">
                        <p class="text-muted"><i class="fas fa-map-marker-alt me-2"></i>Address:</p>
                        <p class="fw-bold">
                            {{ $member->address ?? 'N/A' }}
                            @if($member->city), {{ $member->city }}@endif
                            @if($member->state), {{ $member->state }}@endif
                            @if($member->country), {{ $member->country }}@endif
                        </p>
                    </div>
                </div>

                <h5 class="mt-5 mb-3 text-primary"><i class="fas fa-users me-2"></i>Groups</h5>
                @if ($member->groups->count() > 0)
                    <ul class="list-group list-group-flush">
                        @foreach ($member->groups as $group)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <a href="{{ route('groups.show', $group->id) }}" class="fw-bold">{{ $group->name }}</a>
                                <span class="badge badge-info">{{ $group->group_type }}</span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-muted">No groups assigned.</p>
                @endif
            </div>
            <div class="card-footer">
                @auth
                    @if (Auth::user()->is_admin)
                        <a href="{{ route('members.edit', $member->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('members.destroy', $member->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this member?')">
                                <i class="fas fa-trash-alt"></i> Delete
                            </button>
                        </form>
                    @endif
                @endauth
            </div>
        </div>

        <!-- Attendance Card -->
        <div class="card">
            <div class="card-header">
                Attendance Overview
            </div>
            <div class="card-body">
                <h5 class="mb-3 text-primary"><i class="fas fa-chart-line me-2"></i>Service Events Attendance</h5>
                <div class="d-flex align-items-center mb-4 gap-3">
                    <h2 class="display-5 fw-bold text-success">{{ number_format($attendancePercentage, 1) }}%</h2>
                    <div class="flex-grow-1">
                        <p class="text-muted mb-2">{{ $attendedRelevantEventsCount }} / {{ $totalRelevantEvents }} events attended</p>
                        <div class="progress" role="progressbar" aria-label="Attendance Progress" aria-valuenow="{{ $attendancePercentage }}" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar" style="width: {{ $attendancePercentage }}%"></div>
                        </div>
                    </div>
                </div>

                <h5 class="mt-5 mb-3 text-primary"><i class="fas fa-history me-2"></i>Attendance History</h5>
                @if ($member->attendanceRecords->count() > 0)
                    <ul class="list-group list-group-flush">
                        @foreach ($member->attendanceRecords->sortByDesc('attended_at') as $attendance)
                            <li class="list-group-item d-flex justify-content-between align-items-start">
                                <div>
                                    <i class="fas fa-calendar-check text-success me-2"></i>
                                    @if ($attendance->event)
                                        <a href="{{ route('events.show', $attendance->event->id) }}" class="fw-bold">{{ $attendance->event->name }}</a>
                                        <br><small class="text-muted">{{ $attendance->event->start_date?->format('M d, Y h:i A') ?? 'Date N/A' }}</small>
                                    @else
                                        <span class="fw-bold">Event (ID: {{ $attendance->event_id }})</span>
                                    @endif
                                </div>
                                <div class="text-end text-muted">
                                    <small class="d-block">{{ $attendance->attended_at->format('M d, Y h:i A') }}</small>
                                    @if ($attendance->check_in_method)
                                        <small class="d-block text-primary">Method: {{ $attendance->check_in_method }}</small>
                                    @endif
                                    @if ($attendance->notes)
                                        <small class="d-block text-warning">Notes: {{ $attendance->notes }}</small>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-muted">No attendance records found.</p>
                @endif
            </div>
        </div>
    </div>
@endsection