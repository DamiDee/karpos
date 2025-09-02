<!DOCTYPE html>
<html>
<head>
    <title>Add New Group</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-4">
        <h1>Add New Group</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('groups.store') }}" method="POST">
            @csrf {{-- CSRF protection --}}

            <div class="form-group">
                <label for="name">Group Name:</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
            </div>

            <div class="form-group">
                <label for="group_type">Group Type:</label>
                <input type="text" class="form-control" id="group_type" name="group_type" value="{{ old('group_type') }}" placeholder="e.g., Ministry, Age Group">
            </div>

            <div class="form-group">
                <label for="description">Description:</label>
                <textarea class="form-control" id="description" name="description">{{ old('description') }}</textarea>
            </div>


            <button type="submit" class="btn btn-primary">Add Group</button>
             <a href="{{ route('groups.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</body>
</html>