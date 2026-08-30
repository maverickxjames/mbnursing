<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LeadershipMessage;
use Illuminate\Http\Request;

class LeadershipMessageController extends Controller
{
    /**
     * Display a listing of the messages.
     */
    public function index()
    {
        $messages = LeadershipMessage::orderBy('order')->orderBy('name')->get();
        return view('admin.leadership', compact('messages'));
    }

    /**
     * Store a newly created message.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'designation' => 'required|string|max:100',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'message' => 'required|string|max:5000',
            'order' => 'required|integer|min:0',
        ]);

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('leadership', 'public');
            $validated['photo_url'] = '/storage/' . $path;
        }

        LeadershipMessage::create($validated);

        return redirect()->route('admin.leadership.index')->with('success', 'Leadership message created successfully.');
    }

    /**
     * Update the specified message.
     */
    public function update(Request $request, LeadershipMessage $leadership)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'designation' => 'required|string|max:100',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'message' => 'required|string|max:5000',
            'order' => 'required|integer|min:0',
        ]);

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('leadership', 'public');
            $validated['photo_url'] = '/storage/' . $path;
        }

        $leadership->update($validated);

        return redirect()->route('admin.leadership.index')->with('success', 'Leadership message updated successfully.');
    }

    /**
     * Toggle visibility state.
     */
    public function toggle(LeadershipMessage $leadership)
    {
        $leadership->update(['is_active' => !$leadership->is_active]);

        return redirect()->route('admin.leadership.index')->with('success', 'Message visibility toggled.');
    }

    /**
     * Remove the specified message.
     */
    public function destroy(LeadershipMessage $leadership)
    {
        $leadership->delete();

        return redirect()->route('admin.leadership.index')->with('success', 'Leadership message deleted successfully.');
    }
}
