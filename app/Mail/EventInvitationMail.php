<?php

namespace App\Mail;

use App\Models\Event;
use App\Models\Member;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\URL;

class EventInvitationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $event;
    public $member;
    public $rsvpLink;

    /**
     * Create a new message instance.
     */
    public function __construct(Event $event, Member $member)
    {
        $this->event = $event;
        $this->member = $member;
        // Generate a signed URL for RSVP.
        // The 'member' parameter uses the Member model's ID.
        $this->rsvpLink = URL::signedRoute('events.rsvp.form', ['event' => $this->event->id, 'member' => $this->member->id]);
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Invitation: ' . $this->event->name,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.events.invitation', // Blade view for the email
            with: [
                'event' => $this->event,
                'member' => $this->member,
                'rsvpLink' => $this->rsvpLink,
            ]
        );
    }
}
