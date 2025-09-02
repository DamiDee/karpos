<?php

namespace App\Jobs;

use App\Mail\EventInvitationMail;
use App\Models\Event;
use App\Models\Member;
use App\Models\Group; // Ensure Group is imported if used in handle method
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendEventInvitations implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $event;
    protected $memberIds;
    protected $groupIds;

    /**
     * Create a new job instance.
     */
    public function __construct(Event $event, array $memberIds = [], array | null $groupIds = []) // Add | null for groupIds type hint
    {
        $this->event = $event;
        $this->memberIds = $memberIds;
        $this->groupIds = $groupIds;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $recipients = collect();

        if (!empty($this->memberIds)) {
            $members = Member::whereIn('id', $this->memberIds)->with('user')->get();
            $recipients = $recipients->merge($members->filter(function($member) {
                return $member->user && $member->user->email;
            }));
        }

        if (!empty($this->groupIds)) {
            $groups = Group::whereIn('id', $this->groupIds)->with('members.user')->get();
            foreach ($groups as $group) {
                $recipients = $recipients->merge($group->members->filter(function($member) {
                    return $member->user && $member->user->email;
                }));
            }
        }

        $recipients = $recipients->unique('id');

        foreach ($recipients as $member) {
            // Attach member to event_member pivot with 'pending' status if not already
            $this->event->members()->syncWithoutDetaching([
                $member->id => ['rsvp_status' => 'pending']
            ]);

            // Send invitation email
            Mail::to($member->user->email)->send(new EventInvitationMail($this->event, $member));
        }
    }
}