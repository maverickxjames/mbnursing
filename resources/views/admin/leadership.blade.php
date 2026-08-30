@extends('admin.layouts.admin')

@section('title', 'Leadership Messages')

@section('content')
<div class="space-y-8" x-data="{ editingMessage: null }">

    <!-- Header -->
    <div>
        <h2 class="text-2xl font-extrabold text-slate-900 flex items-center gap-2">
            <i data-lucide="award" class="text-teal-600"></i>
            Leadership Messages
        </h2>
        <p class="text-xs text-slate-500 mt-1">Manage official messages from the Chairman, Director, and Principal displayed on the site.</p>
    </div>

    <!-- Dual Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

        <!-- Table List (8 Columns) -->
        <div class="lg:col-span-8 bg-white p-6 rounded-2xl border border-slate-200/60 shadow-sm space-y-4">
            <h3 class="font-extrabold text-slate-800 text-base border-b border-slate-100 pb-3 flex items-center gap-2">
                <i data-lucide="list" class="text-teal-600 w-5 h-5"></i>
                Official Message Logs
            </h3>

            <div class="overflow-x-auto rounded-xl border border-slate-200">
                <table class="w-full text-left border-collapse text-xs md:text-sm">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-700 font-bold">
                            <th class="p-3">Leader</th>
                            <th class="p-3">Message Intro</th>
                            <th class="p-3 text-center">Order</th>
                            <th class="p-3 text-center">Status</th>
                            <th class="p-3 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white text-slate-600">
                        @foreach($messages as $msg)
                            <tr class="hover:bg-slate-50/40">
                                <td class="p-3 flex items-center gap-3">
                                    <img src="{{ $msg->photo_url ?? 'https://images.unsplash.com/photo-1594824813573-246434de83fb?auto=format&fit=crop&w=80&q=80' }}" class="w-10 h-10 rounded-lg object-cover border border-slate-200">
                                    <div>
                                        <div class="font-bold text-slate-800">{{ $msg->name }}</div>
                                        <div class="text-[10px] text-teal-600 font-bold uppercase tracking-wider">{{ $msg->designation }}</div>
                                    </div>
                                </td>
                                <td class="p-3">
                                    <div class="text-xs text-slate-600 line-clamp-2 max-w-[280px]">{{ $msg->message }}</div>
                                </td>
                                <td class="p-3 text-center font-semibold text-slate-700">{{ $msg->order }}</td>
                                <td class="p-3 text-center">
                                    <form action="{{ route('admin.leadership.toggle', $msg) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-2 py-0.5 rounded text-[10px] font-bold shadow-sm transition {{ $msg->is_active ? 'bg-teal-100 text-teal-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $msg->is_active ? 'Active' : 'Hidden' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="p-3 text-center flex items-center justify-center gap-2 mt-2">
                                    <button @click="editingMessage = { id: '{{ $msg->id }}', name: '{{ addslashes($msg->name) }}', designation: '{{ addslashes($msg->designation) }}', photo_url: '{{ $msg->photo_url }}', message: '{{ addslashes($msg->message) }}', order: '{{ $msg->order }}' }" class="p-1 hover:text-blue-900 transition" title="Edit">
                                        <i data-lucide="edit-2" class="w-4 h-4"></i>
                                    </button>
                                    <form action="{{ route('admin.leadership.destroy', $msg) }}" method="POST" class="inline" onsubmit="return confirm('Delete this leadership message?');">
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

        <!-- Form Panel (4 Columns) -->
        <div class="lg:col-span-4 bg-white p-6 rounded-2xl border border-slate-200/60 shadow-sm space-y-4 self-start">
            
            <!-- Add Form -->
            <div x-show="editingMessage === null">
                <h3 class="font-extrabold text-slate-800 text-base border-b border-slate-100 pb-3 flex items-center gap-2">
                    <i data-lucide="plus-circle" class="text-teal-600 w-5 h-5"></i>
                    Post New Message
                </h3>
                
                <form action="{{ route('admin.leadership.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs mt-4">
                    @csrf
                    <div>
                        <label class="block font-bold text-slate-600 mb-1.5">Leader Full Name *</label>
                        <input type="text" name="name" required class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-900" placeholder="e.g. Dr. Mary D'Souza">
                    </div>

                    <div>
                        <label class="block font-bold text-slate-600 mb-1.5">Designation / Role Title *</label>
                        <input type="text" name="designation" required class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-900" placeholder="e.g. Principal & Dean">
                    </div>

                    <div>
                        <label class="block font-bold text-slate-600 mb-1.5">Leader Photo Upload</label>
                        <input type="file" name="photo" class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-900 bg-slate-50">
                        <span class="block text-[10px] text-slate-400 mt-1">Supported formats: JPG, JPEG, PNG, WEBP (Max 2MB).</span>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-600 mb-1.5">Message Text *</label>
                        <textarea name="message" required rows="6" class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-900" placeholder="Welcome message contents..."></textarea>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-600 mb-1.5">Sort Order Index *</label>
                        <input type="number" name="order" required min="0" value="0" class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-900">
                    </div>

                    <button type="submit" class="w-full py-2.5 bg-blue-900 text-white font-bold rounded-lg hover:bg-blue-950 transition flex items-center justify-center gap-1.5 uppercase shadow-sm">
                        <i data-lucide="save" class="w-4 h-4"></i>
                        <span>Save Message</span>
                    </button>
                </form>
            </div>

            <!-- Edit Form -->
            <div x-show="editingMessage !== null" style="display: none;">
                <h3 class="font-extrabold text-slate-800 text-base border-b border-slate-100 pb-3 flex items-center justify-between">
                    <span class="flex items-center gap-2">
                        <i data-lucide="edit-3" class="text-amber-500 w-5 h-5"></i>
                        Edit Message
                    </span>
                    <button @click="editingMessage = null" class="text-slate-400 hover:text-slate-600">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </h3>
                
                <form :action="'{{ url('/admin/leadership') }}/' + editingMessage?.id" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs mt-4">
                    @csrf
                    @method('PUT')
                    
                    <div>
                        <label class="block font-bold text-slate-600 mb-1.5">Leader Full Name *</label>
                        <input type="text" name="name" required :value="editingMessage?.name" @input="editingMessage.name = $event.target.value" class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-900">
                    </div>

                    <div>
                        <label class="block font-bold text-slate-600 mb-1.5">Designation / Role Title *</label>
                        <input type="text" name="designation" required :value="editingMessage?.designation" @input="editingMessage.designation = $event.target.value" class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-900">
                    </div>

                    <div>
                        <label class="block font-bold text-slate-600 mb-1.5">Leader Photo Upload (Leave empty to keep current)</label>
                        <input type="file" name="photo" class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-900 bg-slate-50">
                        <span class="block text-[10px] text-slate-400 mt-1">Leave empty to preserve the existing portrait.</span>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-600 mb-1.5">Message Text *</label>
                        <textarea name="message" required rows="6" :value="editingMessage?.message" @input="editingMessage.message = $event.target.value" class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-900"></textarea>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-600 mb-1.5">Sort Order Index *</label>
                        <input type="number" name="order" required min="0" :value="editingMessage?.order" @input="editingMessage.order = $event.target.value" class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-900">
                    </div>

                    <div class="flex gap-2">
                        <button type="button" @click="editingMessage = null" class="flex-1 py-2 bg-slate-200 text-slate-700 font-bold rounded-lg hover:bg-slate-300 transition text-center">
                            Cancel
                        </button>
                        <button type="submit" class="flex-1 py-2 bg-blue-900 text-white font-bold rounded-lg hover:bg-blue-950 transition text-center shadow-sm">
                            Update Message
                        </button>
                    </div>
                </form>
            </div>

        </div>

    </div>

</div>
@endsection
