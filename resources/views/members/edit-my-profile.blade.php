@extends('layouts.app') {{-- Extend the base layout --}}

@section('title', 'Edit My Profile') {{-- Set the page title --}}

@section('content') {{-- Define the content section --}}

    <h1>Edit My Profile</h1>

    <p>Update your profile information below.</p>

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

    {{-- The form action points to the updateMyProfile route --}}
    <form action="{{ route('member.updateMyProfile') }}" method="POST">
        @csrf {{-- CSRF protection --}}
        @method('PUT') {{-- Spoof PUT request for updates --}}

        {{-- --- Profile Fields Members Can Edit --- --}}
        {{-- Decide which fields members are allowed to edit --}}

        <div class="mb-3">
            <label for="first_name" class="form-label">First Name:</label>
            <input type="text" class="form-control @error('first_name') is-invalid @enderror" id="first_name" name="first_name" value="{{ old('first_name', $member->first_name) }}" required>
             @error('first_name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

         <div class="mb-3">
            <label for="last_name" class="form-label">Last Name:</label>
            <input type="text" class="form-control @error('last_name') is-invalid @enderror" id="last_name" name="last_name" value="{{ old('last_name', $member->last_name) }}" required>
             @error('last_name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email Address:</label>
            {{-- Email might require special handling (verification) or be non-editable by member --}}
             {{-- For now, display it, but maybe make it read-only --}}
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $member->email) }}" readonly> {{-- Made read-only for simplicity --}}
             @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

         <div class="mb-3">
            <label for="phone_number" class="form-label">Phone Number:</label>
            <input type="text" class="form-control @error('phone_number') is-invalid @enderror" id="phone_number" name="phone_number" value="{{ old('phone_number', $member->phone_number) }}">
             @error('phone_number')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Add other fields here that members are allowed to edit (e.g., address, city, state, country) --}}
        {{-- Example for Address: --}}
        {{-- <div class="mb-3">
            <label for="address" class="form-label">Address:</label>
            <input type="text" class="form-control @error('address') is-invalid @enderror" id="address" name="address" value="{{ old('address', $member->address) }}">
             @error('address')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div> --}}

        {{-- Fields like status, join_date are likely admin-only --}}


        <button type="submit" class="btn btn-primary">Update Profile</button>
         {{-- Link back to the dashboard --}}
         <a href="{{ route('member.dashboard') }}" class="btn btn-secondary">Cancel</a>
    </form>

@endsection