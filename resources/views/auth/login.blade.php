@extends('layouts.app') {{-- Extend your main app layout --}}

@section('title', 'Login')

@push('styles')
    <style>
        /* General Body and Text Styling */
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafd; /* Even lighter background for an airy feel */
            color: #344767; /* Primary text color */
            line-height: 1.6;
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
        .btn-secondary { /* Added for consistent styling, though not used directly here */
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
        .card-footer { /* Not directly used here, but for consistency */
            background-color: #fbfdff;
            border-top: 1px solid #f5f7f9;
            padding: 2rem 3rem;
            display: flex;
            justify-content: flex-end;
            gap: 1.25rem;
        }

        /* Form Control Styling */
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
        /* Checkbox styling */
        .form-check-input {
            border-radius: 0.35rem; /* Slightly rounded checkbox */
            border: 1px solid #ced4da;
            width: 1.15em; /* Match size with bootstrap standards */
            height: 1.15em;
            margin-top: 0.25em;
            vertical-align: top;
            background-color: #fff;
            appearance: none; /* Remove default browser styling */
            -webkit-appearance: none;
            color-adjust: exact;
            background-repeat: no-repeat;
            background-position: center;
            background-size: 65% 65%;
            transition: background-color 0.15s ease-in-out, border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }
        .form-check-input:checked {
            background-color: #6a1b9a; /* Deep purple on check */
            border-color: #6a1b9a;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20'%3e%3cpath fill='none' stroke='%23fff' stroke-linecap='round' stroke-linejoin='round' stroke-width='3' d='m6 10 3 3 6-6'/%3e%3c/svg%3e");
        }
        .form-check-input:focus {
            border-color: #6a1b9a;
            outline: 0;
            box-shadow: 0 0 0 0.25rem rgba(106, 27, 154, 0.25);
        }
        .form-check-label {
            color: #5c677d; /* Muted label color */
            font-size: 0.95rem;
        }


        /* Validation Feedback */
        .is-invalid {
            border-color: #e30000 !important; /* Red border for invalid inputs */
        }
        .invalid-feedback {
            font-size: 0.85em; /* Slightly smaller for compactness */
            color: #e30000;
            margin-top: 0.4rem; /* Reduced margin */
            font-weight: 500;
        }

        /* Session Status Alert */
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

        /* Page Header - For Login Page */
        .page-header {
            margin-bottom: 2.5rem; /* Adjusted for centered login */
            text-align: center;
        }
        .page-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            color: #344767;
            margin-bottom: 0.5rem;
        }
        .page-header p {
            font-size: 1.1rem;
            color: #5c677d;
        }
    </style>
@endpush

@section('content')
    <div class="container d-flex justify-content-center align-items-center" style="min-height: calc(100vh - 100px);"> {{-- Added flexbox for centering --}}
        <div class="col-md-6 col-lg-5 col-xl-4"> {{-- Restrict width for better aesthetics --}}

            <div class="page-header">
                <h1 class="text-dark">Welcome Back!</h1>
                <p class="text-muted">Sign in to access your dashboard.</p>
            </div>

            {{-- Session Status --}}
            @if (session('status'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i> {{ session('status') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card summary-card">
                <div class="card-body">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input id="email" class="form-control @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" />
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input id="password" class="form-control @error('password') is-invalid @enderror" type="password" name="password" required autocomplete="current-password" />
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <div class="form-check">
                                <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
                                <label for="remember_me" class="form-check-label">{{ __('Remember me') }}</label>
                            </div>
                        </div>

                        <div class="d-flex align-items-center justify-content-between">
                            @if (Route::has('password.request'))
                                <a class="text-sm" href="{{ route('password.request') }}">
                                    {{ __('Forgot your password?') }}
                                </a>
                            @endif

                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-sign-in-alt me-2"></i> {{ __('Log in') }}
                            </button>
                        </div>
                    </form>
                </div>
                <div class="card-footer d-flex justify-content-between align-items-center">
                    <span class="text-muted">Don't have an account?</span>
                    <a href="{{ route('register') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-user-plus me-2"></i> Register
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection