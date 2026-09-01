@extends('layouts.app')

@section('title', 'Downloads & Academic Resources | MB College of Nursing, Kota')

@section('content')
<!-- Page Header -->
<div class="bg-gradient-to-r from-blue-900 via-blue-800 to-teal-800 text-white py-16 md:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl md:text-5xl font-extrabold tracking-tight mb-2">Downloads Section</h2>
        <p class="text-slate-200 text-sm md:text-base max-w-xl">Access PDF formats of our prospectus, application forms, course fee details, and academic semester schedules.</p>
    </div>
</div>

<!-- Navigation Breadcrumbs -->
<div class="bg-slate-100 py-3 border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-xs text-slate-500 flex gap-2">
        <a href="{{ route('home') }}" class="hover:text-blue-900">Home</a>
        <span>/</span>
        <span class="font-semibold text-slate-700">Downloads</span>
    </div>
</div>

<!-- Main Section -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24 space-y-12">

    <div class="max-w-2xl">
        <h3 class="text-2xl font-extrabold text-blue-950">Student Download Center</h3>
        <p class="text-xs md:text-sm text-slate-500 mt-2">Click the download button next to the desired resource to save the PDF. All application forms are approved for offline submission.</p>
    </div>

    <!-- Downloads Table -->
    <div class="overflow-x-auto rounded-xl border border-slate-200">
        <table class="w-full text-left border-collapse text-xs md:text-sm">
            <thead>
                <tr class="bg-slate-50 text-slate-700 font-semibold border-b border-slate-200">
                    <th class="p-4">Resource Description</th>
                    <th class="p-4">File Type</th>
                    <th class="p-4">Size (KB)</th>
                    <th class="p-4 text-center">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white text-slate-600">
                <!-- Prospectus -->
                <tr>
                    <td class="p-4">
                        <div class="font-bold text-blue-950">College Prospectus 2026-27</div>
                        <div class="text-[10px] text-slate-400">Detailed guide containing trust goals, hostel rules, labs list, and student code.</div>
                    </td>
                    <td class="p-4"><span class="bg-red-100 text-red-800 text-[10px] font-bold px-2 py-0.5 rounded uppercase">PDF File</span></td>
                    <td class="p-4">2,450 KB</td>
                    <td class="p-4 text-center">
                        <a href="{{ asset('downloads/prospectus.pdf') }}" download class="inline-flex items-center gap-1.5 px-4 py-2 bg-blue-900 text-white rounded-lg text-xs font-bold hover:bg-blue-950 transition shadow">
                            <i data-lucide="download" class="w-3.5 h-3.5"></i> Download
                        </a>
                    </td>
                </tr>

                <!-- Application Form -->
                <tr>
                    <td class="p-4">
                        <div class="font-bold text-blue-950">Offline Admission Application Form</div>
                        <div class="text-[10px] text-slate-400">Fill in manually and submit at the admin office with processing fees.</div>
                    </td>
                    <td class="p-4"><span class="bg-red-100 text-red-800 text-[10px] font-bold px-2 py-0.5 rounded uppercase">PDF File</span></td>
                    <td class="p-4">420 KB</td>
                    <td class="p-4 text-center">
                        <a href="{{ asset('downloads/admission_form.pdf') }}" download class="inline-flex items-center gap-1.5 px-4 py-2 bg-blue-900 text-white rounded-lg text-xs font-bold hover:bg-blue-950 transition shadow">
                            <i data-lucide="download" class="w-3.5 h-3.5"></i> Download
                        </a>
                    </td>
                </tr>

                <!-- Fee Structure -->
                <tr>
                    <td class="p-4">
                        <div class="font-bold text-blue-950">B.Sc. Nursing Fee Structure Sheet</div>
                        <div class="text-[10px] text-slate-400">Tuition fees, caution deposits, clinical posting fees, and hostel charges list.</div>
                    </td>
                    <td class="p-4"><span class="bg-red-100 text-red-800 text-[10px] font-bold px-2 py-0.5 rounded uppercase">PDF File</span></td>
                    <td class="p-4">180 KB</td>
                    <td class="p-4 text-center">
                        <a href="{{ asset('downloads/fee_structure.pdf') }}" download class="inline-flex items-center gap-1.5 px-4 py-2 bg-blue-900 text-white rounded-lg text-xs font-bold hover:bg-blue-950 transition shadow">
                            <i data-lucide="download" class="w-3.5 h-3.5"></i> Download
                        </a>
                    </td>
                </tr>

                <!-- Syllabus -->
                <tr>
                    <td class="p-4">
                        <div class="font-bold text-blue-950">B.Sc. Nursing (4-Year) Curriculum / Syllabus Summary</div>
                        <div class="text-[10px] text-slate-400">Subject wise credit hours allocation according to Indian Nursing Council regulations.</div>
                    </td>
                    <td class="p-4"><span class="bg-red-100 text-red-800 text-[10px] font-bold px-2 py-0.5 rounded uppercase">PDF File</span></td>
                    <td class="p-4">1,120 KB</td>
                    <td class="p-4 text-center">
                        <a href="{{ asset('downloads/syllabus.pdf') }}" download class="inline-flex items-center gap-1.5 px-4 py-2 bg-blue-900 text-white rounded-lg text-xs font-bold hover:bg-blue-950 transition shadow">
                            <i data-lucide="download" class="w-3.5 h-3.5"></i> Download
                        </a>
                    </td>
                </tr>

                <!-- Academic Calendar -->
                <tr>
                    <td class="p-4">
                        <div class="font-bold text-blue-950">Academic Calendar - Session 2026-27</div>
                        <div class="text-[10px] text-slate-400">Term start dates, university exam schedules, clinical posting weeks, and list of institutional holidays.</div>
                    </td>
                    <td class="p-4"><span class="bg-red-100 text-red-800 text-[10px] font-bold px-2 py-0.5 rounded uppercase">PDF File</span></td>
                    <td class="p-4">350 KB</td>
                    <td class="p-4 text-center">
                        <a href="{{ asset('downloads/academic_calendar.pdf') }}" download class="inline-flex items-center gap-1.5 px-4 py-2 bg-blue-900 text-white rounded-lg text-xs font-bold hover:bg-blue-950 transition shadow">
                            <i data-lucide="download" class="w-3.5 h-3.5"></i> Download
                        </a>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

</div>
@endsection