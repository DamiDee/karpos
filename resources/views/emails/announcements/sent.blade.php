<x-mail::message>
# {{ $announcement->title }}

{{ $announcement->content }}

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
