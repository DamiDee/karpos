@extends('layouts.app') {{-- Extend your base application layout --}}

@section('title', 'Unauthorized Access') {{-- Set a specific title --}}

@section('content')

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-danger text-white">
                        Unauthorized Access (403)
                    </div>
                    <div class="card-body">
                        <h1 class="text-danger">Access Denied</h1>
                        <p class="lead">You do not have permission to view this page or perform this action.</p>

                        {{-- Display the specific message from abort(403, '...') if available --}}
                        @if ($exception->getMessage())
                            <p class="text-muted">{{ $exception->getMessage() }}</p>
                        @endif

                        <hr>
                        <p>Please contact an administrator if you believe this is an error.</p>

                        {{-- Optional: Add a link to a safe page, like the dashboard or home --}}
                        <a href="{{ url('/') }}" class="btn btn-primary">Go to Home</a>
                        @auth
                             @if(Route::has('dashboard'))
                                <a href="{{ route('dashboard') }}" class="btn btn-secondary">Go to Dashboard</a>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection