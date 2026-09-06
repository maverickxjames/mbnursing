@extends('layouts.app')

@section('title', 'Home | MB College of Paramedical & Nursing Education, Kota')

@section('content')

<!-- 1. HERO BANNER SECTION -->
@if($homepageSettings->hero_enabled)
<div class="relative min-h-[500px] md:min-h-[580px] overflow-hidden bg-blue-950 flex items-center">
    <!-- Background Image with Overlay -->
    <div class="absolute inset-0 z-10 bg-gradient-to-r from-blue-950/95 via-blue-900/80 to-blue-950/60"></div>
    <img src="{{ $homepageSettings->hero_image ?? 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=1920&q=80' }}" alt="MB Nursing College Campus & Labs" class="absolute inset-0 w-full h-full object-cover">

    <!-- Hero Content -->
    <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 w-full">
        <div class="max-w-3xl text-white space-y-6">
            @if($homepageSettings->hero_badge)
            <div class="inline-flex items-center gap-2 bg-amber-400 text-blue-950 text-xs font-extrabold uppercase tracking-wider px-3.5 py-1.5 rounded-full shadow">
                <i data-lucide="award" class="w-3.5 h-3.5"></i>
                <span>{{ $homepageSettings->hero_badge }}</span>
            </div>
            @endif

            <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-extrabold tracking-tight leading-tight">
                {{ $homepageSettings->hero_title ?? 'Shaping Future Healthcare Leaders With Compassion & Clinical Excellence' }}
            </h1>

            <p class="text-sm md:text-base lg:text-lg text-slate-200 leading-relaxed max-w-2xl">
                {{ $homepageSettings->hero_subtitle ?? 'MB College of Paramedical & Nursing Education, Kota offers state-of-the-art simulation labs, expert faculty, and immersive clinical rotations at premier government and multi-specialty hospitals.' }}
            </p>

            <div class="flex flex-wrap gap-4 pt-2">
                @if($homepageSettings->hero_btn1_text)
                <a href="{{ $homepageSettings->hero_btn1_url ?? route('admissions') }}" class="px-6 py-3.5 bg-gradient-to-r from-teal-500 to-teal-600 hover:from-teal-600 hover:to-teal-700 text-white font-bold rounded-xl shadow-lg hover:shadow-teal-500/20 transition-all flex items-center gap-2 text-sm">
                    <i data-lucide="file-text" class="w-4 h-4"></i>
                    <span>{{ $homepageSettings->hero_btn1_text }}</span>
                </a>
                @endif

                @if($homepageSettings->hero_btn2_text)
                <a href="{{ $homepageSettings->hero_btn2_url ?? route('courses') }}" class="px-6 py-3.5 bg-white/10 hover:bg-white/20 border border-white/20 text-white font-bold rounded-xl backdrop-blur-sm transition flex items-center gap-2 text-sm">
                    <i data-lucide="book-open" class="w-4 h-4 text-amber-400"></i>
                    <span>{{ $homepageSettings->hero_btn2_text }}</span>
                </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endif

<!-- 2. STATS & KEY METRIC COUNTER BAR -->
@if($homepageSettings->stats_enabled)
<section class="relative z-30 {{ $homepageSettings->hero_enabled ? '-mt-10' : 'pt-10' }} max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-2xl shadow-xl border border-slate-100 p-6 md:p-8 grid grid-cols-2 lg:grid-cols-4 gap-6 text-center">
        <div class="p-3 border-r border-slate-100 last:border-0">
            <div class="text-3xl md:text-4xl font-black text-blue-900 mb-1">{{ $homepageSettings->stat1_value ?? '18+' }}</div>
            <div class="text-xs md:text-sm font-semibold text-slate-500 uppercase tracking-wider">{{ $homepageSettings->stat1_label ?? 'Years of Excellence' }}</div>
        </div>
        <div class="p-3 lg:border-r border-slate-100">
            <div class="text-3xl md:text-4xl font-black text-teal-600 mb-1">{{ $homepageSettings->stat2_value ?? '100%' }}</div>
            <div class="text-xs md:text-sm font-semibold text-slate-500 uppercase tracking-wider">{{ $homepageSettings->stat2_label ?? 'Clinical Training Placement' }}</div>
        </div>
        <div class="p-3 border-r border-slate-100 last:border-0">
            <div class="text-3xl md:text-4xl font-black text-blue-900 mb-1">{{ $homepageSettings->stat3_value ?? '60 Seats' }}</div>
            <div class="text-xs md:text-sm font-semibold text-slate-500 uppercase tracking-wider">{{ $homepageSettings->stat3_label ?? 'Approved Annual Intake' }}</div>
        </div>
        <div class="p-3">
            <div class="text-3xl md:text-4xl font-black text-amber-600 mb-1">{{ $homepageSettings->stat4_value ?? '800+ Beds' }}</div>
            <div class="text-xs md:text-sm font-semibold text-slate-500 uppercase tracking-wider">{{ $homepageSettings->stat4_label ?? 'Hospital Bed Exposure' }}</div>
        </div>
    </div>
</section>
@endif

<!-- 3. PRINCIPAL & LEADERSHIP MESSAGE SECTION -->
@if($homepageSettings->principal_section_enabled)
<section class="py-16 md:py-24 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        <!-- Message Image Column -->
        <div class="lg:col-span-5 relative">
            <div class="absolute -top-4 -left-4 w-24 h-24 bg-amber-400 rounded-2xl -z-10 opacity-70"></div>
            <div class="absolute -bottom-4 -right-4 w-32 h-32 bg-teal-500 rounded-2xl -z-10 opacity-70"></div>
            <img src="{{ $principalMessage->photo_url ?? 'https://images.unsplash.com/photo-1594824813573-246434de83fb?auto=format&fit=crop&w=600&q=80' }}" alt="Principal Photo" class="w-full h-[400px] object-cover rounded-2xl shadow-lg border-4 border-white">
            <div class="absolute bottom-4 left-4 right-4 bg-blue-950/90 backdrop-blur-sm p-4 rounded-xl text-white shadow">
                <h4 class="font-extrabold text-base">{{ $principalMessage->name ?? 'Prof. Dr. Manthan Tiwari' }}</h4>
                <p class="text-xs text-amber-400 font-semibold">{{ $principalMessage->designation ?? 'Professor Cum Principal, MB College of Paramedical & Nursing Education' }}</p>
            </div>
        </div>
        <!-- Welcome Text Column -->
        <div class="lg:col-span-7 space-y-5">
            <div>
                <span class="text-xs font-extrabold text-teal-600 uppercase tracking-wider block mb-2">{{ $homepageSettings->principal_section_title ?? 'Leadership & Mentorship' }}</span>
                <h3 class="text-2xl md:text-3xl lg:text-4xl font-extrabold text-blue-950 leading-tight">
                    Leading the Way in Compassionate Healthcare Education
                </h3>
            </div>
            <p class="text-sm md:text-base text-slate-600 leading-relaxed">
                {{ $principalMessage->message ?? 'MB College of Paramedical & Nursing Education, Kota was established in 2007 with the vision of providing quality nursing education and preparing competent, compassionate and responsible nursing professionals. Since its inception, our institution has been committed to academic excellence, clinical training, professional ethics and holistic development of students.' }}
            </p>
            <div class="flex items-center gap-4 pt-2">
                <a href="{{ route('about') }}#leadership" class="px-5 py-2.5 bg-blue-900 text-white font-bold rounded-xl text-xs hover:bg-blue-950 transition flex items-center gap-1.5 shadow">
                    <span>Read Full Leadership Messages</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
                <a href="{{ route('about') }}#approvals" class="text-xs font-bold text-slate-600 hover:text-blue-900 flex items-center gap-1">
                    <span>View Approvals & Affiliations</span>
                </a>
            </div>
        </div>
    </div>
</section>
@endif

<!-- 4. ACADEMIC PROGRAM SHOWCASE (B.Sc. NURSING ONLY) -->
@if($homepageSettings->course_section_enabled)
<section class="py-16 md:py-24 bg-white border-y border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="text-xs font-extrabold text-teal-600 uppercase tracking-wider block mb-2">{{ $homepageSettings->course_section_title ?? 'Our Academic Program' }}</span>
            <h3 class="text-2xl md:text-3xl font-extrabold text-blue-950 mb-3">Bachelor of Science in Nursing (B.Sc.)</h3>
            <p class="text-sm text-slate-500">
                {{ $homepageSettings->course_section_subtitle ?? 'A premier 4-year degree program affiliated to RUHS Jaipur and approved by INC & RNC, equipping students with high-level clinical and healthcare leadership skills.' }}
            </p>
        </div>

        <div class="bg-gradient-to-br from-slate-50 to-blue-50/40 rounded-3xl border border-slate-200 p-8 lg:p-12 shadow-sm grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-7 space-y-6">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-teal-100 text-teal-800 text-xs font-bold uppercase tracking-wider">
                    <i data-lucide="award" class="w-4 h-4 text-teal-700"></i>
                    B.Sc. Nursing (4 Academic Years)
                </div>

                <h4 class="text-2xl lg:text-3xl font-extrabold text-blue-950 leading-tight">
                    Comprehensive 4-Year Clinical Degree with 60 Approved Seats
                </h4>

                <p class="text-sm text-slate-600 leading-relaxed">
                    Designed according to the Indian Nursing Council (INC) syllabus, combining classroom lectures, advanced simulation laboratories, and extensive clinical rotations at Kota's top government and teaching hospitals.
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                    <div class="flex items-start gap-3 bg-white p-4 rounded-xl border border-slate-200/70 shadow-xs">
                        <i data-lucide="check-circle-2" class="w-5 h-5 text-teal-600 flex-shrink-0 mt-0.5"></i>
                        <div>
                            <strong class="block text-xs text-blue-950 font-bold">10+2 with PCB & English</strong>
                            <span class="text-[11px] text-slate-500">Min 45% aggregate in qualifying exam</span>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 bg-white p-4 rounded-xl border border-slate-200/70 shadow-xs">
                        <i data-lucide="calendar" class="w-5 h-5 text-blue-900 flex-shrink-0 mt-0.5"></i>
                        <div>
                            <strong class="block text-xs text-blue-950 font-bold">Age Requirement</strong>
                            <span class="text-[11px] text-slate-500">Min 17 years by 31st Dec</span>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 bg-white p-4 rounded-xl border border-slate-200/70 shadow-xs">
                        <i data-lucide="building-2" class="w-5 h-5 text-amber-600 flex-shrink-0 mt-0.5"></i>
                        <div>
                            <strong class="block text-xs text-blue-950 font-bold">Hospital Postings</strong>
                            <span class="text-[11px] text-slate-500">MBS Hospital & JK Lon Hospital</span>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 bg-white p-4 rounded-xl border border-slate-200/70 shadow-xs">
                        <i data-lucide="shield-check" class="w-5 h-5 text-emerald-600 flex-shrink-0 mt-0.5"></i>
                        <div>
                            <strong class="block text-xs text-blue-950 font-bold">Council Approvals</strong>
                            <span class="text-[11px] text-slate-500">INC, RNC & Govt. of Rajasthan</span>
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap gap-4 pt-2">
                    <a href="{{ route('courses') }}" class="px-6 py-3 bg-blue-900 hover:bg-blue-950 text-white font-bold rounded-xl text-xs flex items-center gap-2 shadow transition">
                        <span>Course Details & Fee Structure</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                    <a href="{{ route('admissions') }}" class="px-6 py-3 bg-white hover:bg-slate-100 text-blue-950 font-bold rounded-xl text-xs border border-slate-200 flex items-center gap-2 shadow-xs transition">
                        <span>Admissions 2026-27</span>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-5 relative">
                <div class="relative rounded-2xl overflow-hidden shadow-lg border-4 border-white">
                    <img src="{{ $homepageSettings->course_image ?? 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=700&q=80' }}" alt="B.Sc Nursing Students" class="w-full h-80 lg:h-96 object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-blue-950/80 via-transparent to-transparent"></div>
                    <div class="absolute bottom-4 left-4 right-4 text-white">
                        <span class="inline-block px-2.5 py-1 bg-teal-500 text-blue-950 font-extrabold text-[10px] rounded uppercase tracking-wider mb-1">Flagship Degree Program</span>
                        <h5 class="font-bold text-sm">B.Sc. Nursing Degree (4 Years)</h5>
                        <p class="text-xs text-slate-200">Affiliated to RUHS Jaipur | Recognized by INC Letter No. 18-27/9798 INC</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endif

<!-- 5. AFFILIATED CLINICAL POSTING PARTNERS -->
@if($homepageSettings->partners_section_enabled && $clinicalPartners->isNotEmpty())
<section class="py-16 md:py-24 bg-gradient-to-b from-slate-50 to-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <div class="text-center max-w-2xl mx-auto space-y-2">
            <span class="text-xs font-extrabold text-teal-600 uppercase tracking-wider block">{{ $homepageSettings->partners_title ?? 'Affiliated Practical Posting Partners' }}</span>
            <h3 class="text-2xl md:text-3xl font-extrabold text-blue-950">Hands-on Rotations at Kota's Premier Hospitals</h3>
            <p class="text-sm text-slate-500">
                {{ $homepageSettings->partners_subtitle ?? 'Hands-on clinical exposure under real hospital environments across Kota.' }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($clinicalPartners as $partner)
            <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition space-y-3 flex flex-col justify-between">
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        @if($partner->image)
                        <img src="{{ $partner->image }}" alt="{{ $partner->name }}" class="w-12 h-12 rounded-xl object-cover border border-slate-100">
                        @else
                        <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-900 flex items-center justify-center font-bold">
                            <i data-lucide="building-2" class="w-6 h-6"></i>
                        </div>
                        @endif
                        <span class="text-[10px] font-bold px-2 py-0.5 bg-teal-50 text-teal-800 rounded-full">{{ $partner->beds_info }}</span>
                    </div>

                    <h4 class="font-extrabold text-blue-950 text-sm leading-snug">{{ $partner->name }}</h4>

                    @if($partner->specialties)
                    <p class="text-[11px] font-medium text-slate-500">
                        <strong class="text-slate-700">Specialties:</strong> {{ $partner->specialties }}
                    </p>
                    @endif

                    @if($partner->description)
                    <p class="text-xs text-slate-500 leading-relaxed">{{ $partner->description }}</p>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- 6. DUAL LAYOUT: NOTICE BOARD & QUICK INQUIRY -->
@if($homepageSettings->notices_section_enabled || $homepageSettings->inquiry_enabled)
<section class="py-16 md:py-24 bg-slate-50 border-t border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12">

        <!-- News & Notice Board Column -->
        @if($homepageSettings->notices_section_enabled)
        <div class="{{ $homepageSettings->inquiry_enabled ? 'lg:col-span-7' : 'lg:col-span-12' }} space-y-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-xl md:text-2xl font-extrabold text-blue-950 flex items-center gap-2">
                        <i data-lucide="bell" class="text-teal-600 w-6 h-6"></i>
                        <span>{{ $homepageSettings->notices_title ?? 'Latest Announcements & Notice Board' }}</span>
                    </h3>
                    <p class="text-xs text-slate-500 mt-1">{{ $homepageSettings->notices_subtitle ?? 'Official circulars, exam notices, and admission updates.' }}</p>
                </div>
                <a href="{{ route('downloads') }}" class="text-xs font-bold text-teal-600 hover:text-blue-950 flex items-center gap-1">
                    <span>Downloads</span>
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                </a>
            </div>

            <div class="space-y-4">
                @forelse($notices as $notice)
                <div class="bg-white p-5 rounded-2xl border border-slate-200/80 hover:shadow-md transition flex items-start gap-4">
                    <div class="bg-blue-50 text-blue-900 w-14 h-14 rounded-xl flex-shrink-0 flex flex-col items-center justify-center font-bold">
                        <i data-lucide="file-text" class="w-5 h-5 text-blue-900"></i>
                        <span class="text-[9px] uppercase font-bold text-teal-600 mt-0.5">{{ $notice->publish_date ?? 'Update' }}</span>
                    </div>
                    <div class="space-y-1 flex-grow">
                        <div class="flex items-center gap-2">
                            <span class="bg-slate-100 text-slate-700 text-[10px] font-bold px-2 py-0.5 rounded uppercase">{{ $notice->category }}</span>
                            @if($notice->is_pinned)
                            <span class="bg-amber-100 text-amber-800 text-[10px] px-2 py-0.5 rounded-full font-bold uppercase">Important</span>
                            @endif
                        </div>
                        <h4 class="font-bold text-sm text-blue-950">{{ $notice->title }}</h4>
                        @if($notice->file_url)
                        <a href="{{ $notice->file_url }}" target="_blank" class="inline-flex items-center gap-1 text-xs font-bold text-teal-600 hover:underline pt-1">
                            <i data-lucide="download" class="w-3.5 h-3.5"></i> Download Attachment (PDF)
                        </a>
                        @elseif($notice->external_link)
                        <a href="{{ $notice->external_link }}" class="inline-flex items-center gap-1 text-xs font-bold text-blue-900 hover:underline pt-1">
                            <span>Read More Details</span>
                            <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                        </a>
                        @endif
                    </div>
                </div>
                @empty
                <div class="bg-white p-8 rounded-2xl border border-slate-200 text-center text-slate-400 text-xs">
                    No new circulars posted at this time.
                </div>
                @endforelse
            </div>
        </div>
        @endif

        <!-- Quick Inquiry Form Column -->
        @if($homepageSettings->inquiry_enabled)
        <div class="{{ $homepageSettings->notices_section_enabled ? 'lg:col-span-5' : 'lg:col-span-8 lg:mx-auto' }} bg-white p-6 md:p-8 rounded-2xl shadow-lg border border-slate-100">
            <h3 class="text-xl font-extrabold text-blue-950 mb-1 flex items-center gap-2">
                <i data-lucide="send" class="text-amber-500"></i>
                <span>{{ $homepageSettings->inquiry_title ?? 'Admissions Inquiry' }}</span>
            </h3>
            <p class="text-xs text-slate-500 mb-6">{{ $homepageSettings->inquiry_subtitle ?? 'Have questions? Fill this form and our counselor will call you within 24 hours.' }}</p>

            @if(session('success'))
            <div class="mb-6 p-4 bg-teal-50 border-l-4 border-teal-500 text-teal-800 text-xs font-semibold rounded">
                {{ session('success') }}
            </div>
            @endif

            <form action="{{ route('contact.submit') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase">Full Name *</label>
                    <input type="text" name="name" required class="w-full px-4 py-2.5 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-900" placeholder="e.g. Rahul Sharma">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase">Email Address *</label>
                        <input type="email" name="email" required class="w-full px-4 py-2.5 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-900" placeholder="name@email.com">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase">Phone Number *</label>
                        <input type="text" name="phone" required class="w-full px-4 py-2.5 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-900" placeholder="+91 94140 XXXXX">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase">Select Course *</label>
                    <select name="course" required class="w-full px-4 py-2.5 border border-slate-200 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-900">
                        <option value="B.Sc. Nursing (4 Years)" selected>Bachelor of Science in Nursing (B.Sc. Nursing - 4 Years)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase">Short Message / Query</label>
                    <textarea name="message" rows="3" required class="w-full px-4 py-2.5 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-900" placeholder="Ask about syllabus, hostels, fees, etc."></textarea>
                </div>
                <button type="submit" class="w-full py-3 bg-gradient-to-r from-blue-900 to-blue-950 text-white font-bold rounded-lg text-sm hover:from-blue-950 hover:to-slate-900 shadow-md transition-all">
                    Submit Inquiry Request
                </button>
            </form>
        </div>
        @endif

    </div>
</section>
@endif

<!-- 7. STUDENT & PARENT TESTIMONIALS -->
@if($homepageSettings->testimonials_enabled && $testimonials->isNotEmpty())
<section class="py-16 md:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <div class="text-center max-w-2xl mx-auto space-y-2">
            <span class="text-xs font-extrabold text-teal-600 uppercase tracking-wider block">{{ $homepageSettings->testimonials_title ?? 'Student & Alumni Experiences' }}</span>
            <h3 class="text-2xl md:text-3xl font-extrabold text-blue-950">Voices of Our Nursing Community</h3>
            <p class="text-sm text-slate-500">
                {{ $homepageSettings->testimonials_subtitle ?? 'Hear from those who transformed their passion for nursing into rewarding careers.' }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($testimonials as $testimonial)
            <div class="bg-slate-50 p-6 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col justify-between space-y-4">
                <div class="space-y-3">
                    <div class="flex items-center text-amber-400 gap-0.5">
                        @for($i = 0; $i < $testimonial->rating; $i++)
                        <i data-lucide="star" class="w-4 h-4 fill-amber-400"></i>
                        @endfor
                    </div>
                    <p class="text-xs text-slate-600 italic leading-relaxed">
                        "{{ $testimonial->content }}"
                    </p>
                </div>

                <div class="flex items-center gap-3 border-t border-slate-200/60 pt-4">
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
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- 8. WHY CHOOSE US / CAMPUS HIGHLIGHTS -->
@if($homepageSettings->why_choose_enabled)
<section class="py-16 md:py-20 bg-gradient-to-r from-blue-950 to-blue-900 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <div class="text-center max-w-2xl mx-auto space-y-2">
            <span class="text-xs font-extrabold text-amber-400 uppercase tracking-wider block">{{ $homepageSettings->why_choose_title ?? 'Why Choose MB Nursing College?' }}</span>
            <h3 class="text-2xl md:text-3xl font-extrabold text-white">Dedicated to Excellence in Clinical Care</h3>
            <p class="text-xs md:text-sm text-slate-300">
                {{ $homepageSettings->why_choose_subtitle ?? 'Providing a supportive, caring environment with advanced facilities and hospital postings.' }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white/10 backdrop-blur-sm p-6 rounded-2xl border border-white/10 space-y-3">
                <div class="w-10 h-10 rounded-xl bg-teal-500/20 text-teal-400 flex items-center justify-center">
                    <i data-lucide="microscope" class="w-5 h-5"></i>
                </div>
                <h4 class="font-bold text-sm text-white">Advanced Simulation Labs</h4>
                <p class="text-xs text-slate-300 leading-relaxed">Full-fledged Anatomy, Fundamentals of Nursing, Nutrition, and Maternal-Child simulation labs.</p>
            </div>

            <div class="bg-white/10 backdrop-blur-sm p-6 rounded-2xl border border-white/10 space-y-3">
                <div class="w-10 h-10 rounded-xl bg-amber-500/20 text-amber-400 flex items-center justify-center">
                    <i data-lucide="building-2" class="w-5 h-5"></i>
                </div>
                <h4 class="font-bold text-sm text-white">Hospital Tie-Ups</h4>
                <p class="text-xs text-slate-300 leading-relaxed">Mandatory clinical rotations at MBS Govt Hospital & JK Lon Mother-Child Hospital Kota.</p>
            </div>

            <div class="bg-white/10 backdrop-blur-sm p-6 rounded-2xl border border-white/10 space-y-3">
                <div class="w-10 h-10 rounded-xl bg-blue-500/20 text-blue-400 flex items-center justify-center">
                    <i data-lucide="users" class="w-5 h-5"></i>
                </div>
                <h4 class="font-bold text-sm text-white">Experienced Faculty</h4>
                <p class="text-xs text-slate-300 leading-relaxed">Distinguished professors, HODs, and clinical tutors with over 20 years of teaching expertise.</p>
            </div>

            <div class="bg-white/10 backdrop-blur-sm p-6 rounded-2xl border border-white/10 space-y-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-500/20 text-emerald-400 flex items-center justify-center">
                    <i data-lucide="shield-check" class="w-5 h-5"></i>
                </div>
                <h4 class="font-bold text-sm text-white">INC & RUHS Approved</h4>
                <p class="text-xs text-slate-300 leading-relaxed">Fully recognized by Indian Nursing Council and affiliated with Rajasthan University of Health Sciences.</p>
            </div>
        </div>
    </div>
</section>
@endif

@endsection