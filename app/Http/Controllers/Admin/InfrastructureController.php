<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CampusAmenity;
use App\Models\CampusLab;
use App\Models\InfrastructureSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InfrastructureController extends Controller
{
    public function index()
    {
        $settings = InfrastructureSetting::current();
        $labs = CampusLab::orderBy('order')->get();
        $amenities = CampusAmenity::orderBy('order')->get();

        return view('admin.infrastructure', compact('settings', 'labs', 'amenities'));
    }

    public function updateSettings(Request $request)
    {
        $settings = InfrastructureSetting::current();

        $validated = $request->validate([
            'header_title' => 'required|string|max:255',
            'header_subtitle' => 'nullable|string',
            'labs_tagline' => 'nullable|string|max:255',
            'labs_title' => 'required|string|max:255',
            'labs_description' => 'nullable|string',
            'library_tagline' => 'nullable|string|max:255',
            'library_title' => 'required|string|max:255',
            'library_description' => 'nullable|string',
            'library_image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'library_stat1_value' => 'required|string|max:50',
            'library_stat1_label' => 'required|string|max:100',
            'library_stat2_value' => 'required|string|max:50',
            'library_stat2_label' => 'required|string|max:100',
            'library_stat3_value' => 'required|string|max:50',
            'library_stat3_label' => 'required|string|max:100',
            'amenities_title' => 'required|string|max:255',
        ]);

        if ($request->hasFile('library_image_file')) {
            if ($settings->library_image && str_starts_with($settings->library_image, '/storage/')) {
                $oldPath = str_replace('/storage/', '', $settings->library_image);
                Storage::disk('public')->delete($oldPath);
            }
            $path = $request->file('library_image_file')->store('infrastructure', 'public');
            $validated['library_image'] = '/storage/' . $path;
        }

        $settings->update($validated);

        return redirect()->route('admin.infrastructure', ['tab' => 'settings'])->with('success', 'Infrastructure & Library details updated successfully!');
    }

    // --- Laboratories CRUD ---

    public function storeLab(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'capacity_badge' => 'nullable|string|max:100',
            'description' => 'required|string',
            'icon' => 'nullable|string|max:50',
            'order' => 'nullable|integer',
        ]);

        $validated['icon'] = $validated['icon'] ?? 'microscope';
        $validated['order'] = $validated['order'] ?? 0;
        $validated['is_active'] = $request->has('is_active');

        CampusLab::create($validated);

        return redirect()->route('admin.infrastructure', ['tab' => 'labs'])->with('success', 'Laboratory added successfully!');
    }

    public function updateLab(Request $request, CampusLab $lab)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'capacity_badge' => 'nullable|string|max:100',
            'description' => 'required|string',
            'icon' => 'nullable|string|max:50',
            'order' => 'nullable|integer',
        ]);

        $validated['icon'] = $validated['icon'] ?? 'microscope';
        $validated['order'] = $validated['order'] ?? 0;
        $validated['is_active'] = $request->has('is_active');

        $lab->update($validated);

        return redirect()->route('admin.infrastructure', ['tab' => 'labs'])->with('success', 'Laboratory updated successfully!');
    }

    public function destroyLab(CampusLab $lab)
    {
        $lab->delete();
        return redirect()->route('admin.infrastructure', ['tab' => 'labs'])->with('success', 'Laboratory deleted successfully!');
    }

    public function toggleLab(CampusLab $lab)
    {
        $lab->update(['is_active' => !$lab->is_active]);
        return redirect()->route('admin.infrastructure', ['tab' => 'labs'])->with('success', 'Laboratory status toggled!');
    }

    // --- Amenities CRUD ---

    public function storeAmenity(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'icon' => 'nullable|string|max:50',
            'order' => 'nullable|integer',
        ]);

        $validated['icon'] = $validated['icon'] ?? 'home';
        $validated['order'] = $validated['order'] ?? 0;
        $validated['is_active'] = $request->has('is_active');

        CampusAmenity::create($validated);

        return redirect()->route('admin.infrastructure', ['tab' => 'amenities'])->with('success', 'Campus amenity added successfully!');
    }

    public function updateAmenity(Request $request, CampusAmenity $amenity)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'icon' => 'nullable|string|max:50',
            'order' => 'nullable|integer',
        ]);

        $validated['icon'] = $validated['icon'] ?? 'home';
        $validated['order'] = $validated['order'] ?? 0;
        $validated['is_active'] = $request->has('is_active');

        $amenity->update($validated);

        return redirect()->route('admin.infrastructure', ['tab' => 'amenities'])->with('success', 'Campus amenity updated successfully!');
    }

    public function destroyAmenity(CampusAmenity $amenity)
    {
        $amenity->delete();
        return redirect()->route('admin.infrastructure', ['tab' => 'amenities'])->with('success', 'Campus amenity deleted successfully!');
    }

    public function toggleAmenity(CampusAmenity $amenity)
    {
        $amenity->update(['is_active' => !$amenity->is_active]);
        return redirect()->route('admin.infrastructure', ['tab' => 'amenities'])->with('success', 'Campus amenity status toggled!');
    }
}
