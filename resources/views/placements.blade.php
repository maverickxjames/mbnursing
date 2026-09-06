@extends('layouts.app')

@section('title', ($settings->header_title ?? 'Placements & Alumni') . ' | MB College of Nursing, Kota')

@section('content')
<!-- Page Header -->
<div class="bg-gradient-to-r from-blue-900 via-blue-800 to-teal-800 text-white py-16 md:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl md:text-5xl font-extrabold tracking-tight mb-2">{{ $settings->header_title ?? 'Placements & Alumni' }}</h2>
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
        <span class="font-semibold text-slate-700">Placements & Alumni</span>
    </div>
</div>

<!-- Main Section -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24 space-y-16">

    <!-- Placement Stats Banner -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow-xl p-8 grid grid-cols-1 md:grid-cols-3 gap-8 text-center items-center">
        <div class="space-y-1">
            <span class="block text-4xl md:text-5xl font-black text-blue-900">{{ $settings->stat1_value }}</span>
            <span class="text-xs uppercase font-extrabold tracking-wider text-slate-400">{{ $settings->stat1_label }}</span>
        </div>
        <div class="space-y-1 md:border-x border-slate-100 px-4">
            <span class="block text-4xl md:text-5xl font-black text-blue-900">{{ $settings->stat2_value }}</span>
            <span class="text-xs uppercase font-extrabold tracking-wider text-slate-400">{{ $settings->stat2_label }}</span>
        </div>
        <div class="space-y-1">
            <span class="block text-4xl md:text-5xl font-black text-teal-600">{{ $settings->stat3_value }}</span>
            <span class="text-xs uppercase font-extrabold tracking-wider text-slate-400">{{ $settings->stat3_label }}</span>
        </div>
    </div>

    <!-- Career Guidance Cell -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        <div class="lg:col-span-8 space-y-6">
            @if(!empty($settings->cell_tagline))
            <span class="text-xs font-bold text-teal-600 uppercase tracking-wide">{{ $settings->cell_tagline }}</span>
            @endif
            <h3 class="text-2xl md:text-3xl font-extrabold text-blue-950">{{ $settings->cell_title ?? 'Preparing You for Global Opportunities' }}</h3>
            @if(!empty($settings->cell_p1))
            <p class="text-sm text-slate-600 leading-relaxed">
                {{ $settings->cell_p1 }}
            </p>
            @endif
            @if(!empty($settings->cell_p2))
            <p class="text-sm text-slate-600 leading-relaxed">
                {{ $settings->cell_p2 }}
            </p>
            @endif
        </div>

        <div class="lg:col-span-4 bg-slate-50 p-6 rounded-xl border border-slate-200/60 space-y-4">
            <h4 class="font-extrabold text-blue-950 text-sm border-b border-slate-200 pb-2">{{ $settings->cell_services_title ?? 'Cell Services' }}</h4>
            <ul class="text-xs space-y-2.5 text-slate-600">
                @foreach($settings->services_array as $service)
                <li class="flex items-center gap-1.5"><i data-lucide="check" class="text-teal-600 w-4 h-4"></i> {{ $service }}</li>
                @endforeach
            </ul>
        </div>
    </div>

    <hr class="border-slate-200">

    <!-- Recruiting Partners Logo Grid -->
    <div class="space-y-6">
        <h3 class="text-xl md:text-2xl font-extrabold text-blue-950 text-center">{{ $settings->partners_title ?? 'Our Leading Recruitment Partners' }}</h3>
        @if(!empty($settings->partners_subtitle))
        <p class="text-xs text-slate-500 text-center max-w-lg mx-auto">{{ $settings->partners_subtitle }}</p>
        @endif

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
            @forelse($partners as $partner)
            <div class="p-6 bg-slate-50 rounded-xl border border-slate-200/60 font-extrabold text-slate-500 hover:text-blue-900 transition hover:shadow-sm">
                {{ $partner->name }}
            </div>
            @empty
            <div class="col-span-full py-6 text-center text-xs text-slate-400">
                Partners list updating soon.
            </div>
            @endforelse
        </div>
    </div>

    <hr class="border-slate-200">

    <!-- Alumni Success Stories / Testimonials -->
    <div class="space-y-6">
        <h3 class="text-xl md:text-2xl font-extrabold text-blue-950">{{ $settings->alumni_title ?? 'Notable Alumni & Success Stories' }}</h3>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @forelse($alumni as $alumnus)
            <!-- Alumni Card -->
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition p-6 flex flex-col justify-between space-y-4">
                <div class="space-y-3">
                    <div class="flex items-center gap-3">
                        @if($alumnus->photo_url)
                        <img src="{{ $alumnus->photo_url }}" alt="{{ $alumnus->name }}" class="w-10 h-10 rounded-full object-cover border border-slate-200">
                        @else
                        <div class="w-10 h-10 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center font-bold">
                            {{ $alumnus->initials ?: 'AL' }}
                        </div>
                        @endif
                        <div>
                            <h4 class="font-extrabold text-sm text-blue-950">{{ $alumnus->name }}</h4>
                            <p class="text-[10px] text-slate-400">{{ $alumnus->batch_degree }}</p>
                        </div>
                    </div>
                    <p class="text-xs text-slate-500 italic leading-relaxed">
                        "{{ $alumnus->quote }}"
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-50 text-[10px] text-teal-600 font-bold uppercase tracking-wider">{{ $alumnus->current_role }}</div>
            </div>
            @empty
            <div class="col-span-full py-8 text-center text-slate-400 bg-white rounded-2xl border border-dashed border-slate-200">
                <p class="text-sm font-semibold">Alumni stories updating soon.</p>
            </div>
            @endforelse
        </div>
    </div>

</div>
@endsection