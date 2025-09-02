@extends('layouts.app') {{-- Extend the base layout to ensure consistency --}}

@section('title', 'Edit Group: ' . $group->name) {{-- Set the page title dynamically --}}

@push('styles')
    <style>
        /* General Body and Text Styling */
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f0f2f5; /* A slightly darker, more textured background for depth */
            color: #344767; /* Primary text color, slightly softer than pure black */
        }

        /* Consistent Button and Link Styling */
        .btn-primary {
            background-color: #6a1b9a; /* Deep purple, consistent with dashboard */
            border-color: #6a1b9a;
            transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94); /* Smoother transition curve */
            box-shadow: 0 4px 8px rgba(106, 27, 154, 0.25); /* More prominent shadow */
            padding: 0.75rem 1.5rem; /* Larger buttons */
            font-weight: 600; /* Bolder text */
            border-radius: 0.5rem; /* Slightly rounded */
        }
        .btn-primary:hover {
            background-color: #4a148c; /* Darker purple on hover */
            border-color: #4a148c;
            box-shadow: 0 6px 12px rgba(106, 27, 154, 0.35); /* Enhanced shadow on hover */
            transform: translateY(-2px); /* Subtle lift */
        }
        .btn-secondary {
            background-color: #8898aa; /* Softer gray for secondary */
            border-color: #8898aa;
            transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            border-radius: 0.5rem;
        }
        .btn-secondary:hover {
            background-color: #6c757d;
            border-color: #6c757d;
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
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

        /* Card Styling for the Form Container (Enhanced) */
        .summary-card {
            border: none;
            border-radius: 1.25rem; /* Even more rounded corners for a softer feel */
            box-shadow: 0 10px 30px rgba(0,0,0,.08); /* Deeper, softer shadow */
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94); /* Smoother overall transition */
            background-color: #ffffff;
            margin-bottom: 2rem; /* More space below the card */
            overflow: hidden; /* Ensure rounded corners clip content */
        }
        .summary-card:hover {
            transform: translateY(-8px); /* More noticeable lift on hover */
            box-shadow: 0 15px 40px rgba(0,0,0,.12); /* Enhanced shadow on hover */
        }

        /* Card Header Styling */
        .card-header {
            background-color: #ffffff !important;
            border-bottom: 1px solid #f0f2f5; /* Lighter, more subtle border */
            padding: 1.75rem 2.5rem; /* More generous padding for a premium feel */
            font-weight: 700; /* Bolder header text */
            color: #344767;
            font-size: 1.5rem; /* Larger heading size */
        }
        .card-body {
            padding: 2.5rem; /* More generous padding inside card body */
        }
        .card-footer {
            background-color: #f8fafd; /* Very light background for footer, distinct from body */
            border-top: 1px solid #f0f2f5; /* Subtle border at the top */
            padding: 1.75rem 2.5rem; /* Consistent padding */
            display: flex;
            justify-content: flex-end;
            gap: 1rem; /* More space between buttons */
        }

        /* Form Control Styling (The Sleek Look) */
        .form-floating .form-control {
            background-color: #f8fafd; /* Light background for inputs */
            border: 1px solid #f0f2f5; /* Subtle default border */
            border-radius: 0.75rem; /* More rounded inputs */
            padding: 1rem 1.25rem; /* Adjust padding for aesthetics */
            height: calc(3.5rem + 2px);
            box-shadow: none;
            transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94); /* Smooth transitions */
            color: #344767; /* Input text color */
            font-size: 1.05rem; /* Slightly larger input font */
        }
        .form-floating .form-control:focus {
            background-color: #ffffff; /* White background on focus for contrast */
            border-color: #6a1b9a; /* Primary color border on focus */
            box-shadow: 0 0 0 0.2rem rgba(106, 27, 154, 0.1); /* Lighter, more elegant focus glow */
            transform: translateY(-2px); /* Very subtle lift on focus */
        }
        /* Adjustments for textarea specifically */
        .form-floating > textarea.form-control {
            min-height: 12rem; /* Taller textarea for more input */
            padding-top: 1.25rem; /* Adjust padding for textarea label */
            padding-bottom: 1.25rem;
        }
        /* Adjustments for labels with light input background */
        .form-floating > label {
            padding: 1.15rem 1.25rem; /* Match input padding for label */
            color: #8898aa; /* Muted label color */
            font-size: 1.05rem; /* Slightly larger label font */
            transition: opacity 0.2s ease, transform 0.2s ease, color 0.2s ease; /* Add color transition */
        }
        .form-floating > .form-control:focus ~ label,
        .form-floating > .form-control:not(:placeholder-shown) ~ label,
        .form-floating > .form-select:focus ~ label,
        .form-floating > .form-select:not([size]):: -moz-focus-inner ~ label,
        .form-floating > .form-select:not([size]).is-valid ~ label,
        .form-floating > .form-select:not([size]).is-invalid ~ label {
            color: #6a1b9a; /* Label color changes to primary on active/filled */
        }


        /* Validation Feedback */
        .form-control.is-invalid {
            border-color: #e30000; /* More distinct red for invalid inputs */
            background-color: #fff9f9; /* Very subtle red tint background */
        }
        .invalid-feedback {
            font-size: 0.9em; /* Slightly larger for readability */
            color: #e30000; /* Clearer red for feedback */
            margin-top: 0.5rem; /* More space below input */
            font-weight: 500;
        }

        /* Alert Styling (Enhanced) */
        .alert-danger {
            border-radius: 1rem; /* Rounded corners for alerts */
            padding: 1.5rem 2rem; /* More padding for alerts */
            background-color: #fff0f0; /* Very light red background */
            border-color: #ffcccc; /* Soft red border */
            color: #cc0000; /* Darker red text */
            box-shadow: 0 4px 8px rgba(255,0,0,0.08); /* Subtle alert shadow */
        }
        .alert-danger .alert-heading {
            color: #b30000; /* Even darker heading for alerts */
            font-weight: 700;
        }
        .alert .btn-close {
            font-size: 0.9em; /* Smaller close button */
            position: relative;
            top: 2px;
        }

        /* Page Header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2.5rem; /* More space below header */
            padding-bottom: 1rem; /* Padding below text */
            border-bottom: 1px solid #f0f2f5; /* Subtle separator */
        }
        .page-header h1 {
            font-size: 2.2rem; /* Consistent large heading */
            font-weight: 700;
            color: #344767;
        }
    </style>
@endpush

@section('content')
    <div class="page-header"> {{-- Using a custom class for cleaner header styling --}}
        <h1 class="h2 text-dark">Edit Group: {{ $group->name }}</h1>
        <a href="{{ route('groups.show', $group->id) }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i> Back to Group Details
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <h5 class="alert-heading"><i class="fas fa-exclamation-circle me-2"></i>Validation Errors</h5>
            <ul class="mb-0 ps-3"> {{-- ps-3 for left padding on list --}}
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card summary-card">
        <div class="card-header">
            Update Group Details
        </div>
        <div class="card-body">
            <form action="{{ route('groups.update', $group->id) }}" method="POST" id="editGroupForm"> {{-- Added ID to form --}}
                @csrf
                @method('PUT')

                {{-- Group Name (Floating Label) --}}
                <div class="form-floating mb-4"> {{-- Increased margin-bottom for more space --}}
                    <input
                        type="text"
                        class="form-control @error('name') is-invalid @enderror"
                        id="name"
                        name="name"
                        value="{{ old('name', $group->name) }}"
                        placeholder="Group Name"
                        required
                    >
                    <label for="name">Group Name</label>
                    @error('name')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- Group Type (Floating Label) --}}
                <div class="form-floating mb-4">
                    <input
                        type="text"
                        class="form-control @error('group_type') is-invalid @enderror"
                        id="group_type"
                        name="group_type"
                        value="{{ old('group_type', $group->group_type) }}"
                        placeholder="e.g., Ministry, Age Group"
                    >
                    <label for="group_type">Group Type</label>
                    @error('group_type')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- Description (Floating Label Textarea) --}}
                <div class="form-floating mb-0"> {{-- No bottom margin here, as it's the last field before footer --}}
                    <textarea
                        class="form-control @error('description') is-invalid @enderror"
                        id="description"
                        name="description"
                        placeholder="Group Description"
                    >{{ old('description', $group->description) }}</textarea>
                    <label for="description">Description</label>
                    @error('description')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

            </form>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary" form="editGroupForm">
                <i class="fas fa-save me-2"></i> Update Group
            </button>
            <a href="{{ route('groups.show', $group->id) }}" class="btn btn-secondary">
                <i class="fas fa-times me-2"></i> Cancel
            </a>
        </div>
    </div>
@endsection