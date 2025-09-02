@extends('layouts.app')
@section('title', isset($announcement) ? 'Edit Announcement' : 'Create Announcement')
@section('content')
<div class="container">
    <h1>{{ isset($announcement) ? 'Edit Announcement' : 'Create New Announcement' }}</h1>
    <form action="{{ isset($announcement) ? route('announcements.update', $announcement->id) : route('announcements.store') }}" method="POST">
        @csrf
        @if(isset($announcement)) @method('PUT') @endif

        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $announcement->title ?? '') }}" required>
            @error('title') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="content" class="form-label">Content</label>
            <textarea class="form-control" id="content" name="content" rows="5" required>{{ old('content', $announcement->content ?? '') }}</textarea>
            @error('content') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="scheduled_at" class="form-label">Scheduled At (Leave empty for immediate send)</label>
            <input type="datetime-local" class="form-control" id="scheduled_at" name="scheduled_at" value="{{ old('scheduled_at', isset($announcement) && $announcement->scheduled_at ? $announcement->scheduled_at->format('Y-m-d\TH:i') : '') }}">
            @error('scheduled_at') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="target_audience" class="form-label">Target Audience</label>
            <select class="form-select" id="target_audience" name="target_audience" onchange="toggleGroupsField()">
                <option value="all" {{ (old('target_audience', $announcement->target_audience ?? '') == 'all') ? 'selected' : '' }}>All Members</option>
                <option value="groups" {{ (old('target_audience', $announcement->target_audience ?? '') == 'groups') ? 'selected' : '' }}>Specific Groups</option>
            </select>
            @error('target_audience') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3" id="groups-field" style="display: {{ (old('target_audience', $announcement->target_audience ?? '') == 'groups') ? 'block' : 'none' }};">
            <label for="groups" class="form-label">Select Groups</label>
            <select class="form-select" id="groups" name="groups[]" multiple>
                @foreach($groups as $group)
                    <option value="{{ $group->id }}" {{ (in_array($group->id, old('groups', $selectedGroups ?? []))) ? 'selected' : '' }}>{{ $group->name }}</option>
                @endforeach
            </select>
            @error('groups') <div class="text-danger">{{ $message }}</div> @enderror
            @error('groups.*') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-primary">{{ isset($announcement) ? 'Update' : 'Create' }} Announcement</button>
        <a href="{{ route('announcements.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<script>
    function toggleGroupsField() {
        const targetAudience = document.getElementById('target_audience').value;
        const groupsField = document.getElementById('groups-field');
        if (targetAudience === 'groups') {
            groupsField.style.display = 'block';
        } else {
            groupsField.style.display = 'none';
        }
    }
    document.addEventListener('DOMContentLoaded', toggleGroupsField); // Run on load
</script>
@endsection