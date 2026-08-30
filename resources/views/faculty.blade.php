@extends('layouts.app')

@section('title', 'Faculty & Staff | MB College of Nursing, Kota')

@section('content')
<!-- Page Header -->
<div class="bg-gradient-to-r from-blue-900 via-blue-800 to-teal-800 text-white py-16 md:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl md:text-5xl font-extrabold tracking-tight mb-2">Our Faculty Members</h2>
        <p class="text-slate-200 text-sm md:text-base max-w-xl">Meet our highly qualified academicians and clinical mentors dedicated to nurturing tomorrow's healthcare leaders.</p>
    </div>
</div>

<!-- Navigation Breadcrumbs -->
<div class="bg-slate-100 py-3 border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-xs text-slate-500 flex gap-2">
        <a href="{{ route('home') }}" class="hover:text-blue-900">Home</a>
        <span>/</span>
        <span class="font-semibold text-slate-700">Faculty & Staff</span>
    </div>
</div>

<!-- Main Section -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24 space-y-16">

    <!-- Staff-Student Ratio Highlight Banner -->
    <div class="bg-gradient-to-r from-teal-500 to-teal-600 rounded-2xl p-6 md:p-8 text-white flex flex-col md:flex-row justify-between items-center gap-6 shadow-md shadow-teal-500/10">
        <div>
            <h3 class="text-xl md:text-2xl font-extrabold mb-2">Individualized Academic Mentorship</h3>
            <p class="text-xs md:text-sm text-teal-50 leading-relaxed max-w-xl">
                We maintain an outstanding <strong>1:10 Teacher-to-Student Ratio</strong> (complying strictly with INC standards) to ensure every student receives targeted clinical coaching and academic guidance.
            </p>
        </div>
        <div class="bg-white/15 px-6 py-4 rounded-xl text-center border border-white/10 flex-shrink-0">
            <span class="block text-3xl font-black text-amber-300 leading-none">1 : 10</span>
            <span class="text-[10px] uppercase font-bold tracking-widest text-teal-100">Staff-Student Ratio</span>
        </div>
    </div>

    <!-- Administrative Heads -->
    <div class="space-y-6">
        <h3 class="text-xl md:text-2xl font-extrabold text-blue-950 flex items-center gap-2">
            <span class="w-1.5 h-6 bg-amber-400 rounded-full"></span>
            Administration & Leadership
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @forelse($adminHeads as $admin)
            <!-- Admin Card -->
            <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex flex-col md:flex-row gap-6 items-center md:items-start">
                <img src="{{ $admin->photo_url ?? 'https://images.unsplash.com/photo-1594824813573-246434de83fb?auto=format&fit=crop&w=300&q=80' }}" alt="{{ $admin->name }}" class="w-24 h-24 rounded-2xl object-cover border border-slate-200">
                <div class="space-y-1.5 text-center md:text-left">
                    <span class="inline-block bg-teal-100 text-teal-800 text-[10px] font-bold px-2 py-0.5 rounded">{{ $admin->designation }}</span>
                    <h4 class="font-extrabold text-lg text-blue-950">{{ $admin->name }}</h4>
                    <p class="text-xs font-semibold text-slate-500">{{ $admin->qualification }}</p>
                    <p class="text-xs text-slate-600"><strong>Experience:</strong> {{ $admin->experience_years }}+ Years</p>
                    @if($admin->extra_info)
                    <p class="text-xs text-slate-500"><strong>Info:</strong> {{ $admin->extra_info }}</p>
                    @endif
                </div>
            </div>
            @empty
            <div class="col-span-2 py-6 text-center text-xs text-slate-400">
                No administrators listed.
            </div>
            @endforelse
        </div>
    </div>

    <!-- HODs of Clinical Specializations -->
    <div class="space-y-6">
        <h3 class="text-xl md:text-2xl font-extrabold text-blue-950 flex items-center gap-2">
            <span class="w-1.5 h-6 bg-amber-400 rounded-full"></span>
            Heads of Department (HODs)
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($hods as $hod)
            <!-- HOD Card -->
            <div class="bg-white p-5 rounded-xl border border-slate-100 shadow-sm flex flex-col items-center text-center">
                @if($hod->photo_url)
                <img src="{{ $hod->photo_url }}" alt="{{ $hod->name }}" class="w-16 h-16 rounded-full object-cover mb-4 border border-slate-200">
                @else
                <div class="w-16 h-16 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mb-4">
                    <i data-lucide="user-round" class="w-8 h-8"></i>
                </div>
                @endif
                <h4 class="font-bold text-sm text-blue-950">{{ $hod->name }}</h4>
                <p class="text-[10px] text-teal-600 font-bold uppercase tracking-wider mb-2">{{ $hod->department }}</p>
                <p class="text-[11px] text-slate-500">{{ $hod->qualification }} | {{ $hod->experience_years }} Yrs Exp</p>
            </div>
            @empty
            <div class="col-span-4 py-8 text-center text-xs text-slate-400">
                No HOD records listed.
            </div>
            @endforelse
        </div>
    </div>

    <!-- Tutors & Clinical Instructors -->
    <div class="space-y-6">
        <h3 class="text-xl md:text-2xl font-extrabold text-blue-950 flex items-center gap-2">
            <span class="w-1.5 h-6 bg-amber-400 rounded-full"></span>
            Tutors & Clinical Instructors
        </h3>

        <div class="overflow-x-auto rounded-xl border border-slate-200">
            <table class="w-full text-left border-collapse text-xs md:text-sm">
                <thead>
                    <tr class="bg-slate-50 text-slate-700 font-semibold border-b border-slate-200">
                        <th class="p-4">Name</th>
                        <th class="p-4">Designation</th>
                        <th class="p-4">Qualification</th>
                        <th class="p-4">Specialization / Department</th>
                        <th class="p-4 text-center">Experience</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white text-slate-600">
                    @forelse($tutors as $tutor)
                    <tr>
                        <td class="p-4 font-bold text-blue-950 flex items-center gap-2">
                            @if($tutor->photo_url)
                            <img src="{{ $tutor->photo_url }}" class="w-8 h-8 rounded-full object-cover border border-slate-100">
                            @endif
                            <span>{{ $tutor->name }}</span>
                        </td>
                        <td class="p-4">{{ $tutor->designation }}</td>
                        <td class="p-4 font-semibold text-slate-800">{{ $tutor->qualification }}</td>
                        <td class="p-4 text-teal-700 font-semibold">{{ $tutor->department }}</td>
                        <td class="p-4 text-center">{{ $tutor->experience_years }} Years</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-4 text-center text-xs text-slate-400">No tutors or instructors listed.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection