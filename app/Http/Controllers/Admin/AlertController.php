<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alert;
use Illuminate\Http\Request;

class AlertController extends Controller
{
    /**
     * Display a listing of the alerts.
     */
    public function index()
    {
        $alerts = Alert::orderBy('created_at', 'desc')->get();
        return view('admin.alerts', compact('alerts'));
    }

    /**
     * Store a newly created alert.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'text' => 'required|string|max:500',
            'link' => 'nullable|string|max:255',
            'type' => 'required|string|in:info,warning,danger',
        ]);

        Alert::create($validated);

        return redirect()->route('admin.alerts.index')->with('success', 'Ticker alert posted successfully.');
    }

    /**
     * Update the specified alert.
     */
    public function update(Request $request, Alert $alert)
    {
        $validated = $request->validate([
            'text' => 'required|string|max:500',
            'link' => 'nullable|string|max:255',
            'type' => 'required|string|in:info,warning,danger',
        ]);

        $alert->update($validated);

        return redirect()->route('admin.alerts.index')->with('success', 'Ticker alert updated successfully.');
    }

    /**
     * Toggle the active state.
     */
    public function toggle(Alert $alert)
    {
        $alert->update(['is_active' => !$alert->is_active]);

        return redirect()->route('admin.alerts.index')->with('success', 'Alert visibility status toggled.');
    }

    /**
     * Remove the specified alert from storage.
     */
    public function destroy(Alert $alert)
    {
        $alert->delete();

        return redirect()->route('admin.alerts.index')->with('success', 'Ticker alert deleted successfully.');
    }
}
