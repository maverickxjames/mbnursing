@extends('layouts.app')

@section('title', 'Clinical Training & Hospital Affiliations | MB College of Nursing, Kota')

@section('content')
<!-- Page Header -->
<div class="bg-gradient-to-r from-blue-900 via-blue-800 to-teal-800 text-white py-16 md:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl md:text-5xl font-extrabold tracking-tight mb-2">Clinical Postings & Hospital Affiliations</h2>
        <p class="text-slate-200 text-sm md:text-base max-w-xl">Practical training at premier state-run and private multi-specialty hospitals with large patient inflows.</p>
    </div>
</div>

<!-- Navigation Breadcrumbs -->
<div class="bg-slate-100 py-3 border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-xs text-slate-500 flex gap-2">
        <a href="{{ route('home') }}" class="hover:text-blue-900">Home</a>
        <span>/</span>
        <span class="font-semibold text-slate-700">Clinical Training</span>
    </div>
</div>

<!-- Main Section -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24 space-y-16">

    <!-- MOU Statement and clinical overview -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        <div class="lg:col-span-7 space-y-6">
            <span class="text-xs font-bold text-teal-600 uppercase tracking-wide">MOU & Legal Mandate</span>
            <h3 class="text-2xl md:text-3xl font-extrabold text-blue-950">Clinical Training Alliances</h3>
            <p class="text-sm text-slate-600 leading-relaxed">
                As per Indian Nursing Council rules, clinical postings are mandatory to bridge the gap between classroom theory and real-life patient care. MB College of Paramedical & Nursing Education has signed official Memorandums of Understanding (MOUs) with major government and private tertiary care hospitals.
            </p>
            <p class="text-sm text-slate-600 leading-relaxed">
                Our students are posted in shifts (morning/evening) and work under the joint supervision of college clinical instructors and senior hospital nursing supervisors.
            </p>
            <div class="bg-teal-50 p-4 border-l-4 border-teal-500 text-teal-900 rounded text-xs">
                <strong>INC Mandate:</strong> Over 1,200 hours of clinical practice are completed during the B.Sc. Nursing curriculum across medical, surgical, pediatric, gynecological, and psychiatric wards.
            </div>
        </div>
        <div class="lg:col-span-5 bg-gradient-to-br from-blue-950 to-blue-900 text-white p-6 rounded-2xl shadow-lg space-y-4">
            <h4 class="font-extrabold text-amber-400 text-base">Key Highlights</h4>
            <ul class="text-xs space-y-3">
                <li class="flex items-start gap-2">
                    <i data-lucide="check" class="w-4 h-4 text-teal-400 flex-shrink-0"></i>
                    <span>Rotation across intensive care units (ICU, CCU, NICU).</span>
                </li>
                <li class="flex items-start gap-2">
                    <i data-lucide="check" class="w-4 h-4 text-teal-400 flex-shrink-0"></i>
                    <span>Direct exposure to high patient inflows at state-level government hospitals.</span>
                </li>
                <li class="flex items-start gap-2">
                    <i data-lucide="check" class="w-4 h-4 text-teal-400 flex-shrink-0"></i>
                    <span>Specialized community postings in rural health centers (PHC/CHC).</span>
                </li>
            </ul>
        </div>
    </div>

    <hr class="border-slate-200">

    <!-- Affiliated Hospitals (Beds count) -->
    <div class="space-y-6">
        <h3 class="text-xl md:text-2xl font-extrabold text-blue-950">Affiliated Clinical Postings Partners</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            <!-- Hospital 1 -->
            <div class="bg-white rounded-2xl border border-slate-100 hover:shadow-md transition p-6 space-y-4">
                <div class="bg-teal-100 text-teal-800 w-10 h-10 rounded-lg flex items-center justify-center font-bold">1</div>
                <h4 class="font-extrabold text-base text-blue-950">MBS Government General Hospital, Kota</h4>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Our parent teaching hospital, which is a premier government tertiary care teaching medical facility in Kota.
                </p>
                <div class="flex justify-between items-center text-xs font-semibold pt-2 border-t border-slate-50">
                    <span class="text-slate-400">Bed Capacity:</span>
                    <span class="text-blue-900 font-extrabold">1,000+ Beds</span>
                </div>
            </div>

            <!-- Hospital 2 -->
            <div class="bg-white rounded-2xl border border-slate-100 hover:shadow-md transition p-6 space-y-4">
                <div class="bg-teal-100 text-teal-800 w-10 h-10 rounded-lg flex items-center justify-center font-bold">2</div>
                <h4 class="font-extrabold text-base text-blue-950">Jaykay Lon Maternal & Child Health Hospital, Kota</h4>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Specialized government wing. Provides postings for maternal care, labor room rotations, and pediatrics.
                </p>
                <div class="flex justify-between items-center text-xs font-semibold pt-2 border-t border-slate-50">
                    <span class="text-slate-400">Bed Capacity:</span>
                    <span class="text-blue-900 font-extrabold">350+ Beds</span>
                </div>
            </div>

            <!-- Hospital 3 -->
            <div class="bg-white rounded-2xl border border-slate-100 hover:shadow-md transition p-6 space-y-4">
                <div class="bg-teal-100 text-teal-800 w-10 h-10 rounded-lg flex items-center justify-center font-bold">3</div>
                <h4 class="font-extrabold text-base text-blue-950">New Medical College Teaching Hospital, Kota</h4>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Provides our students with advanced electronic medical records exposure and multi-specialty clinical training.
                </p>
                <div class="flex justify-between items-center text-xs font-semibold pt-2 border-t border-slate-50">
                    <span class="text-slate-400">Bed Capacity:</span>
                    <span class="text-blue-900 font-extrabold">500+ Beds</span>
                </div>
            </div>

        </div>
    </div>

    <!-- Clinical Wards Rotation Table -->
    <div class="space-y-6">
        <h3 class="text-xl md:text-2xl font-extrabold text-blue-950">Clinical Rotation Posting Structure</h3>
        <div class="overflow-x-auto rounded-xl border border-slate-200">
            <table class="w-full text-left border-collapse text-xs md:text-sm">
                <thead>
                    <tr class="bg-slate-50 text-slate-700 font-semibold border-b border-slate-200">
                        <th class="p-4">Year</th>
                        <th class="p-4">Specialization Ward</th>
                        <th class="p-4">Key Learning Objectives</th>
                        <th class="p-4 text-center">Posting Hours Required</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white text-slate-600">
                    <tr>
                        <td class="p-4 font-bold text-blue-950">Year 1</td>
                        <td class="p-4 font-semibold">General Medical / Surgical Wards</td>
                        <td class="p-4">Patient hygiene, vital signs check, basic dressing, history recording, medication administration routes.</td>
                        <td class="p-4 text-center text-teal-700 font-bold">450 Hours</td>
                    </tr>
                    <tr>
                        <td class="p-4 font-bold text-blue-950">Year 2</td>
                        <td class="p-4 font-semibold">ICU / CCU / Operation Theater (OT)</td>
                        <td class="p-4">Aseptic techniques, oxygen therapy, assist surgeons, prepare sterile trays, monitor ventilators.</td>
                        <td class="p-4 text-center text-teal-700 font-bold">540 Hours</td>
                    </tr>
                    <tr>
                        <td class="p-4 font-bold text-blue-950">Year 3</td>
                        <td class="p-4 font-semibold">Obstetrics / Gynecological & Pediatrics</td>
                        <td class="p-4">Antenatal care, labor monitoring, neonatal resuscitation, immunizations, pediatric nutrition charts.</td>
                        <td class="p-4 text-center text-teal-700 font-bold">480 Hours</td>
                    </tr>
                    <tr>
                        <td class="p-4 font-bold text-blue-950">Year 4</td>
                        <td class="p-4 font-semibold">Psychiatric Ward & Rural Community Centers (PHC)</td>
                        <td class="p-4">Mental state examinations, psychiatric drug records, rural health campaigns, family surveys.</td>
                        <td class="p-4 text-center text-teal-700 font-bold">500 Hours</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection