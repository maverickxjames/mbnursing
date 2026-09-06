@extends('layouts.app')

@section('title', ($settings->header_title ?? 'Campus Infrastructure') . ' | MB College of Nursing, Kota')

@section('content')
<!-- Page Header -->
<div class="bg-gradient-to-r from-blue-900 via-blue-800 to-teal-800 text-white py-16 md:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl md:text-5xl font-extrabold tracking-tight mb-2">{{ $settings->header_title ?? 'Campus Infrastructure' }}</h2>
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
        <span class="font-semibold text-slate-700">Infrastructure</span>
    </div>
</div>

<!-- Main Section -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24 space-y-16">

    <!-- Laboratories Grid -->
    <div class="space-y-6">
        <div class="max-w-2xl">
            @if(!empty($settings->labs_tagline))
            <span class="text-xs font-bold text-teal-600 uppercase tracking-wide">{{ $settings->labs_tagline }}</span>
            @endif
            <h3 class="text-2xl md:text-3xl font-extrabold text-blue-950">{{ $settings->labs_title ?? 'Advanced Nursing Laboratories' }}</h3>
            @if(!empty($settings->labs_description))
            <p class="text-xs md:text-sm text-slate-500 mt-2">{{ $settings->labs_description }}</p>
            @endif
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($labs as $lab)
            <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm space-y-4 hover:shadow-md transition">
                <div class="bg-blue-50 text-blue-900 w-12 h-12 rounded-xl flex items-center justify-center">
                    <i data-lucide="{{ $lab->icon ?: 'microscope' }}" class="w-6 h-6"></i>
                </div>
                <h4 class="font-extrabold text-base text-blue-950">{{ $lab->name }}</h4>
                <p class="text-xs text-slate-500 leading-relaxed">
                    {{ $lab->description }}
                </p>
                @if($lab->capacity_badge)
                <span class="text-[10px] bg-slate-100 px-2 py-0.5 rounded text-slate-600 font-semibold uppercase">{{ $lab->capacity_badge }}</span>
                @endif
            </div>
            @empty
            <div class="col-span-full py-8 text-center text-slate-400 bg-white rounded-2xl border border-dashed border-slate-200">
                <p class="text-sm font-semibold">Laboratory details updating soon.</p>
            </div>
            @endforelse
        </div>
    </div>

    <hr class="border-slate-200">

    <!-- Library Details -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        <div class="lg:col-span-7 space-y-6">
            @if(!empty($settings->library_tagline))
            <span class="text-xs font-bold text-teal-600 uppercase tracking-wide">{{ $settings->library_tagline }}</span>
            @endif
            <h3 class="text-2xl md:text-3xl font-extrabold text-blue-950">{{ $settings->library_title ?? 'Central College Library' }}</h3>
            @if(!empty($settings->library_description))
            <p class="text-sm text-slate-600 leading-relaxed">
                {{ $settings->library_description }}
            </p>
            @endif
            <div class="grid grid-cols-3 gap-4 text-center">
                <div class="p-4 bg-slate-50 border border-slate-200/60 rounded-xl">
                    <span class="block text-2xl font-extrabold text-blue-900">{{ $settings->library_stat1_value }}</span>
                    <span class="text-[10px] text-slate-500 uppercase font-semibold">{{ $settings->library_stat1_label }}</span>
                </div>
                <div class="p-4 bg-slate-50 border border-slate-200/60 rounded-xl">
                    <span class="block text-2xl font-extrabold text-blue-900">{{ $settings->library_stat2_value }}</span>
                    <span class="text-[10px] text-slate-500 uppercase font-semibold">{{ $settings->library_stat2_label }}</span>
                </div>
                <div class="p-4 bg-slate-50 border border-slate-200/60 rounded-xl">
                    <span class="block text-2xl font-extrabold text-blue-900">{{ $settings->library_stat3_value }}</span>
                    <span class="text-[10px] text-slate-500 uppercase font-semibold">{{ $settings->library_stat3_label }}</span>
                </div>
            </div>
        </div>
        <div class="lg:col-span-5">
            <img src="{{ $settings->library_image ?: 'https://images.unsplash.com/photo-1521587760476-6c12a4b040da?auto=format&fit=crop&w=600&q=80' }}" alt="College Library" class="w-full h-64 object-cover rounded-2xl border border-slate-200 shadow">
        </div>
    </div>

    <hr class="border-slate-200">

    <!-- Campus & Hostel Amenities -->
    <div class="space-y-6">
        <h3 class="text-2xl font-extrabold text-blue-950">{{ $settings->amenities_title ?? 'Other Campus Facilities' }}</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($amenities as $amenity)
            <div class="bg-slate-50 p-5 rounded-xl border border-slate-200/50 space-y-2 hover:shadow-sm transition">
                <i data-lucide="{{ $amenity->icon ?: 'home' }}" class="w-6 h-6 text-teal-600"></i>
                <h4 class="font-bold text-sm text-blue-950">{{ $amenity->title }}</h4>
                <p class="text-xs text-slate-500 leading-relaxed">{{ $amenity->description }}</p>
            </div>
            @empty
            <div class="col-span-full py-6 text-center text-xs text-slate-400">
                Amenities details updating soon.
            </div>
            @endforelse
        </div>
    </div>

</div>
@endsection