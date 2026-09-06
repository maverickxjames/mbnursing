<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PlacementAlumni;
use App\Models\PlacementPartner;
use App\Models\PlacementSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PlacementController extends Controller
{
    public function index()
    {
        $settings = PlacementSetting::current();
        $partners = PlacementPartner::orderBy('order')->get();
        $alumni = PlacementAlumni::orderBy('order')->get();

        return view('admin.placements', compact('settings', 'partners', 'alumni'));
    }

    public function updateSettings(Request $request)
    {
        $settings = PlacementSetting::current();

        $validated = $request->validate([
            'header_title' => 'required|string|max:255',
            'header_subtitle' => 'nullable|string',
            'stat1_value' => 'required|string|max:50',
            'stat1_label' => 'required|string|max:100',
            'stat2_value' => 'required|string|max:50',
            'stat2_label' => 'required|string|max:100',
            'stat3_value' => 'required|string|max:50',
            'stat3_label' => 'required|string|max:100',
            'cell_tagline' => 'nullable|string|max:255',
            'cell_title' => 'required|string|max:255',
            'cell_p1' => 'nullable|string',
            'cell_p2' => 'nullable|string',
            'cell_services_title' => 'nullable|string|max:255',
            'cell_services' => 'nullable|string',
            'partners_title' => 'required|string|max:255',
            'partners_subtitle' => 'nullable|string',
            'alumni_title' => 'required|string|max:255',
        ]);

        $settings->update($validated);

        return redirect()->route('admin.placements', ['tab' => 'settings'])->with('success', 'Placement stats & cell overview updated successfully!');
    }

    // --- Recruitment Partners CRUD ---

    public function storePartner(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'order' => 'nullable|integer',
        ]);

        $validated['order'] = $validated['order'] ?? 0;
        $validated['is_active'] = $request->has('is_active');

        PlacementPartner::create($validated);

        return redirect()->route('admin.placements', ['tab' => 'partners'])->with('success', 'Recruitment partner added successfully!');
    }

    public function updatePartner(Request $request, PlacementPartner $partner)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'order' => 'nullable|integer',
        ]);

        $validated['order'] = $validated['order'] ?? 0;
        $validated['is_active'] = $request->has('is_active');

        $partner->update($validated);

        return redirect()->route('admin.placements', ['tab' => 'partners'])->with('success', 'Recruitment partner updated successfully!');
    }

    public function destroyPartner(PlacementPartner $partner)
    {
        $partner->delete();
        return redirect()->route('admin.placements', ['tab' => 'partners'])->with('success', 'Recruitment partner deleted successfully!');
    }

    public function togglePartner(PlacementPartner $partner)
    {
        $partner->update(['is_active' => !$partner->is_active]);
        return redirect()->route('admin.placements', ['tab' => 'partners'])->with('success', 'Partner status toggled!');
    }

    // --- Alumni Success Stories CRUD ---

    public function storeAlumni(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'batch_degree' => 'required|string|max:100',
            'initials' => 'nullable|string|max:10',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'quote' => 'required|string',
            'current_role' => 'required|string|max:255',
            'order' => 'nullable|integer',
        ]);

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('alumni', 'public');
            $validated['photo_url'] = '/storage/' . $path;
        }

        if (empty($validated['initials'])) {
            $parts = explode(' ', trim($validated['name']));
            $initials = '';
            foreach ($parts as $p) {
                if (strlen($p) > 0 && !in_array(strtolower($p), ['mr.', 'ms.', 'mrs.', 'dr.', 'prof.'])) {
                    $initials .= strtoupper($p[0]);
                }
            }
            $validated['initials'] = substr($initials, 0, 2) ?: 'AL';
        }

        $validated['order'] = $validated['order'] ?? 0;
        $validated['is_active'] = $request->has('is_active');

        PlacementAlumni::create($validated);

        return redirect()->route('admin.placements', ['tab' => 'alumni'])->with('success', 'Alumni story added successfully!');
    }

    public function updateAlumni(Request $request, PlacementAlumni $alumnus)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'batch_degree' => 'required|string|max:100',
            'initials' => 'nullable|string|max:10',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'quote' => 'required|string',
            'current_role' => 'required|string|max:255',
            'order' => 'nullable|integer',
        ]);

        if ($request->hasFile('photo')) {
            if ($alumnus->photo_url && str_starts_with($alumnus->photo_url, '/storage/')) {
                $oldPath = str_replace('/storage/', '', $alumnus->photo_url);
                Storage::disk('public')->delete($oldPath);
            }
            $path = $request->file('photo')->store('alumni', 'public');
            $validated['photo_url'] = '/storage/' . $path;
        }

        $validated['order'] = $validated['order'] ?? 0;
        $validated['is_active'] = $request->has('is_active');

        $alumnus->update($validated);

        return redirect()->route('admin.placements', ['tab' => 'alumni'])->with('success', 'Alumni story updated successfully!');
    }

    public function destroyAlumni(PlacementAlumni $alumnus)
    {
        $alumnus->delete();
        return redirect()->route('admin.placements', ['tab' => 'alumni'])->with('success', 'Alumni story deleted successfully!');
    }

    public function toggleAlumni(PlacementAlumni $alumnus)
    {
        $alumnus->update(['is_active' => !$alumnus->is_active]);
        return redirect()->route('admin.placements', ['tab' => 'alumni'])->with('success', 'Alumni story status toggled!');
    }
}
