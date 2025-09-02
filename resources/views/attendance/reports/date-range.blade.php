@extends('layouts.app')

@section('title', 'Attendance Report by Date Range')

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
        .btn-info { /* Consistent info button for reports */
            background-color: #0d6efd;
            border-color: #0d6efd;
            color: #fff; /* Ensure text is white for contrast */
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 2px 4px rgba(13, 110, 253, 0.2);
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            border-radius: 0.65rem;
        }
        .btn-info:hover {
            background-color: #0a58ca;
            border-color: #0a58ca;
            box-shadow: 0 4px 8px rgba(13, 110, 253, 0.3);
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
        .card-footer {
            background-color: #fbfdff; /* Very light background for footer */
            border-top: 1px solid #f5f7f9; /* Subtle border at the top */
            padding: 2rem 3rem; /* Consistent padding */
            display: flex;
            justify-content: flex-end;
            gap: 1.25rem; /* More space between buttons */
        }

        /* Form Control Styling for standard inputs (like date) */
        .form-control {
            background-color: #fdfefe; /* Extremely light background for inputs */
            border: 1px solid #e0e0e0; /* Subtle border by default */
            border-radius: 0.65rem; /* Consistent rounded corners */
            padding: 0.75rem 1.25rem;
            box-shadow: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            color: #344767;
            font-size: 1.0rem;
        }
        .form-control:focus {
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

        /* Validation Feedback */
        .form-control.is-invalid {
            border-color: #e30000; /* Red border for invalid inputs */
            background-color: #fffafa; /* Very subtle red tint */
        }
        .invalid-feedback {
            font-size: 0.85em; /* Slightly smaller for compactness */
            color: #e30000;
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
        .alert-danger {
            background-color: #fff0f0;
            border-color: #ffcccc;
            color: #cc0000;
        }

        /* Page Header - More Spacious */
        .page-header {
            display: flex;
            justify-content: space-between; /* Keeps space-between logic for potential future button */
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
        .page-header p {
            font-size: 1.1rem;
            color: #5c677d;
        }
    </style>
@endpush

@section('content')
    <div class="container">
        <div class="page-header flex-column align-items-start"> {{-- Adjust to stack h1 and p --}}
            <h1 class="h2 text-dark mb-2">Attendance Report by Date Range</h1>
            <p class="text-muted mb-0">Select a date range to generate the attendance report.</p>
        </div>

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
            <div class="card-header">
                <h3 class="h5 mb-0">Date Range Selection</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('attendance.reports.dateRangeResults') }}" method="GET">
                    <div class="row g-4"> {{-- Use g-4 for spacious grid gaps --}}
                        <div class="col-md-6">
                            <label for="start_date" class="form-label">Start Date:</label>
                            <input type="date" class="form-control @error('start_date') is-invalid @enderror" id="start_date" name="start_date" value="{{ old('start_date', request('start_date')) }}" required>
                            @error('start_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="end_date" class="form-label">End Date:</label>
                            <input type="date" class="form-control @error('end_date') is-invalid @enderror" id="end_date" name="end_date" value="{{ old('end_date', request('end_date')) }}" required>
                            @error('end_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-start gap-3 mt-4 flex-wrap"> {{-- Added flex-wrap for smaller screens --}}
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-chart-bar me-2"></i> Generate Report
                        </button>
                        <a href="{{ route('attendance.reports.recentEventsGraph') }}" class="btn btn-info">
                            <i class="fas fa-chart-line me-2"></i> View Recent Events Graph
                        </a>
                        <a href="{{ route('attendance.reports.memberHistory') }}" class="btn btn-info">
                            <i class="fas fa-users me-2"></i> View Member History Report
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection