@extends('layouts.app')
@section('title', 'RSVP for ' . $event->name)
@section('content')
<div class="container text-center">
    <div class="card summary-card mx-auto" style="max-width: 600px;">
        <div class="card-header">
            <h3>RSVP for "{{ $event->name }}"</h3>
        </div>
        <div class="card-body">
            <p class="lead">Dear {{ $member->first_name }} {{ $member->last_name }},</p>
            <p class="mb-4">Please let us know if you will be able to attend the event:</p>

            <h5 class="mb-3">Event Details:</h5>
            <p><strong>Type:</strong> {{ $event->type }}</p>
            <p><strong>Date & Time:</strong> {{ $event->start_date?->format('l, F j, Y H:i A') ?? 'N/A' }}</p>
            <p><strong>Description:</strong> {{ $event->description }}</p>

            <hr class="my-4">

            <form action="{{ route('events.rsvp.process', ['event' => $event->id, 'member' => $member->id, 'signature' => request()->query('signature')]) }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="rsvp_status" class="form-label">Your Response:</label>
                    <select class="form-select form-select-lg" id="rsvp_status" name="rsvp_status" required>
                        <option value="">-- Please Select --</option>
                        <option value="accepted" {{ old('rsvp_status', $pivot->rsvp_status) == 'accepted' ? 'selected' : '' }}>Attending</option>
                        <option value="declined" {{ old('rsvp_status', $pivot->rsvp_status) == 'declined' ? 'selected' : '' }}>Not Attending</option>
                        <option value="pending" {{ old('rsvp_status', $pivot->rsvp_status) == 'pending' ? 'selected' : '' }}>Undecided (Pending)</option>
                    </select>
                    @error('rsvp_status') <div class="text-danger">{{ $message }}</div> @enderror
                </div>

                <div class="mb-4">
                    <label for="rsvp_notes" class="form-label">Notes (e.g., dietary restrictions, questions):</label>
                    <textarea class="form-control" id="rsvp_notes" name="rsvp_notes" rows="3">{{ old('rsvp_notes', $pivot->rsvp_notes ?? '') }}</textarea>
                    @error('rsvp_notes') <div class="text-danger">{{ $message }}</div> @enderror
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-100">Submit RSVP</button>
            </form>
        </div>
        <div class="card-footer text-muted">
            Your response will help us plan better.
        </div>
    </div>
</div>
@endsection
