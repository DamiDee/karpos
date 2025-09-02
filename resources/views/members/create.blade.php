@extends('layouts.app') {{-- Extend the base layout --}}

@section('title', 'Add New Member') {{-- Set the page title --}}

@push('styles')
    <style>
        /* General Body and Text Styling - Even Lighter */
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafd; /* Even lighter background for an airy feel */
            color: #344767; /* Primary text color */
        }

        /* Consistent Button and Link Styling - Retained, but review transition for fluidity */
        .btn-primary {
            background-color: #6a1b9a; /* Deep purple */
            border-color: #6a1b9a;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); /* Slightly different, smoother cubic-bezier */
            box-shadow: 0 4px 8px rgba(106, 27, 154, 0.2); /* Softer shadow */
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            border-radius: 0.65rem; /* Slightly more rounded buttons */
        }
        .btn-primary:hover {
            background-color: #4a148c;
            border-color: #4a148c;
            box-shadow: 0 6px 12px rgba(106, 27, 154, 0.3); /* Enhanced shadow on hover */
            transform: translateY(-2px);
        }
        .btn-secondary {
            background-color: #dee2e6; /* Lighter secondary button */
            border-color: #dee2e6;
            color: #495057; /* Darker text for contrast */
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

        /* Card Styling for the Form Container - Lighter Shadow, More Spacious */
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

        /* Form Control Styling for Floating Labels - THE SLEEKEST! */
        .form-floating .form-control,
        .form-floating .form-select {
            background-color: #fdfefe; /* Extremely light background for inputs */
            border: none; /* No top, left, or right border */
            border-bottom: 1px solid #e0e0e0; /* Subtle bottom border by default */
            border-radius: 0.5rem 0.5rem 0 0; /* Only top corners rounded */
            padding: 1.25rem 1.25rem 0.75rem 1.25rem; /* Adjusted padding for floating label and bottom border */
            height: calc(3.5rem + 2px);
            box-shadow: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); /* Very smooth transition */
            color: #344767;
            font-size: 1.0rem; /* Slightly smaller font for lighter feel */
        }
        .form-floating .form-control:focus,
        .form-floating .form-select:focus {
            background-color: #ffffff; /* White background on focus for subtle pop */
            border-color: transparent; /* Borders remain transparent */
            box-shadow: 0 1px 0 0 #6a1b9a; /* Use box-shadow to simulate an animated bottom border */
            transform: translateY(-1px); /* Subtle lift on focus */
        }
        /* Adjustments for textarea specifically */
        .form-floating > textarea.form-control {
            min-height: 14rem; /* Even taller textarea */
            padding-top: 1.5rem; /* Adjust padding for textarea label */
            padding-bottom: 0.75rem;
            border-radius: 0.75rem; /* Full border-radius for textarea since it's multi-line */
            border: 1px solid #e0e0e0; /* Default border for textarea */
        }
        .form-floating > textarea.form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(106, 27, 154, 0.1); /* Standard glow for textarea on focus */
            border-color: #6a1b9a;
            transform: translateY(-1px); /* Match lift */
        }
        /* Adjustments for labels */
        .form-floating > label {
            padding: 1.15rem 1.25rem;
            color: #8898aa; /* Muted label color */
            font-size: 0.9rem; /* Slightly smaller label font for airy feel */
            transition: opacity 0.2s ease, transform 0.2s ease, color 0.2s ease;
        }
        .form-floating > .form-control:focus ~ label,
        .form-floating > .form-control:not(:placeholder-shown) ~ label,
        .form-floating > .form-select:focus ~ label,
        .form-floating > .form-select:not(:placeholder-shown) ~ label { /* Ensures selects also trigger label movement */
            color: #6a1b9a; /* Label color changes to primary on active/filled */
            transform: scale(0.8) translateY(-0.8rem) translateX(0.1rem); /* Fine-tuned transform for sleeker float */
        }

        /* Validation Feedback */
        .form-control.is-invalid {
            border-bottom: 1px solid #e30000; /* Red bottom border for invalid inputs */
            background-color: #fffafa; /* Very subtle red tint */
        }
        .form-floating > textarea.form-control.is-invalid { /* Full border for invalid textarea */
            border-color: #e30000;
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
            <h1 class="h2 text-dark">Add New Member</h1>
            <a href="{{ route('members.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i> Back to Members List
            </a>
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
                Member Details
            </div>
            <div class="card-body">
                <form action="{{ route('members.store') }}" method="POST" id="createMemberForm">
                    @csrf

                    <div class="row g-5"> {{-- Increased gutter gap to g-5 for more space --}}
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control @error('first_name') is-invalid @enderror" id="first_name" name="first_name" value="{{ old('first_name') }}" placeholder="First Name" required>
                                <label for="first_name">First Name</label>
                                @error('first_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control @error('last_name') is-invalid @enderror" id="last_name" name="last_name" value="{{ old('last_name') }}" placeholder="Last Name" required>
                                <label for="last_name">Last Name</label>
                                @error('last_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="Email">
                                <label for="email">Email</label>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control @error('phone_number') is-invalid @enderror" id="phone_number" name="phone_number" value="{{ old('phone_number') }}" placeholder="Phone Number">
                                <label for="phone_number">Phone Number</label>
                                @error('phone_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="date" class="form-control @error('date_of_birth') is-invalid @enderror" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth') }}" placeholder="Date of Birth">
                                <label for="date_of_birth">Date of Birth</label>
                                @error('date_of_birth')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-floating">
                                <select class="form-select @error('gender') is-invalid @enderror" id="gender" name="gender" aria-label="Gender">
                                    <option value="">Select Gender</option>
                                    <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                                    <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                                    <option value="Other" {{ old('gender') == 'Other' ? 'selected' : '' }}>Other</option>
                                </select>
                                <label for="gender">Gender</label>
                                @error('gender')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-floating">
                                <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" placeholder="Address" style="height: 140px;">{{ old('address') }}</textarea>
                                <label for="address">Address</label>
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="text" class="form-control @error('city') is-invalid @enderror" id="city" name="city" value="{{ old('city') }}" placeholder="City">
                                <label for="city">City</label>
                                @error('city')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="text" class="form-control @error('state') is-invalid @enderror" id="state" name="state" value="{{ old('state') }}" placeholder="State">
                                <label for="state">State</label>
                                @error('state')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="text" class="form-control @error('country') is-invalid @enderror" id="country" name="country" value="{{ old('country') }}" placeholder="Country">
                                <label for="country">Country</label>
                                @error('country')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="date" class="form-control @error('join_date') is-invalid @enderror" id="join_date" name="join_date" value="{{ old('join_date') }}" placeholder="Join Date">
                                <label for="join_date">Join Date</label>
                                @error('join_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-floating">
                                <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" aria-label="Status" required>
                                    <option value="Active" {{ old('status', 'Active') == 'Active' ? 'selected' : '' }}>Active</option>
                                    <option value="Inactive" {{ old('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                                <label for="status">Status</label>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- If you uncomment the profile picture input, remember to add 'enctype="multipart/form-data"' to the form tag --}}
                        {{-- <div class="col-12">
                            <div class="form-group mb-0">
                                <label for="profile_picture" class="form-label">Profile Picture:</label>
                                <input type="file" class="form-control @error('profile_picture') is-invalid @enderror" id="profile_picture" name="profile_picture">
                                @error('profile_picture')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div> --}}
                    </div>
                </form>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary" form="createMemberForm">
                    <i class="fas fa-user-plus me-2"></i> Create Member
                </button>
                <a href="{{ route('members.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times me-2"></i> Cancel
                </a>
            </div>
        </div>
    </div>
@endsection