<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\View\View;
use App\Models\AttendanceRecord;
use App\Models\Event;
use App\Models\Group; // Import Group model
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\StoreMemberRequest;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\UpdateMemberRequest;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\UpdateMyProfileRequest;
use App\Services\EventOccurrenceGenerator;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB; // Add this for database queries for charts

class MemberController extends Controller
{
    protected $occurrenceGenerator;

    public function __construct(EventOccurrenceGenerator $occurrenceGenerator)
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            // Apply admin middleware only to specific methods if needed,
            // or handle roles within the method itself.
            // For now, index is explicitly admin-only.
            if ($request->route()->getName() === 'members.index' && !Auth::user()->is_admin) {
                abort(403, 'Unauthorized action.');
            }
            return $next($request);
        })->only('index');

        $this->occurrenceGenerator = $occurrenceGenerator;
    }


    public function index(Request $request): View
    {
        if (!Auth::user()->is_admin) {
            abort(403, 'You do not have permission to view the member list.');
        }

        $query = Member::query();
        $query->with('user');

        if ($request->has('search')) {
            $searchTerm = $request->input('search');
            $query->where(function($q) use ($searchTerm) {
                $q->where('first_name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('last_name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('phone_number', 'LIKE', "%{$searchTerm}%");
            })->orWhereHas('user', function ($q) use ($searchTerm) {
                $q->where('email', 'LIKE', "%{$searchTerm}%");
            });
        }

        $members = $query->orderBy('last_name')->paginate(15)->appends(request()->query());

        return view('members.index', compact('members'));
    }

    public function toggleAdminStatus(User $user): RedirectResponse
    {
        if (!Auth::user()->is_admin) {
            abort(403, 'Unauthorized action.');
        }

        if (Auth::user()->id === $user->id) {
            return back()->with('error', 'You cannot change your own admin status from this list. Please use your profile settings or contact another administrator if needed.');
        }

        $user->is_admin = !$user->is_admin;
        $user->save();

        $status = $user->is_admin ? 'admin' : 'member';
        return back()->with('success', "User '{$user->name}' has been successfully set as a {$status}.");
    }

    public function create(): View
    {
        if (!Auth::user()->is_admin) {
            abort(403, 'Unauthorized access.');
        }
        return view('members.create');
    }

    public function store(StoreMemberRequest $request): RedirectResponse
    {
        if (!Auth::user()->is_admin) {
            abort(403, 'Unauthorized access.');
        }

        $validatedData = $request->validated();
        $baseName = strtolower($validatedData['first_name'] . $validatedData['last_name']);
        $defaultPassword = $baseName . '1234';
        $hashedPassword = Hash::make($defaultPassword);

        $user = User::firstOrCreate(
            ['email' => $validatedData['email']],
            [
                'name' => $validatedData['first_name'] . ' ' . $validatedData['last_name'],
                'password' => $hashedPassword,
                'is_admin' => false,
            ]
        );

        $member = Member::create(array_merge($validatedData, [
            'user_id' => $user->id,
        ]));

        session()->flash('info', "Member and associated User created. Default password for '{$user->email}' is '{$defaultPassword}'. Please inform the user to change it immediately.");

        return redirect()->route('members.index')->with('success', 'Member created successfully!');
    }

    public function show(Member $member): View
    {
        $loggedInUser = Auth::user();
        if (!$loggedInUser->is_admin && (!$loggedInUser->member || $loggedInUser->member->id !== $member->id)) {
            abort(403, 'You do not have permission to view this member\'s profile.');
        }

        $member->load('attendanceRecords.event');

        $relevantEventType = 'Service';

        $totalRelevantEvents = Event::where('type', $relevantEventType)->count();

        $attendedRelevantEventsCount = $member->attendanceRecords()
                                            ->whereHas('event', function ($query) use ($relevantEventType) {
                                                $query->where('type', $relevantEventType);
                                            })
                                            ->count();

        $attendancePercentage = ($totalRelevantEvents > 0)
                                ? ($attendedRelevantEventsCount / $totalRelevantEvents) * 100
                                : 0;

        return view('members.show', compact('member', 'totalRelevantEvents', 'attendedRelevantEventsCount', 'attendancePercentage'));
    }

    /**
     * Display the member dashboard.
     * This method will now serve as the main dashboard, distinguishing between
     * admin and regular member views.
     */
    public function showDashboard(): View
    {
        $user = Auth::user();

        // --- ADMIN DASHBOARD LOGIC ---
        if ($user->is_admin) {
            // 1. Top Summary Cards Data
            $totalMembers = Member::count();
            $totalGroups = Group::count(); // Use the imported Group model
            $totalEvents = Event::count();

            $newMembersThisMonth = Member::whereMonth('created_at', Carbon::now()->month)
                                         ->whereYear('created_at', Carbon::now()->year)
                                         ->count();

            // 2. Recent System Activity
            $latestMembers = Member::with('user')
                                   ->orderBy('created_at', 'desc')
                                   ->limit(3)
                                   ->get()
                                   ->map(function($member) {
                                       return (object)[
                                           'type' => 'new_member',
                                           'title' => 'New Member Registered: ' . ($member->user->name ?? $member->first_name . ' ' . $member->last_name),
                                           'description' => 'Email: ' . ($member->user->email ?? 'N/A'),
                                           'timeAgo' => $member->created_at->diffForHumans(),
                                           'icon' => 'user-plus',
                                           'created_at_sort' => $member->created_at // For sorting
                                       ];
                                   });

            $latestEvents = Event::orderBy('created_at', 'desc')
                                 ->limit(3)
                                 ->get()
                                 ->map(function($event) {
                                     return (object)[
                                         'type' => 'new_event',
                                         'title' => 'New Event Created: ' . $event->name,
                                         'description' => 'Starts: ' . ($event->start_date?->format('M j, Y H:i') ?? 'N/A'),
                                         'timeAgo' => $event->created_at->diffForHumans(),
                                         'icon' => 'calendar-plus',
                                         'created_at_sort' => $event->created_at // For sorting
                                     ];
                                 });

            $latestAttendance = AttendanceRecord::with(['member.user', 'event'])
                                               ->orderBy('created_at', 'desc')
                                               ->limit(4)
                                               ->get()
                                               ->map(function($attendance) {
                                                   $memberName = $attendance->member->user->name ?? ($attendance->member->first_name . ' ' . $attendance->member->last_name ?? 'Unknown Member');
                                                   $eventName = $attendance->event->name ?? 'Unknown Event';
                                                   return (object)[
                                                       'type' => 'attendance',
                                                       'title' => $memberName . ' checked into ' . $eventName,
                                                       'description' => 'At: ' . ($attendance->attended_at?->format('M j, Y H:i') ?? 'N/A') . ' (Method: ' . ($attendance->check_in_method ?? 'N/A') . ')',
                                                       'timeAgo' => $attendance->created_at->diffForHumans(),
                                                       'icon' => 'user-check',
                                                       'created_at_sort' => $attendance->created_at // For sorting
                                                   ];
                                               });
            // Combine and sort activities by creation time
            $recentActivities = collect()->concat($latestMembers)
                                         ->concat($latestEvents)
                                         ->concat($latestAttendance)
                                         ->sortByDesc('created_at_sort') // Sort by original creation timestamp
                                         ->take(6); // Show top 6 most recent activities


            // 3. Upcoming Events (System-Wide)
            $upcomingEvents = Event::where('start_date', '>', Carbon::now())
                                   ->orderBy('start_date', 'asc')
                                   ->limit(5)
                                   ->get();

            // 4. Charts Data (System-Wide)
            $overallMonthlyAttendanceData = AttendanceRecord::select(
                                                    DB::raw('MONTH(attended_at) as month'),
                                                    DB::raw('YEAR(attended_at) as year'),
                                                    DB::raw('COUNT(*) as count')
                                                )
                                                ->whereNotNull('attended_at')
                                                ->groupBy('year', 'month')
                                                ->orderBy('year', 'asc')
                                                ->orderBy('month', 'asc')
                                                ->get();

            $overallMonthlyAttendanceLabels = [];
            $overallMonthlyAttendanceCounts = [];
            foreach ($overallMonthlyAttendanceData as $data) {
                $overallMonthlyAttendanceLabels[] = Carbon::create(null, $data->month)->format('M Y');
                $overallMonthlyAttendanceCounts[] = $data->count;
            }

            $overallEventTypeData = Event::select(
                                                'type',
                                                DB::raw('COUNT(*) as count')
                                            )
                                            ->groupBy('type')
                                            ->get();

            $overallEventTypeLabels = $overallEventTypeData->pluck('type')->toArray();
            $overallEventTypeData = $overallEventTypeData->pluck('count')->toArray();

            return view('members.dashboard', compact(
                'totalMembers',
                'totalGroups',
                'totalEvents',
                'newMembersThisMonth',
                'recentActivities',
                'upcomingEvents',
                'overallMonthlyAttendanceLabels',
                'overallMonthlyAttendanceCounts',
                'overallEventTypeLabels',
                'overallEventTypeData'
            ));

        } else {
            // --- REGULAR MEMBER DASHBOARD LOGIC (Your existing code with minor fixes) ---
            $member = $user->member;

            if (!$member) {
                return redirect()->route('member.editMyProfile')->with('error', 'Please complete your member profile.');
            }

            // Fetch and Generate Upcoming Occurrences
            $allBaseEvents = Event::orderBy('start_date', 'asc')->get();
            $displayLimitMonths = 3;
            $generationStartDate = Carbon::now()->startOfDay();
            $generationEndDate = Carbon::now()->addMonths($displayLimitMonths)->endOfDay();
            $upcomingOccurrences = [];
            foreach ($allBaseEvents as $baseEvent) {
                // Filter events by group if the member belongs to groups and the event is linked to groups
                if ($baseEvent->groups()->exists() && !$baseEvent->groups->pluck('id')->intersect($member->groups->pluck('id'))->isNotEmpty()) {
                    continue;
                }

                if ($baseEvent->recurrence_type === 'none') {
                    if ($baseEvent->start_date->between($generationStartDate, $generationEndDate)) {
                        $upcomingOccurrences[] = (object) [
                            'id' => $baseEvent->id,
                            'name' => $baseEvent->name,
                            'type' => $baseEvent->type,
                            'occurrence_date' => $baseEvent->start_date,
                            'description' => $baseEvent->description,
                            'duration' => $baseEvent->duration,
                            'is_recurring' => false,
                        ];
                    }
                } else {
                    $occurrences = $this->occurrenceGenerator->generateOccurrences(
                        $baseEvent,
                        $generationStartDate,
                        $generationEndDate
                    );
                    foreach ($occurrences as $occurrenceDate) {
                        $upcomingOccurrences[] = (object) [
                            'id' => $baseEvent->id,
                            'name' => $baseEvent->name,
                            'type' => $baseEvent->type,
                            'occurrence_date' => $occurrenceDate,
                            'description' => $baseEvent->description,
                            'duration' => $baseEvent->duration,
                            'is_recurring' => true,
                        ];
                    }
                }
            }
            usort($upcomingOccurrences, function ($a, $b) {
                return $a->occurrence_date <=> $b->occurrence_date;
            });
            $upcomingOccurrences = array_slice($upcomingOccurrences, 0, 10);

            // Fetch recent attendance for the member
            $member->load(['attendanceRecords' => function($query) {
                $query->with('event')->orderBy('attended_at', 'desc')->limit(5); // Order by check_in_time for recent
            }]);

            // Calculate Occurrence-Aware Attendance Counts and Percentage
            $attendedRelevantEventsCount = 0;
            $totalRelevantEvents = 0;
            $checkinToleranceMinutesBefore = 120;
            $checkinToleranceMinutesAfter = 1440;
            $relevantBaseEvents = Event::where('type', 'Service')
            ->where('start_date', '<=', Carbon::now()->endOfDay())
            ->get();

            foreach ($relevantBaseEvents as $baseEvent) {
                $occurrences = $this->occurrenceGenerator->generateOccurrences(
                    $baseEvent,
                    Carbon::now()->subMonths(12)->startOfDay(),
                    Carbon::now()->endOfDay()
                );

                $totalRelevantEvents += count($occurrences);

                foreach ($occurrences as $occurrenceDate) {
                    $attended = $member->attendanceRecords()
                        ->where('event_id', $baseEvent->id)
                        ->whereBetween('attended_at', [ // Use check_in_time here
                            $occurrenceDate->copy()->subMinutes($checkinToleranceMinutesBefore),
                            $occurrenceDate->copy()->addMinutes($checkinToleranceMinutesAfter)
                        ])
                        ->exists();

                    if ($attended) {
                        $attendedRelevantEventsCount++;
                    }
                }
            }

            $missedRelevantEventsCount = $totalRelevantEvents - $attendedRelevantEventsCount;
            if ($missedRelevantEventsCount < 0) {
                $missedRelevantEventsCount = 0;
            }
            $attendancePercentage = ($totalRelevantEvents > 0) ? ($attendedRelevantEventsCount / $totalRelevantEvents) * 100 : 0;

            // Data for Dashboard Summary Cards
            $totalGroups = $member->groups->count();
            // Note: attendedEventsToday and attendedEventsThisMonth in the old code referred to `attended_at`.
            // If `check_in_time` is the source of truth, adjust these.
            $attendedEventsToday = $member->attendanceRecords()->whereDate('attended_at', Carbon::today())->count(); // Use check_in_time
            $attendedEventsThisMonth = $member->attendanceRecords()->whereMonth('attended_at', Carbon::now()->month)->count(); // Use check_in_time

            // Data for Charts
            // Monthly Attendance Data for Member
            $monthlyAttendanceLabels = [];
            $monthlyAttendanceCounts = [];
            for ($i = 5; $i >= 0; $i--) {
                $month = Carbon::now()->subMonths($i);
                $monthlyAttendanceLabels[] = $month->format('M');
                $monthlyAttendanceCounts[] = $member->attendanceRecords()
                                                    ->whereMonth('attended_at', $month->month) // Use check_in_time
                                                    ->whereYear('attended_at', $month->year) // Use check_in_time
                                                    ->count();
            }

            // Event Type Distribution Data for Member
            $eventTypeCounts = $member->attendanceRecords()
                                      ->with('event')
                                      ->get()
                                      ->pluck('event.type')
                                      ->filter()
                                      ->countBy()
                                      ->toArray();
            $eventTypeLabels = array_keys($eventTypeCounts);
            $eventTypeData = array_values($eventTypeCounts);

            return view('members.dashboard', compact(
                'user',
                'member',
                'upcomingOccurrences',
                'recentAttendances',
                'attendancePercentage',
                'attendedRelevantEventsCount',
                'totalRelevantEvents',
                'missedRelevantEventsCount',
                'totalGroups',
                'attendedEventsToday',
                'attendedEventsThisMonth',
                'monthlyAttendanceLabels',
                'monthlyAttendanceCounts',
                'eventTypeLabels',
                'eventTypeData'
            ));
        }
    }

    public function updateMyProfile(UpdateMyProfileRequest $request): RedirectResponse
    {
        $validatedData = $request->validated();
        $member = Auth::user()->member;
        $member->update($validatedData);
        return redirect()->route('member.dashboard')->with('success', 'Profile updated successfully!');
    }

    public function editMyProfile(): View
    {
        $loggedInUser = Auth::user();
        if (!$loggedInUser->member) {
            return redirect()->route('member.dashboard')->with('error', 'You must have a linked member profile to edit.');
        }
        $member = $loggedInUser->member;
        return view('members.edit-my-profile', compact('member'));
    }

    public function edit(Member $member): View
    {
        if (!Auth::user()->is_admin) {
            abort(403);
        }
        return view('members.edit', compact('member'));
    }

    public function update(UpdateMemberRequest $request, Member $member): RedirectResponse
    {
        $validatedData = $request->validated();
        if (!Auth::user()->is_admin) {
            abort(403, 'Unauthorized access.');
        }
        $member->update($validatedData);
        return redirect()->route('members.index')->with('success', 'Member updated successfully!');
    }

    public function destroy(Member $member): RedirectResponse
    {
        if (!Auth::user()->is_admin) {
            abort(403, 'Unauthorized access.');
        }
        $member->delete();
        return redirect()->route('members.index')->with('success', 'Member deleted successfully!');
    }
}