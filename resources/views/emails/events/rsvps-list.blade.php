@extends('layouts.app')
@section('title', 'RSVP List for ' . $event->name)
@section('content')
<div class="container">
    <h1>RSVP List for "{{ $event->name }}"</h1>
    <p class="lead">Overview of invitations sent and responses received.</p>

    <div class="mb-4">
        <a href="{{ route('events.show', $event->id) }}" class="btn btn-secondary"><i class="fas fa-arrow-left me-2"></i>Back to Event Details</a>
        <a href="{{ route('events.sendInvitationsForm', $event->id) }}" class="btn btn-primary"><i class="fas fa-paper-plane me-2"></i>Send More Invitations</a>
    </div>

    @if ($event->members->isEmpty())
        <div class="alert alert-info">
            No invitations have been sent for this event yet.
        </div>
    @else
        <div class="card summary-card">
            <div class="card-header">
                RSVP Summary
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-4 mb-3">
                        <h5>Total Invited</h5>
                        <p class="display-5 fw-bold">{{ $event->members->count() }}</p>
                    </div>
                    <div class="col-md-4 mb-3">
                        <h5>Accepted</h5>
                        <p class="display-5 fw-bold text-success">{{ $event->members->where('pivot.rsvp_status', 'accepted')->count() }}</p>
                    </div>
                    <div class="col-md-4 mb-3">
                        <h5>Declined</h5>
                        <p class="display-5 fw-bold text-danger">{{ $event->members->where('pivot.rsvp_status', 'declined')->count() }}</p>
                    </div>
                    <div class="col-md-4 mb-3">
                        <h5>Pending</h5>
                        <p class="display-5 fw-bold text-warning">{{ $event->members->where('pivot.rsvp_status', 'pending')->count() }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card summary-card mt-4">
            <div class="card-header">
                Detailed RSVP List
            </div>
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Member Name</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>RSVP At</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($event->members as $member)
                            <tr>
                                <td><a href="{{ route('members.show', $member->id) }}">{{ $member->first_name }} {{ $member->last_name }}</a></td>
                                <td>{{ $member->user->email ?? 'N/A' }}</td>
                                <td>
                                    @php
                                        $statusClass = [
                                            'accepted' => 'success',
                                            'declined' => 'danger',
                                            'pending' => 'warning',
                                        ][$member->pivot->rsvp_status] ?? 'secondary';
                                    @endphp
                                    <span class="badge bg-{{ $statusClass }}">{{ ucfirst($member->pivot->rsvp_status) }}</span>
                                </td>
                                <td>{{ $member->pivot->rsvp_at?->format('Y-m-d H:i') ?? 'N/A' }}</td>
                                <td>{{ $member->pivot->rsvp_notes ?? 'N/A' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
