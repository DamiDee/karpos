@extends('layouts.app') {{-- Extend the base layout --}}

@section('title', 'Group Details: ' . $group->name) {{-- Set the page title --}}

@section('content') {{-- Define the content section --}}
        <h1>Group Details: {{ $group->name }}</h1>

        <div class="card">
            <div class="card-header">
                {{ $group->name }}
            </div>
            <div class="card-body">
                <p><strong>Type:</strong> {{ $group->group_type ?? 'N/A' }}</p>
                <p><strong>Description:</strong> {{ $group->description ?? 'N/A' }}</p>

                <h5 class="mt-4">Members in this Group:</h5>
                @if ($group->members->count() > 0)
                    <ul>
                        @foreach ($group->members as $member)
                            {{-- Link to the member's show page --}}
                            <li><a href="{{ route('members.show', $member->id) }}">{{ $member->first_name }} {{ $member->last_name }}</a></li>
                        @endforeach
                    </ul>
                @else
                    <p>No members currently assigned to this group.</p>
                @endif

            </div>
            <div class="card-footer">
                 <a href="{{ route('groups.index') }}" class="btn btn-secondary">Back to List</a>

                 {{-- Only show "Edit Group" button if user is logged in AND is admin --}}
                 @auth
                    @if (Auth::user()->is_admin)
                        <a href="{{ route('groups.edit', $group->id) }}" class="btn btn-warning">Edit Group</a>
                    @endif
                 @endauth

                 {{-- Only show "Manage Members" button if user is logged in AND is admin --}}
                 @auth
                     @if (Auth::user()->is_admin)
                         <a href="{{ route('groups.manageMembers', $group->id) }}" class="btn btn-info">Manage Members</a>
                     @endif
                 @endauth

                 {{-- Only show Delete form for group if user is logged in AND is admin --}}
                 @auth
                     @if (Auth::user()->is_admin)
                         <form action="{{ route('groups.destroy', $group->id) }}" method="POST" style="display:inline;">
                             @csrf
                             @method('DELETE')
                             <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this group?')">Delete</button>
                         </form>
                     @endif
                 @endauth
            </div>
        </div>
    </div>
@endsection {{-- End the content section --}}