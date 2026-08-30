@extends('layouts.app')

@section('title', 'Placements & Alumni | MB College of Nursing, Kota')

@section('content')
<!-- Page Header -->
<div class="bg-gradient-to-r from-blue-900 via-blue-800 to-teal-800 text-white py-16 md:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl md:text-5xl font-extrabold tracking-tight mb-2">Placements & Alumni</h2>
        <p class="text-slate-200 text-sm md:text-base max-w-xl">Connecting our highly trained graduates with top-tier healthcare employers in India and across the globe.</p>
    </div>
</div>

<!-- Navigation Breadcrumbs -->
<div class="bg-slate-100 py-3 border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-xs text-slate-500 flex gap-2">
        <a href="{{ route('home') }}" class="hover:text-blue-900">Home</a>
        <span>/</span>
        <span class="font-semibold text-slate-700">Placements & Alumni</span>
    </div>
</div>

<!-- Main Section -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24 space-y-16">

    <!-- Placement Stats Banner -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow-xl p-8 grid grid-cols-1 md:grid-cols-3 gap-8 text-center items-center">
        <div class="space-y-1">
            <span class="block text-4xl md:text-5xl font-black text-blue-900">95% +</span>
            <span class="text-xs uppercase font-extrabold tracking-wider text-slate-400">Average Placement Rate</span>
        </div>
        <div class="space-y-1 md:border-x border-slate-100 px-4">
            <span class="block text-4xl md:text-5xl font-black text-blue-900">₹ 4.2 LPA</span>
            <span class="text-xs uppercase font-extrabold tracking-wider text-slate-400">Average Starting Salary</span>
        </div>
        <div class="space-y-1">
            <span class="block text-4xl md:text-5xl font-black text-teal-600">₹ 7.8 LPA</span>
            <span class="text-xs uppercase font-extrabold tracking-wider text-slate-400">Highest Salary Offered</span>
        </div>
    </div>

    <!-- Career Guidance Cell -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        <div class="lg:col-span-8 space-y-6">
            <span class="text-xs font-bold text-teal-600 uppercase tracking-wide">Training & Placement Cell</span>
            <h3 class="text-2xl md:text-3xl font-extrabold text-blue-950">Preparing You for Global Opportunities</h3>
            <p class="text-sm text-slate-600 leading-relaxed">
                The Placement Cell at MB College of Nursing works throughout the year to establish corporate ties with hospitals. In addition to clinical education, we conduct grooming sessions, resume-building workshops, and mock interview drives to build confidence in our students.
            </p>
            <p class="text-sm text-slate-600 leading-relaxed">
                Our active collaboration with international nursing recruiters helps interested graduates prepare for licensing exams (NCLEX-RN, OSCE) and linguistic benchmarks (IELTS, OET).
            </p>
        </div>

        <div class="lg:col-span-4 bg-slate-50 p-6 rounded-xl border border-slate-200/60 space-y-4">
            <h4 class="font-extrabold text-blue-950 text-sm border-b border-slate-200 pb-2">Cell Services</h4>
            <ul class="text-xs space-y-2.5 text-slate-600">
                <li class="flex items-center gap-1.5"><i data-lucide="check" class="text-teal-600 w-4 h-4"></i> Campus Recruitment Drives</li>
                <li class="flex items-center gap-1.5"><i data-lucide="check" class="text-teal-600 w-4 h-4"></i> Personality Development Classes</li>
                <li class="flex items-center gap-1.5"><i data-lucide="check" class="text-teal-600 w-4 h-4"></i> Overseas Placement Orientation</li>
                <li class="flex items-center gap-1.5"><i data-lucide="check" class="text-teal-600 w-4 h-4"></i> 6-Month Internship Coordination</li>
            </ul>
        </div>
    </div>

    <hr class="border-slate-200">

    <!-- Recruiting Partners Logo Grid -->
    <div class="space-y-6">
        <h3 class="text-xl md:text-2xl font-extrabold text-blue-950 text-center">Our Leading Recruitment Partners</h3>
        <p class="text-xs text-slate-500 text-center max-w-lg mx-auto">Graduates from our college are working in highly rated government and corporate hospital structures across metropolitan regions.</p>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
            <div class="p-6 bg-slate-50 rounded-xl border border-slate-200/60 font-extrabold text-slate-500 hover:text-blue-900 transition">Apollo Hospitals</div>
            <div class="p-6 bg-slate-50 rounded-xl border border-slate-200/60 font-extrabold text-slate-500 hover:text-blue-900 transition">Fortis Healthcare</div>
            <div class="p-6 bg-slate-50 rounded-xl border border-slate-200/60 font-extrabold text-slate-500 hover:text-blue-900 transition">Max Healthcare</div>
            <div class="p-6 bg-slate-50 rounded-xl border border-slate-200/60 font-extrabold text-slate-500 hover:text-blue-900 transition">Medanta - The Medicity</div>
            <div class="p-6 bg-slate-50 rounded-xl border border-slate-200/60 font-extrabold text-slate-500 hover:text-blue-900 transition">Kokilaben Hospital</div>
            <div class="p-6 bg-slate-50 rounded-xl border border-slate-200/60 font-extrabold text-slate-500 hover:text-blue-900 transition">Paras Health Hospital</div>
            <div class="p-6 bg-slate-50 rounded-xl border border-slate-200/60 font-extrabold text-slate-500 hover:text-blue-900 transition">Geetanjali Medical</div>
            <div class="p-6 bg-slate-50 rounded-xl border border-slate-200/60 font-extrabold text-slate-500 hover:text-blue-900 transition">Global Health Services</div>
        </div>
    </div>

    <hr class="border-slate-200">

    <!-- Alumni Success Stories / Testimonials -->
    <div class="space-y-6">
        <h3 class="text-xl md:text-2xl font-extrabold text-blue-950">Notable Alumni & Success Stories</h3>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Alumni 1 -->
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 flex flex-col justify-between">
                <div class="space-y-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center font-bold">AN</div>
                        <div>
                            <h4 class="font-extrabold text-sm text-blue-950">Ms. Anjali Nair</h4>
                            <p class="text-[10px] text-slate-400">B.Sc. Class of 2020</p>
                        </div>
                    </div>
                    <p class="text-xs text-slate-500 italic leading-relaxed">
                        "The comprehensive clinical exposure at Kota Government Hospital helped me pass the clinical interview for Apollo Hospitals on my very first attempt. I'm currently working as an ICU Lead Staff Nurse."
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-50 text-[10px] text-teal-600 font-bold uppercase tracking-wider">Currently: Staff Nurse @ Apollo Hospitals</div>
            </div>

            <!-- Alumni 2 -->
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 flex flex-col justify-between">
                <div class="space-y-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center font-bold">SM</div>
                        <div>
                            <h4 class="font-extrabold text-sm text-blue-950">Mr. Samuel Masih</h4>
                            <p class="text-[10px] text-slate-400">B.Sc. Class of 2022</p>
                        </div>
                    </div>
                    <p class="text-xs text-slate-500 italic leading-relaxed">
                        "MB College has great clinical simulation labs. It gave me solid confidence in dealing with emergency cardiac setups. Highly recommend the academic culture here."
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-50 text-[10px] text-teal-600 font-bold uppercase tracking-wider">Currently: Critical Care Nurse @ Fortis</div>
            </div>

            <!-- Alumni 3 -->
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 flex flex-col justify-between">
                <div class="space-y-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center font-bold">DC</div>
                        <div>
                            <h4 class="font-extrabold text-sm text-blue-950">Ms. Divya Chundawat</h4>
                            <p class="text-[10px] text-slate-400">M.Sc. Class of 2023</p>
                        </div>
                    </div>
                    <p class="text-xs text-slate-500 italic leading-relaxed">
                        "As a postgraduate, I was given opportunities to present papers at national healthcare research forums. Today, I'm working as a Clinical Nurse Educator, training the next crop of nurses."
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-50 text-[10px] text-teal-600 font-bold uppercase tracking-wider">Currently: Nurse Educator @ Govt. Med College</div>
            </div>
        </div>
    </div>

</div>
@endsection