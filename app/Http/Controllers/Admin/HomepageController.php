<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClinicalPartner;
use App\Models\HomepageSetting;
use App\Models\Notice;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HomepageController extends Controller
{
    public function index()
    {
        $settings = HomepageSetting::current();
        $partners = ClinicalPartner::orderBy('order')->get();
        $notices = Notice::orderByDesc('is_pinned')->orderBy('order')->orderByDesc('created_at')->get();
        $testimonials = Testimonial::orderBy('order')->get();

        return view('admin.homepage', compact('settings', 'partners', 'notices', 'testimonials'));
    }

    public function updateSettings(Request $request)
    {
        $settings = HomepageSetting::current();
        $section = $request->input('form_section', 'hero');

        if ($section === 'hero') {
            $data = $request->validate([
                'hero_badge' => 'nullable|string|max:255',
                'hero_title' => 'nullable|string',
                'hero_subtitle' => 'nullable|string',
                'hero_btn1_text' => 'nullable|string|max:100',
                'hero_btn1_url' => 'nullable|string|max:255',
                'hero_btn2_text' => 'nullable|string|max:100',
                'hero_btn2_url' => 'nullable|string|max:255',
                'hero_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            ]);

            $data['hero_enabled'] = $request->has('hero_enabled');

            if ($request->hasFile('hero_image')) {
                if ($settings->hero_image && str_starts_with($settings->hero_image, '/storage/')) {
                    $oldPath = str_replace('/storage/', '', $settings->hero_image);
                    Storage::disk('public')->delete($oldPath);
                }
                $path = $request->file('hero_image')->store('homepage', 'public');
                $data['hero_image'] = '/storage/' . $path;
            }

            $settings->update($data);
            return redirect()->route('admin.homepage', ['tab' => 'hero'])->with('success', 'Hero Banner settings updated successfully!');
        }

        if ($section === 'sections') {
            $data = $request->validate([
                'principal_section_title' => 'nullable|string|max:255',
                'principal_section_subtitle' => 'nullable|string',
                'course_section_title' => 'nullable|string|max:255',
                'course_section_subtitle' => 'nullable|string',
                'course_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
                'partners_title' => 'nullable|string|max:255',
                'partners_subtitle' => 'nullable|string',
                'notices_title' => 'nullable|string|max:255',
                'notices_subtitle' => 'nullable|string',
                'why_choose_title' => 'nullable|string|max:255',
                'why_choose_subtitle' => 'nullable|string',
                'testimonials_title' => 'nullable|string|max:255',
                'testimonials_subtitle' => 'nullable|string',
                'inquiry_title' => 'nullable|string|max:255',
                'inquiry_subtitle' => 'nullable|string',
            ]);

            $data['principal_section_enabled'] = $request->has('principal_section_enabled');
            $data['course_section_enabled'] = $request->has('course_section_enabled');
            $data['partners_section_enabled'] = $request->has('partners_section_enabled');
            $data['notices_section_enabled'] = $request->has('notices_section_enabled');
            $data['why_choose_enabled'] = $request->has('why_choose_enabled');
            $data['testimonials_enabled'] = $request->has('testimonials_enabled');
            $data['inquiry_enabled'] = $request->has('inquiry_enabled');

            if ($request->hasFile('course_image')) {
                if ($settings->course_image && str_starts_with($settings->course_image, '/storage/')) {
                    $oldPath = str_replace('/storage/', '', $settings->course_image);
                    Storage::disk('public')->delete($oldPath);
                }
                $path = $request->file('course_image')->store('homepage', 'public');
                $data['course_image'] = '/storage/' . $path;
            }

            $settings->update($data);
            return redirect()->route('admin.homepage', ['tab' => 'sections'])->with('success', 'Section visibility toggles and titles updated successfully!');
        }

        if ($section === 'stats') {
            $data = $request->validate([
                'stat1_value' => 'nullable|string|max:50',
                'stat1_label' => 'nullable|string|max:100',
                'stat2_value' => 'nullable|string|max:50',
                'stat2_label' => 'nullable|string|max:100',
                'stat3_value' => 'nullable|string|max:50',
                'stat3_label' => 'nullable|string|max:100',
                'stat4_value' => 'nullable|string|max:50',
                'stat4_label' => 'nullable|string|max:100',
            ]);

            $data['stats_enabled'] = $request->has('stats_enabled');

            $settings->update($data);
            return redirect()->route('admin.homepage', ['tab' => 'stats'])->with('success', 'Key metric statistics updated successfully!');
        }

        return redirect()->route('admin.homepage');
    }

    public function toggleSection($sectionKey)
    {
        $allowed = [
            'hero_enabled',
            'stats_enabled',
            'principal_section_enabled',
            'course_section_enabled',
            'partners_section_enabled',
            'notices_section_enabled',
            'why_choose_enabled',
            'testimonials_enabled',
            'inquiry_enabled',
        ];

        if (!in_array($sectionKey, $allowed)) {
            return back()->with('error', 'Invalid section toggle.');
        }

        $settings = HomepageSetting::current();
        $settings->update([
            $sectionKey => !$settings->{$sectionKey}
        ]);

        return back()->with('success', 'Section status toggled successfully!');
    }

    // --- Clinical Partner Handlers ---

    public function storePartner(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'beds_info' => 'nullable|string|max:100',
            'specialties' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'order' => 'nullable|integer',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['order'] = $validated['order'] ?? 0;

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('partners', 'public');
            $validated['image'] = '/storage/' . $path;
        }

        ClinicalPartner::create($validated);

        return redirect()->route('admin.homepage', ['tab' => 'partners'])->with('success', 'Clinical Partner added successfully!');
    }

    public function updatePartner(Request $request, ClinicalPartner $partner)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'beds_info' => 'nullable|string|max:100',
            'specialties' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'order' => 'nullable|integer',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['order'] = $validated['order'] ?? 0;

        if ($request->hasFile('image')) {
            if ($partner->image && str_starts_with($partner->image, '/storage/')) {
                $oldPath = str_replace('/storage/', '', $partner->image);
                Storage::disk('public')->delete($oldPath);
            }
            $path = $request->file('image')->store('partners', 'public');
            $validated['image'] = '/storage/' . $path;
        }

        $partner->update($validated);

        return redirect()->route('admin.homepage', ['tab' => 'partners'])->with('success', 'Clinical Partner updated successfully!');
    }

    public function destroyPartner(ClinicalPartner $partner)
    {
        if ($partner->image && str_starts_with($partner->image, '/storage/')) {
            $oldPath = str_replace('/storage/', '', $partner->image);
            Storage::disk('public')->delete($oldPath);
        }
        $partner->delete();

        return redirect()->route('admin.homepage', ['tab' => 'partners'])->with('success', 'Clinical Partner deleted successfully!');
    }

    public function togglePartner(ClinicalPartner $partner)
    {
        $partner->update(['is_active' => !$partner->is_active]);
        return redirect()->route('admin.homepage', ['tab' => 'partners'])->with('success', 'Clinical Partner status toggled!');
    }

    // --- Notice / News Handlers ---

    public function storeNotice(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'publish_date' => 'nullable|string|max:50',
            'external_link' => 'nullable|string|max:255',
            'file' => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:5120',
            'order' => 'nullable|integer',
        ]);

        $validated['is_pinned'] = $request->has('is_pinned');
        $validated['is_active'] = $request->has('is_active');
        $validated['order'] = $validated['order'] ?? 0;

        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('notices', 'public');
            $validated['file_url'] = '/storage/' . $path;
        }

        Notice::create($validated);

        return redirect()->route('admin.homepage', ['tab' => 'notices'])->with('success', 'Announcement/Notice published successfully!');
    }

    public function updateNotice(Request $request, Notice $notice)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'publish_date' => 'nullable|string|max:50',
            'external_link' => 'nullable|string|max:255',
            'file' => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:5120',
            'order' => 'nullable|integer',
        ]);

        $validated['is_pinned'] = $request->has('is_pinned');
        $validated['is_active'] = $request->has('is_active');
        $validated['order'] = $validated['order'] ?? 0;

        if ($request->hasFile('file')) {
            if ($notice->file_url && str_starts_with($notice->file_url, '/storage/')) {
                $oldPath = str_replace('/storage/', '', $notice->file_url);
                Storage::disk('public')->delete($oldPath);
            }
            $path = $request->file('file')->store('notices', 'public');
            $validated['file_url'] = '/storage/' . $path;
        }

        $notice->update($validated);

        return redirect()->route('admin.homepage', ['tab' => 'notices'])->with('success', 'Announcement/Notice updated successfully!');
    }

    public function destroyNotice(Notice $notice)
    {
        if ($notice->file_url && str_starts_with($notice->file_url, '/storage/')) {
            $oldPath = str_replace('/storage/', '', $notice->file_url);
            Storage::disk('public')->delete($oldPath);
        }
        $notice->delete();

        return redirect()->route('admin.homepage', ['tab' => 'notices'])->with('success', 'Announcement/Notice deleted successfully!');
    }

    public function toggleNotice(Notice $notice)
    {
        $notice->update(['is_active' => !$notice->is_active]);
        return redirect()->route('admin.homepage', ['tab' => 'notices'])->with('success', 'Announcement/Notice status toggled!');
    }

    // --- Testimonial Handlers ---

    public function storeTestimonial(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role_title' => 'nullable|string|max:255',
            'content' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'order' => 'nullable|integer',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['order'] = $validated['order'] ?? 0;

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('testimonials', 'public');
            $validated['photo_url'] = '/storage/' . $path;
        }

        Testimonial::create($validated);

        return redirect()->route('admin.homepage', ['tab' => 'testimonials'])->with('success', 'Testimonial added successfully!');
    }

    public function updateTestimonial(Request $request, Testimonial $testimonial)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role_title' => 'nullable|string|max:255',
            'content' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'order' => 'nullable|integer',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['order'] = $validated['order'] ?? 0;

        if ($request->hasFile('photo')) {
            if ($testimonial->photo_url && str_starts_with($testimonial->photo_url, '/storage/')) {
                $oldPath = str_replace('/storage/', '', $testimonial->photo_url);
                Storage::disk('public')->delete($oldPath);
            }
            $path = $request->file('photo')->store('testimonials', 'public');
            $validated['photo_url'] = '/storage/' . $path;
        }

        $testimonial->update($validated);

        return redirect()->route('admin.homepage', ['tab' => 'testimonials'])->with('success', 'Testimonial updated successfully!');
    }

    public function destroyTestimonial(Testimonial $testimonial)
    {
        if ($testimonial->photo_url && str_starts_with($testimonial->photo_url, '/storage/')) {
            $oldPath = str_replace('/storage/', '', $testimonial->photo_url);
            Storage::disk('public')->delete($oldPath);
        }
        $testimonial->delete();

        return redirect()->route('admin.homepage', ['tab' => 'testimonials'])->with('success', 'Testimonial deleted successfully!');
    }

    public function toggleTestimonial(Testimonial $testimonial)
    {
        $testimonial->update(['is_active' => !$testimonial->is_active]);
        return redirect()->route('admin.homepage', ['tab' => 'testimonials'])->with('success', 'Testimonial status toggled!');
    }
}
