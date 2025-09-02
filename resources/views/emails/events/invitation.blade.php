<x-mail::message>
# Invitation: {{ $event->name }}

Dear {{ $member->first_name }},

You are cordially invited to **{{ $event->name }}**.

**Details:**
- **Date & Time:** {{ $event->start_date->format('l, F j, Y H:i A') }}
- **Location:** (Add event location field to Event model if needed)
- **Description:** {{ $event->description }}

Please RSVP by clicking the link below:

<x-mail::button :url="$rsvpLink">
RSVP for {{ $event->name }}
</x-mail::button>

We look forward to seeing you there!

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>