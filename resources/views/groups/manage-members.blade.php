<!DOCTYPE html>
<html>
<head>
    <title>Manage Members for {{ $group->name }}</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-4">
        <h1>Manage Members for "{{ $group->name }}"</h1>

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

        <form action="{{ route('groups.syncMembers', $group->id) }}" method="POST">
            @csrf {{-- CSRF protection --}}
            @method('PUT') {{-- Use PUT method for updates --}}

            <p>Select the members you want to include in the "{{ $group->name }}" group:</p>

            @if ($members->count() > 0)
                <ul class="list-group mb-3">
                    @foreach ($members as $member)
                        <li class="list-group-item">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="members[]" value="{{ $member->id }}"
                                       id="member_{{ $member->id }}"
                                       {{ in_array($member->id, $currentMemberIds) ? 'checked' : '' }}>
                                <label class="form-check-label" for="member_{{ $member->id }}">
                                    {{ $member->first_name }} {{ $member->last_name }} ({{ $member->email ?? 'No Email' }})
                                </label>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @else
                <p>No members found in the system. Please add members first.</p>
            @endif

            <button type="submit" class="btn btn-primary">Update Group Members</button>
             <a href="{{ route('groups.show', $group->id) }}" class="btn btn-secondary">Back to Group Details</a>
        </form>
    </div>
</body>
</html>