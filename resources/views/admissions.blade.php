@extends('layouts.app')

@section('title', 'Admission Information | MB College of Nursing, Kota')

@section('content')
<!-- Page Header -->
<div class="bg-gradient-to-r from-blue-900 via-blue-800 to-teal-800 text-white py-16 md:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl md:text-5xl font-extrabold tracking-tight mb-2">Admissions 2026-27</h2>
        <p class="text-slate-200 text-sm md:text-base max-w-xl">Find details about application deadlines, entrance exams, document checklists, and scholarship options.</p>
    </div>
</div>

<!-- Navigation Breadcrumbs -->
<div class="bg-slate-100 py-3 border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-xs text-slate-500 flex gap-2">
        <a href="{{ route('home') }}" class="hover:text-blue-900">Home</a>
        <span>/</span>
        <span class="font-semibold text-slate-700">Admissions</span>
    </div>
</div>

<!-- Main Section -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24 grid grid-cols-1 lg:grid-cols-12 gap-12">

    <!-- Left Column: Steps & Dates (8 Columns) -->
    <div class="lg:col-span-8 space-y-12">

        <!-- Step-by-Step Procedure -->
        <div class="space-y-6">
            <h3 class="text-2xl font-extrabold text-blue-950 flex items-center gap-2">
                <i data-lucide="help-circle" class="text-teal-600"></i>
                How to Apply: Step-by-Step Procedure
            </h3>

            <div class="relative pl-8 border-l-2 border-slate-200 space-y-8">
                <!-- Step 1 -->
                <div class="relative">
                    <span class="absolute -left-[41px] top-0 bg-blue-900 text-white font-extrabold rounded-full w-6 h-6 flex items-center justify-center text-xs">1</span>
                    <h4 class="font-bold text-base text-blue-950 mb-1">Fill Inquiry / Register Online</h4>
                    <p class="text-xs text-slate-600">Submit your basic academic details using our <a href="{{ route('contact') }}" class="text-teal-600 font-bold underline">Online Inquiry Form</a> or visit the college admission office in person.</p>
                </div>
                <!-- Step 2 -->
                <div class="relative">
                    <span class="absolute -left-[41px] top-0 bg-blue-900 text-white font-extrabold rounded-full w-6 h-6 flex items-center justify-center text-xs">2</span>
                    <h4 class="font-bold text-base text-blue-950 mb-1">Download Prospectus & Application</h4>
                    <p class="text-xs text-slate-600">Download the Application Form PDF from our <a href="{{ route('downloads') }}" class="text-teal-600 font-bold underline">Downloads Center</a>, print it, and fill out all sections manually.</p>
                </div>
                <!-- Step 3 -->
                <div class="relative">
                    <span class="absolute -left-[41px] top-0 bg-blue-900 text-white font-extrabold rounded-full w-6 h-6 flex items-center justify-center text-xs">3</span>
                    <h4 class="font-bold text-base text-blue-950 mb-1">Document Verification</h4>
                    <p class="text-xs text-slate-600">Bring the required documents (check list on right) to the college administrative cell for verification. A processing fee of ₹ 500 applies.</p>
                </div>
                <!-- Step 4 -->
                <div class="relative">
                    <span class="absolute -left-[41px] top-0 bg-blue-900 text-white font-extrabold rounded-full w-6 h-6 flex items-center justify-center text-xs">4</span>
                    <h4 class="font-bold text-base text-blue-950 mb-1">Merit / Entrance Counseling</h4>
                    <p class="text-xs text-slate-600">Candidates are allocated seats based on their 10+2 marks merit or through RUHS Centralized Entrance Exam counseling rounds.</p>
                </div>
                <!-- Step 5 -->
                <div class="relative">
                    <span class="absolute -left-[41px] top-0 bg-teal-600 text-white font-extrabold rounded-full w-6 h-6 flex items-center justify-center text-xs">5</span>
                    <h4 class="font-bold text-base text-blue-950 mb-1">Admission Confirmation & Fee Submission</h4>
                    <p class="text-xs text-slate-600">Once a seat is allocated, confirm your admission by paying the first-year tuition fee. Academic terms commence from November.</p>
                </div>
            </div>
        </div>

        <hr class="border-slate-200">

        <!-- Entrance Exam & Important Dates -->
        <div class="space-y-6">
            <h3 class="text-2xl font-extrabold text-blue-950 flex items-center gap-2">
                <i data-lucide="calendar" class="text-teal-600"></i>
                Academic Calendar & Important Dates
            </h3>
            <p class="text-xs text-slate-500">Please note these dates are tentative and adhere to directives from Rajasthan University of Health Sciences (RUHS), Jaipur.</p>

            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
                <div class="grid grid-cols-1 md:grid-cols-2 divide-y md:divide-y-0 md:divide-x divide-slate-100 text-xs md:text-sm">
                    <div class="p-6 space-y-4">
                        <h4 class="font-bold text-blue-900 uppercase tracking-wider">Admission Schedule</h4>
                        <div class="space-y-2">
                            <div class="flex justify-between border-b border-slate-50 pb-1.5">
                                <span class="text-slate-500">Application Window Opens</span>
                                <span class="font-bold text-blue-950">1st August 2026</span>
                            </div>
                            <div class="flex justify-between border-b border-slate-50 pb-1.5">
                                <span class="text-slate-500">Closing Date for Form Submission</span>
                                <span class="font-bold text-red-600">30th Sept 2026</span>
                            </div>
                            <div class="flex justify-between border-b border-slate-50 pb-1.5">
                                <span class="text-slate-500">First Merit List Release</span>
                                <span class="font-bold text-blue-950">5th Oct 2026</span>
                            </div>
                            <div class="flex justify-between pb-1.5">
                                <span class="text-slate-500">First Counseling Round</span>
                                <span class="font-bold text-blue-950">10th - 12th Oct 2026</span>
                            </div>
                        </div>
                    </div>
                    <div class="p-6 space-y-4">
                        <h4 class="font-bold text-blue-900 uppercase tracking-wider">Exam Schedule</h4>
                        <div class="space-y-2">
                            <div class="flex justify-between border-b border-slate-50 pb-1.5">
                                <span class="text-slate-500">RUHS Entrance Exam (Tentative)</span>
                                <span class="font-bold text-blue-950">12th Oct 2026</span>
                            </div>
                            <div class="flex justify-between border-b border-slate-50 pb-1.5">
                                <span class="text-slate-500">Exam Results declaration</span>
                                <span class="font-bold text-blue-950">18th Oct 2026</span>
                            </div>
                            <div class="flex justify-between border-b border-slate-50 pb-1.5">
                                <span class="text-slate-500">Orientation Day</span>
                                <span class="font-bold text-teal-600">1st November 2026</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <hr class="border-slate-200">

        <!-- Scholarship & Hostel Details -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="space-y-3 bg-slate-50 p-6 rounded-xl border border-slate-200/60">
                <h4 class="font-extrabold text-blue-950 text-base flex items-center gap-1.5">
                    <i data-lucide="award" class="text-amber-500"></i>
                    Scholarship Opportunities
                </h4>
                <p class="text-xs text-slate-600 leading-relaxed">
                    We facilitate scholarship applications under the Social Justice & Empowerment Department, Govt. of Rajasthan for SC, ST, OBC (Special Backward Classes), and EWS students.
                </p>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Additionally, the <strong>Bhandari Trust Merit Scholarship</strong> provides up to a 50% tuition waiver to students who secure over 90% aggregate marks in physics, chemistry, and biology in their board exams.
                </p>
            </div>

            <div class="space-y-3 bg-slate-50 p-6 rounded-xl border border-slate-200/60">
                <h4 class="font-extrabold text-blue-950 text-base flex items-center gap-1.5">
                    <i data-lucide="home" class="text-teal-600"></i>
                    Hostel Admission
                </h4>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Hostel accommodation is optional but highly recommended. We offer separate wings for boys and girls with 24/7 security warden supervision.
                </p>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Hostel forms must be submitted alongside academic forms. The annual hostel fee ranges from ₹ 45,000 to ₹ 60,000, inclusive of boarding and dining mess charges.
                </p>
            </div>
        </div>

    </div>

    <!-- Right Column: Document Checklist (4 Columns) -->
    <div class="lg:col-span-4 space-y-6 self-start">

        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-lg space-y-6">
            <h4 class="font-extrabold text-blue-950 text-base border-b border-slate-100 pb-3 flex items-center gap-1.5">
                <i data-lucide="file-check-2" class="text-teal-600"></i>
                Required Documents
            </h4>
            <p class="text-xs text-slate-500">Submit attested photocopies of these documents. Bring originals for verification.</p>

            <ul class="text-xs space-y-3.5 text-slate-600">
                <li class="flex items-start gap-2.5">
                    <i data-lucide="check" class="w-4 h-4 text-teal-600 flex-shrink-0 mt-0.5"></i>
                    <span>10th Marksheet & Passing Certificate (Age proof)</span>
                </li>
                <li class="flex items-start gap-2.5">
                    <i data-lucide="check" class="w-4 h-4 text-teal-600 flex-shrink-0 mt-0.5"></i>
                    <span>12th (Senior Secondary) Marksheet</span>
                </li>
                <li class="flex items-start gap-2.5">
                    <i data-lucide="check" class="w-4 h-4 text-teal-600 flex-shrink-0 mt-0.5"></i>
                    <span>Migration & Transfer Certificate (TC)</span>
                </li>
                <li class="flex items-start gap-2.5">
                    <i data-lucide="check" class="w-4 h-4 text-teal-600 flex-shrink-0 mt-0.5"></i>
                    <span>State Domicile / Residence Certificate</span>
                </li>
                <li class="flex items-start gap-2.5">
                    <i data-lucide="check" class="w-4 h-4 text-teal-600 flex-shrink-0 mt-0.5"></i>
                    <span>Category/Caste Certificate (if claiming quota)</span>
                </li>
                <li class="flex items-start gap-2.5">
                    <i data-lucide="check" class="w-4 h-4 text-teal-600 flex-shrink-0 mt-0.5"></i>
                    <span>Medical Fitness Certificate (Govt. Medical Officer)</span>
                </li>
                <li class="flex items-start gap-2.5">
                    <i data-lucide="check" class="w-4 h-4 text-teal-600 flex-shrink-0 mt-0.5"></i>
                    <span>6 passport size color photographs</span>
                </li>
            </ul>

            <div class="pt-4 border-t border-slate-100">
                <a href="{{ route('downloads') }}" class="w-full text-center py-2.5 bg-blue-900 hover:bg-blue-950 text-white rounded-lg text-xs font-bold block shadow">
                    Download Application Form PDF
                </a>
            </div>
        </div>

    </div>

</div>
@endsection