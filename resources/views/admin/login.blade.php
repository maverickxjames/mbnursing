<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Administrator Login | MB College of Paramedical & Nursing Education</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;850&display=swap" rel="stylesheet">
    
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
<body class="flex flex-col items-center justify-center min-h-screen p-4 bg-slate-100 text-slate-800">

    <!-- Login Container -->
    <div class="max-w-md w-full bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden">
        
        <!-- Header -->
        <div class="bg-blue-950 text-white p-6 text-center space-y-3">
            <div class="flex items-stretch justify-center select-none text-white leading-none tracking-normal max-w-max mx-auto shadow">
                <!-- Green MB Block -->
                <div class="bg-[#72B143] px-3.5 flex items-center justify-center font-extrabold text-xl tracking-tighter rounded-l-md">
                    MB
                </div>
                <!-- Right double block -->
                <div class="flex flex-col text-left">
                    <!-- Orange Top Block -->
                    <div class="bg-[#D86B3F] py-1 px-2 font-extrabold text-[8px] uppercase tracking-wider">
                        College of Paramedical &
                    </div>
                    <!-- Blue Bottom Block -->
                    <div class="bg-[#285392] py-1 px-2 font-black text-[10px] uppercase tracking-wide rounded-br-md">
                        Nursing Education
                    </div>
                </div>
            </div>
            <h3 class="font-extrabold text-base tracking-wide uppercase text-slate-200 mt-2">Administrative Login</h3>
        </div>

        <!-- Body -->
        <div class="p-6 md:p-8 space-y-6">
            
            @if ($errors->any())
                <div class="p-4 bg-red-50 border-l-4 border-red-500 text-red-800 text-xs rounded-lg">
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(session('status'))
                <div class="p-4 bg-blue-50 border-l-4 border-blue-500 text-blue-800 text-xs rounded-lg">
                    {{ session('status') }}
                </div>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
                @csrf
                <!-- Email -->
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase">Admin Email Address *</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                            <i data-lucide="mail" class="w-4 h-4"></i>
                        </span>
                        <input type="email" name="email" required value="{{ old('email') }}" class="w-full pl-10 pr-4 py-2.5 border border-slate-200 rounded-lg text-xs md:text-sm focus:outline-none focus:ring-2 focus:ring-blue-900" placeholder="e.g. admin@mbnursing.org">
                    </div>
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase">Password *</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                            <i data-lucide="lock" class="w-4 h-4"></i>
                        </span>
                        <input type="password" name="password" required class="w-full pl-10 pr-4 py-2.5 border border-slate-200 rounded-lg text-xs md:text-sm focus:outline-none focus:ring-2 focus:ring-blue-900" placeholder="••••••••">
                    </div>
                </div>

                <!-- Remember Me -->
                <div class="flex items-center">
                    <input id="remember" type="checkbox" name="remember" class="h-4 w-4 text-blue-900 focus:ring-blue-900 border-slate-300 rounded">
                    <label for="remember" class="ml-2 block text-xs font-semibold text-slate-500">Remember session on this device</label>
                </div>

                <!-- Submit -->
                <button type="submit" class="w-full py-3 bg-gradient-to-r from-blue-900 to-blue-950 text-white font-bold rounded-lg text-xs hover:from-blue-950 hover:to-slate-900 transition shadow flex items-center justify-center gap-1.5 uppercase tracking-wider">
                    <i data-lucide="shield-check" class="w-4 h-4"></i>
                    <span>Secure Sign In</span>
                </button>
            </form>
        </div>

    </div>

    <!-- Info Box -->
    <div class="mt-6 text-center text-[10px] text-slate-400 space-y-1">
        <p>Protected by institutional session protocols.</p>
        <p class="font-semibold text-slate-500">Default users: super@mbnursing.org (pass: admin123) | staff@mbnursing.org (pass: staff123)</p>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
