<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - @yield('title', 'Page')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Font Awesome CSS (REQUIRED for icons in dashboard and sidebar) --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    {{-- Google Fonts (REQUIRED for consistent typography) --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    {{-- Add any custom CSS files here if needed --}}
    {{-- <link rel="stylesheet" href="{{ asset('css/app.css') }}"> --}}

    {{-- Yield for page-specific CSS --}}
    @yield('styles')
</head>
<body>
    <div id="app">
        {{-- Basic Navigation/Header --}}
        <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm"> {{-- Added shadow-sm for a subtle lift --}}
            <div class="container">
                <a class="navbar-brand fw-bold text-primary" href="{{ url('/') }}">Church Manager</a> {{-- Added fw-bold and text-primary for brand --}}
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav me-auto">
                        {{-- Navigation Links --}}
                        @auth
                            @if (Auth::user()->is_admin)
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('members.index') }}">Members List</a>
                                </li>
                            @else
                                @if (Auth::user()->member)
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{ route('member.dashboard') }}">My Dashboard</a>
                                    </li>
                                @endif
                            @endif
                        @endguest
                         <li class="nav-item">
                            <a class="nav-link" href="{{ route('groups.index') }}">Groups</a>
                        </li>
                         <li class="nav-item">
                            <a class="nav-link" href="{{ route('events.index') }}">Events</a>
                        </li>

                        {{-- Admin-Only Reports Dropdown or Links --}}
                         @auth
                            @if (Auth::user()->is_admin)
                                <li class="nav-item dropdown"> {{-- Changed to dropdown --}}
                                    <a class="nav-link dropdown-toggle" href="#" id="navbarReportsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        Reports
                                    </a>
                                    <ul class="dropdown-menu" aria-labelledby="navbarReportsDropdown">
                                        <li><a class="dropdown-item" href="{{ route('attendance.reports.recentEventsGraph') }}">Attendance Graph</a></li>
                                        <li><a class="dropdown-item" href="{{ route('attendance.reports.dateRangeForm') }}">Attendance Report</a></li>
                                        {{-- Add other admin report links here as dropdown items --}}
                                    </ul>
                                </li>
                            @endif
                        @endauth
                    </ul>

                    {{-- Auth/Guest Links --}}
                     <ul class="navbar-nav">
                        @guest
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('login') }}">Login</a>
                            </li>
                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">Register</a>
                                </li>
                            @endif
                        @endguest
                        @auth
                             {{-- Dashboard link for logged-in users --}}
                            
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    {{ Auth::user()->name }}
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                    <li><a class="dropdown-item" href="{{ route('member.dashboard') }}">My Personal Dashboard</a></li>
                                    {{-- Add other user-specific links here, e.g., Profile Settings --}}
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form action="{{ route('logout') }}" method="POST" class="d-flex">
                                            @csrf
                                            <button type="submit" class="dropdown-item">Logout</button>
                                        </form>
                                    </li>
                                </ul>
                            </li>
                        @endauth
                     </ul>
                </div>
            </div>
        </nav>

        <main class="py-4 bg-light"> {{-- Added bg-light for consistency with dashboard background --}}
            <div class="container">
                 {{-- Success/Error Messages --}}
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                 @yield('content')
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Add any custom JS files here if needed --}}
    {{-- <script src="{{ asset('js/app.js') }}"></script> --}}

    {{-- YIELD FOR PAGE-SPECIFIC JAVASCRIPT --}}
    @yield('scripts')

</body>
</html>