@extends('admin.layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-8">
    
    <!-- Welcome Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h2 class="text-2xl font-extrabold text-slate-900 flex items-center gap-2">
                <i data-lucide="layout-dashboard" class="text-teal-600"></i>
                Dashboard Overview
            </h2>
            <p class="text-xs text-slate-500 mt-1">Summary metrics of the dynamic content loaded on MB College website.</p>
        </div>
        <div class="text-xs font-semibold text-slate-400 bg-white px-3 py-1.5 rounded-lg border border-slate-200 shadow-sm flex items-center gap-1.5">
            <i data-lucide="calendar" class="w-4 h-4 text-teal-600"></i>
            <span>Session: {{ date('Y') }}</span>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Card 1: Menus -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/60 shadow-sm flex items-center justify-between">
            <div class="space-y-1">
                <span class="text-xs text-slate-400 font-semibold uppercase">Total Menus</span>
                <span class="block text-2xl font-black text-slate-800">{{ $stats['total_menus'] }}</span>
                <span class="block text-[10px] text-teal-600 font-bold uppercase tracking-wider">Active: {{ $stats['active_menus'] }}</span>
            </div>
            <div class="p-3 bg-blue-50 text-blue-900 rounded-xl">
                <i data-lucide="menu" class="w-6 h-6"></i>
            </div>
        </div>

        <!-- Card 2: News Tickers -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/60 shadow-sm flex items-center justify-between">
            <div class="space-y-1">
                <span class="text-xs text-slate-400 font-semibold uppercase">News Alerts</span>
                <span class="block text-2xl font-black text-slate-800">{{ $stats['total_alerts'] }}</span>
                <span class="block text-[10px] text-teal-600 font-bold uppercase tracking-wider">Active: {{ $stats['active_alerts'] }}</span>
            </div>
            <div class="p-3 bg-amber-50 text-amber-900 rounded-xl">
                <i data-lucide="bell" class="w-6 h-6"></i>
            </div>
        </div>

        <!-- Card 3: Gallery Photos -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/60 shadow-sm flex items-center justify-between">
            <div class="space-y-1">
                <span class="text-xs text-slate-400 font-semibold uppercase">Gallery Items</span>
                <span class="block text-2xl font-black text-slate-800">{{ $stats['total_gallery'] }}</span>
                <span class="block text-[10px] text-teal-600 font-bold uppercase tracking-wider">Active: {{ $stats['active_gallery'] }}</span>
            </div>
            <div class="p-3 bg-teal-50 text-teal-900 rounded-xl">
                <i data-lucide="image" class="w-6 h-6"></i>
            </div>
        </div>

        <!-- Card 4: Pending Inquiries -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/60 shadow-sm flex items-center justify-between">
            <div class="space-y-1">
                <span class="text-xs text-slate-400 font-semibold uppercase">Inquiries Inbox</span>
                <span class="block text-2xl font-black text-slate-800">{{ $stats['total_inquiries'] }}</span>
                <span class="block text-[10px] text-red-600 font-bold uppercase tracking-wider">Pending: {{ $stats['pending_inquiries'] }}</span>
            </div>
            <div class="p-3 bg-red-50 text-red-900 rounded-xl">
                <i data-lucide="inbox" class="w-6 h-6"></i>
            </div>
        </div>
    </div>

    <!-- Dual Layout: Recent Inquiries & Quick Actions -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Recent Inquiries (8 Columns) -->
        <div class="lg:col-span-8 bg-white p-6 rounded-2xl border border-slate-200/60 shadow-sm space-y-4">
            <h3 class="font-extrabold text-slate-800 text-base border-b border-slate-100 pb-3 flex items-center gap-2">
                <i data-lucide="mails" class="text-teal-600 w-5 h-5"></i>
                Recent User Inquiries
            </h3>

            @if($recentInquiries->isEmpty())
                <div class="py-8 text-center text-xs text-slate-400">
                    <i data-lucide="inbox" class="w-8 h-8 mx-auto mb-2 text-slate-300"></i>
                    <span>No inquiries submitted yet.</span>
                </div>
            @else
                <div class="space-y-3">
                    @foreach($recentInquiries as $inquiry)
                        <div class="p-4 bg-slate-50 border border-slate-200/50 hover:border-slate-200 rounded-xl flex items-center justify-between gap-4">
                            <div class="space-y-1 max-w-[70%]">
                                <div class="flex items-center gap-2">
                                    <span class="font-bold text-xs md:text-sm text-slate-800">{{ $inquiry->name }}</span>
                                    <span class="text-[9px] font-bold text-slate-400">{{ $inquiry->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="text-xs text-slate-500 font-semibold">{{ $inquiry->subject }}</p>
                                <p class="text-[10px] text-slate-400 truncate">{{ $inquiry->message }}</p>
                            </div>
                            <div class="flex items-center gap-3">
                                @if($inquiry->status === 'pending')
                                    <span class="bg-red-100 text-red-800 text-[10px] font-bold px-2 py-0.5 rounded">Pending</span>
                                @elseif($inquiry->status === 'contacted')
                                    <span class="bg-blue-100 text-blue-800 text-[10px] font-bold px-2 py-0.5 rounded">Contacted</span>
                                @else
                                    <span class="bg-teal-100 text-teal-800 text-[10px] font-bold px-2 py-0.5 rounded">Resolved</span>
                                @endif
                                <a href="{{ route('admin.inquiries.index') }}" class="p-1 text-slate-400 hover:text-blue-900 transition">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Quick Actions Panel (4 Columns) -->
        <div class="lg:col-span-4 bg-white p-6 rounded-2xl border border-slate-200/60 shadow-sm space-y-4 self-start">
            <h3 class="font-extrabold text-slate-800 text-base border-b border-slate-100 pb-3 flex items-center gap-2">
                <i data-lucide="cog" class="text-amber-500 w-5 h-5"></i>
                Quick Actions
            </h3>
            
            <div class="flex flex-col gap-2.5 text-xs font-bold text-slate-600">
                <a href="{{ route('admin.alerts.index') }}" class="p-3 bg-slate-50 border border-slate-200/40 rounded-xl hover:bg-amber-50/20 hover:text-amber-900 transition flex items-center gap-2.5">
                    <i data-lucide="bell" class="w-4 h-4 text-amber-500"></i>
                    <span>Post New Ticker Alert</span>
                </a>
                
                @if(Auth::user()->isAdmin())
                    <a href="{{ route('admin.gallery.index') }}" class="p-3 bg-slate-50 border border-slate-200/40 rounded-xl hover:bg-teal-50/20 hover:text-teal-900 transition flex items-center gap-2.5">
                        <i data-lucide="image" class="w-4 h-4 text-teal-600"></i>
                        <span>Upload Gallery Photo</span>
                    </a>
                    <a href="{{ route('admin.menus.index') }}" class="p-3 bg-slate-50 border border-slate-200/40 rounded-xl hover:bg-blue-50/20 hover:text-blue-900 transition flex items-center gap-2.5">
                        <i data-lucide="menu" class="w-4 h-4 text-blue-900"></i>
                        <span>Configure Menus & Links</span>
                    </a>
                @endif
            </div>
        </div>

    </div>

</div>
@endsection
