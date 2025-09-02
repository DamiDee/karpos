<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Group;
use App\Models\Member; // Import Member model
use App\Models\AttendanceRecord;
use App\Models\User;
use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use App\Http\Requests\ProcessCheckinRequest;
use App\Http\Requests\StoreManualAttendanceRequest;
use App\Http\Requests\UpdateMyProfileRequest;
use App\Services\EventOccurrenceGenerator;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL; // Import URL facade for signed routes
use Illuminate\Support\Facades\Mail; // Import Mail facade
use Carbon\Carbon;
use App\Jobs\SendEventInvitations; // Import the Job


class EventController extends Controller
{
    /**
     * Apply authentication and manual admin middleware.
     */

     protected $occurrenceGenerator;

    public function __construct(EventOccurrenceGenerator $occurrenceGenerator)
    {
        // Require authentication for all methods
        $this->middleware('auth');
        $this->occurrenceGenerator = $occurrenceGenerator; // Assign to property
        // Manual admin checks applied within methods below
        $this->middleware(function ($request, $next) {
            if (!Auth::user()->is_admin) {
                // Define routes that require admin for this controller
                $adminRoutes = [
                    'events.index', 'events.create', 'events.store', 'events.edit',
                    'events.update', 'events.destroy', 'events.sendInvitations', 'events.viewRsvps'
                ];
                if (in_array($request->route()->getName(), $adminRoutes)) {
                    abort(403, 'You do not have permission to perform this action.');
                }
            }
            return $next($request);
        })->except(['showRsvpForm', 'processRsvp']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        // --- Admin Authorization Check ---
        if (!Auth::user()->is_admin) {
            abort(403, 'You do not have permission to view the event list.');
        }
        // --- END CHECK ---

        // --- Fetch Base Events ---
        // Get all base event rules, ordered by start_date for consistent initial grouping
        $allBaseEvents = Event::orderBy('start_date', 'asc')->get();

        // --- Date Range for Occurrence Generation ---
        $displayLimitMonths = 6; // Generate occurrences for the next 6 months
        $recentPastMonths = 3; // Show non-recurring events from the last 3 months

        $generationStartDate = Carbon::now()->subMonths($recentPastMonths)->startOfDay(); // Start for non-recurring
        $generationEndDate = Carbon::now()->addMonths($displayLimitMonths)->endOfDay(); // End for all occurrences

        // --- Grouped Events Structure ---
        $groupedEvents = []; // This will hold our grouped event occurrences

        foreach ($allBaseEvents as $baseEvent) {
            $occurrencesForThisEvent = []; // Temporary array to hold occurrences for the current base event

            if ($baseEvent->recurrence_type === 'none') {
                // For non-recurring events, check if their single date falls within our display range
                if ($baseEvent->start_date->between($generationStartDate, $generationEndDate)) {
                    $occurrencesForThisEvent[] = (object) [
                        'id' => $baseEvent->id, // Link to the base event
                        'name' => $baseEvent->name,
                        'type' => $baseEvent->type,
                        'occurrence_date' => $baseEvent->start_date, // Use the start_date as the occurrence date
                        'description' => $baseEvent->description,
                        'duration' => $baseEvent->duration,
                        'is_recurring' => false,
                        // You can add other baseEvent properties if needed in the occurrence object
                    ];
                }
            } else {
                // For recurring events, generate occurrences starting from today
                $generated = $this->occurrenceGenerator->generateOccurrences(
                    $baseEvent,
                    Carbon::now()->startOfDay(), // Generate recurring events from today onwards
                    $generationEndDate
                );

                foreach ($generated as $occurrenceDate) {
                    $occurrencesForThisEvent[] = (object) [
                        'id' => $baseEvent->id, // Link to the base event (rule)
                        'name' => $baseEvent->name,
                        'type' => $baseEvent->type,
                        'occurrence_date' => $occurrenceDate, // The generated occurrence date
                        'description' => $baseEvent->description,
                        'duration' => $baseEvent->duration,
                        'is_recurring' => true,
                        // Include rule details if necessary for display (e.g., in expanded view)
                        'recurrence_type' => $baseEvent->recurrence_type,
                        'recurrence_interval' => $baseEvent->recurrence_interval,
                        'recurrence_days' => $baseEvent->recurrence_days,
                        'recurrence_until' => $baseEvent->recurrence_until,
                    ];
                }
            }

            // If there are occurrences for this base event, add them to our grouped structure
            if (!empty($occurrencesForThisEvent)) {
                // Sort occurrences for THIS event by date to ensure firstOccurrence is correct
                usort($occurrencesForThisEvent, function ($a, $b) {
                    return $a->occurrence_date <=> $b->occurrence_date;
                });

                $groupedEvents[] = [
                    'base_event' => $baseEvent, // The actual Eloquent model for the base event
                    'occurrences' => $occurrencesForThisEvent, // The sorted list of its occurrences
                ];
            }
        }

        // --- Final Sorting of Grouped Events ---
        // Sort the main grouped events by the earliest occurrence date of each group
        usort($groupedEvents, function ($a, $b) {
            $dateA = $a['occurrences'][0]->occurrence_date ?? $a['base_event']->start_date; // Fallback to base start_date if no occurrences
            $dateB = $b['occurrences'][0]->occurrence_date ?? $b['base_event']->start_date; // Fallback to base start_date if no occurrences
            return $dateA <=> $dateB;
        });

        // Pass the grouped and sorted list to the view
        return view('events.index', [
            'groupedEvents' => $groupedEvents,
            'displayLimitMonths' => $displayLimitMonths, // Still pass this if your view uses it for context
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        // --- MANUAL ADMIN CHECK ---
        if (!Auth::user()->is_admin) {
            abort(403, 'Unauthorized access.'); // Return 403 Forbidden if not admin
        }
        // --- END CHECK ---

        // Fetch all groups to pass to the view
        $groups = Group::all();
        return view('events.create', compact('groups')); // <--- MODIFIED
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEventRequest $request): RedirectResponse // Using StoreEventRequest
    {
         // --- MANUAL ADMIN CHECK (also in Form Request, but good to have here too) ---
        if (!Auth::user()->is_admin) {
            abort(403, 'Unauthorized access.'); // Return 403 Forbidden if not admin
        }
        // --- END CHECK ---

      

        $validatedData = $request->validated();
        // Create the event, ensuring 'groups' array is not directly passed to Event::create
        $event = Event::create($request->except('groups')); // <--- MODIFIED

        // Attach selected groups if any were provided
        if ($request->has('groups')) {
            $event->groups()->attach($request->input('groups')); // <--- ADDED
        }

        return redirect()->route('events.index')->with('success', 'Event created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Event $event): View // Route Model Binding
    {
       $user = Auth::user();

       // 1. Admins can always view any event
       if (!$user->is_admin) { // If user is NOT an admin, then perform the group check
           // CRITICAL CHANGE: Load the user's MEMBER profile and its associated groups
           $user->load('member.groups'); // Eager load user's member, then member's groups

           // Ensure the authenticated user has a member profile
           if (!$user->member) {
               abort(403, 'You do not have a member profile associated with your user account.');
           }

           // Get the IDs of groups the *authenticated user's member profile* belongs to
           $userMemberGroupIds = $user->member->groups->pluck('id')->toArray();

           // Ensure event's groups are loaded
           $event->load('groups');
           $eventGroupIds = $event->groups->pluck('id')->toArray();

           // Check for any common group IDs between the user's member groups and the event's groups
           $commonGroupIds = array_intersect($userMemberGroupIds, $eventGroupIds);

           if (empty($commonGroupIds)) {
               // If no common groups, deny access
               abort(403, 'You do not have permission to view this event because your member profile is not associated with any of its groups.');
           }
       }
       // --- END AUTHORIZATION CHECK ---


       // Eager load attendance records and the member relationship.
       // The `user` relationship on `member` is important for displaying member names in attendance.
       // Event groups are already loaded for authorization.
       $event->load('attendanceRecords.member.user');

       return view('events.show', compact('event'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Event $event): View
    {
        // --- MANUAL ADMIN CHECK ---
        if (!Auth::user()->is_admin) {
            abort(403, 'Unauthorized access.'); // Return 403 Forbidden if not admin
        }
        // --- END CHECK ---

        // Fetch all groups to pass to the view, and also get the event's associated groups
        $groups = Group::all();
        return view('events.edit', compact('event', 'groups')); // <--- MODIFIED
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateEventRequest $request, Event $event): RedirectResponse // Using UpdateEventRequest
    {
         // --- MANUAL ADMIN CHECK (also in Form Request, but good to have here too) ---
        if (!Auth::user()->is_admin) {
            abort(403, 'Unauthorized access.'); // Return 403 Forbidden if not admin
        }
        // --- END CHECK ---

       
        $validatedData = $request->validated();
        // Update the event, ensuring 'groups' array is not directly passed to Event::update
        $event->update($request->except('groups')); // <--- MODIFIED

        // Sync the groups relationship
        if ($request->has('groups')) {
             $event->groups()->sync($request->input('groups')); // <--- ADDED
        } else {
            $event->groups()->detach(); // Remove all groups if none are selected <--- ADDED
        }

        return redirect()->route('events.index')->with('success', 'Event updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Event $event): RedirectResponse
    {
         // --- MANUAL ADMIN CHECK ---
        if (!Auth::user()->is_admin) {
            abort(403, 'Unauthorized access.'); // Return 403 Forbidden if not admin
        }
        // --- END CHECK ---
        $event->delete();
        return redirect()->route('events.index')->with('success', 'Event deleted successfully!');
    }

    /**
     * Show the form to send event invitations. (Admin only)
     */
    public function sendInvitationsForm(Event $event): View
    {
        $event->load('groups.members'); // Load members through groups for selection
        $allMembers = Member::with('user')->orderBy('first_name')->get(); // Get all members
        $groups = Group::orderBy('name')->get(); // Get all groups

        // Members already invited to this event (those in event_member pivot)
        $invitedMemberIds = $event->members->pluck('id')->toArray();

        return view('events.send-invitations', compact('event', 'allMembers', 'groups', 'invitedMemberIds'));
    }

    /**
     * Send event invitations to selected members/groups. (Admin only)
     * This method dispatches a job for sending emails.
     */
    public function sendInvitations(Request $request, Event $event): RedirectResponse
    {
        $request->validate([
            'target_type' => ['required', 'in:all,members,groups'],
            'member_ids' => ['array', 'nullable', 'required_if:target_type,members'],
            'member_ids.*' => ['exists:members,id'],
            'group_ids' => ['array', 'nullable', 'required_if:target_type,groups'],
            'group_ids.*' => ['exists:groups,id'],
        ]);

        $memberIdsToInvite = [];
        $groupIdsToInvite = [];

        if ($request->input('target_type') === 'all') {
            // Fetch all members with an email to invite
            $memberIdsToInvite = Member::whereHas('user', function ($query) {
                $query->whereNotNull('email');
            })->pluck('id')->toArray();
        } elseif ($request->input('target_type') === 'members' && $request->has('member_ids')) {
            $memberIdsToInvite = $request->input('member_ids');
        } elseif ($request->input('target_type') === 'groups' && $request->has('group_ids')) {
            $groupIdsToInvite = $request->input('group_ids');
        } else {
            return back()->with('error', 'No valid members or groups selected for invitation.');
        }

        if (empty($memberIdsToInvite) && empty($groupIdsToInvite)) {
             return back()->with('error', 'No members found to invite based on your selection.');
        }

        // Dispatch the job to send invitations and update pivot table
        SendEventInvitations::dispatch($event, $memberIdsToInvite, $groupIdsToInvite);

        return redirect()->route('events.show', $event->id)->with('success', 'Event invitations are being sent and RSVPs updated in the background!');
    }

    /**
     * Show the RSVP form for a member to respond to an event invitation. (Publicly accessible via signed URL)
     * The `signed` middleware (defined in routes/web.php) will verify the URL's authenticity.
     */
    public function showRsvpForm(Event $event, Member $member, Request $request): View
    {
        // The `signed` middleware automatically aborts(403) if the signature is invalid.
        // Check if the member is actually invited to this event and has an RSVP status
        $pivot = $event->members()->where('member_id', $member->id)->first()?->pivot;

        if (!$pivot) {
            abort(404, 'Invitation not found for this member and event.');
        }

        return view('events.rsvp-form', compact('event', 'member', 'pivot'));
    }

    /**
     * Process the RSVP submission from a member. (Publicly accessible via signed URL)
     * The `signed` middleware will verify the URL's authenticity.
     */
    public function processRsvp(Request $request, Event $event, Member $member): RedirectResponse
    {
        // The `signed` middleware automatically aborts(403) if the signature is invalid.

        $request->validate([
            'rsvp_status' => ['required', 'in:accepted,declined'],
            'rsvp_notes' => ['nullable', 'string', 'max:500'],
        ]);

        // Find the pivot record to update
        $event->members()->updateExistingPivot($member->id, [
            'rsvp_status' => $request->input('rsvp_status'),
            'rsvp_at' => Carbon::now(),
            'rsvp_notes' => $request->input('rsvp_notes'),
        ]);

        $message = "Your RSVP for '{$event->name}' has been updated to " . ucfirst($request->input('rsvp_status')) . ". Thank you!";
        return redirect()->route('welcome')->with('success', $message); // Redirect to a generic success page or welcome page
    }

    /**
     * Display a list of RSVPs for a specific event. (Admin only)
     */
    public function viewRsvps(Event $event): View
    {
        // Admin authorization handled by middleware in constructor
        $event->load(['members' => function($query) {
            $query->with('user')->orderBy('first_name'); // Eager load user and order
        }]);

        return view('events.rsvps-list', compact('event'));
    }

}