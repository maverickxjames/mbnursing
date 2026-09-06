@extends('admin.layouts.admin')

@section('title', 'Homepage Manager')
@section('header_title', 'Homepage Dynamic Manager')

@section('content')
<div class="space-y-8" x-data="{ 
    activeTab: new URLSearchParams(window.location.search).get('tab') || 'hero',
    partnerModal: false,
    editPartner: null,
    noticeModal: false,
    editNotice: null,
    testimonialModal: false,
    editTestimonial: null
}">

    <!-- Top Action Bar & Tabs Navigation -->
    <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-200 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center gap-2 overflow-x-auto pb-2 md:pb-0 scrollbar-none">
            <button @click="activeTab = 'hero'" :class="activeTab === 'hero' ? 'bg-blue-900 text-white font-bold shadow' : 'bg-slate-100 text-slate-600 hover:bg-slate-200 font-semibold'" class="px-4 py-2.5 rounded-xl text-xs flex items-center gap-2 transition whitespace-nowrap">
                <i data-lucide="layout-template" class="w-4 h-4"></i>
                <span>Hero & Banner</span>
            </button>
            <button @click="activeTab = 'sections'" :class="activeTab === 'sections' ? 'bg-blue-900 text-white font-bold shadow' : 'bg-slate-100 text-slate-600 hover:bg-slate-200 font-semibold'" class="px-4 py-2.5 rounded-xl text-xs flex items-center gap-2 transition whitespace-nowrap">
                <i data-lucide="toggle-right" class="w-4 h-4"></i>
                <span>Section Toggles & Titles</span>
            </button>
            <button @click="activeTab = 'stats'" :class="activeTab === 'stats' ? 'bg-blue-900 text-white font-bold shadow' : 'bg-slate-100 text-slate-600 hover:bg-slate-200 font-semibold'" class="px-4 py-2.5 rounded-xl text-xs flex items-center gap-2 transition whitespace-nowrap">
                <i data-lucide="bar-chart-2" class="w-4 h-4"></i>
                <span>Metrics & Stats</span>
            </button>
            <button @click="activeTab = 'partners'" :class="activeTab === 'partners' ? 'bg-blue-900 text-white font-bold shadow' : 'bg-slate-100 text-slate-600 hover:bg-slate-200 font-semibold'" class="px-4 py-2.5 rounded-xl text-xs flex items-center gap-2 transition whitespace-nowrap">
                <i data-lucide="building-2" class="w-4 h-4"></i>
                <span>Clinical Partners</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px] bg-white/20 font-bold">{{ $partners->count() }}</span>
            </button>
            <button @click="activeTab = 'notices'" :class="activeTab === 'notices' ? 'bg-blue-900 text-white font-bold shadow' : 'bg-slate-100 text-slate-600 hover:bg-slate-200 font-semibold'" class="px-4 py-2.5 rounded-xl text-xs flex items-center gap-2 transition whitespace-nowrap">
                <i data-lucide="bell" class="w-4 h-4"></i>
                <span>Notice Board</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px] bg-white/20 font-bold">{{ $notices->count() }}</span>
            </button>
            <button @click="activeTab = 'testimonials'" :class="activeTab === 'testimonials' ? 'bg-blue-900 text-white font-bold shadow' : 'bg-slate-100 text-slate-600 hover:bg-slate-200 font-semibold'" class="px-4 py-2.5 rounded-xl text-xs flex items-center gap-2 transition whitespace-nowrap">
                <i data-lucide="message-square-quote" class="w-4 h-4"></i>
                <span>Testimonials</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px] bg-white/20 font-bold">{{ $testimonials->count() }}</span>
            </button>
        </div>

        <a href="{{ route('home') }}" target="_blank" class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold rounded-xl flex items-center gap-1.5 shadow transition shrink-0 self-start md:self-auto">
            <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
            <span>Preview Homepage</span>
        </a>
    </div>

    <!-- TAB 1: HERO & MAIN BANNER SETTINGS -->
    <div x-show="activeTab === 'hero'" class="space-y-6" style="display: none;">
        <form action="{{ route('admin.homepage.settings') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl p-6 md:p-8 shadow-sm border border-slate-200 space-y-6">
            @csrf
            <input type="hidden" name="form_section" value="hero">
            
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-100 pb-5">
                <div>
                    <h3 class="text-lg font-extrabold text-blue-950 flex items-center gap-2">
                        <i data-lucide="layout-template" class="w-5 h-5 text-teal-600"></i>
                        Hero Banner Configuration
                    </h3>
                    <p class="text-xs text-slate-500 mt-1">Configure top headline, badge notification, call-to-action buttons, and custom background image.</p>
                </div>
                <!-- Hero Section Master Toggle -->
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="hero_enabled" value="1" {{ $settings->hero_enabled ? 'checked' : '' }} class="sr-only peer">
                    <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                    <span class="ml-3 text-xs font-bold text-slate-700">Section Active</span>
                </label>
            </div>

            <div class="space-y-5">
                <!-- Hero Badge -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Top Banner Badge / Notification Pill</label>
                    <input type="text" name="hero_badge" value="{{ old('hero_badge', $settings->hero_badge) }}" class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-900 focus:outline-none" placeholder="e.g. Admissions Open for Session 2026-27 | INC & RUHS Approved">
                </div>

                <!-- Hero Main Headline -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Main Hero Headline *</label>
                    <textarea name="hero_title" rows="2" class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm font-semibold focus:ring-2 focus:ring-blue-900 focus:outline-none">{{ old('hero_title', $settings->hero_title) }}</textarea>
                </div>

                <!-- Hero Subtitle -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Hero Subtitle / Description Paragraph</label>
                    <textarea name="hero_subtitle" rows="3" class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm text-slate-600 focus:ring-2 focus:ring-blue-900 focus:outline-none">{{ old('hero_subtitle', $settings->hero_subtitle) }}</textarea>
                </div>

                <!-- Hero Background Image Upload & Preview -->
                <div class="bg-slate-50 p-5 rounded-xl border border-slate-200/80 space-y-3">
                    <label class="block text-xs font-bold text-slate-700 uppercase">Hero Background Banner Image</label>
                    @if($settings->hero_image)
                    <div class="flex items-center gap-4">
                        <img src="{{ $settings->hero_image }}" alt="Hero Banner" class="h-20 w-36 object-cover rounded-lg border border-slate-200 shadow-sm">
                        <span class="text-xs text-slate-500">Current custom background banner active.</span>
                    </div>
                    @endif
                    <input type="file" name="hero_image" accept="image/*" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-900 file:text-white hover:file:bg-blue-950 cursor-pointer">
                    <p class="text-[10px] text-slate-400">Recommended resolution: 1920x800px. JPG, PNG or WebP up to 4MB.</p>
                </div>

                <!-- Action Buttons Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2">
                    <!-- Primary CTA -->
                    <div class="p-4 bg-blue-50/50 rounded-xl border border-blue-100 space-y-3">
                        <span class="text-xs font-extrabold text-blue-900 uppercase block">Primary CTA Button</span>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Button Text</label>
                            <input type="text" name="hero_btn1_text" value="{{ old('hero_btn1_text', $settings->hero_btn1_text) }}" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg text-xs font-semibold focus:ring-2 focus:ring-blue-900 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Destination URL / Route</label>
                            <input type="text" name="hero_btn1_url" value="{{ old('hero_btn1_url', $settings->hero_btn1_url) }}" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none">
                        </div>
                    </div>

                    <!-- Secondary CTA -->
                    <div class="p-4 bg-teal-50/50 rounded-xl border border-teal-100 space-y-3">
                        <span class="text-xs font-extrabold text-teal-900 uppercase block">Secondary CTA Button</span>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Button Text</label>
                            <input type="text" name="hero_btn2_text" value="{{ old('hero_btn2_text', $settings->hero_btn2_text) }}" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg text-xs font-semibold focus:ring-2 focus:ring-blue-900 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Destination URL / Route</label>
                            <input type="text" name="hero_btn2_url" value="{{ old('hero_btn2_url', $settings->hero_btn2_url) }}" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Save Button -->
            <div class="border-t border-slate-100 pt-5 flex justify-end">
                <button type="submit" class="px-6 py-2.5 bg-blue-900 hover:bg-blue-950 text-white text-xs font-bold rounded-xl shadow transition flex items-center gap-2">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    <span>Save Hero Settings</span>
                </button>
            </div>
        </form>
    </div>

    <!-- TAB 2: SECTION TOGGLES & HEADINGS -->
    <div x-show="activeTab === 'sections'" class="space-y-6" style="display: none;">
        <form action="{{ route('admin.homepage.settings') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            <input type="hidden" name="form_section" value="sections">

            <!-- Section Toggles List Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- 1. Principal & Leadership Section -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <div class="font-extrabold text-sm text-blue-950 flex items-center gap-2">
                            <i data-lucide="award" class="w-4 h-4 text-blue-900"></i>
                            Principal & Leadership Message
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="principal_section_enabled" value="1" {{ $settings->principal_section_enabled ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-9 h-5 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-emerald-600"></div>
                        </label>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Section Title</label>
                        <input type="text" name="principal_section_title" value="{{ old('principal_section_title', $settings->principal_section_title) }}" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs font-semibold focus:ring-2 focus:ring-blue-900 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Subtitle / Tagline</label>
                        <textarea name="principal_section_subtitle" rows="2" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none">{{ old('principal_section_subtitle', $settings->principal_section_subtitle) }}</textarea>
                    </div>
                </div>

                <!-- 2. Academic Program Showcase (B.Sc. Nursing) -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <div class="font-extrabold text-sm text-blue-950 flex items-center gap-2">
                            <i data-lucide="graduation-cap" class="w-4 h-4 text-teal-600"></i>
                            B.Sc. Nursing Course Showcase
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="course_section_enabled" value="1" {{ $settings->course_section_enabled ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-9 h-5 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-emerald-600"></div>
                        </label>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Section Title</label>
                        <input type="text" name="course_section_title" value="{{ old('course_section_title', $settings->course_section_title) }}" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs font-semibold focus:ring-2 focus:ring-blue-900 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Subtitle / Tagline</label>
                        <textarea name="course_section_subtitle" rows="2" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none">{{ old('course_section_subtitle', $settings->course_section_subtitle) }}</textarea>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Custom Showcase Image</label>
                        <input type="file" name="course_image" accept="image/*" class="w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-teal-600 file:text-white cursor-pointer">
                    </div>
                </div>

                <!-- 3. Affiliated Clinical Partners Section -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <div class="font-extrabold text-sm text-blue-950 flex items-center gap-2">
                            <i data-lucide="building-2" class="w-4 h-4 text-amber-600"></i>
                            Clinical Posting Partners Section
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="partners_section_enabled" value="1" {{ $settings->partners_section_enabled ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-9 h-5 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-emerald-600"></div>
                        </label>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Section Title</label>
                        <input type="text" name="partners_title" value="{{ old('partners_title', $settings->partners_title) }}" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs font-semibold focus:ring-2 focus:ring-blue-900 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Subtitle / Tagline</label>
                        <textarea name="partners_subtitle" rows="2" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none">{{ old('partners_subtitle', $settings->partners_subtitle) }}</textarea>
                    </div>
                </div>

                <!-- 4. Announcements / Notice Board Section -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <div class="font-extrabold text-sm text-blue-950 flex items-center gap-2">
                            <i data-lucide="bell" class="w-4 h-4 text-rose-600"></i>
                            Notice Board & Announcements
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="notices_section_enabled" value="1" {{ $settings->notices_section_enabled ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-9 h-5 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-emerald-600"></div>
                        </label>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Section Title</label>
                        <input type="text" name="notices_title" value="{{ old('notices_title', $settings->notices_title) }}" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs font-semibold focus:ring-2 focus:ring-blue-900 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Subtitle / Tagline</label>
                        <textarea name="notices_subtitle" rows="2" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none">{{ old('notices_subtitle', $settings->notices_subtitle) }}</textarea>
                    </div>
                </div>

                <!-- 5. Why Choose Us / Campus Highlights -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <div class="font-extrabold text-sm text-blue-950 flex items-center gap-2">
                            <i data-lucide="shield-check" class="w-4 h-4 text-indigo-600"></i>
                            Why Choose Us Features Grid
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="why_choose_enabled" value="1" {{ $settings->why_choose_enabled ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-9 h-5 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-emerald-600"></div>
                        </label>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Section Title</label>
                        <input type="text" name="why_choose_title" value="{{ old('why_choose_title', $settings->why_choose_title) }}" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs font-semibold focus:ring-2 focus:ring-blue-900 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Subtitle / Tagline</label>
                        <textarea name="why_choose_subtitle" rows="2" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none">{{ old('why_choose_subtitle', $settings->why_choose_subtitle) }}</textarea>
                    </div>
                </div>

                <!-- 6. Student & Parent Testimonials -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <div class="font-extrabold text-sm text-blue-950 flex items-center gap-2">
                            <i data-lucide="message-square-quote" class="w-4 h-4 text-purple-600"></i>
                            Testimonials Section
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="testimonials_enabled" value="1" {{ $settings->testimonials_enabled ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-9 h-5 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-emerald-600"></div>
                        </label>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Section Title</label>
                        <input type="text" name="testimonials_title" value="{{ old('testimonials_title', $settings->testimonials_title) }}" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs font-semibold focus:ring-2 focus:ring-blue-900 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Subtitle / Tagline</label>
                        <textarea name="testimonials_subtitle" rows="2" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none">{{ old('testimonials_subtitle', $settings->testimonials_subtitle) }}</textarea>
                    </div>
                </div>

                <!-- 7. Quick Inquiry & Counseling CTA -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4 md:col-span-2">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <div class="font-extrabold text-sm text-blue-950 flex items-center gap-2">
                            <i data-lucide="mail-check" class="w-4 h-4 text-emerald-600"></i>
                            Quick Inquiry Form & CTA Banner
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="inquiry_enabled" value="1" {{ $settings->inquiry_enabled ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-9 h-5 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-emerald-600"></div>
                        </label>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Section Title</label>
                            <input type="text" name="inquiry_title" value="{{ old('inquiry_title', $settings->inquiry_title) }}" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs font-semibold focus:ring-2 focus:ring-blue-900 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Subtitle / Tagline</label>
                            <input type="text" name="inquiry_subtitle" value="{{ old('inquiry_subtitle', $settings->inquiry_subtitle) }}" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none">
                        </div>
                    </div>
                </div>

            </div>

            <!-- Save Button -->
            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex justify-end">
                <button type="submit" class="px-6 py-2.5 bg-blue-900 hover:bg-blue-950 text-white text-xs font-bold rounded-xl shadow transition flex items-center gap-2">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    <span>Save All Section Toggles & Titles</span>
                </button>
            </div>
        </form>
    </div>

    <!-- TAB 3: KEY METRICS & STATS -->
    <div x-show="activeTab === 'stats'" class="space-y-6" style="display: none;">
        <form action="{{ route('admin.homepage.settings') }}" method="POST" class="bg-white rounded-2xl p-6 md:p-8 shadow-sm border border-slate-200 space-y-6">
            @csrf
            <input type="hidden" name="form_section" value="stats">

            <div class="flex items-center justify-between border-b border-slate-100 pb-5">
                <div>
                    <h3 class="text-lg font-extrabold text-blue-950 flex items-center gap-2">
                        <i data-lucide="bar-chart-2" class="w-5 h-5 text-teal-600"></i>
                        Key Highlight Metric Counters
                    </h3>
                    <p class="text-xs text-slate-500 mt-1">Manage the 4 key statistical badges displayed right below the hero banner.</p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="stats_enabled" value="1" {{ $settings->stats_enabled ? 'checked' : '' }} class="sr-only peer">
                    <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                    <span class="ml-3 text-xs font-bold text-slate-700">Section Active</span>
                </label>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Stat 1 -->
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 space-y-3">
                    <span class="text-xs font-extrabold text-blue-900 uppercase block">Metric #1</span>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Value (e.g. 18+)</label>
                        <input type="text" name="stat1_value" value="{{ old('stat1_value', $settings->stat1_value) }}" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg text-sm font-bold text-blue-950 focus:ring-2 focus:ring-blue-900 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Label Text</label>
                        <input type="text" name="stat1_label" value="{{ old('stat1_label', $settings->stat1_label) }}" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg text-xs font-medium focus:ring-2 focus:ring-blue-900 focus:outline-none">
                    </div>
                </div>

                <!-- Stat 2 -->
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 space-y-3">
                    <span class="text-xs font-extrabold text-teal-800 uppercase block">Metric #2</span>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Value (e.g. 100%)</label>
                        <input type="text" name="stat2_value" value="{{ old('stat2_value', $settings->stat2_value) }}" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg text-sm font-bold text-teal-900 focus:ring-2 focus:ring-blue-900 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Label Text</label>
                        <input type="text" name="stat2_label" value="{{ old('stat2_label', $settings->stat2_label) }}" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg text-xs font-medium focus:ring-2 focus:ring-blue-900 focus:outline-none">
                    </div>
                </div>

                <!-- Stat 3 -->
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 space-y-3">
                    <span class="text-xs font-extrabold text-amber-800 uppercase block">Metric #3</span>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Value (e.g. 60 Seats)</label>
                        <input type="text" name="stat3_value" value="{{ old('stat3_value', $settings->stat3_value) }}" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg text-sm font-bold text-amber-900 focus:ring-2 focus:ring-blue-900 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Label Text</label>
                        <input type="text" name="stat3_label" value="{{ old('stat3_label', $settings->stat3_label) }}" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg text-xs font-medium focus:ring-2 focus:ring-blue-900 focus:outline-none">
                    </div>
                </div>

                <!-- Stat 4 -->
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 space-y-3">
                    <span class="text-xs font-extrabold text-rose-800 uppercase block">Metric #4</span>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Value (e.g. 800+ Beds)</label>
                        <input type="text" name="stat4_value" value="{{ old('stat4_value', $settings->stat4_value) }}" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg text-sm font-bold text-rose-900 focus:ring-2 focus:ring-blue-900 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Label Text</label>
                        <input type="text" name="stat4_label" value="{{ old('stat4_label', $settings->stat4_label) }}" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg text-xs font-medium focus:ring-2 focus:ring-blue-900 focus:outline-none">
                    </div>
                </div>
            </div>

            <!-- Save Button -->
            <div class="border-t border-slate-100 pt-5 flex justify-end">
                <button type="submit" class="px-6 py-2.5 bg-blue-900 hover:bg-blue-950 text-white text-xs font-bold rounded-xl shadow transition flex items-center gap-2">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    <span>Save Metrics</span>
                </button>
            </div>
        </form>
    </div>

    <!-- TAB 4: CLINICAL PARTNERS MANAGER -->
    <div x-show="activeTab === 'partners'" class="space-y-6" style="display: none;">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-extrabold text-blue-950">Affiliated Practical Posting Partners</h3>
                <p class="text-xs text-slate-500">Manage hospital tie-ups, bed capacities, clinical specialties, and active toggles.</p>
            </div>
            <button @click="editPartner = null; partnerModal = true" class="px-4 py-2 bg-blue-900 hover:bg-blue-950 text-white text-xs font-bold rounded-xl shadow flex items-center gap-1.5 transition">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Add Hospital Partner</span>
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($partners as $partner)
            <div class="bg-white rounded-2xl border {{ $partner->is_active ? 'border-slate-200' : 'border-red-200 bg-red-50/20 opacity-70' }} shadow-sm p-5 flex flex-col justify-between space-y-4">
                <div class="space-y-3">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3">
                            @if($partner->image)
                            <img src="{{ $partner->image }}" alt="{{ $partner->name }}" class="w-12 h-12 rounded-xl object-cover border border-slate-200">
                            @else
                            <div class="w-12 h-12 rounded-xl bg-teal-50 text-teal-800 flex items-center justify-center font-bold">
                                <i data-lucide="building-2" class="w-6 h-6"></i>
                            </div>
                            @endif
                            <div>
                                <h4 class="font-extrabold text-sm text-blue-950 leading-tight">{{ $partner->name }}</h4>
                                <span class="text-[10px] font-bold px-2 py-0.5 bg-blue-50 text-blue-900 rounded-full inline-block mt-1">{{ $partner->beds_info }}</span>
                            </div>
                        </div>
                        <form action="{{ route('admin.homepage.partners.toggle', $partner) }}" method="POST">
                            @csrf
                            <button type="submit" title="Click to toggle status" class="px-2 py-1 rounded text-[10px] font-bold {{ $partner->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                                {{ $partner->is_active ? 'Active' : 'Disabled' }}
                            </button>
                        </form>
                    </div>

                    @if($partner->specialties)
                    <p class="text-[11px] font-semibold text-teal-700 bg-teal-50/60 p-2 rounded-lg leading-relaxed">
                        <strong>Specialties:</strong> {{ $partner->specialties }}
                    </p>
                    @endif

                    @if($partner->description)
                    <p class="text-xs text-slate-500 leading-relaxed">{{ $partner->description }}</p>
                    @endif
                </div>

                <div class="flex items-center justify-between border-t border-slate-100 pt-3 text-xs">
                    <span class="text-[10px] text-slate-400 font-bold">Order: {{ $partner->order }}</span>
                    <div class="flex items-center gap-2">
                        <button @click="editPartner = {{ $partner->toJson() }}; partnerModal = true" class="p-1.5 text-blue-900 hover:bg-blue-50 rounded-lg transition" title="Edit Partner">
                            <i data-lucide="edit-3" class="w-4 h-4"></i>
                        </button>
                        <form action="{{ route('admin.homepage.partners.destroy', $partner) }}" method="POST" onsubmit="return confirm('Delete this clinical partner?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-1.5 text-red-600 hover:bg-red-50 rounded-lg transition" title="Delete">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="md:col-span-3 bg-white rounded-2xl p-12 text-center text-slate-400 border border-dashed border-slate-200">
                <i data-lucide="building-2" class="w-12 h-12 mx-auto mb-2 opacity-50"></i>
                <p class="text-sm font-semibold">No clinical partners added yet.</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- TAB 5: NOTICE BOARD & ANNOUNCEMENTS -->
    <div x-show="activeTab === 'notices'" class="space-y-6" style="display: none;">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-extrabold text-blue-950">Notice Board & Announcements</h3>
                <p class="text-xs text-slate-500">Publish latest news, examination schedules, circulars, and PDF downloads for students.</p>
            </div>
            <button @click="editNotice = null; noticeModal = true" class="px-4 py-2 bg-blue-900 hover:bg-blue-950 text-white text-xs font-bold rounded-xl shadow flex items-center gap-1.5 transition">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Publish Notice</span>
            </button>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <table class="w-full text-left border-collapse text-xs md:text-sm">
                <thead>
                    <tr class="bg-slate-50 text-slate-600 font-bold border-b border-slate-200">
                        <th class="p-4">Notice Title</th>
                        <th class="p-4">Category</th>
                        <th class="p-4">Date</th>
                        <th class="p-4">Attachment / Link</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($notices as $notice)
                    <tr class="hover:bg-slate-50/60 transition {{ !$notice->is_active ? 'opacity-60 bg-red-50/10' : '' }}">
                        <td class="p-4">
                            <div class="font-bold text-blue-950 flex items-center gap-2">
                                @if($notice->is_pinned)
                                <span class="bg-amber-100 text-amber-800 text-[10px] px-2 py-0.5 rounded-full font-bold uppercase flex items-center gap-0.5">
                                    <i data-lucide="pin" class="w-2.5 h-2.5"></i> Pinned
                                </span>
                                @endif
                                <span>{{ $notice->title }}</span>
                            </div>
                        </td>
                        <td class="p-4">
                            <span class="bg-slate-100 text-slate-700 text-[10px] font-bold px-2 py-0.5 rounded uppercase">{{ $notice->category }}</span>
                        </td>
                        <td class="p-4 text-xs text-slate-500">{{ $notice->publish_date ?? 'Recent' }}</td>
                        <td class="p-4">
                            @if($notice->file_url)
                            <a href="{{ $notice->file_url }}" target="_blank" class="text-teal-600 hover:underline flex items-center gap-1 font-bold text-xs">
                                <i data-lucide="paperclip" class="w-3.5 h-3.5"></i> PDF File
                            </a>
                            @elseif($notice->external_link)
                            <a href="{{ $notice->external_link }}" target="_blank" class="text-blue-900 hover:underline flex items-center gap-1 font-bold text-xs">
                                <i data-lucide="link" class="w-3.5 h-3.5"></i> Link
                            </a>
                            @else
                            <span class="text-slate-400 text-xs">—</span>
                            @endif
                        </td>
                        <td class="p-4">
                            <form action="{{ route('admin.homepage.notices.toggle', $notice) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-2 py-1 rounded text-[10px] font-bold {{ $notice->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $notice->is_active ? 'Active' : 'Disabled' }}
                                </button>
                            </form>
                        </td>
                        <td class="p-4 text-right">
                            <div class="inline-flex items-center gap-2">
                                <button @click="editNotice = {{ $notice->toJson() }}; noticeModal = true" class="p-1.5 text-blue-900 hover:bg-blue-50 rounded-lg transition" title="Edit">
                                    <i data-lucide="edit-3" class="w-4 h-4"></i>
                                </button>
                                <form action="{{ route('admin.homepage.notices.destroy', $notice) }}" method="POST" onsubmit="return confirm('Delete this notice?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 text-red-600 hover:bg-red-50 rounded-lg transition" title="Delete">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="p-8 text-center text-slate-400">No notices posted yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- TAB 6: STUDENT TESTIMONIALS -->
    <div x-show="activeTab === 'testimonials'" class="space-y-6" style="display: none;">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-extrabold text-blue-950">Student & Alumni Testimonials</h3>
                <p class="text-xs text-slate-500">Manage real quotes, parent reviews, alumnus designations, and photos.</p>
            </div>
            <button @click="editTestimonial = null; testimonialModal = true" class="px-4 py-2 bg-blue-900 hover:bg-blue-950 text-white text-xs font-bold rounded-xl shadow flex items-center gap-1.5 transition">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Add Testimonial</span>
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($testimonials as $testimonial)
            <div class="bg-white rounded-2xl border {{ $testimonial->is_active ? 'border-slate-200' : 'border-red-200 bg-red-50/20 opacity-70' }} shadow-sm p-6 flex flex-col justify-between space-y-4">
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center text-amber-400 gap-0.5">
                            @for($i = 0; $i < $testimonial->rating; $i++)
                            <i data-lucide="star" class="w-4 h-4 fill-amber-400"></i>
                            @endfor
                        </div>
                        <form action="{{ route('admin.homepage.testimonials.toggle', $testimonial) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-2 py-1 rounded text-[10px] font-bold {{ $testimonial->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                                {{ $testimonial->is_active ? 'Active' : 'Disabled' }}
                            </button>
                        </form>
                    </div>

                    <p class="text-xs text-slate-600 italic leading-relaxed">
                        "{{ $testimonial->content }}"
                    </p>
                </div>

                <div class="flex items-center justify-between border-t border-slate-100 pt-4">
                    <div class="flex items-center gap-3">
                        @if($testimonial->photo_url)
                        <img src="{{ $testimonial->photo_url }}" alt="{{ $testimonial->name }}" class="w-10 h-10 rounded-full object-cover border border-slate-200">
                        @else
                        <div class="w-10 h-10 rounded-full bg-blue-900 text-white flex items-center justify-center font-bold text-xs">
                            {{ substr($testimonial->name, 0, 2) }}
                        </div>
                        @endif
                        <div>
                            <h5 class="font-extrabold text-xs text-blue-950">{{ $testimonial->name }}</h5>
                            <p class="text-[10px] text-slate-400">{{ $testimonial->role_title }}</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-1">
                        <button @click="editTestimonial = {{ $testimonial->toJson() }}; testimonialModal = true" class="p-1.5 text-blue-900 hover:bg-blue-50 rounded-lg transition" title="Edit">
                            <i data-lucide="edit-3" class="w-4 h-4"></i>
                        </button>
                        <form action="{{ route('admin.homepage.testimonials.destroy', $testimonial) }}" method="POST" onsubmit="return confirm('Delete this testimonial?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-1.5 text-red-600 hover:bg-red-50 rounded-lg transition" title="Delete">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="md:col-span-3 bg-white rounded-2xl p-12 text-center text-slate-400 border border-dashed border-slate-200">
                <i data-lucide="message-square-quote" class="w-12 h-12 mx-auto mb-2 opacity-50"></i>
                <p class="text-sm font-semibold">No testimonials added yet.</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- MODAL: CLINICAL PARTNER -->
    <div x-show="partnerModal" class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl space-y-5" @click.away="partnerModal = false">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-extrabold text-base text-blue-950" x-text="editPartner ? 'Edit Clinical Partner' : 'Add Clinical Partner Hospital'"></h3>
                <button @click="partnerModal = false" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>

            <form :action="editPartner ? '/admin/homepage/partners/' + editPartner.id : '{{ route('admin.homepage.partners.store') }}'" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <template x-if="editPartner">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Hospital / Center Name *</label>
                    <input type="text" name="name" :value="editPartner ? editPartner.name : ''" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none" placeholder="e.g. MBS Govt. General Hospital, Kota">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Bed Capacity / Badge</label>
                        <input type="text" name="beds_info" :value="editPartner ? editPartner.beds_info : ''" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none" placeholder="e.g. 800+ Beds Tertiary">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Display Order</label>
                        <input type="number" name="order" :value="editPartner ? editPartner.order : 0" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Specialties (Comma Separated)</label>
                    <input type="text" name="specialties" :value="editPartner ? editPartner.specialties : ''" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none" placeholder="e.g. Emergency, ICU, Trauma, Surgery">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Short Description</label>
                    <textarea name="description" rows="3" :value="editPartner ? editPartner.description : ''" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none" placeholder="Details about practical postings..."></textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Hospital Image / Logo</label>
                    <input type="file" name="image" accept="image/*" class="w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-blue-900 file:text-white cursor-pointer">
                </div>

                <div class="flex items-center gap-2 pt-1">
                    <input type="checkbox" name="is_active" id="partner_is_active" value="1" :checked="!editPartner || editPartner.is_active" class="rounded text-blue-900 focus:ring-blue-900">
                    <label for="partner_is_active" class="text-xs font-bold text-slate-700">Display this partner on Homepage</label>
                </div>

                <div class="border-t border-slate-100 pt-4 flex justify-end gap-3">
                    <button type="button" @click="partnerModal = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-lg transition">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-blue-900 hover:bg-blue-950 text-white text-xs font-bold rounded-lg shadow transition">Save Partner</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL: NOTICE -->
    <div x-show="noticeModal" class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl space-y-5" @click.away="noticeModal = false">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-extrabold text-base text-blue-950" x-text="editNotice ? 'Edit Announcement' : 'Publish New Announcement / Notice'"></h3>
                <button @click="noticeModal = false" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>

            <form :action="editNotice ? '/admin/homepage/notices/' + editNotice.id : '{{ route('admin.homepage.notices.store') }}'" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <template x-if="editNotice">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Notice Title *</label>
                    <input type="text" name="title" :value="editNotice ? editNotice.title : ''" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none" placeholder="e.g. RUHS Examination Schedule Session 2026-27">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Category *</label>
                        <select name="category" :value="editNotice ? editNotice.category : 'Academic'" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs bg-white focus:ring-2 focus:ring-blue-900 focus:outline-none">
                            <option value="Admissions">Admissions</option>
                            <option value="Examination">Examination</option>
                            <option value="Academic">Academic</option>
                            <option value="Clinical">Clinical</option>
                            <option value="Notice">Notice</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Publish Date</label>
                        <input type="text" name="publish_date" :value="editNotice ? editNotice.publish_date : ''" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none" placeholder="e.g. 05 Sep 2026">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Downloadable Document (PDF, Doc)</label>
                    <input type="file" name="file" accept=".pdf,.doc,.docx,.jpg,.png" class="w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-blue-900 file:text-white cursor-pointer">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Or External Link / Route</label>
                    <input type="text" name="external_link" :value="editNotice ? editNotice.external_link : ''" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none" placeholder="e.g. /admissions or https://ruhsraj.org">
                </div>

                <div class="flex items-center gap-6 pt-1">
                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="is_pinned" id="notice_is_pinned" value="1" :checked="editNotice && editNotice.is_pinned" class="rounded text-blue-900 focus:ring-blue-900">
                        <label for="notice_is_pinned" class="text-xs font-bold text-slate-700">Pin to Top</label>
                    </div>
                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="is_active" id="notice_is_active" value="1" :checked="!editNotice || editNotice.is_active" class="rounded text-blue-900 focus:ring-blue-900">
                        <label for="notice_is_active" class="text-xs font-bold text-slate-700">Active</label>
                    </div>
                </div>

                <div class="border-t border-slate-100 pt-4 flex justify-end gap-3">
                    <button type="button" @click="noticeModal = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-lg transition">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-blue-900 hover:bg-blue-950 text-white text-xs font-bold rounded-lg shadow transition">Publish Notice</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL: TESTIMONIAL -->
    <div x-show="testimonialModal" class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl space-y-5" @click.away="testimonialModal = false">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-extrabold text-base text-blue-950" x-text="editTestimonial ? 'Edit Testimonial' : 'Add Student/Parent Testimonial'"></h3>
                <button @click="testimonialModal = false" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>

            <form :action="editTestimonial ? '/admin/homepage/testimonials/' + editTestimonial.id : '{{ route('admin.homepage.testimonials.store') }}'" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <template x-if="editTestimonial">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Student / Parent Name *</label>
                    <input type="text" name="name" :value="editTestimonial ? editTestimonial.name : ''" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none" placeholder="e.g. Ms. Priya Sharma">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Role / Batch Title</label>
                        <input type="text" name="role_title" :value="editTestimonial ? editTestimonial.role_title : ''" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none" placeholder="e.g. Nursing Officer, AIIMS">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Star Rating (1-5)</label>
                        <select name="rating" :value="editTestimonial ? editTestimonial.rating : 5" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs bg-white focus:ring-2 focus:ring-blue-900 focus:outline-none">
                            <option value="5">★★★★★ (5 Stars)</option>
                            <option value="4">★★★★☆ (4 Stars)</option>
                            <option value="3">★★★☆☆ (3 Stars)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Review / Feedback Quote *</label>
                    <textarea name="content" rows="3" :value="editTestimonial ? editTestimonial.content : ''" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none" placeholder="Type quote details here..."></textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Student Photo / Avatar</label>
                    <input type="file" name="photo" accept="image/*" class="w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-blue-900 file:text-white cursor-pointer">
                </div>

                <div class="flex items-center gap-2 pt-1">
                    <input type="checkbox" name="is_active" id="test_is_active" value="1" :checked="!editTestimonial || editTestimonial.is_active" class="rounded text-blue-900 focus:ring-blue-900">
                    <label for="test_is_active" class="text-xs font-bold text-slate-700">Display this testimonial on Homepage</label>
                </div>

                <div class="border-t border-slate-100 pt-4 flex justify-end gap-3">
                    <button type="button" @click="testimonialModal = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-lg transition">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-blue-900 hover:bg-blue-950 text-white text-xs font-bold rounded-lg shadow transition">Save Testimonial</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
