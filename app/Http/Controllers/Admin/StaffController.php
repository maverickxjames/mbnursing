<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    /**
     * Display a listing of faculty members.
     */
    public function index()
    {
        $staffMembers = Staff::orderBy('type')->orderBy('order')->orderBy('name')->get();
        return view('admin.staff', compact('staffMembers'));
    }

    /**
     * Store a newly created faculty member.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'designation' => 'required|string|max:100',
            'qualification' => 'required|string|max:100',
            'department' => 'required|string|max:100',
            'experience_years' => 'required|integer|min:0',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'type' => 'required|string|in:admin_head,hod,tutor',
            'extra_info' => 'nullable|string|max:255',
            'order' => 'required|integer|min:0',
        ]);

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('staff', 'public');
            $validated['photo_url'] = '/storage/' . $path;
        }

        Staff::create($validated);

        return redirect()->route('admin.staff.index')->with('success', 'Faculty member added successfully.');
    }

    /**
     * Update the specified faculty member.
     */
    public function update(Request $request, Staff $staff)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'designation' => 'required|string|max:100',
            'qualification' => 'required|string|max:100',
            'department' => 'required|string|max:100',
            'experience_years' => 'required|integer|min:0',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'type' => 'required|string|in:admin_head,hod,tutor',
            'extra_info' => 'nullable|string|max:255',
            'order' => 'required|integer|min:0',
        ]);

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('staff', 'public');
            $validated['photo_url'] = '/storage/' . $path;
        }

        $staff->update($validated);

        return redirect()->route('admin.staff.index')->with('success', 'Faculty member updated successfully.');
    }

    /**
     * Toggle visibility.
     */
    public function toggle(Staff $staff)
    {
        $staff->update(['is_active' => !$staff->is_active]);

        return redirect()->route('admin.staff.index')->with('success', 'Faculty visibility toggled.');
    }

    /**
     * Remove the specified faculty member.
     */
    public function destroy(Staff $staff)
    {
        $staff->delete();

        return redirect()->route('admin.staff.index')->with('success', 'Faculty member deleted successfully.');
    }
}
