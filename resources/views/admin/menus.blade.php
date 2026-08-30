@extends('admin.layouts.admin')

@section('title', 'Menu Structures')

@section('content')
<div class="space-y-8" x-data="{ editingMenu: null }">

    <!-- Header -->
    <div>
        <h2 class="text-2xl font-extrabold text-slate-900 flex items-center gap-2">
            <i data-lucide="menu" class="text-teal-600"></i>
            Menu Management
        </h2>
        <p class="text-xs text-slate-500 mt-1">Configure parent headers and dropdown submenus for the main navigation bar.</p>
    </div>

    <!-- Dual Layout: Menu List & Creation Form -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

        <!-- Left Column: Menu Items Table (8 Columns) -->
        <div class="lg:col-span-8 bg-white p-6 rounded-2xl border border-slate-200/60 shadow-sm space-y-4">
            <h3 class="font-extrabold text-slate-800 text-base border-b border-slate-100 pb-3 flex items-center gap-2">
                <i data-lucide="list" class="text-teal-600 w-5 h-5"></i>
                Active Menu Structures
            </h3>

            <div class="overflow-x-auto rounded-xl border border-slate-200">
                <table class="w-full text-left border-collapse text-xs md:text-sm">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-700 font-bold">
                            <th class="p-3">Title</th>
                            <th class="p-3">URL Target</th>
                            <th class="p-3 text-center">Order</th>
                            <th class="p-3 text-center">Status</th>
                            <th class="p-3 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white text-slate-600">
                        @foreach($parentMenus as $parent)
                            <!-- Parent Menu Row -->
                            <tr class="bg-slate-50/60 font-semibold">
                                <td class="p-3 text-blue-950 flex items-center gap-1.5 font-bold">
                                    <i data-lucide="folder" class="w-4 h-4 text-amber-500"></i>
                                    <span>{{ $parent->name }}</span>
                                </td>
                                <td class="p-3 font-mono text-[11px] text-slate-500">{{ $parent->url ?? '-- Dropdown Parent --' }}</td>
                                <td class="p-3 text-center font-bold text-slate-700">{{ $parent->order }}</td>
                                <td class="p-3 text-center">
                                    <form action="{{ route('admin.menus.toggle', $parent) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-2 py-0.5 rounded text-[10px] font-bold shadow-sm transition {{ $parent->is_active ? 'bg-teal-100 text-teal-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $parent->is_active ? 'Active' : 'Hidden' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="p-3 text-center flex items-center justify-center gap-2">
                                    <button @click="editingMenu = { id: '{{ $parent->id }}', name: '{{ $parent->name }}', url: '{{ $parent->url }}', parent_id: '', order: '{{ $parent->order }}' }" class="p-1 hover:text-blue-900 transition" title="Edit">
                                        <i data-lucide="edit-2" class="w-4 h-4"></i>
                                    </button>
                                    <form action="{{ route('admin.menus.destroy', $parent) }}" method="POST" class="inline" onsubmit="return confirm('Deleting parent menus deletes all its nested submenus. Proceed?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1 hover:text-red-600 transition" title="Delete">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>

                            <!-- Nested Submenus Rows -->
                            @foreach($parent->children as $sub)
                                <tr class="hover:bg-slate-50/40 text-xs">
                                    <td class="p-3 pl-8 text-slate-700 flex items-center gap-1.5">
                                        <i data-lucide="corner-down-right" class="w-3.5 h-3.5 text-slate-400"></i>
                                        <span>{{ $sub->name }}</span>
                                    </td>
                                    <td class="p-3 font-mono text-[11px] text-slate-500">{{ $sub->url }}</td>
                                    <td class="p-3 text-center text-slate-500">{{ $sub->order }}</td>
                                    <td class="p-3 text-center">
                                        <form action="{{ route('admin.menus.toggle', $sub) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="px-2 py-0.5 rounded text-[10px] font-bold transition {{ $sub->is_active ? 'bg-teal-50 text-teal-700' : 'bg-red-50 text-red-700' }}">
                                                {{ $sub->is_active ? 'Active' : 'Hidden' }}
                                            </button>
                                        </form>
                                    </td>
                                    <td class="p-3 text-center flex items-center justify-center gap-2">
                                        <button @click="editingMenu = { id: '{{ $sub->id }}', name: '{{ $sub->name }}', url: '{{ $sub->url }}', parent_id: '{{ $parent->id }}', order: '{{ $sub->order }}' }" class="p-1 hover:text-blue-900 transition" title="Edit">
                                            <i data-lucide="edit-2" class="w-3.5 h-3.5"></i>
                                        </button>
                                        <form action="{{ route('admin.menus.destroy', $sub) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this submenu item?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1 hover:text-red-600 transition" title="Delete">
                                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Right Column: Form Panel (4 Columns) -->
        <div class="lg:col-span-4 bg-white p-6 rounded-2xl border border-slate-200/60 shadow-sm space-y-4 self-start">
            
            <!-- Add Form -->
            <div x-show="editingMenu === null">
                <h3 class="font-extrabold text-slate-800 text-base border-b border-slate-100 pb-3 flex items-center gap-2">
                    <i data-lucide="plus-circle" class="text-teal-600 w-5 h-5"></i>
                    Add Menu Item
                </h3>
                
                <form action="{{ route('admin.menus.store') }}" method="POST" class="space-y-4 text-xs mt-4">
                    @csrf
                    <div>
                        <label class="block font-bold text-slate-600 mb-1.5">Menu Name *</label>
                        <input type="text" name="name" required class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-900" placeholder="e.g. News & Info">
                    </div>

                    <div>
                        <label class="block font-bold text-slate-600 mb-1.5">URL Target</label>
                        <input type="text" name="url" class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-900" placeholder="e.g. /admissions or #dates">
                        <span class="block text-[10px] text-slate-400 mt-1">Leave empty to use as a dropdown parent.</span>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-600 mb-1.5">Parent Menu (for Submenus)</label>
                        <select name="parent_id" class="w-full px-3 py-2 border border-slate-200 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-blue-900">
                            <option value="">-- Main Level Header (No Parent) --</option>
                            @foreach($parentMenus as $parent)
                                <option value="{{ $parent->id }}">{{ $parent->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-600 mb-1.5">Sort Order Index *</label>
                        <input type="number" name="order" required min="0" value="0" class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-900">
                    </div>

                    <button type="submit" class="w-full py-2.5 bg-blue-900 text-white font-bold rounded-lg hover:bg-blue-950 transition flex items-center justify-center gap-1.5 uppercase shadow-sm">
                        <i data-lucide="save" class="w-4 h-4"></i>
                        <span>Save Menu Link</span>
                    </button>
                </form>
            </div>

            <!-- Edit Form -->
            <div x-show="editingMenu !== null" style="display: none;">
                <h3 class="font-extrabold text-slate-800 text-base border-b border-slate-100 pb-3 flex items-center justify-between">
                    <span class="flex items-center gap-2">
                        <i data-lucide="edit-3" class="text-amber-500 w-5 h-5"></i>
                        Edit Menu Item
                    </span>
                    <button @click="editingMenu = null" class="text-slate-400 hover:text-slate-600">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </h3>
                
                <form :action="'{{ url('/admin/menus') }}/' + editingMenu?.id" method="POST" class="space-y-4 text-xs mt-4">
                    @csrf
                    @method('PUT')
                    
                    <div>
                        <label class="block font-bold text-slate-600 mb-1.5">Menu Name *</label>
                        <input type="text" name="name" required :value="editingMenu?.name" @input="editingMenu.name = $event.target.value" class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-900">
                    </div>

                    <div>
                        <label class="block font-bold text-slate-600 mb-1.5">URL Target</label>
                        <input type="text" name="url" :value="editingMenu?.url" @input="editingMenu.url = $event.target.value" class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-900">
                    </div>

                    <div>
                        <label class="block font-bold text-slate-600 mb-1.5">Parent Menu</label>
                        <select name="parent_id" :value="editingMenu?.parent_id" @change="editingMenu.parent_id = $event.target.value" class="w-full px-3 py-2 border border-slate-200 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-blue-900">
                            <option value="">-- Main Level Header (No Parent) --</option>
                            @foreach($parentMenus as $parent)
                                <option value="{{ $parent->id }}">{{ $parent->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-600 mb-1.5">Sort Order Index *</label>
                        <input type="number" name="order" required min="0" :value="editingMenu?.order" @input="editingMenu.order = $event.target.value" class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-900">
                    </div>

                    <div class="flex gap-2">
                        <button type="button" @click="editingMenu = null" class="flex-1 py-2 bg-slate-200 text-slate-700 font-bold rounded-lg hover:bg-slate-300 transition text-center">
                            Cancel
                        </button>
                        <button type="submit" class="flex-1 py-2 bg-blue-900 text-white font-bold rounded-lg hover:bg-blue-950 transition text-center shadow-sm">
                            Update Link
                        </button>
                    </div>
                </form>
            </div>

        </div>

    </div>

</div>
@endsection
