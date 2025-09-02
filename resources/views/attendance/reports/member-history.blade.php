@extends('layouts.app')

@section('title', 'Member Attendance History Report')

@push('styles')
    <style>
        /* General Body and Text Styling */
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafd; /* Even lighter background for an airy feel */
            color: #344767; /* Primary text color */
            line-height: 1.6;
            /* Padding from app.blade.php's main.container is usually sufficient */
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
        .btn-info { /* Re-added for table actions */
            background-color: #0d6efd;
            border-color: #0d6efd;
            transition: all 0.3s ease;
            padding: 0.4rem 0.8rem; /* Smaller for table actions */
            font-size: 0.85rem;
            border-radius: 0.4rem;
        }
        .btn-info:hover {
            background-color: #0a58ca;
            border-color: #0a58ca;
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

        /* Card Styling for the Table Container (Super Sleek) */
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
        .card-footer { /* Not directly used for this page, but kept for consistency */
            background-color: #fbfdff;
            border-top: 1px solid #f5f7f9;
            padding: 2rem 3rem;
            display: flex;
            justify-content: flex-end;
            gap: 1.25rem;
        }

        /* Table Styling */
        .table-responsive {
            padding: 1.5rem 2rem; /* Consistent padding inside card body for table */
        }
        .table {
            margin-bottom: 0;
        }
        .table thead th {
            border-bottom: 2px solid #e0e0e0;
            color: #6c757d;
            font-weight: 600;
            padding: 1rem 0.75rem;
            white-space: nowrap;
        }
        .table tbody td {
            padding: 1rem 0.75rem;
            vertical-align: middle;
            border-top: 1px solid #f0f2f5;
            color: #5c677d; /* Consistent text color */
        }
        .table tbody tr:hover {
            background-color: #f8fafd; /* Light background on row hover */
        }
        /* Remove default table-bordered for cleaner look */
        .table-bordered {
            border: none !important;
        }
        .table-bordered thead th, .table-bordered tbody td {
            border: none !important;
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
        .alert .btn-close {
            font-size: 0.9em;
            position: relative;
            top: 2px;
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
            <h1 class="h2 text-dark">Member Attendance History Report</h1>
            <a href="{{ route('attendance.reports.dateRangeForm') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i> Back to Reports
            </a>
        </div>

        <p class="text-muted mb-4">Total attendance count for each member across all events.</p>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card summary-card">
            <div class="card-header">
                <h3 class="h5 mb-0">Attendance Overview</h3>
            </div>
            <div class="table-responsive">
                @if ($membersWithAttendanceCount->count() > 0)
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th style="width: 30%;">Name</th>
                                <th style="width: 30%;">Email</th>
                                <th style="width: 20%;">Total Attendance</th>
                                <th style="width: 20%;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($membersWithAttendanceCount as $member)
                                <tr>
                                    <td>
                                        <a href="{{ route('members.show', $member->id) }}" class="fw-medium text-dark">
                                            {{ $member->first_name }} {{ $member->last_name }}
                                        </a>
                                    </td>
                                    <td>{{ $member->email ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge bg-primary-subtle text-primary">{{ $member->attendance_records_count }}</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('members.show', $member->id) }}" class="btn btn-info btn-sm">
                                            <i class="fas fa-eye me-1"></i> View History
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="card-body">
                        <p class="text-muted mb-0">No members found with attendance records.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection