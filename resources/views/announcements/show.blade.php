@extends('layouts.app')
@section('title', 'Announcement Details: ' . $announcement->title)
@section('content')
<div class="container">
    <h1>Announcement Details: "{{ $announcement->title }}"</h1>
    <p class="lead">Sent to {{ ucfirst($announcement->target_audience) }}</p>

    <div class="card summary-card mb-4">
        <div class="card-header">
            Announcement Information
        </div>
        <div class="card-body">
            <p><strong>Title:</strong> {{ $announcement->title }}</p>
            <p><strong>Content:</strong></p>
            <div class="alert alert-light border">
                {{ $announcement->content }}
            </div>
            <p><strong>Scheduled At:</strong> {{ $announcement->scheduled_at?->format('Y-m-d H:i:s') ?? 'Immediately (Sent on Creation)' }}</p>
            <p><strong>Status:</strong> <span class="badge bg-{{ $announcement->status === 'sent' ? 'success' : ($announcement->status === 'scheduled' ? 'info' : 'secondary') }}">{{ ucfirst($announcement->status) }}</span></p>
            <p><strong>Created At:</strong> {{ $announcement->created_at->format('Y-m-d H:i:s') }}</p>
            <p><strong>Last Updated:</strong> {{ $announcement->updated_at->format('Y-m-d H:i:s') }}</p>

            @if ($announcement->target_audience === 'groups' && $announcement->groups->isNotEmpty())
                <h5 class="mt-4">Target Groups:</h5>
                <ul>
                    @foreach ($announcement->groups as $group)
                        <li>{{ $group->name }}</li>
                    @endforeach
                </ul>
            @elseif ($announcement->target_audience === 'groups')
                <p class="text-muted mt-4">No specific groups selected for this announcement.</p>
            @endif
        </div>
        <div class="card-footer">
            <a href="{{ route('announcements.index') }}" class="btn btn-secondary">Back to List</a>
            <a href="{{ route('announcements.edit', $announcement->id) }}" class="btn btn-warning">Edit Announcement</a>
            <form action="{{ route('announcements.destroy', $announcement->id) }}" method="POST" style="display:inline-block;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this announcement?')">Delete</button>
            </form>
        </div>
    </div>
</div>
@endsection