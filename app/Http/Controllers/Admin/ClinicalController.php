<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClinicalPartner;
use App\Models\ClinicalRotation;
use App\Models\ClinicalSetting;
use Illuminate\Http\Request;

class ClinicalController extends Controller
{
    public function index()
    {
        $settings = ClinicalSetting::current();
        $partners = ClinicalPartner::orderBy('order')->get();
        $rotations = ClinicalRotation::orderBy('order')->get();

        return view('admin.clinical', compact('settings', 'partners', 'rotations'));
    }

    public function updateSettings(Request $request)
    {
        $settings = ClinicalSetting::current();

        $validated = $request->validate([
            'header_title' => 'required|string|max:255',
            'header_subtitle' => 'nullable|string',
            'mou_tagline' => 'nullable|string|max:255',
            'mou_title' => 'required|string|max:255',
            'mou_p1' => 'nullable|string',
            'mou_p2' => 'nullable|string',
            'mou_mandate_text' => 'nullable|string',
            'highlights_title' => 'nullable|string|max:255',
            'highlights' => 'nullable|string',
            'partners_title' => 'required|string|max:255',
            'rotations_title' => 'required|string|max:255',
        ]);

        $settings->update($validated);

        return redirect()->route('admin.clinical', ['tab' => 'settings'])->with('success', 'Clinical Training overview updated successfully!');
    }

    // --- Hospital Partners CRUD ---

    public function storePartner(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'beds_info' => 'nullable|string|max:255',
            'specialties' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'order' => 'nullable|integer',
        ]);

        $validated['order'] = $validated['order'] ?? 0;
        $validated['is_active'] = $request->has('is_active');

        ClinicalPartner::create($validated);

        return redirect()->route('admin.clinical', ['tab' => 'partners'])->with('success', 'Clinical posting partner added successfully!');
    }

    public function updatePartner(Request $request, ClinicalPartner $partner)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'beds_info' => 'nullable|string|max:255',
            'specialties' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'order' => 'nullable|integer',
        ]);

        $validated['order'] = $validated['order'] ?? 0;
        $validated['is_active'] = $request->has('is_active');

        $partner->update($validated);

        return redirect()->route('admin.clinical', ['tab' => 'partners'])->with('success', 'Clinical posting partner updated successfully!');
    }

    public function destroyPartner(ClinicalPartner $partner)
    {
        $partner->delete();
        return redirect()->route('admin.clinical', ['tab' => 'partners'])->with('success', 'Clinical partner deleted successfully!');
    }

    public function togglePartner(ClinicalPartner $partner)
    {
        $partner->update(['is_active' => !$partner->is_active]);
        return redirect()->route('admin.clinical', ['tab' => 'partners'])->with('success', 'Partner status toggled!');
    }

    // --- Rotations CRUD ---

    public function storeRotation(Request $request)
    {
        $validated = $request->validate([
            'year_title' => 'required|string|max:100',
            'ward_specialization' => 'required|string|max:255',
            'learning_objectives' => 'required|string',
            'hours_required' => 'required|string|max:100',
            'order' => 'nullable|integer',
        ]);

        $validated['order'] = $validated['order'] ?? 0;
        $validated['is_active'] = $request->has('is_active');

        ClinicalRotation::create($validated);

        return redirect()->route('admin.clinical', ['tab' => 'rotations'])->with('success', 'Clinical rotation ward added successfully!');
    }

    public function updateRotation(Request $request, ClinicalRotation $rotation)
    {
        $validated = $request->validate([
            'year_title' => 'required|string|max:100',
            'ward_specialization' => 'required|string|max:255',
            'learning_objectives' => 'required|string',
            'hours_required' => 'required|string|max:100',
            'order' => 'nullable|integer',
        ]);

        $validated['order'] = $validated['order'] ?? 0;
        $validated['is_active'] = $request->has('is_active');

        $rotation->update($validated);

        return redirect()->route('admin.clinical', ['tab' => 'rotations'])->with('success', 'Clinical rotation ward updated successfully!');
    }

    public function destroyRotation(ClinicalRotation $rotation)
    {
        $rotation->delete();
        return redirect()->route('admin.clinical', ['tab' => 'rotations'])->with('success', 'Clinical rotation deleted successfully!');
    }

    public function toggleRotation(ClinicalRotation $rotation)
    {
        $rotation->update(['is_active' => !$rotation->is_active]);
        return redirect()->route('admin.clinical', ['tab' => 'rotations'])->with('success', 'Clinical rotation status toggled!');
    }
}
