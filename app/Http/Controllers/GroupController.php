<?php

namespace App\Http\Controllers;

use App\Models\Group;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\StoreGroupRequest;
use App\Http\Requests\UpdateGroupRequest;
use App\Models\Member; // Import the Member model
use App\Http\Requests\UpdateGroupMembersRequest; 
use Illuminate\Support\Facades\Auth; 

class GroupController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $groups = Group::orderBy('name')->get();

        return view('groups.index', compact('groups'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('groups.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreGroupRequest $request): RedirectResponse // Inject the StoreGroupRequest
    {
        if (!Auth::user()->is_admin) {
            abort(403, 'Unauthorized access.'); // Return 403 Forbidden if not admin
        }
        // Validation is handled by StoreGroupRequest
        $validatedData = $request->validated();

        // Create a new Group instance and fill it with validated data
        $group = Group::create($validatedData);

        // Redirect the user after successful creation
        return redirect()->route('groups.index')->with('success', 'Group created successfully!');
    }

    public function show(Group $group): View // Group model instance injected
    {
        // The $group variable contains the Group model instance
        // We can access its members using the 'members' relationship: $group->members

        return view('groups.show', compact('group')); // Pass group data to the view
    }

    public function edit(Group $group): View // Group model instance injected
    {
        if (!Auth::user()->is_admin) {
            abort(403, 'Unauthorized access.'); // Return 403 Forbidden if not admin
        }
        // The $group variable contains the Group model instance to be edited
        // Pass the group data to the edit view
        return view('groups.edit', compact('group'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateGroupRequest $request, Group $group): RedirectResponse // Inject UpdateGroupRequest and Group model
    {
        if (!Auth::user()->is_admin) {
            abort(403, 'Unauthorized access.'); // Return 403 Forbidden if not admin
        }
        // Validation is handled by UpdateGroupRequest
        $validatedData = $request->validated();

        // Update the group record with validated data
        $group->update($validatedData);

        // Redirect the user after successful update
        return redirect()->route('groups.index')->with('success', 'Group updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Group $group): RedirectResponse
    {
        if (!Auth::user()->is_admin) {
            abort(403, 'Unauthorized access.'); // Return 403 Forbidden if not admin
        }
       
         $group->delete();
         return redirect()->route('groups.index')->with('success', 'Group deleted successfully!');
    }

    public function manageMembers(Group $group): View // Group model instance injected
    {
        if (!Auth::user()->is_admin) {
            abort(403, 'Unauthorized access.'); // Return 403 Forbidden if not admin
        }
        // Get all members
        $members = Member::orderBy('last_name')->get();

        // Get the IDs of members currently in this group
        $currentMemberIds = $group->members->pluck('id')->toArray();

        return view('groups.manage-members', compact('group', 'members', 'currentMemberIds'));
    }

    public function syncMembers(UpdateGroupMembersRequest $request, Group $group): RedirectResponse // Inject the Form Request and Group model
    {
        if (!Auth::user()->is_admin) {
            abort(403, 'Unauthorized access.'); // Return 403 Forbidden if not admin
        }
        // Validation is handled by UpdateGroupMembersRequest
        $validatedData = $request->validated();

        // Get the array of member IDs from the validated data
        $memberIds = $validatedData['members'] ?? []; // Use null coalescing to default to empty array if 'members' is null

        // Use the sync() method to attach the members to the group
        // sync() will detach any members not in the given array and attach any members in the array that are not already attached
        $group->members()->sync($memberIds);

        // Redirect back to the group's show page with a success message
        return redirect()->route('groups.show', $group->id)->with('success', 'Group members updated successfully!');
    }
    // ... show, edit, update, destroy methods will go here ...
}