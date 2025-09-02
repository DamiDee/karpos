<?php

namespace App\Http\Controllers;

use App\Models\Event; // Import Event model
use App\Models\Member; // Import Member model
use App\Models\AttendanceRecord; // Import AttendanceRecord model
use App\Models\User; // Import User model (needed to find member by user)
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth; // Import Auth facade
use App\Http\Requests\ProcessCheckinRequest;
use App\Http\Requests\StoreManualAttendanceRequest; // Import the new request
use Carbon\Carbon; // Import Carbon for handling timestamps
use App\Services\EventOccurrenceGenerator; // Add this line




class AttendanceController extends Controller
{
    /**
     * Show the member self check-in form for a specific event.
     */

     public function index(Request $request): View
    {
        // Get report date range from request or set defaults
        $reportStartDate = $request->input('start_date') ? Carbon::parse($request->input('start_date'))->startOfDay() : Carbon::now()->startOfMonth()->startOfDay();
        $reportEndDate = $request->input('end_date') ? Carbon::parse($request->input('end_date'))->endOfDay() : Carbon::now()->endOfMonth()->endOfDay();

        // Fetch all base event rules
        $allBaseEvents = Event::orderBy('start_date', 'asc')->get();

        $attendanceReport = [];

        foreach ($allBaseEvents as $baseEvent) {
            // Determine occurrences within the report period
            $occurrencesInPeriod = $this->occurrenceGenerator->generateOccurrences(
                $baseEvent,
                $reportStartDate,
                $reportEndDate
            );

            $totalOccurrencesInPeriod = count($occurrencesInPeriod);

            // Fetch actual attendance records for this base event within the report period
            // We assume 'attended_at' on AttendanceRecord helps us filter for the period.
            $actualAttendanceRecordsCount = $baseEvent->attendanceRecords()
                                                    ->whereBetween('attended_at', [$reportStartDate, $reportEndDate])
                                                    ->count();

            $attendanceRate = 0;
            if ($totalOccurrencesInPeriod > 0) {
                // This calculates average attendance records per theoretical occurrence
                // It's a simplified rate: total records / total expected occurrences
                $attendanceRate = round(($actualAttendanceRecordsCount / $totalOccurrencesInPeriod) * 100, 2);
            } elseif ($baseEvent->recurrence_type === 'none' && $baseEvent->start_date->between($reportStartDate, $reportEndDate)) {
                // Handle non-recurring events that fall in the period but have 0 occurrences found
                // (this usually means generateOccurrences for non-recurring still returns 1 if in range)
                // If a non-recurring event is in the period, and has 0 occurrences (shouldn't happen)
                // but we have attendance records, we should still show them.
                // For a non-recurring event, totalOccurrencesInPeriod should be 1 if its start_date is in range.
                $totalOccurrencesInPeriod = 1; // Correct for non-recurring events within range
                if ($totalOccurrencesInPeriod > 0) {
                    $attendanceRate = round(($actualAttendanceRecordsCount / $totalOccurrencesInPeriod) * 100, 2);
                }
            }


            // Add to report if there are occurrences OR attendance records within the period
            if ($totalOccurrencesInPeriod > 0 || $actualAttendanceRecordsCount > 0) {
                $attendanceReport[] = (object) [
                    'id' => $baseEvent->id,
                    'name' => $baseEvent->name,
                    'type' => $baseEvent->type,
                    'start_date' => $baseEvent->start_date, // Base event start date
                    'recurrence_type' => $baseEvent->recurrence_type,
                    'total_occurrences_in_period' => $totalOccurrencesInPeriod,
                    'actual_attendance_records_count' => $actualAttendanceRecordsCount,
                    'attendance_rate' => $attendanceRate,
                ];
            }
        }

        // Sort the report by event start date
        usort($attendanceReport, function ($a, $b) {
            return $a->start_date <=> $b->start_date;
        });

        return view('attendance.index', compact('attendanceReport', 'reportStartDate', 'reportEndDate'));
    }

     protected $occurrenceGenerator;

     public function __construct(EventOccurrenceGenerator $occurrenceGenerator)
     {
         $this->middleware('auth'); // Assuming attendance requires auth
         $this->occurrenceGenerator = $occurrenceGenerator;
     }


    public function showCheckin(Event $event): View // Event model injected
    {
        // This page is accessible to any authenticated user

        return view('attendance.check-in', compact('event')); // Pass the event to the view
    }

    public function processCheckin(ProcessCheckinRequest $request, Event $event): RedirectResponse // Inject Form Request and Event
    {
        // Validation and authorization is handled by ProcessCheckinRequest and 'auth' middleware

        $validatedData = $request->validated();
        $userId = $validatedData['user_id'];

        
        $user = Auth::user(); // Get the logged-in user
        $member = $user->member;

        // Check if a corresponding Member was found
        if (!$member) {
            return redirect()->route('events.show', $event->id)->with('error', 'Could not find a member record associated with your account.');
        }
        // --- End Find Member ---


        // --- Check for Duplicate Attendance ---
        // Check if an attendance record already exists for this member and event
        $existingAttendance = AttendanceRecord::where('member_id', $member->id)
                                            ->where('event_id', $event->id)
                                            ->first();

        if ($existingAttendance) {
            // Attendance already recorded
            return redirect()->route('events.show', $event->id)->with('warning', 'Your attendance for this event has already been recorded.');
        }
        // --- End Check Duplicate ---


        // --- Record Attendance ---
        // If member found and no duplicate attendance, create the record
        $attendanceRecord = AttendanceRecord::create([
            'member_id' => $member->id,
            'event_id' => $event->id,
            'attended_at' => now(), // Record the current date and time
            'check_in_method' => 'Digital', // Indicate digital check-in
            'notes' => 'Self checked in via web',
        ]);
        // --- End Record Attendance ---


        // Redirect back to the event show page with a success message
        return redirect()->route('events.show', $event->id)->with('success', 'Attendance recorded successfully!');
    }

    public function showManualAttendanceForm(Request $request, Event $event): View // Inject Event model
    {
        // --- MANUAL ADMIN CHECK ---
        if (!Auth::user()->is_admin) {
            abort(403, 'You do not have permission to manage attendance.'); // Return 403 Forbidden
        }
        // --- END CHECK ---

        $query = Member::orderBy('last_name'); //
       
         // --- Apply Search Filter ---
         if ($request->has('search')) {
            $searchTerm = $request->input('search');
            $query->where(function($query) use ($searchTerm) {
                $query->where('first_name', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('last_name', 'LIKE', "%{$searchTerm}%");
                      // You could add other fields like email here if needed
            });
        }
        // --- End Search Filter ---
        $members = $query->get();
  

        // Fetch all members, ordered for easy viewing
        $members = Member::orderBy('last_name')->get();

        // Fetch existing attendance records for this event to pre-select members
        $existingAttendance = $event->attendanceRecords->pluck('member_id')->toArray(); // Get array of member IDs

        // Pass the event, all members, and existing attendance IDs to the view
        return view('attendance.manage', compact('event', 'members', 'existingAttendance'));
    }

    


    public function storeManualAttendance(StoreManualAttendanceRequest $request, Event $event): RedirectResponse // Inject Form Request and Event
    {
        // Validation and authorization handled by StoreManualAttendanceRequest

        $validatedData = $request->validated();
        $selectedMemberIds = $validatedData['members'] ?? []; // Get the array of selected member IDs (default to empty array if none selected)

        // --- Strategy: Sync Attendance ---
        // Delete all existing attendance records for this event, then create new ones for selected members.
        // This assumes the manual entry is the definitive attendance list for this event.

        // Delete existing records for this event
        $event->attendanceRecords()->delete();

        // Create new attendance records for the selected members
        $attendanceRecordsToCreate = [];
        $now = Carbon::now(); // Get current timestamp once

        foreach ($selectedMemberIds as $memberId) {
             // Prepare data for bulk insert (more efficient for many records)
             $attendanceRecordsToCreate[] = [
                 'member_id' => $memberId,
                 'event_id' => $event->id,
                 'attended_at' => $now, // Use the same timestamp for all manual entries from this form submission
                 'check_in_method' => 'Manual',
                 'notes' => 'Recorded by ' . Auth::user()->name, // Add who recorded it
                 'created_at' => $now, // Manually set timestamps for bulk insert
                 'updated_at' => $now,
             ];
        }

        // Perform bulk insert if there are records to create
        if (!empty($attendanceRecordsToCreate)) {
            AttendanceRecord::insert($attendanceRecordsToCreate);
        }
        // --- End Sync Strategy ---


        // Redirect back to the event show page with a success message
        return redirect()->route('events.show', $event->id)->with('success', 'Manual attendance saved successfully!');
    }
    public function showDateRangeReportForm(): View
    {
        // --- MANUAL ADMIN CHECK ---
        if (!Auth::user()->is_admin) {
            abort(403, 'You do not have permission to view attendance reports.'); // Return 403 Forbidden
        }
        // --- END CHECK ---

        return view('attendance.reports.date-range'); // Return the form view
    }
    

    public function generateDateRangeReport(Request $request): View
    {
        // --- MANUAL ADMIN CHECK ---
        if (!Auth::user()->is_admin) {
            abort(403, 'You do not have permission to view attendance reports.'); // Return 403 Forbidden
        }
        // --- END CHECK ---

        // Validate the date range input
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $startDate = Carbon::parse($request->input('start_date'))->startOfDay(); // Get start of the day
        $endDate = Carbon::parse($request->input('end_date'))->endOfDay(); // Get end of the day

        // Fetch events within the date range
        $events = Event::whereBetween('start_date', [$startDate, $endDate])
                       ->orderBy('start_date')
                       ->get();

        // For each event, we need to get the count of attendance records
        // We can do this efficiently using withCount()
        $eventsWithAttendanceCount = Event::whereBetween('start_date', [$startDate, $endDate])
                                          ->withCount('attendanceRecords') // Count related attendance records
                                          ->orderBy('start_date')
                                          ->get();


        // Pass the data to the results view
        return view('attendance.reports.date-range-results', compact('eventsWithAttendanceCount', 'startDate', 'endDate'));
    }

    public function showRecentEventsGraph(Request $request): View // Inject Request
    {
        // --- MANUAL ADMIN CHECK ---
        if (!Auth::user()->is_admin) {
            abort(403, 'You do not have permission to view graphical reports.');
        }
       
        $limit = $request->input('limit', 10); 
        $limit = max(1, (int) $limit);
        $recentEvents = Event::where('start_date', '<=', now()) // Events that have already happened
                             ->orderBy('start_date', 'desc')
                             ->limit($limit) // Use the dynamic limit
                             ->withCount('attendanceRecords')
                             ->get()
                             ->reverse();

        $eventLabels = $recentEvents->pluck('name')->toArray();
        $attendanceData = $recentEvents->pluck('attendance_records_count')->toArray();

        // Pass the prepared data AND the current limit to the view
        return view('attendance.reports.recent-events-graph', compact('eventLabels', 'attendanceData', 'limit'));
    }


    public function showMemberHistoryReport(): View
    {
        // --- MANUAL ADMIN CHECK ---
        if (!Auth::user()->is_admin) {
            abort(403, 'You do not have permission to view member attendance history.'); // Return 403 Forbidden
        }
        // --- END CHECK ---

        // Fetch all members and count their total attendance records
        $membersWithAttendanceCount = Member::orderBy('last_name')
                                            ->withCount('attendanceRecords') // Count total attendance records for each member
                                            ->get();

        // Pass the data to the view
        return view('attendance.reports.member-history', compact('membersWithAttendanceCount'));
    }
    
    
    // attendance reports methods will go here later
}