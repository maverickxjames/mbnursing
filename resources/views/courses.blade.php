@extends('layouts.app')

@section('title', ($courseSetting->title ?? 'B.Sc. Nursing (4-Year Degree Programme)') . ' | MB College of Paramedical & Nursing Education, Kota')

@section('content')
<!-- Page Header -->
<div class="bg-gradient-to-r from-blue-950 via-blue-900 to-teal-900 text-white py-16 md:py-20 relative overflow-hidden">
    <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#fff_1px,transparent_1px)] [background-size:16px_16px]"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        @if(!empty($courseSetting->badge_text))
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs font-bold uppercase tracking-wider mb-4 border border-teal-400/30">
            <i data-lucide="award" class="w-3.5 h-3.5"></i>
            {{ $courseSetting->badge_text }}
        </div>
        @endif
        <h2 class="text-3xl md:text-5xl font-extrabold tracking-tight mb-3">
            {{ $courseSetting->title ?? 'Bachelor of Science in Nursing (B.Sc. Nursing)' }}
        </h2>
        @if(!empty($courseSetting->subheading))
        <p class="text-slate-200 text-sm md:text-base max-w-2xl leading-relaxed">
            {{ $courseSetting->subheading }}
        </p>
        @endif
    </div>
</div>

<!-- Navigation Breadcrumbs -->
<div class="bg-slate-100 py-3 border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-xs text-slate-500 flex gap-2">
        <a href="{{ route('home') }}" class="hover:text-blue-900">Home</a>
        <span>/</span>
        <a href="{{ route('courses') }}" class="hover:text-blue-900">Academics</a>
        <span>/</span>
        <span class="font-semibold text-slate-700">{{ $courseSetting->title ?? 'B.Sc. Nursing (4 Years)' }}</span>
    </div>
</div>

<!-- Main Content Area -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-20 space-y-16">

    <!-- Top Key Highlights Grid -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex flex-col items-center text-center hover:shadow-md transition">
            <div class="w-12 h-12 rounded-xl bg-blue-100 text-blue-900 flex items-center justify-center mb-3">
                <i data-lucide="clock" class="w-6 h-6"></i>
            </div>
            <span class="text-xs text-slate-500 font-semibold uppercase">Duration</span>
            <h4 class="text-lg font-extrabold text-blue-950 mt-1">{{ $courseSetting->duration ?? '4 Years' }}</h4>
            <p class="text-[11px] text-slate-500 mt-0.5">Full-Time Degree</p>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex flex-col items-center text-center hover:shadow-md transition">
            <div class="w-12 h-12 rounded-xl bg-teal-100 text-teal-800 flex items-center justify-center mb-3">
                <i data-lucide="users" class="w-6 h-6"></i>
            </div>
            <span class="text-xs text-slate-500 font-semibold uppercase">Approved Intake</span>
            <h4 class="text-lg font-extrabold text-blue-950 mt-1">{{ $courseSetting->intake_seats ?? '60 Seats' }}</h4>
            <p class="text-[11px] text-slate-500 mt-0.5">Per Academic Year</p>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex flex-col items-center text-center hover:shadow-md transition">
            <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center mb-3">
                <i data-lucide="building" class="w-6 h-6"></i>
            </div>
            <span class="text-xs text-slate-500 font-semibold uppercase">Affiliation</span>
            <h4 class="text-lg font-extrabold text-blue-950 mt-1">{{ $courseSetting->affiliation ?? 'RUHS, Jaipur' }}</h4>
            <p class="text-[11px] text-slate-500 mt-0.5">State Health University</p>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex flex-col items-center text-center hover:shadow-md transition">
            <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center mb-3">
                <i data-lucide="check-circle-2" class="w-6 h-6"></i>
            </div>
            <span class="text-xs text-slate-500 font-semibold uppercase">Recognition</span>
            <h4 class="text-lg font-extrabold text-blue-950 mt-1">{{ $courseSetting->approvals ?? 'INC & RNC' }}</h4>
            <p class="text-[11px] text-slate-500 mt-0.5">Govt. of Rajasthan</p>
        </div>
    </div>

    <!-- Overview & Eligibility Split Section -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
        
        <!-- Left: Course Description & Values (7 Cols) -->
        <div class="lg:col-span-7 space-y-6">
            <div class="space-y-3">
                <span class="text-xs font-extrabold text-teal-600 uppercase tracking-wider block">Course Overview</span>
                <h3 class="text-2xl md:text-3xl font-extrabold text-blue-950 leading-tight">
                    {{ $courseSetting->overview_title ?? "Preparing Tomorrow's Compassionate Nursing Leaders" }}
                </h3>
                @if(!empty($courseSetting->overview_p1))
                <p class="text-sm text-slate-600 leading-relaxed">
                    {{ $courseSetting->overview_p1 }}
                </p>
                @endif
                @if(!empty($courseSetting->overview_p2))
                <p class="text-sm text-slate-600 leading-relaxed">
                    {{ $courseSetting->overview_p2 }}
                </p>
                @endif
            </div>

            <!-- Key Program Objectives -->
            <div class="bg-slate-50 p-6 rounded-2xl border border-slate-200/70 space-y-3">
                <h4 class="font-extrabold text-blue-900 text-base flex items-center gap-2">
                    <i data-lucide="target" class="w-5 h-5 text-teal-600"></i>
                    Program Objectives
                </h4>
                <ul class="text-xs md:text-sm text-slate-600 space-y-2">
                    <li class="flex items-start gap-2">
                        <i data-lucide="check" class="w-4 h-4 text-teal-600 flex-shrink-0 mt-0.5"></i>
                        <span>Deliver evidence-based clinical nursing care across primary, secondary, and tertiary healthcare sectors.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i data-lucide="check" class="w-4 h-4 text-teal-600 flex-shrink-0 mt-0.5"></i>
                        <span>Demonstrate professional leadership, ethical integrity, and effective interdisciplinary teamwork.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i data-lucide="check" class="w-4 h-4 text-teal-600 flex-shrink-0 mt-0.5"></i>
                        <span>Participate in research initiatives and community health programs to improve overall public well-being.</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Right: Official INC Eligibility Criteria Box (5 Cols) -->
        <div class="lg:col-span-5 bg-gradient-to-br from-slate-900 to-blue-950 text-white p-8 rounded-3xl shadow-xl space-y-6 border border-slate-800 self-start" id="eligibility">
            <div class="border-b border-slate-800 pb-4">
                <div class="inline-flex items-center gap-1.5 text-xs text-amber-400 font-bold uppercase tracking-wider mb-2">
                    <i data-lucide="shield-check" class="w-4 h-4"></i>
                    Official Council Norms
                </div>
                <h3 class="text-xl md:text-2xl font-extrabold text-white">Eligibility Criteria</h3>
                <p class="text-xs text-slate-300 mt-1">As per the <strong>Indian Nursing Council (INC)</strong>:</p>
            </div>

            <!-- Bulleted Eligibility Criteria -->
            <ul class="space-y-3.5 text-xs md:text-sm text-slate-200">
                @if(!empty($courseSetting->inc_eligibility_p1))
                <li class="flex items-start gap-3">
                    <span class="w-2 h-2 rounded-full bg-teal-400 flex-shrink-0 mt-1.5"></span>
                    <span>{{ $courseSetting->inc_eligibility_p1 }}</span>
                </li>
                @endif
                @if(!empty($courseSetting->inc_eligibility_p2))
                <li class="flex items-start gap-3">
                    <span class="w-2 h-2 rounded-full bg-teal-400 flex-shrink-0 mt-1.5"></span>
                    <span>{{ $courseSetting->inc_eligibility_p2 }}</span>
                </li>
                @endif
                @if(!empty($courseSetting->inc_eligibility_p3))
                <li class="flex items-start gap-3">
                    <span class="w-2 h-2 rounded-full bg-teal-400 flex-shrink-0 mt-1.5"></span>
                    <span>{{ $courseSetting->inc_eligibility_p3 }}</span>
                </li>
                @endif
                @if(!empty($courseSetting->inc_eligibility_p4))
                <li class="flex items-start gap-3">
                    <span class="w-2 h-2 rounded-full bg-teal-400 flex-shrink-0 mt-1.5"></span>
                    <span>{{ $courseSetting->inc_eligibility_p4 }}</span>
                </li>
                @endif
                @if(!empty($courseSetting->inc_eligibility_p5))
                <li class="flex items-start gap-3">
                    <span class="w-2 h-2 rounded-full bg-teal-400 flex-shrink-0 mt-1.5"></span>
                    <span>{{ $courseSetting->inc_eligibility_p5 }}</span>
                </li>
                @endif
            </ul>

            @if(!empty($courseSetting->inc_regulatory_note))
            <div class="pt-4 border-t border-slate-800 text-[11px] text-slate-400 leading-relaxed space-y-2 bg-slate-900/50 p-4 rounded-xl">
                <p class="text-amber-300 font-bold flex items-center gap-1.5">
                    <i data-lucide="info" class="w-3.5 h-3.5 flex-shrink-0"></i>
                    Important Regulatory Note:
                </p>
                <p>
                    {{ $courseSetting->inc_regulatory_note }}
                </p>
            </div>
            @endif

            <div class="pt-2">
                <a href="{{ route('admissions') }}" class="w-full py-3 bg-teal-500 hover:bg-teal-400 text-blue-950 font-bold rounded-xl text-xs flex items-center justify-center gap-2 uppercase tracking-wide transition shadow-lg">
                    <span>View Admission Procedure</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            </div>
        </div>

    </div>

    <hr class="border-slate-200">

    <!-- 4-Year Curriculum Overview -->
    <div class="space-y-6" id="curriculum">
        <div>
            <span class="text-xs font-extrabold text-teal-600 uppercase tracking-wider block mb-1">Academic Structure</span>
            <h3 class="text-2xl md:text-3xl font-extrabold text-blue-950">Year-Wise Curriculum Overview</h3>
            <p class="text-sm text-slate-500 mt-1">Structured in accordance with the revised Indian Nursing Council & RUHS competency-based curriculum.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($curriculums as $item)
            <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition space-y-3">
                <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                    <h5 class="font-extrabold text-base text-blue-950">{{ $item->year_title }}</h5>
                    @if(!empty($item->badge))
                    <span class="text-[10px] font-bold px-2 py-0.5 bg-blue-100 text-blue-800 rounded">{{ $item->badge }}</span>
                    @endif
                </div>
                <ul class="text-xs text-slate-600 space-y-1.5 leading-relaxed">
                    @foreach($item->subjects_array as $subject)
                    <li class="flex items-start gap-1.5">
                        <span class="text-teal-600 font-bold">•</span>
                        <span>{{ $subject }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>
            @empty
            <div class="col-span-full py-8 text-center text-slate-400 bg-white rounded-2xl border border-dashed border-slate-200">
                <p class="text-sm font-semibold">Curriculum details updating soon.</p>
            </div>
            @endforelse
        </div>
    </div>

    <hr class="border-slate-200">

    <!-- Fee Structure & Transparency -->
    <div class="space-y-6" id="fees">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <span class="text-xs font-extrabold text-teal-600 uppercase tracking-wider block mb-1">Tuition & Financials</span>
                <h3 class="text-2xl md:text-3xl font-extrabold text-blue-950">Fee Structure ({{ $courseSetting->title ?? 'B.Sc. Nursing' }})</h3>
                <p class="text-sm text-slate-500 mt-1">Regulated fee schedule conforming with State Govt. of Rajasthan guidelines.</p>
            </div>
            @if(!empty($courseSetting->brochure_url))
            <a href="{{ $courseSetting->brochure_url }}" target="_blank" class="px-4 py-2.5 bg-blue-900 hover:bg-blue-950 text-white font-bold rounded-lg text-xs flex items-center gap-1.5 self-start md:self-auto shadow-sm">
                <i data-lucide="file-text" class="w-4 h-4"></i>
                <span>Download Prospectus & Fee Sheet</span>
            </a>
            @else
            <a href="{{ route('downloads') }}" class="px-4 py-2.5 bg-blue-900 hover:bg-blue-950 text-white font-bold rounded-lg text-xs flex items-center gap-1.5 self-start md:self-auto shadow-sm">
                <i data-lucide="file-text" class="w-4 h-4"></i>
                <span>Download Prospectus & Fee Sheet</span>
            </a>
            @endif
        </div>

        <div class="overflow-x-auto rounded-2xl border border-slate-200 shadow-sm">
            <table class="w-full text-left border-collapse text-xs md:text-sm">
                <thead>
                    <tr class="bg-blue-950 text-white font-semibold">
                        <th class="p-4">Fee Component</th>
                        <th class="p-4 text-right">Year 1</th>
                        <th class="p-4 text-right">Year 2</th>
                        <th class="p-4 text-right">Year 3</th>
                        <th class="p-4 text-right">Year 4</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse($fees as $fee)
                    <tr>
                        <td class="p-4 font-semibold text-slate-800">
                            {{ $fee->component_name }}
                            @if(!empty($fee->notes))
                            <span class="block text-[10px] text-slate-400 font-normal">{{ $fee->notes }}</span>
                            @endif
                        </td>
                        <td class="p-4 text-right text-slate-600 font-semibold">{{ $fee->year_1 }}</td>
                        <td class="p-4 text-right text-slate-600 font-semibold">{{ $fee->year_2 }}</td>
                        <td class="p-4 text-right text-slate-600 font-semibold">{{ $fee->year_3 }}</td>
                        <td class="p-4 text-right text-slate-600 font-semibold">{{ $fee->year_4 }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-8 text-center text-slate-400">Fee schedule details being updated.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <p class="text-xs text-slate-500 italic">
            * Note: Examination fees and university enrollment charges are payable directly to RUHS as per university notifications. Scholarship benefits for SC/ST/OBC/EWS are facilitated as per state government rules.
        </p>
    </div>

    <hr class="border-slate-200">

    <!-- Clinical Training & Hospital Tie-Ups -->
    <div class="bg-gradient-to-r from-blue-50 to-teal-50 p-8 rounded-3xl border border-teal-100/80 space-y-6">
        <div class="max-w-3xl space-y-2">
            <span class="text-xs font-extrabold text-teal-700 uppercase tracking-wider block">Clinical Experience</span>
            <h3 class="text-2xl font-extrabold text-blue-950">Hands-on Rotations at Kota's Premier Hospitals</h3>
            <p class="text-sm text-slate-600 leading-relaxed">
                Practical exposure is the core of our nursing training. Our students undergo mandatory clinical postings under expert supervision at top government and multi-specialty hospitals:
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse($clinicalPartners as $index => $partner)
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-2 hover:shadow-md transition">
                <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-900 flex items-center justify-center font-bold">{{ $index + 1 }}</div>
                <h4 class="font-extrabold text-blue-950 text-sm">{{ $partner->name }}</h4>
                <p class="text-xs text-teal-700 font-semibold">{{ $partner->beds_info }}</p>
                <p class="text-xs text-slate-500">{{ $partner->description }}</p>
            </div>
            @empty
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-2">
                <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-900 flex items-center justify-center font-bold">1</div>
                <h4 class="font-extrabold text-blue-950 text-sm">MBS Govt. General Hospital, Kota</h4>
                <p class="text-xs text-slate-500">800+ bedded tertiary hospital offering exposure in emergency, ICU, trauma, and surgical wings.</p>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-2">
                <div class="w-10 h-10 rounded-xl bg-teal-100 text-teal-800 flex items-center justify-center font-bold">2</div>
                <h4 class="font-extrabold text-blue-950 text-sm">JK Lon Mother & Child Hospital, Kota</h4>
                <p class="text-xs text-slate-500">Dedicated maternal, pediatric ICU (NICU/PICU), and obstetrics care practicals.</p>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-2">
                <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center font-bold">3</div>
                <h4 class="font-extrabold text-blue-950 text-sm">Community Health Centers (CHCs / PHCs)</h4>
                <p class="text-xs text-slate-500">Field rural and urban health postings for immunization, maternal care, and public hygiene.</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Career & Scope After B.Sc. Nursing -->
    <div class="space-y-8" id="career-scope">
        <div>
            <span class="text-xs font-extrabold text-teal-600 uppercase tracking-wider block mb-1">Career & Future Scope</span>
            <h3 class="text-2xl md:text-3xl font-extrabold text-blue-950">Career & Scope After {{ $courseSetting->title ?? 'B.Sc. Nursing' }}</h3>
            <p class="text-sm text-slate-600 mt-2 max-w-3xl leading-relaxed">
                B.Sc. Nursing offers a wide range of career opportunities in hospitals, community health, education, research, administration, and public health.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($careers as $career)
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition space-y-3">
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-900 flex items-center justify-center font-extrabold text-sm">
                    {{ $career->badge_number }}
                </div>
                <h4 class="font-extrabold text-base text-blue-950">{{ $career->title }}</h4>
                <ul class="text-xs text-slate-600 space-y-1.5 leading-relaxed">
                    @foreach($career->points_array as $point)
                    <li class="flex items-start gap-2">
                        <span class="text-teal-600 font-bold">•</span>
                        <span>{{ $point }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>
            @empty
            <div class="col-span-full py-8 text-center text-slate-400 bg-white rounded-2xl border border-dashed border-slate-200">
                <p class="text-sm font-semibold">Career opportunities overview being updated.</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Course FAQs Section (if any FAQs exist) -->
    @if($faqs->isNotEmpty())
    <div class="space-y-8" id="course-faqs" x-data="{ openFaq: null }">
        <div>
            <span class="text-xs font-extrabold text-teal-600 uppercase tracking-wider block mb-1">Got Questions?</span>
            <h3 class="text-2xl md:text-3xl font-extrabold text-blue-950">Frequently Asked Questions</h3>
            <p class="text-sm text-slate-600 mt-1">Clear answers regarding eligibility, admissions, hospital postings, and degrees.</p>
        </div>

        <div class="space-y-4 max-w-4xl">
            @foreach($faqs as $index => $faq)
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden transition">
                <button @click="openFaq === {{ $index }} ? openFaq = null : openFaq = {{ $index }}" class="w-full p-5 text-left flex items-center justify-between gap-4 font-extrabold text-sm text-blue-950 hover:bg-slate-50 transition">
                    <span class="flex items-center gap-3">
                        <i data-lucide="help-circle" class="w-4 h-4 text-teal-600 shrink-0"></i>
                        <span>{{ $faq->question }}</span>
                    </span>
                    <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 transition transform shrink-0" :class="openFaq === {{ $index }} ? 'rotate-180 text-teal-600' : ''"></i>
                </button>
                <div x-show="openFaq === {{ $index }}" x-collapse style="display: none;" class="px-5 pb-5 pt-1 text-xs text-slate-600 leading-relaxed border-t border-slate-100 bg-slate-50/50">
                    {{ $faq->answer }}
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Call to Action Banner -->
    <div class="bg-gradient-to-r from-blue-950 to-blue-900 text-white p-8 md:p-12 rounded-3xl text-center space-y-6">
        <h3 class="text-2xl md:text-3xl font-extrabold">Ready to Begin Your Nursing Career?</h3>
        <p class="text-slate-300 text-xs md:text-sm max-w-xl mx-auto leading-relaxed">
            Admissions for the 2026-27 session of {{ $courseSetting->title ?? 'B.Sc. Nursing (4-Year Degree)' }} are currently open. Contact our admission desk or submit your inquiry online.
        </p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="{{ route('admissions') }}" class="px-6 py-3 bg-teal-500 hover:bg-teal-400 text-blue-950 font-bold rounded-xl text-sm transition shadow-lg flex items-center gap-2">
                <span>Admission Guidelines</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
            <a href="{{ route('contact') }}" class="px-6 py-3 bg-white/10 hover:bg-white/20 text-white font-bold rounded-xl text-sm border border-white/20 transition flex items-center gap-2">
                <span>Contact Admission Cell</span>
                <i data-lucide="phone" class="w-4 h-4"></i>
            </a>
        </div>
    </div>

</div>
@endsection