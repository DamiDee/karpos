<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Group; // Import Group model
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreAnnouncementRequest;
use App\Jobs\SendAnnouncement; // Import the Job

class AnnouncementController extends Controller
{
    public function __construct()
    {
        // Ensure only authenticated admins can access these methods
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (!Auth::user()->is_admin) {
                abort(403, 'Unauthorized access.');
            }
            return $next($request);
        });
    }

    /**
     * Display a listing of the announcements.
     */
    public function index(): View
    {
        $announcements = Announcement::orderBy('scheduled_at', 'desc')->paginate(10);
        return view('announcements.index', compact('announcements'));
    }

    /**
     * Show the form for creating a new announcement.
     */
    public function create(): View
    {
        $groups = Group::orderBy('name')->get(); // Get all groups for selection
        return view('announcements.create', compact('groups'));
    }

    /**
     * Store a newly created announcement in storage.
     */
    public function store(StoreAnnouncementRequest $request): RedirectResponse
    {
        $validatedData = $request->validated();

        $announcement = Announcement::create($validatedData);

        // Sync groups if targeting groups
        if ($validatedData['target_audience'] === 'groups' && isset($validatedData['groups'])) {
            $announcement->groups()->sync($validatedData['groups']);
        } else {
            $announcement->groups()->detach(); // Detach any previous groups if target is 'all'
        }

        // Dispatch job immediately if no scheduled_at time or if it's past
        if (empty($validatedData['scheduled_at']) || Carbon::parse($validatedData['scheduled_at'])->isPast()) {
            $announcement->update(['status' => 'sent']); // Mark as sent
            SendAnnouncement::dispatch($announcement);
            return redirect()->route('announcements.index')->with('success', 'Announcement sent immediately!');
        } else {
            $announcement->update(['status' => 'scheduled']); // Mark as scheduled
            return redirect()->route('announcements.index')->with('success', 'Announcement scheduled successfully!');
        }
    }

    /**
     * Display the specified announcement.
     */
    public function show(Announcement $announcement): View
    {
        $announcement->load('groups'); // Eager load groups for display
        return view('announcements.show', compact('announcement'));
    }

    /**
     * Show the form for editing the specified announcement.
     */
    public function edit(Announcement $announcement): View
    {
        $groups = Group::orderBy('name')->get();
        $selectedGroups = $announcement->groups->pluck('id')->toArray();
        return view('announcements.edit', compact('announcement', 'groups', 'selectedGroups'));
    }

    /**
     * Update the specified announcement in storage.
     */
    public function update(StoreAnnouncementRequest $request, Announcement $announcement): RedirectResponse
    {
        $validatedData = $request->validated();

        $announcement->update($validatedData);

        if ($validatedData['target_audience'] === 'groups' && isset($validatedData['groups'])) {
            $announcement->groups()->sync($validatedData['groups']);
        } else {
            $announcement->groups()->detach();
        }

        // If scheduled_at is empty or in the past, send it now. Otherwise, re-schedule.
        if (empty($validatedData['scheduled_at']) || Carbon::parse($validatedData['scheduled_at'])->isPast()) {
            if ($announcement->status !== 'sent') { // Only send if not already sent
                $announcement->update(['status' => 'sent']);
                SendAnnouncement::dispatch($announcement);
                return redirect()->route('announcements.index')->with('success', 'Announcement updated and sent immediately!');
            }
        } else {
            $announcement->update(['status' => 'scheduled']); // Update status if rescheduled
        }

        return redirect()->route('announcements.index')->with('success', 'Announcement updated successfully!');
    }

    /**
     * Remove the specified announcement from storage.
     */
    public function destroy(Announcement $announcement): RedirectResponse
    {
        $announcement->delete();
        return redirect()->route('announcements.index')->with('success', 'Announcement deleted successfully!');
    }
}
