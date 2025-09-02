<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\TestMiddlewareController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\AttendanceController;
use Illuminate\Support\Facades\Auth; // <-- Make sure this is added for Auth::user() check

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// All authenticated routes go here
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('members', MemberController::class);
    Route::resource('groups', GroupController::class);
    Route::get('/groups/{group}/manage-members', [GroupController::class, 'manageMembers'])->name('groups.manageMembers');
    Route::put('/groups/{group}/sync-members', [GroupController::class, 'syncMembers'])->name('groups.syncMembers');

    // Add resource routes for events
    Route::resource('events', EventController::class);
    Route::get('/events/{event}/check-in', [AttendanceController::class, 'showCheckin'])->name('attendance.showCheckin');
    Route::post('/events/{event}/check-in', [AttendanceController::class, 'processCheckin'])->name('attendance.processCheckin');

    // Admin Manual Attendance Routes
    Route::get('/events/{event}/attendance/manage', [AttendanceController::class, 'showManualAttendanceForm'])->name('attendance.showManualForm');
    Route::post('/events/{event}/attendance/store-manual', [AttendanceController::class, 'storeManualAttendance'])->name('attendance.storeManual');

    // Admin Attendance Report Routes
    Route::get('/attendance/reports/date-range', [AttendanceController::class, 'showDateRangeReportForm'])->name('attendance.reports.dateRangeForm');
    Route::get('/attendance/reports/date-range/results', [AttendanceController::class, 'generateDateRangeReport'])->name('attendance.reports.dateRangeResults');
    Route::get('/attendance/reports/recent-events-graph', [AttendanceController::class, 'showRecentEventsGraph'])->name('attendance.reports.recentEventsGraph');
    Route::get('/attendance/reports/member-history', [AttendanceController::class, 'showMemberHistoryReport'])->name('attendance.reports.memberHistory');

    Route::get('/my-profile/edit', [MemberController::class, 'editMyProfile'])->name('member.editMyProfile');
    Route::put('/my-profile', [MemberController::class, 'updateMyProfile'])->name('member.updateMyProfile');
    Route::get('/my-dashboard', [MemberController::class, 'showDashboard'])->name('member.dashboard');

    Route::post('/events/{event}/send-invitations', [App\Http\Controllers\EventController::class, 'sendInvitations'])->name('events.sendInvitations');
Route::get('/events/{event}/rsvps', [App\Http\Controllers\EventController::class, 'viewRsvps'])->name('events.viewRsvps');

// These routes will be publicly accessible via signed URLs, but will have security checks
Route::get('/events/{event}/rsvp/{member}', [App\Http\Controllers\EventController::class, 'showRsvpForm'])->name('events.rsvp.form')->middleware('signed');
Route::post('/events/{event}/rsvp/{member}', [App\Http\Controllers\EventController::class, 'processRsvp'])->name('events.rsvp.process')->middleware('signed');

    Route::resource('announcements', App\Http\Controllers\AnnouncementController::class);
   
    Route::post('/users/{user}/toggle-admin', [MemberController::class, 'toggleAdminStatus'])->name('members.toggleAdmin');
    // --- END NEW ROUTE ---
     // --- NEW: EVENT INVITATION & RSVP ROUTES ---
    // Admin-only routes for managing invitations
    Route::get('/events/{event}/invite', [EventController::class, 'sendInvitationsForm'])->name('events.sendInvitationsForm');
    Route::post('/events/{event}/invite', [EventController::class, 'sendInvitations'])->name('events.sendInvitations');
    Route::get('/events/{event}/rsvps-list', [EventController::class, 'viewRsvps'])->name('events.viewRsvps');

});

use Illuminate\Support\Facades\Mail;

Route::get('/test-mail', function () {
    Mail::raw('This is a test email from Laravel via Brevo SMTP.', function ($message) {
        $message->to('akingbadedami1@gmail.com') // ✅ Replace with your actual email
                ->subject('Brevo SMTP Test');
    });

    return 'Test email sent!';
});

Route::get('/events/{event}/rsvp/{member}', [EventController::class, 'showRsvpForm'])->name('events.rsvp.form')->middleware('signed');
Route::post('/events/{event}/rsvp/{member}', [EventController::class, 'processRsvp'])->name('events.rsvp.process')->middleware('signed');

Route::get('/test-push', function () {
    return view('test_push');
});

require __DIR__.'/auth.php';