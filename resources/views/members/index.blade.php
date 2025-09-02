@extends('layouts.app')

@section('title', 'Members List')

{{-- Internal CSS styles pushed to the head of the layout --}}
@push('styles')
    <style>
        /* Base Styling & Typography */
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f0f2f5; /* A slightly softer, more neutral background */
            color: #344767; /* Primary text color, slightly darker for better contrast */
            line-height: 1.6;
            font-size: 1rem; /* Base font size */
        }
        h1, h2, h3, h4, h5, h6 {
            color: #344767; /* Consistent heading color */
            font-weight: 700;
        }

        /* Container & Spacing */
        .container {
            padding-top: 2.5rem;
            padding-bottom: 2.5rem;
        }

        /* Buttons & Links - Refined for Consistency and Modernity */
        .btn {
            font-weight: 600;
            border-radius: 0.65rem; /* Consistent, slightly rounded corners */
            padding: 0.75rem 1.5rem; /* Standard button size */
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 10px rgba(0,0,0,0.08); /* Subtle shadow for depth */
            border: 1px solid transparent; /* Ensure borders are present even if transparent */
        }
        .btn-sm { /* For smaller buttons in tables */
            padding: 0.4rem 0.8rem;
            font-size: 0.875rem;
            border-radius: 0.5rem;
        }

        .btn-primary {
            background-color: #7B3EBC; /* A vibrant, but not overly dark purple */
            border-color: #7B3EBC;
            color: #ffffff;
        }
        .btn-primary:hover {
            background-color: #6a1b9a; /* Slightly darker on hover */
            border-color: #6a1b9a;
            box-shadow: 0 6px 15px rgba(0,0,0,0.12); /* Enhanced shadow on hover */
            transform: translateY(-2px);
        }
        .btn-secondary {
            background-color: #e9ecef; /* Lighter secondary button */
            border-color: #e9ecef;
            color: #495057;
            box-shadow: none; /* Secondary buttons usually don't need strong shadows */
        }
        .btn-secondary:hover {
            background-color: #ced4da;
            border-color: #ced4da;
            transform: translateY(-1px);
        }
        .btn-info { /* View button */
            background-color: #17a2b8; /* A more standard info blue */
            border-color: #17a2b8;
            color: #fff;
        }
        .btn-info:hover {
            background-color: #138496;
            border-color: #117a8b;
        }
        .btn-warning { /* Edit button */
            background-color: #ffc107;
            border-color: #ffc107;
            color: #212529;
        }
        .btn-warning:hover {
            background-color: #e0a800;
            border-color: #d39e00;
        }
        .btn-danger { /* Delete button */
            background-color: #dc3545;
            border-color: #dc3545;
            color: #fff;
        }
        .btn-danger:hover {
            background-color: #c82333;
            border-color: #bd2130;
        }
        .btn-outline-primary { /* Make/Remove Admin button */
            border-color: #7B3EBC;
            color: #7B3EBC;
        }
        .btn-outline-primary:hover {
            background-color: #7B3EBC;
            color: #ffffff;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
        }
        .btn-outline-secondary { /* Search button */
            border-color: #ced4da;
            color: #6c757d;
        }
        .btn-outline-secondary:hover {
            background-color: #6c757d;
            color: #fff;
        }
        .btn-outline-danger { /* Clear Search button */
            border-color: #dc3545;
            color: #dc3545;
        }
        .btn-outline-danger:hover {
            background-color: #dc3545;
            color: #fff;
        }

        a {
            color: #7B3EBC; /* Consistent link color */
            text-decoration: none;
            transition: color 0.2s ease;
        }
        a:hover {
            color: #6a1b9a;
            text-decoration: underline;
        }

        /* Card Styling - Enhanced for Softness and Depth */
        .summary-card {
            border: none;
            border-radius: 1.25rem;
            box-shadow: 0 8px 24px rgba(0,0,0,.06); /* Softer, slightly larger shadow */
            transition: all 0.3s ease-out; /* Smoother transition */
            background-color: #ffffff;
            margin-bottom: 2rem;
            overflow: hidden;
        }
        .summary-card:hover {
            transform: translateY(-5px); /* More subtle lift */
            box-shadow: 0 12px 30px rgba(0,0,0,.1); /* Enhanced shadow on hover */
        }

        /* Card Header & Body */
        .card-header {
            background-color: #ffffff !important;
            border-bottom: 1px solid #f0f2f5;
            padding: 1.5rem 2rem;
            font-weight: 700;
            color: #344767;
            font-size: 1.3rem; /* Slightly smaller header font */
        }
        .table-responsive {
            padding: 0 2rem 1.5rem; /* Adjust padding for consistency with table */
        }

        /* Table Styling - Improved Readability */
        .table {
            margin-bottom: 0;
            border-collapse: collapse; /* Ensure borders collapse correctly */
            width: 100%;
        }
        .table thead th {
            border-bottom: 1px solid #e0e0e0; /* Subtle border below header */
            color: #6c757d;
            font-weight: 600;
            padding: 1rem 0.75rem;
            white-space: nowrap;
            text-align: left; /* Align headers left */
        }
        .table tbody td {
            padding: 1rem 0.75rem;
            vertical-align: middle;
            border-top: 1px solid #f0f2f5; /* Light border between rows */
            color: #5c677d;
        }
        .table tbody tr:hover {
            background-color: #fcfdfe; /* Very light background on row hover */
        }

        /* Search Form Input Group Styling */
        .input-group .form-control {
            background-color: #ffffff; /* White background for input */
            border: 1px solid #ced4da; /* Subtle border */
            border-radius: 0.75rem 0 0 0.75rem;
            padding: 0.75rem 1.25rem;
            height: auto;
            box-shadow: none;
            transition: all 0.3s ease;
            color: #344767;
        }
        .input-group .form-control:focus {
            border-color: #7B3EBC; /* Primary color border on focus */
            box-shadow: 0 0 0 0.2rem rgba(123, 62, 188, 0.25); /* More prominent focus ring */
            background-color: #fff;
        }
        .input-group .btn {
            border-radius: 0;
            box-shadow: none; /* Remove shadow from attached buttons */
        }
        .input-group .btn:last-child {
            border-top-right-radius: 0.75rem;
            border-bottom-right-radius: 0.75rem;
        }

        /* Alert Styling - Consistent with Card Styling */
        .alert {
            border-radius: 1rem;
            padding: 1.25rem 1.75rem; /* Slightly reduced padding */
            margin-bottom: 2rem;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05); /* Softer shadow for alerts */
            font-size: 0.95rem; /* Slightly smaller text */
        }
        .alert-success {
            background-color: #d4edda; /* Default Bootstrap success background */
            border-color: #c3e6cb;
            color: #155724;
        }
        .alert-danger {
            background-color: #f8d7da; /* Default Bootstrap danger background */
            border-color: #f5c6cb;
            color: #721c24;
        }
        .alert-info {
            background-color: #d1ecf1; /* Default Bootstrap info background */
            border-color: #bee5eb;
            color: #0c5460;
        }
        .alert .btn-close {
            font-size: 0.9em;
            position: relative;
            top: 2px;
        }

        /* Page Header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #e9ecef; /* Lighter border */
        }
        .page-header h1 {
            font-size: 2rem; /* Slightly adjusted heading size */
            font-weight: 700;
            color: #344767;
        }

        /* Badges */
        .badge {
            padding: 0.5em 0.8em;
            border-radius: 0.5rem;
            font-weight: 600;
            font-size: 0.75em;
            vertical-align: middle;
        }
        .badge.bg-primary {
            background-color: #7B3EBC !important;
            color: #fff;
        }
        .badge.bg-secondary {
            background-color: #6c757d !important;
            color: #fff;
        }
        .badge.bg-danger {
            background-color: #dc3545 !important;
            color: #fff;
        }

        /* --- IMPORTANT: Explicitly set flex properties for the button container --- */
        /* These rules help ensure horizontal arrangement even if Bootstrap utilities are overridden */
        .d-flex {
            display: flex !important; /* Force flex display for horizontal arrangement */
        }
        .flex-wrap {
            flex-wrap: wrap !important; /* Allow buttons to wrap to the next line on smaller screens */
        }
        .gap-2 {
            gap: 0.5rem !important; /* Ensures consistent spacing between buttons */
        }
        /* --- END IMPORTANT --- */

    </style>
@endpush

@section('content')
    <div class="container">
        <div class="page-header">
            <h1 class="h2 text-dark">Members List</h1>
            <a href="{{ route('members.create') }}" class="btn btn-primary">
                <i class="fas fa-user-plus me-2"></i> Add New Member
            </a>
        </div>

        {{-- Search Form --}}
        <div class="summary-card mb-4">
            <div class="card-body py-4">
                <form action="{{ route('members.index') }}" method="GET">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Search by name, email, or phone..." value="{{ request('search') }}">
                        <button class="btn btn-outline-secondary" type="submit">
                            <i class="fas fa-search me-2"></i> Search
                        </button>
                        @if(request('search'))
                            <a href="{{ route('members.index') }}" class="btn btn-outline-danger">
                                <i class="fas fa-times me-2"></i> Clear
                            </a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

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
        {{-- Display info message for default password --}}
        @if (session('info'))
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <i class="fas fa-info-circle me-2"></i> {{ session('info') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif


        <div class="card summary-card">
            <div class="card-header">
                All Registered Members
            </div>
            <div class="table-responsive">
                @if (isset($members) && $members->count() > 0)
                    <table class="table table-hover table-striped align-middle">
                        <thead>
                            <tr>
                                <th style="width: 5%;">ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Role</th>
                                <th style="width: 250px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($members as $member)
                                <tr>
                                    <td>{{ $member->id }}</td>
                                    <td>
                                        <a href="{{ route('members.show', $member->id) }}" class="fw-medium text-dark">
                                            {{ $member->first_name }} {{ $member->last_name }}
                                        </a>
                                    </td>
                                    <td>{{ $member->user->email ?? 'N/A' }}</td>
                                    <td>{{ $member->phone_number ?? 'N/A' }}</td>
                                    <td>
                                        @if($member->user)
                                            <span class="badge {{ $member->user->is_admin ? 'bg-primary' : 'bg-secondary' }}">
                                                {{ $member->user->is_admin ? 'Admin' : 'Member' }}
                                            </span>
                                        @else
                                            <span class="badge bg-danger">No User Account</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex flex-wrap gap-2">
                                            <a href="{{ route('members.show', $member->id) }}" class="btn btn-info btn-sm">
                                                <i class="fas fa-eye"></i> View
                                            </a>
                                            <a href="{{ route('members.edit', $member->id) }}" class="btn btn-warning btn-sm">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>

                                            {{-- ADMIN ACTIONS FOR ROLE TOGGLE (Simplified as requested) --}}
                                            @auth
                                                @if (Auth::user()->is_admin)
                                                    {{-- Only show if the member has a linked user account --}}
                                                    @if ($member->user)
                                                        <form action="{{ route('members.toggleAdmin', $member->user->id) }}" method="POST" style="display:inline-block;">
                                                            @csrf
                                                            <button type="submit" class="btn btn-outline-primary btn-sm"
                                                                onclick="return confirm('Are you sure you want to {{ $member->user->is_admin ? 'remove admin status from' : 'make admin' }} {{ $member->first_name }} {{ $member->last_name }}?');">
                                                                <i class="fas fa-user-shield me-1"></i>
                                                                {{ $member->user->is_admin ? 'Remove Admin' : 'Make Admin' }}
                                                            </button>
                                                        </form>
                                                    @endif
                                                @endif
                                            @endauth

                                            <form action="{{ route('members.destroy', $member->id) }}" method="POST" style="display:inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this member?')">
                                                    <i class="fas fa-trash-alt"></i> Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="card-body">
                        <p class="text-muted mb-0">No members found matching your criteria.</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Pagination links --}}
        @if (isset($members) && $members->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $members->links() }}
            </div>
        @endif
    </div>
@endsection