@extends('layouts.app')
@section('title', 'Send Event Invitations')
@section('content')
<div class="container">
    <h1>Send Invitations for "{{ $event->name }}"</h1>
    <p class="lead">Select members or groups to invite to this event. They will receive an email with an RSVP link.</p>

    @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if (session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card summary-card">
        <div class="card-header">
            Select Audience
        </div>
        <div class="card-body">
            <form action="{{ route('events.sendInvitations', $event->id) }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="target_type" class="form-label">Invitation Target</label>
                    <select class="form-select" id="target_type" name="target_type" onchange="toggleInvitationTargetFields()">
                        <option value="all" {{ old('target_type') == 'all' ? 'selected' : '' }}>All Members</option>
                        <option value="members" {{ old('target_type') == 'members' ? 'selected' : '' }}>Specific Members</option>
                        <option value="groups" {{ old('target_type') == 'groups' ? 'selected' : '' }}>Specific Groups</option>
                    </select>
                </div>

                <div class="mb-3" id="member-select-field" style="display: {{ old('target_type') == 'members' ? 'block' : 'none' }};">
                    <label for="member_ids" class="form-label">Select Members</label>
                    <select class="form-select" id="member_ids" name="member_ids[]" multiple size="10">
                        @foreach($allMembers as $member)
                            <option value="{{ $member->id }}" {{ in_array($member->id, old('member_ids', [])) ? 'selected' : '' }}
                                    @if(in_array($member->id, $invitedMemberIds)) disabled title="Already invited" @endif>
                                {{ $member->first_name }} {{ $member->last_name }} ({{ $member->user->email ?? 'No User Account' }})
                                @if(in_array($member->id, $invitedMemberIds)) - Invited @endif
                            </option>
                        @endforeach
                    </select>
                    <div class="form-text">Hold Ctrl/Cmd to select multiple. Disabled members are already invited.</div>
                </div>

                <div class="mb-3" id="group-select-field" style="display: {{ old('target_type') == 'groups' ? 'block' : 'none' }};">
                    <label for="group_ids" class="form-label">Select Groups</label>
                    <select class="form-select" id="group_ids" name="group_ids[]" multiple size="5">
                        @foreach($groups as $group)
                            <option value="{{ $group->id }}" {{ in_array($group->id, old('group_ids', [])) ? 'selected' : '' }}>{{ $group->name }} ({{ $group->members->count() }} members)</option>
                        @endforeach
                    </select>
                    <div class="form-text">Hold Ctrl/Cmd to select multiple.</div>
                </div>

                <button type="submit" class="btn btn-primary">Send Invitations</button>
                <a href="{{ route('events.show', $event->id) }}" class="btn btn-secondary">Back to Event</a>
            </form>
        </div>
    </div>
</div>

<script>
    function toggleInvitationTargetFields() {
        const targetType = document.getElementById('target_type').value;
        document.getElementById('member-select-field').style.display = (targetType === 'members') ? 'block' : 'none';
        document.getElementById('group-select-field').style.display = (targetType === 'groups') ? 'block' : 'none';
    }
    document.addEventListener('DOMContentLoaded', toggleInvitationTargetFields); // Run on load
</script>
@endsection
