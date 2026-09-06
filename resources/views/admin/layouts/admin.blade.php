<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Admin Dashboard') | MB College Admin</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;850&display=swap" rel="stylesheet">
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Vite Styles & Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>
<body class="flex flex-col min-h-screen text-slate-800 bg-slate-100" x-data="{ sidebarOpen: false }">

    <!-- Top Navigation Header -->
    <header class="bg-blue-950 text-white sticky top-0 z-30 shadow flex justify-between items-center h-16 px-6">
        <div class="flex items-center gap-3">
            <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden p-1.5 hover:bg-blue-900 rounded-lg transition">
                <i data-lucide="menu" class="w-5 h-5"></i>
            </button>
            <a href="{{ route('home') }}" class="font-extrabold text-sm tracking-tight flex items-center gap-2.5 hover:opacity-85 transition bg-white/10 px-2.5 py-1 rounded-xl">
                <img src="{{ asset('images/logo.png') }}" alt="MB Logo" class="h-8 w-auto object-contain bg-white rounded-lg p-0.5">
                <span class="text-xs font-bold tracking-wider">ADMIN PANEL</span>
            </a>
        </div>

        <div class="flex items-center gap-4">
            <!-- User Profile & Role Info -->
            <div class="hidden sm:flex flex-col items-end leading-none">
                <span class="text-sm font-bold text-slate-100">{{ Auth::user()->name }}</span>
                <span class="text-[10px] font-extrabold tracking-widest text-teal-400 uppercase mt-0.5">
                    @if(Auth::user()->isSuperAdmin())
                        Superadmin
                    @elseif(Auth::user()->isAdmin())
                        Admin Manager
                    @else
                        Staff Desk
                    @endif
                </span>
            </div>
            
            <!-- Logout Button -->
            <form action="{{ route('admin.logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="p-2 bg-blue-900 hover:bg-red-900 text-slate-200 hover:text-white rounded-lg transition flex items-center gap-1.5 text-xs font-bold shadow-inner">
                    <i data-lucide="log-out" class="w-4 h-4"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </header>

    <div class="flex-grow flex">
        <!-- Sidebar Navigation -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="w-64 bg-slate-900 text-slate-300 fixed lg:static inset-y-16 left-0 z-20 border-r border-slate-800 transition duration-300 transform lg:translate-x-0 flex flex-col justify-between flex-shrink-0">
            <div class="p-4 space-y-2">
                <span class="block text-[10px] font-extrabold tracking-widest text-slate-500 uppercase px-3 mb-2">Main Controls</span>
                
                <!-- Dashboard -->
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.dashboard') ? 'bg-blue-950 text-white border-l-4 border-teal-500' : 'hover:bg-slate-800 hover:text-white' }}">
                    <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                    <span>Dashboard</span>
                </a>

                <!-- Homepage Manager -->
                <a href="{{ route('admin.homepage') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.homepage*') ? 'bg-blue-950 text-white border-l-4 border-teal-500' : 'hover:bg-slate-800 hover:text-white' }}">
                    <i data-lucide="layout-template" class="w-4 h-4"></i>
                    <span>Homepage Manager</span>
                </a>

                <!-- Course & Fee Manager -->
                <a href="{{ route('admin.course') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.course*') ? 'bg-blue-950 text-white border-l-4 border-teal-500' : 'hover:bg-slate-800 hover:text-white' }}">
                    <i data-lucide="graduation-cap" class="w-4 h-4"></i>
                    <span>Course & Fee Manager</span>
                </a>

                <!-- Inquiries (Staff, Admin, Superadmin) -->
                <a href="{{ route('admin.inquiries.index') }}" class="flex items-center justify-between px-3 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.inquiries*') ? 'bg-blue-950 text-white border-l-4 border-teal-500' : 'hover:bg-slate-800 hover:text-white' }}">
                    <span class="flex items-center gap-2.5">
                        <i data-lucide="inbox" class="w-4 h-4"></i>
                        <span>Inquiries</span>
                    </span>
                    @php 
                        $pendingCount = \App\Models\Inquiry::where('status', 'pending')->count();
                    @endphp
                    @if($pendingCount > 0)
                        <span class="bg-amber-500 text-blue-950 font-bold text-[10px] px-2 py-0.5 rounded-full">{{ $pendingCount }}</span>
                    @endif
                </a>

                <!-- Alert/Ticker Toggles -->
                <a href="{{ route('admin.alerts.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.alerts*') ? 'bg-blue-950 text-white border-l-4 border-teal-500' : 'hover:bg-slate-800 hover:text-white' }}">
                    <i data-lucide="bell" class="w-4 h-4"></i>
                    <span>News Ticker Alerts</span>
                </a>

                @if(Auth::user()->isAdmin())
                    <span class="block text-[10px] font-extrabold tracking-widest text-slate-500 uppercase px-3 pt-6 mb-2">Campus & Clinical</span>

                    <!-- Faculty Staff Directory -->
                    <a href="{{ route('admin.staff.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.staff*') ? 'bg-blue-950 text-white border-l-4 border-teal-500' : 'hover:bg-slate-800 hover:text-white' }}">
                        <i data-lucide="users" class="w-4 h-4"></i>
                        <span>Faculty & Mentors</span>
                    </a>

                    <!-- Infrastructure & Labs -->
                    <a href="{{ route('admin.infrastructure') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.infrastructure*') ? 'bg-blue-950 text-white border-l-4 border-teal-500' : 'hover:bg-slate-800 hover:text-white' }}">
                        <i data-lucide="microscope" class="w-4 h-4"></i>
                        <span>Infrastructure & Labs</span>
                    </a>

                    <!-- Clinical Postings -->
                    <a href="{{ route('admin.clinical') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.clinical*') ? 'bg-blue-950 text-white border-l-4 border-teal-500' : 'hover:bg-slate-800 hover:text-white' }}">
                        <i data-lucide="building-2" class="w-4 h-4"></i>
                        <span>Clinical Training</span>
                    </a>

                    <!-- Placements & Success -->
                    <a href="{{ route('admin.placements') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.placements*') ? 'bg-blue-950 text-white border-l-4 border-teal-500' : 'hover:bg-slate-800 hover:text-white' }}">
                        <i data-lucide="trending-up" class="w-4 h-4"></i>
                        <span>Placements & Alumni</span>
                    </a>

                    <span class="block text-[10px] font-extrabold tracking-widest text-slate-500 uppercase px-3 pt-6 mb-2">Structure & Media</span>
                    
                    <!-- Menus (Admin, Superadmin) -->
                    <a href="{{ route('admin.menus.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.menus*') ? 'bg-blue-950 text-white border-l-4 border-teal-500' : 'hover:bg-slate-800 hover:text-white' }}">
                        <i data-lucide="menu" class="w-4 h-4"></i>
                        <span>Menu Structures</span>
                    </a>

                    <!-- Gallery (Admin, Superadmin) -->
                    <a href="{{ route('admin.gallery.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.gallery*') ? 'bg-blue-950 text-white border-l-4 border-teal-500' : 'hover:bg-slate-800 hover:text-white' }}">
                        <i data-lucide="image" class="w-4 h-4"></i>
                        <span>Gallery Photos</span>
                    </a>

                    <!-- Leadership Messages (Admin, Superadmin) -->
                    <a href="{{ route('admin.leadership.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.leadership*') ? 'bg-blue-950 text-white border-l-4 border-teal-500' : 'hover:bg-slate-800 hover:text-white' }}">
                        <i data-lucide="award" class="w-4 h-4"></i>
                        <span>Leadership Messages</span>
                    </a>
                @endif
            </div>

            <!-- Profile Widget -->
            <div class="p-4 border-t border-slate-800 bg-slate-950 text-xs flex items-center justify-between">
                <div>
                    <span class="block font-bold text-slate-200">System Connected</span>
                    <span class="text-slate-500">Local DB Status: OK</span>
                </div>
                <div class="w-2.5 h-2.5 bg-green-500 rounded-full animate-ping"></div>
            </div>
        </aside>

        <!-- Main Panel Content -->
        <main class="flex-grow p-6 sm:p-10 overflow-y-auto">
            
            <!-- Success/Status Banner Messages -->
            @if(session('success'))
                <div class="mb-6 p-4 bg-teal-50 border-l-4 border-teal-500 text-teal-800 text-xs md:text-sm font-semibold rounded shadow-sm flex items-center gap-2">
                    <i data-lucide="check-circle" class="w-4 h-4"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('status'))
                <div class="mb-6 p-4 bg-blue-50 border-l-4 border-blue-500 text-blue-800 text-xs md:text-sm font-semibold rounded shadow-sm">
                    {{ session('status') }}
                </div>
            @endif

            <!-- Errors alert block -->
            @if(isset($errors) && $errors->any())
                <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-800 text-xs rounded shadow-sm">
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- Initialize Lucide Icons -->
    <script>
        lucide.createIcons();
    </script>
</body>
</html>
