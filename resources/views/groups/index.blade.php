@extends('layouts.app') {{-- Extend the base layout --}}

@section('title', 'Groups List') {{-- Set the page title --}}

@push('styles')
    <style>
        /* Consistent Button and Link Styling from Dashboard */
        .btn-primary {
            background-color: #6a1b9a; /* Deep purple, consistent with dashboard */
            border-color: #6a1b9a;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #4a148c; /* Darker purple on hover */
            border-color: #4a148c;
        }
        .btn-info {
            background-color: #0d6efd; /* Standard Bootstrap info blue, consistent */
            border-color: #0d6efd;
            transition: all 0.3s ease;
        }
        .btn-info:hover {
            background-color: #0a58ca;
            border-color: #0a58ca;
        }
        .btn-warning { /* Consistent warning button style */
            background-color: #ffc107;
            border-color: #ffc107;
            color: #212529; /* Ensure good text contrast */
            transition: all 0.3s ease;
        }
        .btn-warning:hover {
            background-color: #e0a800;
            border-color: #e0a800;
        }
        .btn-danger { /* Consistent danger button style */
            background-color: #dc3545;
            border-color: #dc3545;
            transition: all 0.3s ease;
        }
        .btn-danger:hover {
            background-color: #bb2d3b;
            border-color: #bb2d3b;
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

        /* Card styling for the table container, consistent with dashboard cards */
        .summary-card {
            border: none;
            border-radius: 0.75rem;
            box-shadow: 0 4px 6px rgba(0,0,0,.08);
            transition: all 0.3s ease-in-out;
            background-color: #ffffff;
            margin-bottom: 1.5rem; /* Space below card */
        }
        .summary-card:hover {
            transform: translateY(-3px); /* Subtle lift on hover */
            box-shadow: 0 8px 12px rgba(0,0,0,.12);
        }
        .card-header {
            background-color: #ffffff !important;
            border-bottom: 1px solid #e0e0e0;
            padding: 1.25rem 1.5rem; /* Consistent padding */
            font-weight: 600;
            color: #344767;
            font-size: 1.3rem; /* Consistent heading size */
        }
        .table-responsive {
            padding: 1rem 1.5rem 1.5rem; /* Padding inside card-body if table is responsive */
        }
        .table {
            margin-bottom: 0; /* Remove default table bottom margin */
        }
        .table thead th {
            border-bottom: 2px solid #e0e0e0; /* Stronger header border */
            color: #6c757d; /* Muted header text */
            font-weight: 600; /* Bolder header text */
            padding: 1rem; /* More padding for headers */
        }
        .table tbody tr {
            transition: background-color 0.2s ease;
        }
        .table tbody tr:hover {
            background-color: #f8fafd; /* Light background on row hover */
        }
        .table tbody td {
            padding: 1rem; /* More padding for table cells */
            vertical-align: middle; /* Vertically align content */
            border-top: 1px solid #f0f2f5; /* Subtle row separator */
        }
        /* Ensure actions buttons are compact */
        .table tbody td .btn {
            margin-right: 0.25rem;
            margin-bottom: 0.25rem; /* For small screens if they wrap */
        }
        .table tbody td .btn:last-child {
            margin-right: 0;
        }
    </style>
@endpush

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2 text-dark">Groups List</h1> {{-- Use h2 for consistent sizing from dashboard headers --}}
        @auth
            @if (Auth::user()->is_admin)
                <a href="{{ route('groups.create') }}" class="btn btn-primary">Add New Group</a>
            @endif
        @endauth
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card summary-card"> {{-- Wrap table in a card for consistent styling --}}
        <div class="card-header">
            All Church Groups
        </div>
        <div class="table-responsive"> {{-- Use table-responsive for better mobile experience --}}
            @if ($groups->count() > 0)
                <table class="table table-hover align-middle"> {{-- table-hover for row highlight, align-middle for vertical alignment --}}
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Description</th>
                            <th style="width: 200px;">Actions</th> {{-- Give actions column a fixed width --}}
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($groups as $group)
                            <tr>
                                <td><a href="{{ route('groups.show', $group->id) }}" class="fw-medium text-dark">{{ $group->name }}</a></td> {{-- Make name a linked bold text --}}
                                <td>{{ $group->group_type ?? 'N/A' }}</td>
                                <td>{{ $group->description ?? 'N/A' }}</td>
                                <td>
                                    <a href="{{ route('groups.show', $group->id) }}" class="btn btn-info btn-sm">View</a>
                                    @auth
                                        @if (Auth::user()->is_admin)
                                            <a href="{{ route('groups.edit', $group->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                            <form action="{{ route('groups.destroy', $group->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this group?')">Delete</button>
                                            </form>
                                        @endif
                                    @endauth
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="card-body"> {{-- Add card-body for padding if no groups found --}}
                    <p class="text-muted mb-0">No groups found.</p>
                </div>
            @endif
        </div>
    </div>
@endsection