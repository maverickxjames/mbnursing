@extends('layouts.app')

@section('title', 'About Us | MB College of Nursing, Kota')

@section('content')
<!-- Page Header -->
<div class="bg-gradient-to-r from-blue-900 via-blue-800 to-teal-800 text-white py-16 md:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl md:text-5xl font-extrabold tracking-tight mb-2">About Our Institution</h2>
        <p class="text-slate-200 text-sm md:text-base max-w-xl">Established in 2012 with a mission to develop top-tier professional nurses through academic excellence and strong ethical values.</p>
    </div>
</div>

<!-- Navigation Breadcrumbs -->
<div class="bg-slate-100 py-3 border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-xs text-slate-500 flex gap-2">
        <a href="{{ route('home') }}" class="hover:text-blue-900">Home</a>
        <span>/</span>
        <span class="font-semibold text-slate-700">About Us</span>
    </div>
</div>

<!-- Main Section -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24 grid grid-cols-1 lg:grid-cols-12 gap-12">

    <!-- Left Sidebar: Vision, Mission & Certificates Quick Links (4 Columns) -->
    <div class="lg:col-span-4 space-y-8">

        <!-- Quick Nav Card -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm space-y-4">
            <h4 class="font-extrabold text-blue-950 text-base border-b border-slate-100 pb-3 flex items-center gap-2">
                <i data-lucide="menu" class="w-4 h-4 text-teal-600"></i>
                Section Index
            </h4>
            <div class="flex flex-col gap-1.5 text-sm">
                <a href="#history" class="px-3 py-2 rounded-lg hover:bg-slate-50 hover:text-blue-900 transition flex items-center justify-between">
                    <span>Our History & Trust</span>
                    <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400"></i>
                </a>
                <a href="#vision" class="px-3 py-2 rounded-lg hover:bg-slate-50 hover:text-blue-900 transition flex items-center justify-between">
                    <span>Vision, Mission & Goals</span>
                    <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400"></i>
                </a>
                <a href="#leadership" class="px-3 py-2 rounded-lg hover:bg-slate-50 hover:text-blue-900 transition flex items-center justify-between">
                    <span>Leadership Messages</span>
                    <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400"></i>
                </a>
                <a href="#approvals" class="px-3 py-2 rounded-lg hover:bg-slate-50 hover:text-blue-900 transition flex items-center justify-between">
                    <span>Affiliations & Approvals</span>
                    <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400"></i>
                </a>
                <a href="#certificates" class="px-3 py-2 rounded-lg hover:bg-slate-50 hover:text-blue-900 transition flex items-center justify-between">
                    <span>Legal Approvals & NOC Letters</span>
                    <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400"></i>
                </a>
            </div>
        </div>

        <!-- Vision and Mission Card -->
        <div id="vision" class="bg-gradient-to-br from-blue-950 to-blue-900 text-white p-6 rounded-2xl shadow-md space-y-6">
            <div>
                <h4 class="font-extrabold text-amber-400 text-base flex items-center gap-2 mb-2.5">
                    <i data-lucide="eye" class="w-5 h-5"></i>
                    OUR VISION
                </h4>
                <p class="text-xs leading-relaxed text-slate-200">
                    To be a center of excellence in Nursing education, research and health-care service, producing competent, compassionate and ethical nursing professionals who contribute to improving global health and community well-being.
                </p>
            </div>
            <hr class="border-blue-800">
            <div>
                <h4 class="font-extrabold text-amber-400 text-base flex items-center gap-2 mb-2.5">
                    <i data-lucide="target" class="w-5 h-5"></i>
                    OUR MISSION
                </h4>
                <ul class="text-xs space-y-2 text-slate-200">
                    <li class="flex items-start gap-1.5">• To provide high quality nursing education that integrates theory, clinical practice and research.</li>
                    <li class="flex items-start gap-1.5">• To develop skilled, competent and compassionate nurses committed to patient-centered care.</li>
                    <li class="flex items-start gap-1.5">• To promote evidence-based practice, innovation and life-long learning in nursing.</li>
                    <li class="flex items-start gap-1.5">• To encourage research and community outreach programs that improve health outcomes.</li>
                    <li class="flex items-start gap-1.5">• To uphold professional ethics, leadership and social responsibility in health care services.</li>
                </ul>
            </div>
            <hr class="border-blue-800">
            <div>
                <h4 class="font-extrabold text-amber-400 text-base flex items-center gap-2 mb-2.5">
                    <i data-lucide="check-square" class="w-5 h-5"></i>
                    CORE VALUES
                </h4>
                <ul class="text-xs space-y-1.5 text-slate-200 grid grid-cols-2 gap-2">
                    <li class="flex items-start gap-1.5">✓ Compassion</li>
                    <li class="flex items-start gap-1.5">✓ Excellence</li>
                    <li class="flex items-start gap-1.5">✓ Integrity</li>
                    <li class="flex items-start gap-1.5">✓ Respect</li>
                    <li class="flex items-start gap-1.5">✓ Accountability</li>
                    <li class="flex items-start gap-1.5">✓ Leadership</li>
                    <li class="flex items-start gap-1.5">✓ Professionalism</li>
                </ul>
            </div>
        </div>

    </div>

    <!-- Right Content Column (8 Columns) -->
    <div class="lg:col-span-8 space-y-12">

        <!-- Section: History -->
        <div id="history" class="scroll-mt-24 space-y-4">
            <span class="text-xs font-bold text-teal-600 uppercase tracking-wide">Legacy & Trust</span>
            <h3 class="text-2xl md:text-3xl font-extrabold text-blue-950">History & Trust Write-Up</h3>
            <div class="prose prose-slate text-sm leading-relaxed text-slate-600 space-y-4">
                <p>
                    MB College of Paramedical & Nursing Education, Kota was established in the year <strong>2007</strong> by the <em>Sumit Bal Vidhyalaya Shiksha Vikas Samiti</em>, Mahaveer Nagar, Kota with the vision of providing quality nursing education and preparing competent, compassionate and responsible nursing professionals.
                </p>
                <p>
                    Since its inception, the institution has been committed to academic excellence, clinical training, professional ethics and holistic development of students. The college provides a supportive, caring environment with qualified faculty, well equipped classrooms, laboratories, library facilities and clinical learning opportunities.
                </p>
                <p>
                    Students are encouraged to develop their knowledge, skills, leadership abilities and commitment to patient-centered care. Over the years, the college has continued to grow and contribute to the nursing profession by preparing graduates who serve with dedication in hospitals, communities and various healthcare settings. Today, we continue our journey towards excellence in nursing education, research, healthcare services and community development.
                </p>
            </div>
        </div>

        <hr class="border-slate-200">

        <!-- Section: Leadership Messages -->
        <div id="leadership" class="scroll-mt-24 space-y-8">
            <h3 class="text-2xl font-extrabold text-blue-950">Messages from Our Directors</h3>

            @forelse($messages as $msg)
            <!-- Message card -->
            <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm grid grid-cols-1 md:grid-cols-4 gap-6 items-start">
                <div class="md:col-span-1 text-center md:text-left">
                    <img src="{{ $msg->photo_url ?? 'https://images.unsplash.com/photo-1594824813573-246434de83fb?auto=format&fit=crop&w=300&q=80' }}" alt="{{ $msg->name }}" class="w-24 h-24 rounded-full object-cover mx-auto border-2 border-teal-500">
                    <h5 class="font-extrabold text-xs text-blue-950 mt-3">{{ $msg->name }}</h5>
                    <p class="text-[10px] text-slate-500 font-semibold uppercase">{{ $msg->designation }}</p>
                </div>
                <div class="md:col-span-3">
                    <h4 class="font-bold text-base text-blue-900 mb-2">Message to the Community</h4>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        "{{ $msg->message }}"
                    </p>
                </div>
            </div>
            @empty
            <div class="py-8 text-center text-xs text-slate-400">
                No leadership messages are currently posted.
            </div>
            @endforelse
        </div>

        <hr class="border-slate-200">

        <!-- Section: Affiliations & Approvals -->
        <div id="approvals" class="scroll-mt-24 space-y-6">
            <h3 class="text-2xl font-extrabold text-blue-950">Recognition & Approvals</h3>
            <p class="text-sm text-slate-600 leading-relaxed">
                MB College of Paramedical & Nursing Education is fully recognized and operates under legal mandates granted by state and federal healthcare registration boards.
            </p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-slate-50 p-5 rounded-xl border border-slate-200/60">
                    <h4 class="font-extrabold text-sm text-blue-900 mb-2">Indian Nursing Council</h4>
                    <p class="text-xs text-slate-500 mb-2">Approved regulatory licensing body of India.</p>
                    <span class="text-xs font-bold text-teal-600">INC Letter: 18-27/3798 INC</span>
                </div>
                <div class="bg-slate-50 p-5 rounded-xl border border-slate-200/60">
                    <h4 class="font-extrabold text-sm text-blue-900 mb-2">State Nursing Council</h4>
                    <p class="text-xs text-slate-500 mb-2">Recognized under Rajasthan Nursing Council.</p>
                    <span class="text-xs font-bold text-teal-600">Reg No: RNC/402-2012</span>
                </div>
                <div class="bg-slate-50 p-5 rounded-xl border border-slate-200/60">
                    <h4 class="font-extrabold text-sm text-blue-900 mb-2">University Affiliation</h4>
                    <p class="text-xs text-slate-500 mb-2">Affiliated to Rajasthan University of Health Sciences.</p>
                    <span class="text-xs font-bold text-teal-600">RUHS Affiliation Code: RUHS-N-092</span>
                </div>
            </div>
            <div class="bg-amber-50 p-4 rounded-xl border border-amber-200 text-xs text-amber-900 flex items-start gap-2">
                <i data-lucide="shield-check" class="w-5 h-5 flex-shrink-0 text-amber-700"></i>
                <p>
                    <strong>State Government Approval:</strong> Granted via NOC Letter from Department of Medical & Health Services, Government of Rajasthan.
                </p>
            </div>
        </div>

        <hr class="border-slate-200">

        <!-- Section: Scanned Certificates Gallery -->
        <div id="certificates" class="scroll-mt-24 space-y-6" x-data="{ openCert: null }">
            <h3 class="text-2xl font-extrabold text-blue-950">Documents & Affiliation Certificates</h3>
            <p class="text-sm text-slate-600 mb-4">Click on any certificate to view details and registration references.</p>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <!-- Cert 1 -->
                <button @click="openCert = 'inc'" class="p-3 bg-white border border-slate-200 rounded-xl hover:shadow-md transition text-left group">
                    <div class="h-28 bg-slate-100 rounded-lg flex items-center justify-center mb-3 text-slate-400 group-hover:bg-slate-200 transition">
                        <i data-lucide="file-text" class="w-8 h-8"></i>
                    </div>
                    <h5 class="font-bold text-xs text-blue-950">INC Approval</h5>
                    <p class="text-[10px] text-slate-400">View Reference Code</p>
                </button>

                <!-- Cert 2 -->
                <button @click="openCert = 'rnc'" class="p-3 bg-white border border-slate-200 rounded-xl hover:shadow-md transition text-left group">
                    <div class="h-28 bg-slate-100 rounded-lg flex items-center justify-center mb-3 text-slate-400 group-hover:bg-slate-200 transition">
                        <i data-lucide="file-text" class="w-8 h-8"></i>
                    </div>
                    <h5 class="font-bold text-xs text-blue-950">RNC Recognition</h5>
                    <p class="text-[10px] text-slate-400">View RNC Letter</p>
                </button>

                <!-- Cert 3 -->
                <button @click="openCert = 'noc'" class="p-3 bg-white border border-slate-200 rounded-xl hover:shadow-md transition text-left group">
                    <div class="h-28 bg-slate-100 rounded-lg flex items-center justify-center mb-3 text-slate-400 group-hover:bg-slate-200 transition">
                        <i data-lucide="file-text" class="w-8 h-8"></i>
                    </div>
                    <h5 class="font-bold text-xs text-blue-950">Govt of Raj NOC</h5>
                    <p class="text-[10px] text-slate-400">View NOC Reference</p>
                </button>

                <!-- Cert 4 -->
                <button @click="openCert = 'ruhs'" class="p-3 bg-white border border-slate-200 rounded-xl hover:shadow-md transition text-left group">
                    <div class="h-28 bg-slate-100 rounded-lg flex items-center justify-center mb-3 text-slate-400 group-hover:bg-slate-200 transition">
                        <i data-lucide="file-text" class="w-8 h-8"></i>
                    </div>
                    <h5 class="font-bold text-xs text-blue-950">RUHS Affiliation</h5>
                    <p class="text-[10px] text-slate-400">Annual Renewal</p>
                </button>
            </div>

            <!-- Lightbox / Modal for certificates -->
            <div x-show="openCert !== null" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm" style="display: none;" @keydown.escape.window="openCert = null">
                <div class="bg-white rounded-2xl shadow-xl max-w-lg w-full overflow-hidden border border-slate-100" @click.away="openCert = null">
                    <!-- Modal Header -->
                    <div class="bg-blue-950 text-white px-6 py-4 flex justify-between items-center">
                        <h4 class="font-extrabold text-sm" x-text="openCert === 'inc' ? 'Indian Nursing Council Letter' : (openCert === 'rnc' ? 'Rajasthan Nursing Council Certificate' : (openCert === 'noc' ? 'Government NOC Approval' : 'RUHS Affiliation Certificate'))"></h4>
                        <button @click="openCert = null" class="text-slate-300 hover:text-white"><i data-lucide="x" class="w-5 h-5"></i></button>
                    </div>
                    <!-- Modal Body -->
                    <div class="p-6 space-y-4">
                        <div class="border-2 border-dashed border-slate-200 rounded-xl py-12 text-center bg-slate-50 text-slate-400">
                            <i data-lucide="award" class="w-12 h-12 mx-auto mb-2 text-slate-300"></i>
                            <span class="text-xs font-semibold block text-slate-600">Verification Certificate Reference</span>
                            <span class="text-[10px] text-slate-400" x-text="'Ref Code: ' + (openCert === 'inc' ? '18-27/3798 INC' : (openCert === 'rnc' ? 'RNC-REG-402-2012' : (openCert === 'noc' ? 'NOC-F5-15-MPH' : 'RUHS-AFFIL-2026')))"></span>
                        </div>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            This document verifies the college's compliance with infrastructure and pedagogical standards for the academic session 2026-27. For official copies, download the comprehensive <a href="{{ route('downloads') }}" class="text-blue-900 font-bold underline">College Prospectus</a>.
                        </p>
                    </div>
                    <!-- Modal Footer -->
                    <div class="bg-slate-50 px-6 py-3 text-right">
                        <button @click="openCert = null" class="px-4 py-2 bg-slate-200 text-slate-700 text-xs font-bold rounded-lg hover:bg-slate-300 transition">Close</button>
                    </div>
                </div>
            </div>

        </div>

    </div>

</div>
@endsection