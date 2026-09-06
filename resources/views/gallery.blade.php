@extends('layouts.app')

@section('title', 'Campus Gallery | MB College of Nursing, Kota')

@section('content')
<!-- Page Header -->
<div class="bg-gradient-to-r from-blue-900 via-blue-800 to-teal-800 text-white py-16 md:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl md:text-5xl font-extrabold tracking-tight mb-2">Campus Media Gallery</h2>
        <p class="text-slate-200 text-sm md:text-base max-w-xl">A visual glimpse into student life, clinical seminars, cultural celebrations, and sports events.</p>
    </div>
</div>

<!-- Navigation Breadcrumbs -->
<div class="bg-slate-100 py-3 border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-xs text-slate-500 flex gap-2">
        <a href="{{ route('home') }}" class="hover:text-blue-900">Home</a>
        <span>/</span>
        <span class="font-semibold text-slate-700">Gallery</span>
    </div>
</div>

<!-- Main Section -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24 space-y-16" x-data="{ 
    filter: 'all', 
    activeImage: null 
}">

    <!-- Filter Controls Header -->
    <div class="flex flex-wrap items-center justify-center gap-2 border-b border-slate-200 pb-6">
        <button @click="filter = 'all'" :class="filter === 'all' ? 'bg-blue-900 text-white font-bold shadow' : 'bg-slate-100 text-slate-600 hover:bg-slate-200 font-semibold'" class="px-4 py-2 rounded-xl text-xs md:text-sm transition-all focus:outline-none cursor-pointer">
            Show All
        </button>
        <button @click="filter = 'academic'" :class="filter === 'academic' ? 'bg-blue-900 text-white font-bold shadow' : 'bg-slate-100 text-slate-600 hover:bg-slate-200 font-semibold'" class="px-4 py-2 rounded-xl text-xs md:text-sm transition-all focus:outline-none cursor-pointer">
            Seminars & Labs
        </button>
        <button @click="filter = 'cultural'" :class="filter === 'cultural' ? 'bg-blue-900 text-white font-bold shadow' : 'bg-slate-100 text-slate-600 hover:bg-slate-200 font-semibold'" class="px-4 py-2 rounded-xl text-xs md:text-sm transition-all focus:outline-none cursor-pointer">
            Cultural Events
        </button>
        <button @click="filter = 'sports'" :class="filter === 'sports' ? 'bg-blue-900 text-white font-bold shadow' : 'bg-slate-100 text-slate-600 hover:bg-slate-200 font-semibold'" class="px-4 py-2 rounded-xl text-xs md:text-sm transition-all focus:outline-none cursor-pointer">
            Sports Day
        </button>
        <button @click="filter = 'graduation'" :class="filter === 'graduation' ? 'bg-blue-900 text-white font-bold shadow' : 'bg-slate-100 text-slate-600 hover:bg-slate-200 font-semibold'" class="px-4 py-2 rounded-xl text-xs md:text-sm transition-all focus:outline-none cursor-pointer">
            Convocation
        </button>
    </div>

    <!-- Gallery Photos Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($galleryItems as $item)
            <div x-show="filter === 'all' || filter === '{{ $item->type }}'"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                class="bg-white rounded-2xl overflow-hidden border border-slate-200/80 shadow-sm hover:shadow-md transition group cursor-pointer"
                @click="activeImage = {
                    title: '{{ addslashes($item->title) }}',
                    url: '{{ $item->url }}',
                    type: '{{ $item->type }}'
                }">
                <div class="relative overflow-hidden aspect-video bg-slate-100">
                    <img src="{{ $item->url }}" alt="{{ $item->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" loading="lazy">
                    <div class="absolute inset-0 bg-blue-950/30 opacity-0 group-hover:opacity-100 transition duration-300 flex items-center justify-center">
                        <span class="p-2.5 rounded-full bg-white/20 backdrop-blur-sm text-white">
                            <i data-lucide="eye" class="w-6 h-6"></i>
                        </span>
                    </div>
                </div>
                <div class="p-4">
                    <span class="text-[10px] uppercase font-bold text-teal-600 tracking-wider block mb-1">{{ $item->type }}</span>
                    <h4 class="font-extrabold text-sm text-blue-950">{{ $item->title }}</h4>
                </div>
            </div>
        @empty
            <div class="col-span-full py-16 text-center text-slate-400">
                <i data-lucide="image" class="w-12 h-12 mx-auto mb-3 opacity-40"></i>
                <p class="text-sm font-semibold">No campus photos published yet.</p>
            </div>
        @endforelse
    </div>

    <!-- Lightbox Modal for Gallery Images -->
    <div x-show="activeImage !== null" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm" style="display: none;" @keydown.escape.window="activeImage = null">
        <div class="bg-white rounded-2xl shadow-2xl max-w-3xl w-full overflow-hidden border border-slate-100" @click.away="activeImage = null">
            <!-- Modal Body -->
            <div class="relative bg-black aspect-video flex items-center justify-center">
                <button @click="activeImage = null" class="absolute top-4 right-4 z-10 bg-black/60 hover:bg-black text-white p-2 rounded-full transition cursor-pointer">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
                <img :src="activeImage?.url" :alt="activeImage?.title" class="max-h-[480px] w-auto object-contain">
            </div>
            <div class="p-6 space-y-2">
                <span class="text-[10px] uppercase font-bold text-teal-600 tracking-wider block" x-text="activeImage?.type"></span>
                <h4 class="font-extrabold text-lg text-blue-950" x-text="activeImage?.title"></h4>
            </div>
        </div>
    </div>

    <hr class="border-slate-200">

    <!-- Campus Video Section -->
    <div class="space-y-6">
        <h3 class="text-xl md:text-2xl font-extrabold text-blue-950 text-center">Video Walkthroughs & Testimonials</h3>
        <p class="text-xs text-slate-500 text-center max-w-lg mx-auto">Watch a walkthrough of our Kota campus and laboratories, or listen to statements from students.</p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
            <!-- Video 1 -->
            <div class="bg-white rounded-2xl overflow-hidden border border-slate-100 shadow-sm">
                <div class="aspect-video bg-blue-950 flex flex-col items-center justify-center text-slate-200 p-6 text-center space-y-4">
                    <i data-lucide="play-circle" class="w-16 h-16 text-amber-400"></i>
                    <div>
                        <h4 class="font-bold text-sm">MB Nursing College - Virtual Campus Tour</h4>
                        <p class="text-[10px] text-slate-400">Duration: 4m 20s | Lecture theaters, Library, Labs & Hostels</p>
                    </div>
                </div>
            </div>

            <!-- Video 2 -->
            <div class="bg-white rounded-2xl overflow-hidden border border-slate-100 shadow-sm">
                <div class="aspect-video bg-blue-950 flex flex-col items-center justify-center text-slate-200 p-6 text-center space-y-4">
                    <i data-lucide="play-circle" class="w-16 h-16 text-teal-400"></i>
                    <div>
                        <h4 class="font-bold text-sm">Student Testimonials & Placement Review</h4>
                        <p class="text-[10px] text-slate-400">Duration: 3m 45s | Passed out students currently working in Apollo & Max</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection