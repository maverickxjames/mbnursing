@extends('layouts.app')

@section('title', ($settings->header_title ?? 'Clinical Training & Hospital Affiliations') . ' | MB College of Nursing, Kota')

@section('content')
<!-- Page Header -->
<div class="bg-gradient-to-r from-blue-900 via-blue-800 to-teal-800 text-white py-16 md:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl md:text-5xl font-extrabold tracking-tight mb-2">{{ $settings->header_title ?? 'Clinical Postings & Hospital Affiliations' }}</h2>
        @if(!empty($settings->header_subtitle))
        <p class="text-slate-200 text-sm md:text-base max-w-xl">{{ $settings->header_subtitle }}</p>
        @endif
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
            @if(!empty($settings->mou_tagline))
            <span class="text-xs font-bold text-teal-600 uppercase tracking-wide">{{ $settings->mou_tagline }}</span>
            @endif
            <h3 class="text-2xl md:text-3xl font-extrabold text-blue-950">{{ $settings->mou_title ?? 'Clinical Training Alliances' }}</h3>
            @if(!empty($settings->mou_p1))
            <p class="text-sm text-slate-600 leading-relaxed">
                {{ $settings->mou_p1 }}
            </p>
            @endif
            @if(!empty($settings->mou_p2))
            <p class="text-sm text-slate-600 leading-relaxed">
                {{ $settings->mou_p2 }}
            </p>
            @endif
            @if(!empty($settings->mou_mandate_text))
            <div class="bg-teal-50 p-4 border-l-4 border-teal-500 text-teal-900 rounded text-xs leading-relaxed">
                <strong>INC Mandate:</strong> {{ $settings->mou_mandate_text }}
            </div>
            @endif
        </div>
        <div class="lg:col-span-5 bg-gradient-to-br from-blue-950 to-blue-900 text-white p-6 rounded-2xl shadow-lg space-y-4">
            <h4 class="font-extrabold text-amber-400 text-base">{{ $settings->highlights_title ?? 'Key Highlights' }}</h4>
            <ul class="text-xs space-y-3">
                @foreach($settings->highlights_array as $highlight)
                <li class="flex items-start gap-2">
                    <i data-lucide="check" class="w-4 h-4 text-teal-400 flex-shrink-0 mt-0.5"></i>
                    <span>{{ $highlight }}</span>
                </li>
                @endforeach
            </ul>
        </div>
    </div>

    <hr class="border-slate-200">

    <!-- Affiliated Hospitals (Beds count) -->
    <div class="space-y-6">
        <h3 class="text-xl md:text-2xl font-extrabold text-blue-950">{{ $settings->partners_title ?? 'Affiliated Clinical Postings Partners' }}</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @forelse($partners as $index => $partner)
            <div class="bg-white rounded-2xl border border-slate-100 hover:shadow-md transition p-6 space-y-4">
                <div class="bg-teal-100 text-teal-800 w-10 h-10 rounded-lg flex items-center justify-center font-bold">{{ $index + 1 }}</div>
                <h4 class="font-extrabold text-base text-blue-950">{{ $partner->name }}</h4>
                <p class="text-xs text-slate-500 leading-relaxed">
                    {{ $partner->description }}
                </p>
                @if($partner->beds_info)
                <div class="flex justify-between items-center text-xs font-semibold pt-2 border-t border-slate-50">
                    <span class="text-slate-400">Bed Capacity:</span>
                    <span class="text-blue-900 font-extrabold">{{ $partner->beds_info }}</span>
                </div>
                @endif
            </div>
            @empty
            <div class="col-span-full py-8 text-center text-slate-400 bg-white rounded-2xl border border-dashed border-slate-200">
                <p class="text-sm font-semibold">Hospital partners info updating soon.</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Clinical Wards Rotation Table -->
    <div class="space-y-6">
        <h3 class="text-xl md:text-2xl font-extrabold text-blue-950">{{ $settings->rotations_title ?? 'Clinical Rotation Posting Structure' }}</h3>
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
                    @forelse($rotations as $rotation)
                    <tr>
                        <td class="p-4 font-bold text-blue-950 whitespace-nowrap">{{ $rotation->year_title }}</td>
                        <td class="p-4 font-semibold text-slate-800">{{ $rotation->ward_specialization }}</td>
                        <td class="p-4 leading-relaxed">{{ $rotation->learning_objectives }}</td>
                        <td class="p-4 text-center text-teal-700 font-bold whitespace-nowrap">{{ $rotation->hours_required }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="p-6 text-center text-slate-400">Rotation structure details updating soon.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection