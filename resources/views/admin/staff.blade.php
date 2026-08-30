@extends('admin.layouts.admin')

@section('title', 'Faculty Members')

@section('content')
<div class="space-y-8" x-data="{ editingStaff: null }">

    <!-- Header -->
    <div>
        <h2 class="text-2xl font-extrabold text-slate-900 flex items-center gap-2">
            <i data-lucide="users" class="text-teal-600"></i>
            Faculty Management
        </h2>
        <p class="text-xs text-slate-500 mt-1">Manage the teacher and clinical instructor records displayed on the public Faculty directory page.</p>
    </div>

    <!-- Dual Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

        <!-- Table List (8 Columns) -->
        <div class="lg:col-span-8 bg-white p-6 rounded-2xl border border-slate-200/60 shadow-sm space-y-4">
            <h3 class="font-extrabold text-slate-800 text-base border-b border-slate-100 pb-3 flex items-center gap-2">
                <i data-lucide="list" class="text-teal-600 w-5 h-5"></i>
                Faculty Directory List
            </h3>

            <div class="overflow-x-auto rounded-xl border border-slate-200">
                <table class="w-full text-left border-collapse text-xs md:text-sm">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-700 font-bold">
                            <th class="p-3">Faculty Details</th>
                            <th class="p-3">Qualifications / Department</th>
                            <th class="p-3">Category</th>
                            <th class="p-3 text-center">Status</th>
                            <th class="p-3 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white text-slate-600">
                        @foreach($staffMembers as $staff)
                            <tr class="hover:bg-slate-50/40">
                                <td class="p-3 flex items-center gap-3">
                                    @if($staff->photo_url)
                                        <img src="{{ $staff->photo_url }}" class="w-10 h-10 rounded-lg object-cover border border-slate-200">
                                    @else
                                        <div class="w-10 h-10 rounded-lg bg-slate-100 flex items-center justify-center border border-slate-200 text-slate-400">
                                            <i data-lucide="user" class="w-5 h-5"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <div class="font-bold text-slate-800">{{ $staff->name }}</div>
                                        <div class="text-[10px] text-slate-500 font-semibold">{{ $staff->designation }}</div>
                                    </div>
                                </td>
                                <td class="p-3">
                                    <div class="font-semibold text-slate-800">{{ $staff->qualification }}</div>
                                    <div class="text-[10px] text-teal-700 font-bold uppercase tracking-wider">{{ $staff->department }}</div>
                                    <div class="text-[10px] text-slate-400">Experience: {{ $staff->experience_years }} Years</div>
                                </td>
                                <td class="p-3">
                                    @if($staff->type === 'admin_head')
                                        <span class="bg-blue-100 text-blue-800 text-[10px] font-bold px-2 py-0.5 rounded uppercase">Administration</span>
                                    @elseif($staff->type === 'hod')
                                        <span class="bg-purple-100 text-purple-800 text-[10px] font-bold px-2 py-0.5 rounded uppercase">HOD</span>
                                    @else
                                        <span class="bg-teal-100 text-teal-800 text-[10px] font-bold px-2 py-0.5 rounded uppercase">Tutor</span>
                                    @endif
                                </td>
                                <td class="p-3 text-center">
                                    <form action="{{ route('admin.staff.toggle', $staff) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-2 py-0.5 rounded text-[10px] font-bold shadow-sm transition {{ $staff->is_active ? 'bg-teal-100 text-teal-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $staff->is_active ? 'Active' : 'Hidden' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="p-3 text-center flex items-center justify-center gap-2 mt-2">
                                    <button @click="editingStaff = { id: '{{ $staff->id }}', name: '{{ addslashes($staff->name) }}', designation: '{{ addslashes($staff->designation) }}', qualification: '{{ addslashes($staff->qualification) }}', department: '{{ addslashes($staff->department) }}', experience_years: '{{ $staff->experience_years }}', photo_url: '{{ $staff->photo_url }}', type: '{{ $staff->type }}', extra_info: '{{ addslashes($staff->extra_info) }}', order: '{{ $staff->order }}' }" class="p-1 hover:text-blue-900 transition" title="Edit">
                                        <i data-lucide="edit-2" class="w-4 h-4"></i>
                                    </button>
                                    <form action="{{ route('admin.staff.destroy', $staff) }}" method="POST" class="inline" onsubmit="return confirm('Delete this faculty member?');">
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
            <div x-show="editingStaff === null">
                <h3 class="font-extrabold text-slate-800 text-base border-b border-slate-100 pb-3 flex items-center gap-2">
                    <i data-lucide="plus-circle" class="text-teal-600 w-5 h-5"></i>
                    Add Faculty Member
                </h3>
                
                <form action="{{ route('admin.staff.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs mt-4">
                    @csrf
                    <div>
                        <label class="block font-bold text-slate-600 mb-1.5">Full Name *</label>
                        <input type="text" name="name" required class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-900" placeholder="e.g. Dr. Mary D'Souza">
                    </div>

                    <div>
                        <label class="block font-bold text-slate-600 mb-1.5">Designation Title *</label>
                        <input type="text" name="designation" required class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-900" placeholder="e.g. Associate Professor">
                    </div>

                    <div>
                        <label class="block font-bold text-slate-600 mb-1.5">Academic Qualifications *</label>
                        <input type="text" name="qualification" required class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-900" placeholder="e.g. M.Sc. Nursing">
                    </div>

                    <div>
                        <label class="block font-bold text-slate-600 mb-1.5">Specialization / Department *</label>
                        <input type="text" name="department" required class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-900" placeholder="e.g. Child Health Nursing">
                    </div>

                    <div>
                        <label class="block font-bold text-slate-600 mb-1.5">Total Experience (Years) *</label>
                        <input type="number" name="experience_years" required min="0" value="0" class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-900">
                    </div>

                    <div>
                        <label class="block font-bold text-slate-600 mb-1.5">Staff Photo Upload</label>
                        <input type="file" name="photo" class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-900 bg-slate-50">
                        <span class="block text-[10px] text-slate-400 mt-1">Supported formats: JPG, JPEG, PNG, WEBP (Max 2MB).</span>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-600 mb-1.5">Category Type *</label>
                        <select name="type" required class="w-full px-3 py-2 border border-slate-200 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-blue-900">
                            <option value="tutor">Nursing Tutor / Instructor</option>
                            <option value="hod">Head of Department (HOD)</option>
                            <option value="admin_head">Administration & Dean</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-600 mb-1.5">Extra Info (e.g. research/publications)</label>
                        <input type="text" name="extra_info" class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-900" placeholder="e.g. 10+ publications">
                    </div>

                    <div>
                        <label class="block font-bold text-slate-600 mb-1.5">Sort Order Index *</label>
                        <input type="number" name="order" required min="0" value="0" class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-900">
                    </div>

                    <button type="submit" class="w-full py-2.5 bg-blue-900 text-white font-bold rounded-lg hover:bg-blue-950 transition flex items-center justify-center gap-1.5 uppercase shadow-sm">
                        <i data-lucide="save" class="w-4 h-4"></i>
                        <span>Save Faculty Member</span>
                    </button>
                </form>
            </div>

            <!-- Edit Form -->
            <div x-show="editingStaff !== null" style="display: none;">
                <h3 class="font-extrabold text-slate-800 text-base border-b border-slate-100 pb-3 flex items-center justify-between">
                    <span class="flex items-center gap-2">
                        <i data-lucide="edit-3" class="text-amber-500 w-5 h-5"></i>
                        Edit Faculty
                    </span>
                    <button @click="editingStaff = null" class="text-slate-400 hover:text-slate-600">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </h3>
                
                <form :action="'{{ url('/admin/staff') }}/' + editingStaff?.id" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs mt-4">
                    @csrf
                    @method('PUT')
                    
                    <div>
                        <label class="block font-bold text-slate-600 mb-1.5">Full Name *</label>
                        <input type="text" name="name" required :value="editingStaff?.name" @input="editingStaff.name = $event.target.value" class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-900">
                    </div>

                    <div>
                        <label class="block font-bold text-slate-600 mb-1.5">Designation Title *</label>
                        <input type="text" name="designation" required :value="editingStaff?.designation" @input="editingStaff.designation = $event.target.value" class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-900">
                    </div>

                    <div>
                        <label class="block font-bold text-slate-600 mb-1.5">Academic Qualifications *</label>
                        <input type="text" name="qualification" required :value="editingStaff?.qualification" @input="editingStaff.qualification = $event.target.value" class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-900">
                    </div>

                    <div>
                        <label class="block font-bold text-slate-600 mb-1.5">Specialization / Department *</label>
                        <input type="text" name="department" required :value="editingStaff?.department" @input="editingStaff.department = $event.target.value" class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-900">
                    </div>

                    <div>
                        <label class="block font-bold text-slate-600 mb-1.5">Total Experience (Years) *</label>
                        <input type="number" name="experience_years" required min="0" :value="editingStaff?.experience_years" @input="editingStaff.experience_years = $event.target.value" class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-900">
                    </div>

                    <div>
                        <label class="block font-bold text-slate-600 mb-1.5">Staff Photo Upload (Leave empty to keep current)</label>
                        <input type="file" name="photo" class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-900 bg-slate-50">
                        <span class="block text-[10px] text-slate-400 mt-1">Leave empty to preserve the existing picture.</span>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-600 mb-1.5">Category Type *</label>
                        <select name="type" required :value="editingStaff?.type" @change="editingStaff.type = $event.target.value" class="w-full px-3 py-2 border border-slate-200 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-blue-900">
                            <option value="tutor">Nursing Tutor / Instructor</option>
                            <option value="hod">Head of Department (HOD)</option>
                            <option value="admin_head">Administration & Dean</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-600 mb-1.5">Extra Info</label>
                        <input type="text" name="extra_info" :value="editingStaff?.extra_info" @input="editingStaff.extra_info = $event.target.value" class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-900">
                    </div>

                    <div>
                        <label class="block font-bold text-slate-600 mb-1.5">Sort Order Index *</label>
                        <input type="number" name="order" required min="0" :value="editingStaff?.order" @input="editingStaff.order = $event.target.value" class="w-full px-3 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-900">
                    </div>

                    <div class="flex gap-2">
                        <button type="button" @click="editingStaff = null" class="flex-1 py-2 bg-slate-200 text-slate-700 font-bold rounded-lg hover:bg-slate-300 transition text-center">
                            Cancel
                        </button>
                        <button type="submit" class="flex-1 py-2 bg-blue-900 text-white font-bold rounded-lg hover:bg-blue-950 transition text-center shadow-sm">
                            Update Faculty
                        </button>
                    </div>
                </form>
            </div>

        </div>

    </div>

</div>
@endsection
