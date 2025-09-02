@extends('layouts.app')

@section('title', 'Push Test')

@section('content')
    <h1>If you see this, Blade inheritance is working.</h1>
@endsection

@push('scripts')
    <script>
        console.log('SUCCESS: This script came from test_push.blade.php!');
    </script>
@endpush