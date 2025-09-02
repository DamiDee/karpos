@extends('layouts.app') {{-- Extend the base layout --}}

@section('title', 'Events List') {{-- Set the page title --}}

@push('styles')
    <style>
        /* Consistent Button and Link Styling */
        .btn-primary {
            background-color: #6a1b9a; /* Deep purple */
            border-color: #6a1b9a;
            transition: all 0.3s ease;
            box-shadow: 0 2px 4px rgba(106, 27, 154, 0.2);
            padding: 0.65rem 1.25rem; /* Slightly smaller for list context */
            font-weight: 600;
            border-radius: 0.5rem;
        }
        .btn-primary:hover {
            background-color: #4a148c;
            border-color: #4a148c;
            box-shadow: 0 4px 8px rgba(106, 27, 154, 0.3);
            transform: translateY(-1px);
        }
        .btn-info {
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
        .btn-warning {
            background-color: #ffc107;
            border-color: #ffc107;
            color: #212529;
            transition: all 0.3s ease;
            padding: 0.4rem 0.8rem;
            font-size: 0.85rem;
            border-radius: 0.4rem;
        }
        .btn-warning:hover {
            background-color: #e0a800;
            border-color: #e0a800;
        }
        .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
            transition: all 0.3s ease;
            padding: 0.4rem 0.8rem;
            font-size: 0.85rem;
            border-radius: 0.4rem;
        }
        .btn-danger:hover {
            background-color: #bb2d3b;
            border-color: #bb2d3b;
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

        /* Card styling for the table container */
        .summary-card {
            border: none;
            border-radius: 1.25rem;
            box-shadow: 0 6px 12px rgba(0,0,0,.08); /* Softer shadow */
            transition: all 0.3s ease-in-out;
            background-color: #ffffff;
            margin-bottom: 2rem;
            overflow: hidden;
        }
        .summary-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,.12);
        }
        .card-header {
            background-color: #ffffff !important;
            border-bottom: 1px solid #f0f2f5;
            padding: 1.5rem 2rem;
            font-weight: 700;
            color: #344767;
            font-size: 1.4rem;
        }
        .table-responsive {
            padding: 1.5rem 2rem; /* Consistent padding inside card body */
        }
        .table {
            margin-bottom: 0;
        }
        .table thead th {
            border-bottom: 2px solid #e0e0e0;
            color: #6c757d;
            font-weight: 600;
            padding: 1rem 0.75rem;
            white-space: nowrap; /* Prevent headers from wrapping */
        }
        .table tbody td {
            padding: 1rem 0.75rem;
            vertical-align: middle;
            border-top: 1px solid #f0f2f5;
            color: #5c677d; /* Consistent text color */
        }
        .table tbody tr.base-event-row {
            cursor: pointer;
            font-weight: 500;
            color: #344767;
            transition: background-color 0.2s ease;
        }
        .table tbody tr.base-event-row:hover {
            background-color: #f8fafd;
        }
        .table tbody tr.occurrence-row {
            background-color: #fafafa; /* Slightly different background for occurrences */
            border-top: none;
            font-size: 0.95em;
            color: #6c757d;
        }
        .table tbody tr.occurrence-row td {
            padding-left: 2.5rem; /* Indent occurrences */
            border-top: 1px dashed #f0f2f5; /* Dashed border for occurrences */
        }
        .table tbody tr.occurrence-row:first-of-type td {
            border-top: 1px solid #e0e0e0; /* Solid border for first occurrence after base row */
        }
        .table tbody tr.occurrence-row:last-of-type td {
            border-bottom: none; /* No bottom border for last occurrence */
        }
        .collapse-toggle-icon {
            transition: transform 0.3s ease;
        }
        .collapse-toggle-icon.rotated {
            transform: rotate(90deg); /* Rotate icon when expanded */
        }
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #f0f2f5;
        }
        .page-header h1 {
            font-size: 2.2rem;
            font-weight: 700;
            color: #344767;
        }
    </style>
@endpush

@section('content')
    <div class="page-header">
        <h1 class="h2 text-dark">Events List</h1>
        @auth
            @if (Auth::user()->is_admin)
                <a href="{{ route('events.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus-circle me-2"></i> Add New Event
                </a>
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

    <div class="card summary-card">
        <div class="card-header">
            All Upcoming Events
        </div>
        <div class="table-responsive">
            @if ($groupedEvents && count($groupedEvents) > 0)
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th style="width: 5%;"></th> {{-- For the collapse icon --}}
                            <th>Event Name</th>
                            <th>Type</th>
                            <th>Next Date / First Date</th>
                            <th>Description</th>
                            <th style="width: 180px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($groupedEvents as $group)
                            @php
                                $baseEvent = $group['base_event'];
                                $occurrences = $group['occurrences'];
                                $firstOccurrence = $occurrences[0] ?? null;
                                $isRecurring = $baseEvent->recurrence_type !== 'none';
                                $collapseId = 'eventCollapse-' . $baseEvent->id;
                            @endphp

                            {{-- Base Event Row (Always Visible) --}}
                            <tr class="base-event-row" {{ $isRecurring ? 'data-bs-toggle=collapse data-bs-target=#' . $collapseId . ' aria-expanded=false aria-controls=' . $collapseId : '' }}>
                                <td>
                                    @if ($isRecurring)
                                        <i class="fas fa-chevron-right collapse-toggle-icon"></i>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('events.show', $baseEvent->id) }}" class="fw-medium text-dark">
                                        {{ $baseEvent->name }}
                                    </a>
                                    @if ($isRecurring)
                                        <span class="badge bg-secondary ms-2">Recurring</span>
                                    @endif
                                </td>
                                <td>{{ $baseEvent->type ?? 'N/A' }}</td>
                                <td>{{ $firstOccurrence?->occurrence_date?->format('Y-m-d H:i') ?? 'N/A' }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($baseEvent->description, 50, '...') ?? 'N/A' }}</td>
                                <td>
                                    <a href="{{ route('events.show', $baseEvent->id) }}" class="btn btn-info btn-sm">View</a>
                                    @auth
                                        @if (Auth::user()->is_admin)
                                            <a href="{{ route('events.edit', $baseEvent->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                            <form action="{{ route('events.destroy', $baseEvent->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this event and all its occurrences?')">Delete</button>
                                            </form>
                                        @endif
                                    @endauth
                                </td>
                            </tr>

                            {{-- Collapsible Occurrences (Only for Recurring Events) --}}
                            @if ($isRecurring)
                                <tr class="collapse" id="{{ $collapseId }}">
                                    <td colspan="6" class="p-0"> {{-- Span all columns, remove padding --}}
                                        <div class="bg-light p-3 border-top border-bottom"> {{-- Inner div for content and padding --}}
                                            <h6 class="mb-3 text-muted">Upcoming Occurrences:</h6>
                                            <ul class="list-group list-group-flush">
                                                @foreach ($occurrences as $occurrence)
                                                    <li class="list-group-item d-flex justify-content-between align-items-center py-2 px-3">
                                                        <div>
                                                            <i class="far fa-calendar-alt me-2 text-primary"></i>
                                                            {{ $occurrence->occurrence_date?->format('l, F j, Y H:i') }}
                                                            @if ($occurrence->duration)
                                                                <span class="text-muted ms-3">Duration: {{ \App\Helpers\DurationHelper::formatMinutes($occurrence->duration) }}</span>
                                                            @endif
                                                        </div>
                                                        <a href="{{ route('events.show', $occurrence->id) }}" class="btn btn-outline-secondary btn-sm">Details</a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="card-body">
                    <p class="text-muted mb-0">No events found.</p>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Handle collapse icon rotation
        document.querySelectorAll('.base-event-row[data-bs-toggle="collapse"]').forEach(row => {
            row.addEventListener('click', function() {
                const icon = this.querySelector('.collapse-toggle-icon');
                if (icon) {
                    icon.classList.toggle('rotated');
                }
            });
        });
    });
</script>
@endpush