@extends('admin.layouts.admin')

@section('title', 'News Ticker Alerts')

@section('content')
<div class="space-y-8" x-data="{ editingAlert: null }">

    <!-- Header -->
    <div>
        <h2 class="text-2xl font-extrabold text-slate-900 flex items-center gap-2">
            <i data-lucide="bell" class="text-teal-600"></i>
            News Ticker Alerts
        </h2>
        <p class="text-xs text-slate-500 mt-1">Manage scrolling announcement messages that appear on the website banner.</p>
    </div>

    <!-- Dual Layout: List & Form -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

        <!-- Table List (8 Columns) -->
        <div class="lg:col-span-8 bg-white p-6 rounded-2xl border border-slate-200/60 shadow-sm space-y-4">
            <h3 class="font-extrabold text-slate-800 text-base border-b border-slate-100 pb-3 flex items-center gap-2">
                <i data-lucide="list" class="text-teal-600 w-5 h-5"></i>
                Marquee Ticker Announcements
            </h3>

            <div class="overflow-x-auto rounded-xl border border-slate-200">
                <table class="w-full text-left border-collapse text-xs md:text-sm">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-700 font-bold">
                            <th class="p-3">Announcement Text</th>
                            <th class="p-3">Type</th>
                            <th class="p-3 text-center">Status</th>
                            <th class="p-3 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white text-slate-600">
                        @foreach($alerts as $alert)
                            <tr class="hover:bg-slate-50/40">
                                <td class="p-3">
                                    <div class="font-bold text-slate-800">{{ $alert->text }}</div>
                                    @if($alert->link)
                                        <div class="text-[10px] text-slate-400 font-mono">Link: {{ $alert->link }}</div>
                                    @endif
                                </td>
                                <td class="p-3">
                                    @if($alert->type === 'danger')
                                        <span class="bg-red-100 text-red-800 text-[10px] font-bold px-2 py-0.5 rounded uppercase">Danger</span>
                                    @elseif($alert->type === 'warning')
                                        <span class="bg-amber-100 text-amber-800 text-[10px] font-bold px-2 py-0.5 rounded uppercase">Warning</span>
                                    @else
                                        <span class="bg-blue-100 text-blue-800 text-[10px] font-bold px-2 py-0.5 rounded uppercase">Info</span>
                                    @endif
                                </td>
                                <td class="p-3 text-center">
                                    <form action="{{ route('admin.alerts.toggle', $alert) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-2 py-0.5 rounded text-[10px] font-bold shadow-sm transition {{ $alert->is_active ? 'bg-teal-100 text-teal-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $alert->is_active ? 'Active' : 'Hidden' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="p-3 text-center flex items-center justify-center gap-2">
                                    <button @click="editingAlert = { id: '{{ $alert->id }}', text: '{{ addslashes($alert->text) }}', link: '{{ $alert->link }}', type: '{{ $alert->type }}' }" class="p-1 hover:text-blue-900 transition" title="Edit">
                                        <i data-lucide="edit-2" class="w-4 h-4"></i>
                                    </button>
                                    <form action="{{ route('admin.alerts.destroy', $alert) }}" method="POST" class="inline" onsubmit="return confirm('Delete this announcement ticker item?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1 hover:text-red-600 transition" title="Delete">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Form (4 Columns) -->
        <div class="lg:col-span-4 bg-white p-6 rounded-2xl border border-slate-200/60 shadow-sm space-y-4 self-start">
            
            <!-- Add Form -->
            <div x-show="editingAlert === null">
                <h3 class="font-extrabold text-slate-800 text-base border-b border-slate-100 pb-3 flex items-center gap-2">
                    <i data-lucide="plus-circle" class="text-teal-600 w-5 h-5"></i>
                    Post Announcement
                </h3>
                
                <form action="{{ route('admin.alerts.store') }}" method="POST" class="space-y-4 text-xs mt-4">
                    @csrf
                    <div>
                        <label class="block font-bold text-slate-600 mb-1.5">Announcement Text *</label>
                        <textarea name="text" required rows="3" class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-900" placeholder="Type scrolling banner text..."></textarea>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-600 mb-1.5">URL Target Redirect Link</label>
                        <input type="text" name="link" class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-900" placeholder="e.g. /admissions">
                    </div>

                    <div>
                        <label class="block font-bold text-slate-600 mb-1.5">Display Banner Theme *</label>
                        <select name="type" required class="w-full px-3 py-2 border border-slate-200 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-blue-900">
                            <option value="info">Info Theme (Teal/Blue)</option>
                            <option value="warning">Warning Theme (Amber/Gold)</option>
                            <option value="danger">Danger Theme (Red/Coral)</option>
                        </select>
                    </div>

                    <button type="submit" class="w-full py-2.5 bg-blue-900 text-white font-bold rounded-lg hover:bg-blue-950 transition flex items-center justify-center gap-1.5 uppercase shadow-sm">
                        <i data-lucide="send" class="w-4 h-4"></i>
                        <span>Publish Alert Ticker</span>
                    </button>
                </form>
            </div>

            <!-- Edit Form -->
            <div x-show="editingAlert !== null" style="display: none;">
                <h3 class="font-extrabold text-slate-800 text-base border-b border-slate-100 pb-3 flex items-center justify-between">
                    <span class="flex items-center gap-2">
                        <i data-lucide="edit-3" class="text-amber-500 w-5 h-5"></i>
                        Edit Alert
                    </span>
                    <button @click="editingAlert = null" class="text-slate-400 hover:text-slate-600">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </h3>
                
                <form :action="'{{ url('/admin/alerts') }}/' + editingAlert?.id" method="POST" class="space-y-4 text-xs mt-4">
                    @csrf
                    @method('PUT')
                    
                    <div>
                        <label class="block font-bold text-slate-600 mb-1.5">Announcement Text *</label>
                        <textarea name="text" required rows="3" :value="editingAlert?.text" @input="editingAlert.text = $event.target.value" class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-900"></textarea>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-600 mb-1.5">URL Target Redirect Link</label>
                        <input type="text" name="link" :value="editingAlert?.link" @input="editingAlert.link = $event.target.value" class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-900">
                    </div>

                    <div>
                        <label class="block font-bold text-slate-600 mb-1.5">Display Banner Theme *</label>
                        <select name="type" required :value="editingAlert?.type" @change="editingAlert.type = $event.target.value" class="w-full px-3 py-2 border border-slate-200 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-blue-900">
                            <option value="info">Info Theme (Teal/Blue)</option>
                            <option value="warning">Warning Theme (Amber/Gold)</option>
                            <option value="danger">Danger Theme (Red/Coral)</option>
                        </select>
                    </div>

                    <div class="flex gap-2">
                        <button type="button" @click="editingAlert = null" class="flex-1 py-2 bg-slate-200 text-slate-700 font-bold rounded-lg hover:bg-slate-300 transition text-center">
                            Cancel
                        </button>
                        <button type="submit" class="flex-1 py-2 bg-blue-900 text-white font-bold rounded-lg hover:bg-blue-950 transition text-center shadow-sm">
                            Update Alert
                        </button>
                    </div>
                </form>
            </div>

        </div>

    </div>

</div>
@endsection
