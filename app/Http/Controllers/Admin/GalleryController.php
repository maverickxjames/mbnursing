<?php

namespace App\Http\Controllers\Admin;

// use Illuminate\Http\UploadedFile;
use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    /**
     * Display a listing of gallery items.
     */
    public function index()
    {
        $galleryItems = GalleryItem::orderBy('created_at', 'desc')->get();
        return view('admin.gallery', compact('galleryItems'));
    }

    /**
     * Store a newly created gallery item.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            'type' => 'required|string|in:academic,cultural,sports,graduation',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('gallery', 'public');
            $validated['url'] = '/storage/' . $path;
        }

        GalleryItem::create($validated);

        return redirect()->route('admin.gallery.index')->with('success', 'Gallery item added successfully.');
    }

    /**
     * Toggle active state.
     */
    public function toggle(GalleryItem $galleryItem)
    {
        $galleryItem->update(['is_active' => !$galleryItem->is_active]);

        return redirect()->route('admin.gallery.index')->with('success', 'Gallery item visibility toggled.');
    }

    /**
     * Remove the specified gallery item.
     */
    public function destroy(GalleryItem $galleryItem)
    {
        $galleryItem->delete();

        return redirect()->route('admin.gallery.index')->with('success', 'Gallery item deleted successfully.');
    }
}
