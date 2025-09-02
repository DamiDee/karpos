@extends('layouts.app')
    @section('title', 'Announcements')
    @section('content')
    <div class="container">
        <h1>Announcements <a href="{{ route('announcements.create') }}" class="btn btn-primary btn-sm">Create New</a></h1>
        @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
        @if (session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

        @if ($announcements->isEmpty())
            <p>No announcements yet.</p>
        @else
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Scheduled At</th>
                        <th>Status</th>
                        <th>Target</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($announcements as $announcement)
                        <tr>
                            <td>{{ $announcement->title }}</td>
                            <td>{{ $announcement->scheduled_at?->format('Y-m-d H:i') ?? 'Immediately' }}</td>
                            <td><span class="badge bg-{{ $announcement->status === 'sent' ? 'success' : ($announcement->status === 'scheduled' ? 'info' : 'secondary') }}">{{ ucfirst($announcement->status) }}</span></td>
                            <td>{{ ucfirst($announcement->target_audience) }}</td>
                            <td>
                                <a href="{{ route('announcements.show', $announcement->id) }}" class="btn btn-info btn-sm">View</a>
                                <a href="{{ route('announcements.edit', $announcement->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('announcements.destroy', $announcement->id) }}" method="POST" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $announcements->links() }}
        @endif
    </div>
    @endsection
    