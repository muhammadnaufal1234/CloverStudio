<?php

namespace App\Http\Controllers;

use App\Models\TeamMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TeamMemberController extends Controller
{
    /**
     * Display a listing of team members.
     */
    public function index()
    {
        $teamMembers = TeamMember::orderBy('sort_order')->get();
        return view('admin.team.index', compact('teamMembers'));
    }

    /**
     * Show the form for creating a new team member.
     */
    public function create()
    {
        return view('admin.team.create');
    }

    /**
     * Store a newly created team member in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'bio'      => 'nullable|string',
            'photo'    => 'nullable|image|max:2048',
            'sort_order' => 'nullable|integer|min:0',
            'is_active'  => 'nullable|boolean',
        ]);

        // Handle photo upload
        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('team', 'public');
            $validated['photo'] = $path;
        }

        $validated['is_active'] = $request->boolean('is_active', true);

        TeamMember::create($validated);

        return redirect()
            ->route('admin.team.index')
            ->with('success', 'Team member added successfully!');
    }

    /**
     * Display the specified team member.
     */
    public function show(TeamMember $member)
    {
        return view('admin.team.show', compact('member'));
    }

    /**
     * Show the form for editing the specified team member.
     */
    public function edit(TeamMember $member)
    {
        return view('admin.team.edit', compact('member'));
    }

    /**
     * Update the specified team member in storage.
     */
    public function update(Request $request, TeamMember $member)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'bio'      => 'nullable|string',
            'photo'    => 'nullable|image|max:2048',
            'sort_order' => 'nullable|integer|min:0',
            'is_active'  => 'nullable|boolean',
        ]);

        // Handle new photo upload
        if ($request->hasFile('photo')) {
            // Delete old photo
            if ($member->photo) {
                Storage::disk('public')->delete($member->photo);
            }
            $path = $request->file('photo')->store('team', 'public');
            $validated['photo'] = $path;
        }

        $validated['is_active'] = $request->boolean('is_active', true);

        $member->update($validated);

        return redirect()
            ->route('admin.team.index')
            ->with('success', 'Team member updated successfully!');
    }

    /**
     * Remove the specified team member from storage.
     */
    public function destroy(TeamMember $member)
    {
        // Delete photo
        if ($member->photo) {
            Storage::disk('public')->delete($member->photo);
        }

        $member->delete();

        return redirect()
            ->route('admin.team.index')
            ->with('success', 'Team member deleted successfully!');
    }
}
