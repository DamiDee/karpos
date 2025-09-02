@extends('layouts.app')

@section('title', 'Recent Events Attendance Graph')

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
            overflow: hidden; /* Ensures content respects border-radius */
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

        /* Form Control Styling for Floating Labels - adapted for regular inputs */
        .form-control,
        .form-select {
            background-color: #fdfefe; /* Extremely light background for inputs */
            border: 1px solid #e0e0e0; /* Subtle border by default */
            border-radius: 0.65rem; /* Consistent rounded corners */
            padding: 0.75rem 1.25rem;
            box-shadow: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            color: #344767;
            font-size: 1.0rem;
            height: auto; /* Allow height to adjust */
        }
        .form-control:focus,
        .form-select:focus {
            background-color: #ffffff; /* White background on focus for subtle pop */
            border-color: #6a1b9a; /* Primary color border on focus */
            box-shadow: 0 0 0 0.25rem rgba(106, 27, 154, 0.1); /* Subtle glow */
            transform: translateY(-1px); /* Subtle lift on focus */
        }
        .form-inline .form-group {
            display: flex;
            align-items: center;
            gap: 1rem; /* Space between label and input */
        }
        .form-inline .form-label {
            margin-bottom: 0; /* Remove default margin for inline forms */
            color: #5c677d;
            font-weight: 500;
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

        /* Chart.js specific styling (optional, for subtle enhancements) */
        #recentAttendanceChart {
            max-height: 400px; /* Limit chart height */
        }
    </style>
@endpush

@section('content')
    <div class="container">
        <div class="page-header">
            <h1 class="h2 text-dark">Recent Events Attendance Graph</h1>
            <a href="{{ route('attendance.reports.dateRangeForm') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i> Back to Reports
            </a>
        </div>

        {{-- Form to Configure Number of Events --}}
        <div class="card summary-card mb-4"> {{-- Applied summary-card --}}
            <div class="card-header">
                <h3 class="h5 mb-0">Configure Graph Display</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('attendance.reports.recentEventsGraph') }}" method="GET" class="d-flex align-items-center justify-content-between"> {{-- Use d-flex for inline --}}
                    <div class="form-group d-flex align-items-center">
                        <label for="limit" class="form-label me-3">Show last events:</label>
                        <input type="number" class="form-control" id="limit" name="limit" value="{{ old('limit', $limit) }}" min="1" required style="width: 100px;">
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-chart-line me-2"></i> Update Graph
                    </button>
                </form>
            </div>
        </div>
        {{-- End Form --}}

        <p class="text-muted mb-4">Displaying attendance count for the last {{ $limit }} events.</p> {{-- Update text to reflect the current limit and add mb-4 for spacing --}}

        {{-- The canvas element where the chart will be rendered --}}
        <div class="card summary-card"> {{-- Applied summary-card --}}
            <div class="card-header">
                <h3 class="h5 mb-0">Attendance Trend</h3>
            </div>
            <div class="card-body">
                 <canvas id="recentAttendanceChart"></canvas>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-3 mt-4"> {{-- Added a div for consistent button spacing and alignment --}}
             <a href="{{ route('attendance.reports.dateRangeForm') }}" class="btn btn-secondary">
                <i class="fas fa-file-alt me-2"></i> More Reports
            </a>
             <a href="{{ route('events.index') }}" class="btn btn-secondary">
                <i class="fas fa-calendar-alt me-2"></i> Events List
            </a>
        </div>

    </div>
@endsection

@section('scripts')
    {{-- Chart.js CDN --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // Get the data passed from the controller
        const eventLabels = @json($eventLabels);
        const attendanceData = @json($attendanceData);

        // Get the canvas element
        const ctx = document.getElementById('recentAttendanceChart').getContext('2d');

        // Define a consistent purple gradient for the line chart
        const primaryPurple = 'rgba(106, 27, 154, 1)'; // Main purple
        const lighterPurple = 'rgba(106, 27, 154, 0.2)'; // Lighter purple for fill

        // Create the line chart with updated styling
        new Chart(ctx, {
            type: 'line', // Kept as line chart as per your request
            data: {
                labels: eventLabels,
                datasets: [{
                    label: 'Number of Attendees',
                    data: attendanceData,
                    backgroundColor: (context) => {
                        const chart = context.chart;
                        const { ctx, chartArea } = chart;
                        if (!chartArea) {
                            // This case happens on initial chart load
                            return null;
                        }
                        const gradient = ctx.createLinearGradient(0, chartArea.bottom, 0, chartArea.top);
                        gradient.addColorStop(0, lighterPurple);
                        gradient.addColorStop(1, primaryPurple);
                        return gradient;
                    },
                    borderColor: primaryPurple,
                    borderWidth: 2,
                    pointBackgroundColor: primaryPurple,
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    fill: true, // Fill the area under the line
                    tension: 0.4 // Smooth the line
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false, // Allows max-height to work better
                plugins: {
                    legend: {
                        display: false // Hide legend if only one dataset
                    },
                    tooltip: {
                        backgroundColor: 'rgba(52, 71, 103, 0.9)', // Darker tooltip background
                        titleColor: '#fff',
                        bodyColor: '#fff',
                        padding: 10,
                        cornerRadius: 8,
                        displayColors: false, // Don't show color box in tooltip
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false, // Hide x-axis grid lines
                            drawBorder: false
                        },
                        ticks: {
                            color: '#6c757d', // Muted x-axis tick color
                            font: {
                                size: 12
                            }
                        }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                if (value % 1 === 0) {
                                    return value;
                                }
                            },
                            color: '#6c757d', // Muted y-axis tick color
                            font: {
                                size: 12
                            }
                        },
                        grid: {
                            color: '#f0f2f5', // Lighter y-axis grid lines
                            drawBorder: false
                        }
                    }
                }
            }
        });
    </script>
@endsection