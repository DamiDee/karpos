<?php

namespace App\Jobs;

use App\Mail\AnnouncementMail;
use App\Models\Announcement;
use App\Models\Member;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendAnnouncement implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $announcement;

    /**
     * Create a new job instance.
     */
    public function __construct(Announcement $announcement)
    {
        $this->announcement = $announcement;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Ensure the announcement hasn't been sent by another process
        if ($this->announcement->status === 'sent') {
            return;
        }

        $recipients = collect();

        if ($this->announcement->target_audience === 'all') {
            // Get all members who have an associated user with an email
            $recipients = Member::whereHas('user', function ($query) {
                $query->whereNotNull('email');
            })->with('user')->get();
        } elseif ($this->announcement->target_audience === 'groups') {
            // Get members from associated groups
            $this->announcement->load('groups.members.user'); // Eager load relationships
            foreach ($this->announcement->groups as $group) {
                $recipients = $recipients->merge($group->members->filter(function($member) {
                    return $member->user && $member->user->email;
                }));
            }
            $recipients = $recipients->unique('id'); // Ensure no duplicate members
        }

        foreach ($recipients as $member) {
            if ($member->user && $member->user->email) {
                Mail::to($member->user->email)->send(new AnnouncementMail($this->announcement));
            }
        }

        // Update announcement status after sending
        $this->announcement->update(['status' => 'sent']);
    }
}
