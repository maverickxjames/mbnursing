@extends('layouts.app')

@section('title', 'Infrastructure & Facilities | MB College of Nursing, Kota')

@section('content')
<!-- Page Header -->
<div class="bg-gradient-to-r from-blue-900 via-blue-800 to-teal-800 text-white py-16 md:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl md:text-5xl font-extrabold tracking-tight mb-2">Campus Infrastructure</h2>
        <p class="text-slate-200 text-sm md:text-base max-w-xl">Explore our fully equipped, modern medical labs, smart classrooms, and extensive library supporting hands-on nursing training.</p>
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
            <span class="text-xs font-bold text-teal-600 uppercase tracking-wide">Practical Training Centers</span>
            <h3 class="text-2xl md:text-3xl font-extrabold text-blue-950">Advanced Nursing Laboratories</h3>
            <p class="text-xs md:text-sm text-slate-500 mt-2">Our practical labs are designed to match actual hospital setups, allowing students to hone clinical skills before posting at affiliated hospitals.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Lab 1 -->
            <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm space-y-4">
                <div class="bg-blue-50 text-blue-900 w-12 h-12 rounded-xl flex items-center justify-center">
                    <i data-lucide="heart-pulse" class="w-6 h-6"></i>
                </div>
                <h4 class="font-extrabold text-base text-blue-950">Nursing Foundations Lab</h4>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Equipped with advanced adult & pediatric CPR manikins, dummy patient beds, tracheostomy simulators, catheterization trainers, and clinical thermometers for learning primary nursing procedures.
                </p>
                <span class="text-[10px] bg-slate-100 px-2 py-0.5 rounded text-slate-600 font-semibold uppercase">Capacity: 30 Students</span>
            </div>

            <!-- Lab 2 -->
            <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm space-y-4">
                <div class="bg-blue-50 text-blue-900 w-12 h-12 rounded-xl flex items-center justify-center">
                    <i data-lucide="baby" class="w-6 h-6"></i>
                </div>
                <h4 class="font-extrabold text-base text-blue-950">Maternal & Child Health Lab</h4>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Dedicated to midwifery and pediatric training. Houses birthing simulator dolls, incubator models, fetal skull structures, and developmental growth calculation modules.
                </p>
                <span class="text-[10px] bg-slate-100 px-2 py-0.5 rounded text-slate-600 font-semibold uppercase">Midwifery Specialized</span>
            </div>

            <!-- Lab 3 -->
            <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm space-y-4">
                <div class="bg-blue-50 text-blue-900 w-12 h-12 rounded-xl flex items-center justify-center">
                    <i data-lucide="microscope" class="w-6 h-6"></i>
                </div>
                <h4 class="font-extrabold text-base text-blue-950">Anatomy & Physiology Lab</h4>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Features complete human skeleton structures, internal organs anatomical models, pathology slides, blood typing kits, and compound light microscopes for micro-study.
                </p>
                <span class="text-[10px] bg-slate-100 px-2 py-0.5 rounded text-slate-600 font-semibold uppercase">Shared Medical Lab</span>
            </div>

            <!-- Lab 4 -->
            <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm space-y-4">
                <div class="bg-blue-50 text-blue-900 w-12 h-12 rounded-xl flex items-center justify-center">
                    <i data-lucide="utensils" class="w-6 h-6"></i>
                </div>
                <h4 class="font-extrabold text-base text-blue-950">Nutrition Lab</h4>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Designed for planning special patient diets (diabetic, cardiac, renal diets). Students learn to cook and analyze calorie structures under the supervision of qualified dieticians.
                </p>
                <span class="text-[10px] bg-slate-100 px-2 py-0.5 rounded text-slate-600 font-semibold uppercase">Equipped Kitchen</span>
            </div>

            <!-- Lab 5 -->
            <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm space-y-4">
                <div class="bg-blue-50 text-blue-900 w-12 h-12 rounded-xl flex items-center justify-center">
                    <i data-lucide="map" class="w-6 h-6"></i>
                </div>
                <h4 class="font-extrabold text-base text-blue-950">Community Health Lab</h4>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Equipped with specialized community bags, vaccine carriers, sterile tools, and home-visit teaching charts to support rural health camp simulation training.
                </p>
                <span class="text-[10px] bg-slate-100 px-2 py-0.5 rounded text-slate-600 font-semibold uppercase">Rural Outreach</span>
            </div>

            <!-- Lab 6 -->
            <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm space-y-4">
                <div class="bg-blue-50 text-blue-900 w-12 h-12 rounded-xl flex items-center justify-center">
                    <i data-lucide="monitor" class="w-6 h-6"></i>
                </div>
                <h4 class="font-extrabold text-base text-blue-950">Computer & ICT Lab</h4>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Houses 30 high-speed systems with broad band, dedicated medical informatics software, and library portal access for digital research and project prep.
                </p>
                <span class="text-[10px] bg-slate-100 px-2 py-0.5 rounded text-slate-600 font-semibold uppercase">30 High-Speed PCs</span>
            </div>
        </div>
    </div>

    <hr class="border-slate-200">

    <!-- Library Details -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        <div class="lg:col-span-7 space-y-6">
            <span class="text-xs font-bold text-teal-600 uppercase tracking-wide">Knowledge Center</span>
            <h3 class="text-2xl md:text-3xl font-extrabold text-blue-950">Central College Library</h3>
            <p class="text-sm text-slate-600 leading-relaxed">
                Our library serves as the intellectual hub of the campus. Spanning 2,500 sq.ft., it houses an extensive collection of medical, pediatric, midwifery, and community nursing textbooks, along with reference volumes.
            </p>
            <div class="grid grid-cols-3 gap-4 text-center">
                <div class="p-4 bg-slate-50 border border-slate-200/60 rounded-xl">
                    <span class="block text-2xl font-extrabold text-blue-900">5,200+</span>
                    <span class="text-[10px] text-slate-500 uppercase font-semibold">Books & Titles</span>
                </div>
                <div class="p-4 bg-slate-50 border border-slate-200/60 rounded-xl">
                    <span class="block text-2xl font-extrabold text-blue-900">28</span>
                    <span class="text-[10px] text-slate-500 uppercase font-semibold">National Journals</span>
                </div>
                <div class="p-4 bg-slate-50 border border-slate-200/60 rounded-xl">
                    <span class="block text-2xl font-extrabold text-blue-900">Delnet</span>
                    <span class="text-[10px] text-slate-500 uppercase font-semibold">E-Resource Portal</span>
                </div>
            </div>
        </div>
        <div class="lg:col-span-5">
            <img src="https://images.unsplash.com/photo-1521587760476-6c12a4b040da?auto=format&fit=crop&w=600&q=80" alt="College Library" class="w-full h-64 object-cover rounded-2xl border border-slate-200 shadow">
        </div>
    </div>

    <hr class="border-slate-200">

    <!-- Campus & Hostel Amenities -->
    <div class="space-y-6">
        <h3 class="text-2xl font-extrabold text-blue-950">Other Campus Facilities</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Hostel -->
            <div class="bg-slate-50 p-5 rounded-xl border border-slate-200/50 space-y-2">
                <i data-lucide="home" class="w-6 h-6 text-teal-600"></i>
                <h4 class="font-bold text-sm text-blue-950">Hostel Accommodations</h4>
                <p class="text-xs text-slate-500 leading-relaxed">Separate wings for boys & girls, capacity for 200 boarders, with hot water supply, study table, and 24/7 supervisor guards.</p>
            </div>
            <!-- Transport -->
            <div class="bg-slate-50 p-5 rounded-xl border border-slate-200/50 space-y-2">
                <i data-lucide="bus" class="w-6 h-6 text-teal-600"></i>
                <h4 class="font-bold text-sm text-blue-950">Transport Fleet</h4>
                <p class="text-xs text-slate-500 leading-relaxed">Own fleet of 4 college buses transporting students to daily clinical postings at Kota Government Hospital and rural field visits.</p>
            </div>
            <!-- Smart Classrooms -->
            <div class="bg-slate-50 p-5 rounded-xl border border-slate-200/50 space-y-2">
                <i data-lucide="laptop" class="w-6 h-6 text-teal-600"></i>
                <h4 class="font-bold text-sm text-blue-950">Smart Classrooms</h4>
                <p class="text-xs text-slate-500 leading-relaxed">Air-conditioned lectures halls equipped with overhead LCD projectors, interactive smart white boards, and campus WiFi.</p>
            </div>
            <!-- Canteen -->
            <div class="bg-slate-50 p-5 rounded-xl border border-slate-200/50 space-y-2">
                <i data-lucide="coffee" class="w-6 h-6 text-teal-600"></i>
                <h4 class="font-bold text-sm text-blue-950">Canteen & Mess</h4>
                <p class="text-xs text-slate-500 leading-relaxed">Clean institutional mess offering balanced, hygienic vegetarian meals cooked using RO mineral filtered water.</p>
            </div>
        </div>
    </div>

</div>
@endsection