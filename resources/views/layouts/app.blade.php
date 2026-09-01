<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-50">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'MB College of Paramedical & Nursing Education - Kota')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:ital,wght@0,400..700;1,400..700&family=Plus+Jakarta+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">

    <!-- Alpine.js (for simple interactions) -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Vite Styles & Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', 'Instrument Sans', sans-serif;
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
</head>

<body class="flex flex-col min-h-screen text-slate-800">

    <!-- Top Bar -->
    <div class="bg-blue-950 text-slate-100 text-xs py-2 px-4 border-b border-blue-900">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-2">
            <div class="flex flex-wrap justify-center md:justify-start items-center gap-4">
                <a href="tel:9694230330" class="flex items-center gap-1.5 hover:text-amber-400 transition">
                    <i data-lucide="phone" class="w-3.5 h-3.5 text-amber-400"></i>
                    <span>+91 96942 30330</span>
                </a>
                <a href="mailto:mbnursingkota@gmail.com" class="flex items-center gap-1.5 hover:text-amber-400 transition">
                    <i data-lucide="mail" class="w-3.5 h-3.5 text-amber-400"></i>
                    <span>mbnursingkota@gmail.com</span>
                </a>
                <span class="flex items-center gap-1.5">
                    <i data-lucide="clock" class="w-3.5 h-3.5 text-amber-400"></i>
                    <span>Office: 10:00 AM - 5:00 PM (Mon - Sat)</span>
                </span>
            </div>
            <div class="flex items-center gap-4">
                <span class="text-slate-300 hidden lg:inline">INC (18-27/3798) & RNC Approved College</span>
                <div class="flex items-center gap-3">
                    <a href="#" class="hover:text-amber-400 transition"><i data-lucide="facebook" class="w-4 h-4"></i></a>
                    <a href="#" class="hover:text-amber-400 transition"><i data-lucide="instagram" class="w-4 h-4"></i></a>
                    <a href="#" class="hover:text-amber-400 transition"><i data-lucide="youtube" class="w-4 h-4"></i></a>
                    <a href="#" class="hover:text-amber-400 transition"><i data-lucide="linkedin" class="w-4 h-4"></i></a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Header -->
    <header class="bg-white shadow-sm sticky top-0 z-40" x-data="{ mobileMenuOpen: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo & Brand Info matching user letterhead -->
                <a href="{{ route('home') }}" class="flex h-14 sm:h-16 items-stretch select-none text-white leading-none tracking-normal shadow hover:shadow-md transition">
                    <!-- Green MB Block -->
                    <div class="bg-[#72B143] px-3 sm:px-4 flex items-center justify-center font-extrabold text-xl sm:text-2xl tracking-tighter">
                        MB
                    </div>
                    <!-- Right double block -->
                    <div class="flex flex-col flex-1 min-w-[140px] sm:min-w-[180px]">
                        <!-- Orange Top Block -->
                        <div class="bg-[#D86B3F] flex-1 px-2.5 sm:px-3 flex items-center font-extrabold text-[9px] sm:text-[10px] text-white uppercase tracking-wider">
                            College of Paramedical &
                        </div>
                        <!-- Blue Bottom Block -->
                        <div class="bg-[#285392] flex-1 px-2.5 sm:px-3 flex items-center font-black text-[10px] sm:text-xs text-white uppercase tracking-wide">
                            Nursing Education
                        </div>
                    </div>
                </a>

                <!-- Desktop Navigation Menu -->
                <nav class="hidden xl:flex items-center gap-1.5" x-data="{ activeDropdown: null }">
                    @foreach($menus as $menu)
                    @if($menu->children->isNotEmpty())
                    <!-- Dropdown Menu Item (Hybrid Hover & Click) -->
                    <div class="relative py-1"
                        @mouseenter="activeDropdown = {{ $menu->id }}"
                        @mouseleave="activeDropdown = null"
                        @click.away="activeDropdown = null">
                        <button @click.stop="activeDropdown = activeDropdown === {{ $menu->id }} ? null : {{ $menu->id }}"
                            :class="activeDropdown === {{ $menu->id }} ? 'bg-blue-50 text-blue-900' : 'text-slate-600 hover:bg-slate-50 hover:text-blue-900'"
                            class="px-3 py-2 rounded-lg text-sm font-semibold transition flex items-center gap-1 focus:outline-none cursor-pointer">
                            <span>{{ $menu->name }}</span>
                            <i data-lucide="chevron-down" class="w-3.5 h-3.5 opacity-60"></i>
                        </button>
                        <!-- Dropdown panel -->
                        <div x-show="activeDropdown === {{ $menu->id }}"
                            x-transition:enter="transition ease-out duration-100"
                            x-transition:enter-start="opacity-0 scale-95"
                            x-transition:enter-end="opacity-100 scale-100"
                            class="absolute left-0 mt-1 w-52 bg-white border border-slate-100 rounded-xl shadow-lg py-2 z-50 text-xs text-slate-600"
                            style="display: none;">
                            @foreach($menu->children as $child)
                            <a href="{{ $child->url }}" class="block px-4 py-2.5 hover:bg-slate-50 hover:text-blue-900 transition font-semibold">{{ $child->name }}</a>
                            @endforeach
                        </div>
                    </div>
                    @else
                    <!-- Standard Menu Item -->
                    <a href="{{ $menu->url }}" class="px-3 py-2 rounded-lg text-sm font-semibold transition {{ request()->is(trim($menu->url, '/')) ? 'bg-blue-50 text-blue-900 font-bold' : 'text-slate-600 hover:bg-slate-50 hover:text-blue-900' }}">{{ $menu->name }}</a>
                    @endif
                    @endforeach
                    <a href="{{ route('contact') }}" class="ml-2 px-4 py-2 bg-gradient-to-r from-blue-900 to-teal-700 text-white rounded-lg text-sm font-bold shadow-md hover:from-blue-950 hover:to-teal-800 hover:shadow-lg transition">Contact Us</a>
                </nav>

                <!-- Mobile Menu Button -->
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="xl:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100 transition focus:outline-none" aria-label="Toggle Navigation Menu">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path x-show="mobileMenuOpen" style="display: none;" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Navigation Menu Dropdown -->
        <div x-show="mobileMenuOpen"
            x-transition:enter="transition ease-out duration-150"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-100"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="xl:hidden border-t border-slate-100 bg-white"
            style="display: none;">
            <div class="px-4 pt-2 pb-6 space-y-1 sm:px-6">
                @foreach($menus as $menu)
                @if($menu->children->isNotEmpty())
                <div x-data="{ open: false }" class="space-y-1">
                    <button @click="open = !open" class="w-full text-left flex justify-between items-center px-3 py-2.5 rounded-lg text-base font-semibold hover:bg-slate-50 text-slate-700">
                        <span>{{ $menu->name }}</span>
                        <i data-lucide="chevron-down" class="w-4 h-4 transition-transform duration-200" :class="open ? 'rotate-180' : ''"></i>
                    </button>
                    <div x-show="open" class="pl-4 space-y-1" style="display: none;">
                        @foreach($menu->children as $child)
                        <a href="{{ $child->url }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-500 hover:bg-slate-50 hover:text-blue-900">{{ $child->name }}</a>
                        @endforeach
                    </div>
                </div>
                @else
                <a href="{{ $menu->url }}" class="block px-3 py-2.5 rounded-lg text-base font-semibold hover:bg-slate-50 transition {{ request()->is(trim($menu->url, '/')) ? 'bg-blue-50 text-blue-900 font-bold' : 'text-slate-700' }}">{{ $menu->name }}</a>
                @endif
                @endforeach
                <a href="{{ route('contact') }}" class="block px-3 py-2.5 rounded-lg text-base font-semibold hover:bg-slate-50 transition {{ request()->routeIs('contact') ? 'bg-blue-50 text-blue-900 font-bold' : 'text-slate-700' }}">Contact Us</a>

                <div class="pt-4 flex flex-col gap-2">
                    <a href="{{ route('admissions') }}#apply" class="w-full text-center px-4 py-2.5 bg-blue-900 text-white rounded-lg font-bold shadow-md hover:bg-blue-950 transition">Apply Now</a>
                </div>
            </div>
        </div>
    </header>

    <!-- News / Announcement Ticker -->
    <div class="bg-teal-600 text-white py-2 px-4 shadow-inner relative overflow-hidden flex items-center">
        <div class="max-w-7xl mx-auto w-full flex items-center gap-4">
            <span class="flex-shrink-0 bg-amber-400 text-blue-950 text-xs font-extrabold uppercase px-2 py-1 rounded shadow-sm flex items-center gap-1 animate-pulse">
                <i data-lucide="bell" class="w-3.5 h-3.5"></i>
                Latest
            </span>
            <div class="overflow-hidden relative w-full h-5">
                <div class="absolute w-full h-full flex items-center justify-start animate-[marquee_25s_linear_infinite] whitespace-nowrap hover:[animation-play-state:paused] cursor-pointer">
                    @forelse($alerts as $alert)
                    <a href="{{ $alert->link ?? '#' }}" class="inline-block text-xs md:text-sm font-semibold tracking-wide mr-16 hover:text-amber-200 transition">
                        @if($alert->type === 'danger')
                        🚨 {{ $alert->text }}
                        @elseif($alert->type === 'warning')
                        ⚠️ {{ $alert->text }}
                        @else
                        📢 {{ $alert->text }}
                        @endif
                    </a>
                    @empty
                    <span class="inline-block text-xs md:text-sm font-semibold tracking-wide mr-16">
                        Welcome to MB College of Paramedical & Nursing Education. Admissions open for batch 2026-27!
                    </span>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Global Footer -->
    <footer class="bg-blue-950 text-slate-300 pt-16 pb-8 border-t-4 border-amber-400">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">

            <!-- Column 1: College Profile -->
            <div>
                <div class="flex items-stretch select-none text-white leading-none tracking-normal mb-5 shadow-sm">
                    <!-- Green MB Block -->
                    <div class="bg-[#72B143] px-3 flex items-center justify-center font-extrabold text-xl tracking-tighter">
                        MB
                    </div>
                    <!-- Right double block -->
                    <div class="flex flex-col">
                        <!-- Orange Top Block -->
                        <div class="bg-[#D86B3F] py-1 px-2 font-extrabold text-[8px] text-white uppercase tracking-wider">
                            College of Paramedical &
                        </div>
                        <!-- Blue Bottom Block -->
                        <div class="bg-[#285392] py-1 px-2 font-black text-[10px] text-white uppercase tracking-wide">
                            Nursing Education
                        </div>
                    </div>
                </div>
                <p class="text-xs leading-relaxed mb-6">
                    A premier healthcare educational institution established in 2012. Governed by Sumit Bal Vidhyalaya Shiksha Vikas Samiti, Mahaveer Nagar, Kota.
                </p>
                <div class="text-[11px] text-slate-400 space-y-1.5">
                    <p class="flex items-center gap-1.5"><i data-lucide="check-circle" class="w-3.5 h-3.5 text-teal-400"></i> INC Approved (No. 18-27/3798 INC)</p>
                    <p class="flex items-center gap-1.5"><i data-lucide="check-circle" class="w-3.5 h-3.5 text-teal-400"></i> State Govt NOC Approved</p>
                    <p class="flex items-center gap-1.5"><i data-lucide="check-circle" class="w-3.5 h-3.5 text-teal-400"></i> Affiliated to RUHS, Jaipur</p>
                </div>
            </div>

            <!-- Column 2: Quick Links -->
            <div>
                <h3 class="text-white font-bold text-base mb-5 pb-2 border-b border-blue-900 flex items-center gap-2">
                    <span class="w-1.5 h-3 bg-amber-400 rounded-sm"></span>
                    Quick Links
                </h3>
                <ul class="text-sm space-y-3">
                    <li><a href="{{ route('about') }}" class="hover:text-amber-400 hover:translate-x-1 transition-all inline-flex items-center gap-1">» About History & approvals</a></li>
                    <li><a href="{{ route('courses') }}" class="hover:text-amber-400 hover:translate-x-1 transition-all inline-flex items-center gap-1">» Courses & Curriculum</a></li>
                    <li><a href="{{ route('admissions') }}" class="hover:text-amber-400 hover:translate-x-1 transition-all inline-flex items-center gap-1">» Admission Eligibility & Fees</a></li>
                    <li><a href="{{ route('faculty') }}" class="hover:text-amber-400 hover:translate-x-1 transition-all inline-flex items-center gap-1">» Faculty Members & Ratio</a></li>
                    <li><a href="{{ route('clinical') }}" class="hover:text-amber-400 hover:translate-x-1 transition-all inline-flex items-center gap-1">» Clinical Postings & MOU</a></li>
                    <li><a href="{{ route('placements') }}" class="hover:text-amber-400 hover:translate-x-1 transition-all inline-flex items-center gap-1">» Recruitment & Alumni Success</a></li>
                    <li><a href="{{ route('downloads') }}" class="hover:text-amber-400 hover:translate-x-1 transition-all inline-flex items-center gap-1">» Prospectus & Downloads</a></li>
                </ul>
            </div>

            <!-- Column 3: Policy & Legal -->
            <div>
                <h3 class="text-white font-bold text-base mb-5 pb-2 border-b border-blue-900 flex items-center gap-2">
                    <span class="w-1.5 h-3 bg-amber-400 rounded-sm"></span>
                    Governance & Policies
                </h3>
                <ul class="text-sm space-y-3">
                    <li><a href="{{ route('policies', ['type' => 'anti-ragging']) }}" class="hover:text-amber-400 hover:translate-x-1 transition-all inline-flex items-center gap-1">» Anti-Ragging Policy</a></li>
                    <li><a href="{{ route('policies', ['type' => 'grievance']) }}" class="hover:text-amber-400 hover:translate-x-1 transition-all inline-flex items-center gap-1">» Grievance Committee</a></li>
                    <li><a href="{{ route('policies', ['type' => 'refund']) }}" class="hover:text-amber-400 hover:translate-x-1 transition-all inline-flex items-center gap-1">» Fee Refund Policy</a></li>
                    <li><a href="{{ route('policies', ['type' => 'privacy']) }}" class="hover:text-amber-400 hover:translate-x-1 transition-all inline-flex items-center gap-1">» Privacy Policy</a></li>
                    <li><a href="{{ route('policies', ['type' => 'terms']) }}" class="hover:text-amber-400 hover:translate-x-1 transition-all inline-flex items-center gap-1">» Terms & Conditions</a></li>
                    <li><a href="{{ route('about') }}#certificates" class="hover:text-amber-400 hover:translate-x-1 transition-all inline-flex items-center gap-1">» Affiliation Letters</a></li>
                </ul>
            </div>

            <!-- Column 4: Contact & Location -->
            <div>
                <h3 class="text-white font-bold text-base mb-5 pb-2 border-b border-blue-900 flex items-center gap-2">
                    <span class="w-1.5 h-3 bg-amber-400 rounded-sm"></span>
                    Reach Us
                </h3>
                <div class="text-sm space-y-4">
                    <p class="flex items-start gap-2.5">
                        <i data-lucide="map-pin" class="w-5 h-5 text-amber-400 flex-shrink-0 mt-0.5"></i>
                        <span>MB College of Paramedical & Nursing Education, Sector-B, Rangbari Road, Mahaveer Nagar-3, Kota (Raj.) 324005</span>
                    </p>
                    <p class="flex items-center gap-2.5">
                        <i data-lucide="phone-call" class="w-4 h-4 text-amber-400"></i>
                        <span>Admin Office: 9950480602 / 9694230330</span>
                    </p>
                    <p class="flex items-center gap-2.5">
                        <i data-lucide="mail-open" class="w-4 h-4 text-amber-400"></i>
                        <span>mbnursingkota@gmail.com</span>
                    </p>
                    <div class="mt-4 pt-4 border-t border-blue-900/60 flex flex-col gap-1">
                        <span class="text-xs text-slate-400">Google Maps Location:</span>
                        <a href="https://www.google.com/maps?q=25.137335864771533,75.8382852985362" target="_blank" class="text-xs text-amber-400 font-semibold hover:underline flex items-center gap-1">
                            <span>GPS: 25.1373° N, 75.8383° E</span>
                            <i data-lucide="external-link" class="w-3 h-3"></i>
                        </a>
                    </div>
                </div>
            </div>

        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-16 pt-8 border-t border-blue-900 text-center text-xs text-slate-400 flex flex-col md:flex-row justify-between items-center gap-4">
            <p>&copy; {{ date('Y') }} MB College of Paramedical & Nursing Education. All Rights Reserved. Society Reg. No. 286/80-81.</p>
            <div class="flex items-center gap-6">
                <a href="{{ route('policies', ['type' => 'privacy']) }}" class="hover:text-white transition">Privacy</a>
                <a href="{{ route('policies', ['type' => 'terms']) }}" class="hover:text-white transition">Terms</a>
                <a href="{{ route('policies', ['type' => 'refund']) }}" class="hover:text-white transition">Refunds</a>
            </div>
        </div>
    </footer>

    <!-- Initialize Lucide Icons -->
    <script>
        lucide.createIcons();
    </script>
</body>

</html>