@extends('layouts.app') {{-- Extend the base layout --}}

@section('title', 'Check In for ' . $event->name) {{-- Set the page title --}}

@section('content') {{-- Define the content section --}}

    <h1>Check In for "{{ $event->name }}"</h1>
    <p><strong>Event Date:</strong> {{ $event->start_date?->format('Y-m-d H:i') ?? 'Date N/A' }}</p>
    <p>Please confirm your identity to mark your attendance.</p>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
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

    {{-- Check if the logged-in user's email matches a member email --}}
    {{-- We'll assume for now that the logged-in user corresponds to a member via email --}}
    @php
        $loggedInUserEmail = Auth::user()->email;
        // We need a way to find the member based on the logged-in user's email
        // This requires the relationship or finding the member here.
        // For now, we'll just display the logged-in user's email as confirmation.
    @endphp

    {{-- Simple form assuming check-in is confirmation for the logged-in user --}}
    {{-- We'll link the User to Member later for a more robust check --}}
     <div class="card">
        <div class="card-body">
            <p>You are currently logged in as: <strong>{{ Auth::user()->name }} ({{ $loggedInUserEmail }})</strong></p>

            <p>Click the button below to confirm your attendance for this event.</p>

            <form action="{{ route('attendance.processCheckin', $event->id) }}" method="POST">
                @csrf {{-- CSRF protection --}}
        
                <input type="hidden" name="user_id" value="{{ Auth::user()->id }}">


                <button type="submit" class="btn btn-primary">Mark My Attendance</button>
                 <a href="{{ route('events.show', $event->id) }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
     </div>


    {{-- A more advanced check-in could involve searching for a member by email/phone here --}}
    {{-- For a member *not* logged in, you might have a form: --}}
    {{-- <form action="..." method="POST"> ... input for email/phone ... button ... </form> --}}


@endsection {{-- End the content section --}}