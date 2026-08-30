<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Alert;
use App\Models\GalleryItem;
use App\Models\Inquiry;

class DashboardController extends Controller
{
    /**
     * Show the main admin dashboard view.
     */
    public function index()
    {
        $stats = [
            'total_menus' => Menu::count(),
            'active_menus' => Menu::active()->count(),
            'total_alerts' => Alert::count(),
            'active_alerts' => Alert::active()->count(),
            'total_gallery' => GalleryItem::count(),
            'active_gallery' => GalleryItem::active()->count(),
            'total_inquiries' => Inquiry::count(),
            'pending_inquiries' => Inquiry::where('status', 'pending')->count(),
        ];

        $recentInquiries = Inquiry::orderBy('created_at', 'desc')->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentInquiries'));
    }
}
