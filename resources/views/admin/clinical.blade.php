@extends('admin.layouts.admin')

@section('title', 'Clinical Training & Postings Manager')
@section('header_title', 'Clinical Training & Postings Manager')

@section('content')
<div class="space-y-8" x-data="{ 
    activeTab: new URLSearchParams(window.location.search).get('tab') || 'settings',
    partnerModal: false,
    editPartner: null,
    rotationModal: false,
    editRotation: null
}">

    <!-- Top Navigation Tabs & View Public Link -->
    <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-200 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center gap-2 overflow-x-auto pb-2 md:pb-0 scrollbar-none">
            <button @click="activeTab = 'settings'" :class="activeTab === 'settings' ? 'bg-blue-900 text-white font-bold shadow' : 'bg-slate-100 text-slate-600 hover:bg-slate-200 font-semibold'" class="px-4 py-2.5 rounded-xl text-xs flex items-center gap-2 transition whitespace-nowrap cursor-pointer">
                <i data-lucide="file-text" class="w-4 h-4"></i>
                <span>MOU & Regulatory Overview</span>
            </button>
            <button @click="activeTab = 'partners'" :class="activeTab === 'partners' ? 'bg-blue-900 text-white font-bold shadow' : 'bg-slate-100 text-slate-600 hover:bg-slate-200 font-semibold'" class="px-4 py-2.5 rounded-xl text-xs flex items-center gap-2 transition whitespace-nowrap cursor-pointer">
                <i data-lucide="building-2" class="w-4 h-4"></i>
                <span>Affiliated Hospitals</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px] bg-white/20 font-bold">{{ $partners->count() }}</span>
            </button>
            <button @click="activeTab = 'rotations'" :class="activeTab === 'rotations' ? 'bg-blue-900 text-white font-bold shadow' : 'bg-slate-100 text-slate-600 hover:bg-slate-200 font-semibold'" class="px-4 py-2.5 rounded-xl text-xs flex items-center gap-2 transition whitespace-nowrap cursor-pointer">
                <i data-lucide="calendar" class="w-4 h-4"></i>
                <span>Ward Rotation Schedule</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px] bg-white/20 font-bold">{{ $rotations->count() }}</span>
            </button>
        </div>

        <a href="{{ route('clinical') }}" target="_blank" class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold rounded-xl flex items-center gap-1.5 shadow transition shrink-0 self-start md:self-auto">
            <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
            <span>View Public Page</span>
        </a>
    </div>

    <!-- TAB 1: MOU & REGULATORY OVERVIEW -->
    <div x-show="activeTab === 'settings'" class="space-y-6" style="display: none;">
        <form action="{{ route('admin.clinical.settings') }}" method="POST" class="bg-white rounded-2xl p-6 md:p-8 shadow-sm border border-slate-200 space-y-6">
            @csrf

            <div class="border-b border-slate-100 pb-4">
                <h3 class="text-lg font-extrabold text-blue-950 flex items-center gap-2">
                    <i data-lucide="shield-check" class="w-5 h-5 text-teal-600"></i>
                    Clinical Training & MOU Overview Copy
                </h3>
                <p class="text-xs text-slate-500 mt-1">Manage official Indian Nursing Council mandated posting hours, MOU narrative, and key training highlights.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Page Header Title *</label>
                    <input type="text" name="header_title" value="{{ old('header_title', $settings->header_title) }}" required class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm font-semibold focus:ring-2 focus:ring-blue-900 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">MOU Section Title *</label>
                    <input type="text" name="mou_title" value="{{ old('mou_title', $settings->mou_title) }}" required class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm font-semibold focus:ring-2 focus:ring-blue-900 focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Header Subtitle</label>
                <textarea name="header_subtitle" rows="2" class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-900 focus:outline-none">{{ old('header_subtitle', $settings->header_subtitle) }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">MOU Narrative Paragraph 1</label>
                    <textarea name="mou_p1" rows="4" class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-900 focus:outline-none">{{ old('mou_p1', $settings->mou_p1) }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">MOU Narrative Paragraph 2</label>
                    <textarea name="mou_p2" rows="4" class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-900 focus:outline-none">{{ old('mou_p2', $settings->mou_p2) }}</textarea>
                </div>
            </div>

            <div class="p-5 bg-teal-50/70 rounded-2xl border border-teal-100 space-y-4">
                <div>
                    <label class="block text-xs font-bold text-teal-950 uppercase mb-1">INC Clinical Mandate Callout Box (Text)</label>
                    <textarea name="mou_mandate_text" rows="2" class="w-full px-3 py-2 bg-white border border-teal-200 rounded-lg text-xs text-slate-700 focus:ring-2 focus:ring-teal-700 focus:outline-none">{{ old('mou_mandate_text', $settings->mou_mandate_text) }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-teal-950 uppercase mb-1">Key Clinical Highlights (One Per Line)</label>
                    <textarea name="highlights" rows="4" class="w-full px-3 py-2 bg-white border border-teal-200 rounded-lg text-xs font-mono text-slate-700 focus:ring-2 focus:ring-teal-700 focus:outline-none">{{ old('highlights', $settings->highlights) }}</textarea>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Affiliated Partners Section Title *</label>
                    <input type="text" name="partners_title" value="{{ old('partners_title', $settings->partners_title) }}" required class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm font-semibold focus:ring-2 focus:ring-blue-900 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Rotation Schedule Section Title *</label>
                    <input type="text" name="rotations_title" value="{{ old('rotations_title', $settings->rotations_title) }}" required class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm font-semibold focus:ring-2 focus:ring-blue-900 focus:outline-none">
                </div>
            </div>

            <!-- Save Button -->
            <div class="border-t border-slate-100 pt-5 flex justify-end">
                <button type="submit" class="px-6 py-2.5 bg-blue-900 hover:bg-blue-950 text-white text-xs font-bold rounded-xl shadow transition flex items-center gap-2">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    <span>Save Clinical Overview</span>
                </button>
            </div>
        </form>
    </div>

    <!-- TAB 2: AFFILIATED HOSPITALS -->
    <div x-show="activeTab === 'partners'" class="space-y-6" style="display: none;">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-extrabold text-blue-950">Affiliated Clinical Posting Hospital Partners</h3>
                <p class="text-xs text-slate-500">Manage state government and multi-specialty teaching hospitals.</p>
            </div>
            <button @click="editPartner = null; partnerModal = true" class="px-4 py-2 bg-blue-900 hover:bg-blue-950 text-white text-xs font-bold rounded-xl shadow flex items-center gap-1.5 transition">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Add Hospital Partner</span>
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse($partners as $partner)
            <div class="bg-white rounded-2xl border {{ $partner->is_active ? 'border-slate-200' : 'border-red-200 bg-red-50/20 opacity-70' }} shadow-sm p-6 flex flex-col justify-between space-y-4">
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <div class="w-10 h-10 rounded-xl bg-teal-50 text-teal-800 flex items-center justify-center font-bold">
                            <i data-lucide="building-2" class="w-5 h-5"></i>
                        </div>
                        <form action="{{ route('admin.clinical.partners.toggle', $partner) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-2 py-0.5 rounded text-[10px] font-bold {{ $partner->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                                {{ $partner->is_active ? 'Active' : 'Disabled' }}
                            </button>
                        </form>
                    </div>

                    <h4 class="font-extrabold text-base text-blue-950">{{ $partner->name }}</h4>
                    <p class="text-xs text-slate-500 leading-relaxed">{{ $partner->description }}</p>

                    @if($partner->beds_info)
                    <div class="flex justify-between items-center text-xs font-semibold pt-2 border-t border-slate-50">
                        <span class="text-slate-400">Capacity:</span>
                        <span class="text-blue-900 font-extrabold">{{ $partner->beds_info }}</span>
                    </div>
                    @endif
                </div>

                <div class="flex items-center justify-between border-t border-slate-100 pt-3">
                    <span class="text-[10px] text-slate-400 font-bold">Order: {{ $partner->order }}</span>
                    <div class="flex items-center gap-1">
                        <button @click="editPartner = {{ $partner->toJson() }}; partnerModal = true" class="p-1.5 text-blue-900 hover:bg-blue-50 rounded-lg transition" title="Edit">
                            <i data-lucide="edit-3" class="w-4 h-4"></i>
                        </button>
                        <form action="{{ route('admin.clinical.partners.destroy', $partner) }}" method="POST" onsubmit="return confirm('Delete this hospital partner?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-1.5 text-red-600 hover:bg-red-50 rounded-lg transition" title="Delete">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full py-12 text-center text-slate-400 bg-white rounded-2xl border border-dashed border-slate-200">
                <i data-lucide="building-2" class="w-10 h-10 mx-auto mb-2 opacity-50"></i>
                <p class="text-sm font-semibold">No hospital partners added yet.</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- TAB 3: WARD ROTATION SCHEDULE -->
    <div x-show="activeTab === 'rotations'" class="space-y-6" style="display: none;">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-extrabold text-blue-950">Clinical Rotation Posting Structure</h3>
                <p class="text-xs text-slate-500">Manage year-by-year ward specializations, learning competencies, and mandated posting hours.</p>
            </div>
            <button @click="editRotation = null; rotationModal = true" class="px-4 py-2 bg-blue-900 hover:bg-blue-950 text-white text-xs font-bold rounded-xl shadow flex items-center gap-1.5 transition">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Add Rotation Row</span>
            </button>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <table class="w-full text-left border-collapse text-xs md:text-sm">
                <thead>
                    <tr class="bg-blue-950 text-white font-semibold">
                        <th class="p-4">Academic Year</th>
                        <th class="p-4">Specialization Ward</th>
                        <th class="p-4">Key Learning Objectives</th>
                        <th class="p-4 text-center">Posting Hours</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($rotations as $rotation)
                    <tr class="hover:bg-slate-50/60 transition {{ !$rotation->is_active ? 'opacity-60 bg-red-50/10' : '' }}">
                        <td class="p-4 font-bold text-blue-950 whitespace-nowrap">{{ $rotation->year_title }}</td>
                        <td class="p-4 font-semibold text-slate-800">{{ $rotation->ward_specialization }}</td>
                        <td class="p-4 text-slate-600 text-xs leading-relaxed">{{ $rotation->learning_objectives }}</td>
                        <td class="p-4 text-center font-extrabold text-teal-700 whitespace-nowrap">{{ $rotation->hours_required }}</td>
                        <td class="p-4">
                            <form action="{{ route('admin.clinical.rotations.toggle', $rotation) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-2 py-0.5 rounded text-[10px] font-bold {{ $rotation->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $rotation->is_active ? 'Active' : 'Disabled' }}
                                </button>
                            </form>
                        </td>
                        <td class="p-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1">
                                <button @click="editRotation = {{ $rotation->toJson() }}; rotationModal = true" class="p-1.5 text-blue-900 hover:bg-blue-50 rounded-lg transition" title="Edit">
                                    <i data-lucide="edit-3" class="w-4 h-4"></i>
                                </button>
                                <form action="{{ route('admin.clinical.rotations.destroy', $rotation) }}" method="POST" onsubmit="return confirm('Delete this rotation row?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 text-red-600 hover:bg-red-50 rounded-lg transition" title="Delete">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="p-8 text-center text-slate-400">No rotation structure rows configured yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL: PARTNER -->
    <div x-show="partnerModal" class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl space-y-5" @click.away="partnerModal = false">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-extrabold text-base text-blue-950" x-text="editPartner ? 'Edit Hospital Partner' : 'Add Hospital Partner'"></h3>
                <button @click="partnerModal = false" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>

            <form :action="editPartner ? '/admin/clinical/partners/' + editPartner.id : '{{ route('admin.clinical.partners.store') }}'" method="POST" class="space-y-4">
                @csrf
                <template x-if="editPartner">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Hospital Name *</label>
                    <input type="text" name="name" :value="editPartner ? editPartner.name : ''" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs font-semibold focus:ring-2 focus:ring-blue-900 focus:outline-none" placeholder="e.g. MBS Govt. General Hospital, Kota">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Bed Capacity</label>
                        <input type="text" name="beds_info" :value="editPartner ? editPartner.beds_info : ''" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none" placeholder="e.g. 1,000+ Beds">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Order</label>
                        <input type="number" name="order" :value="editPartner ? editPartner.order : 0" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Description *</label>
                    <textarea name="description" rows="3" :value="editPartner ? editPartner.description : ''" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none" placeholder="Premier state teaching medical center offering clinical rotations..."></textarea>
                </div>

                <div class="flex items-center gap-2 pt-1">
                    <input type="checkbox" name="is_active" id="partner_is_active" value="1" :checked="!editPartner || editPartner.is_active" class="rounded text-blue-900 focus:ring-blue-900">
                    <label for="partner_is_active" class="text-xs font-bold text-slate-700">Display this hospital partner on page</label>
                </div>

                <div class="border-t border-slate-100 pt-4 flex justify-end gap-3">
                    <button type="button" @click="partnerModal = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-lg transition">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-blue-900 hover:bg-blue-950 text-white text-xs font-bold rounded-lg shadow transition">Save Hospital Partner</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL: ROTATION ROW -->
    <div x-show="rotationModal" class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl space-y-5" @click.away="rotationModal = false">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-extrabold text-base text-blue-950" x-text="editRotation ? 'Edit Rotation Schedule' : 'Add Rotation Schedule'"></h3>
                <button @click="rotationModal = false" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>

            <form :action="editRotation ? '/admin/clinical/rotations/' + editRotation.id : '{{ route('admin.clinical.rotations.store') }}'" method="POST" class="space-y-4">
                @csrf
                <template x-if="editRotation">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Academic Year *</label>
                        <input type="text" name="year_title" :value="editRotation ? editRotation.year_title : ''" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs font-semibold focus:ring-2 focus:ring-blue-900 focus:outline-none" placeholder="e.g. Year 1">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Posting Hours *</label>
                        <input type="text" name="hours_required" :value="editRotation ? editRotation.hours_required : '450 Hours'" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs font-bold focus:ring-2 focus:ring-blue-900 focus:outline-none" placeholder="e.g. 450 Hours">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Specialization Ward *</label>
                    <input type="text" name="ward_specialization" :value="editRotation ? editRotation.ward_specialization : ''" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs font-semibold focus:ring-2 focus:ring-blue-900 focus:outline-none" placeholder="e.g. General Medical / Surgical Wards">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Key Learning Objectives *</label>
                    <textarea name="learning_objectives" rows="3" :value="editRotation ? editRotation.learning_objectives : ''" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none" placeholder="Patient hygiene, vital signs check, basic dressing..."></textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Order</label>
                    <input type="number" name="order" :value="editRotation ? editRotation.order : 0" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none">
                </div>

                <div class="flex items-center gap-2 pt-1">
                    <input type="checkbox" name="is_active" id="rotation_is_active" value="1" :checked="!editRotation || editRotation.is_active" class="rounded text-blue-900 focus:ring-blue-900">
                    <label for="rotation_is_active" class="text-xs font-bold text-slate-700">Display this rotation on schedule table</label>
                </div>

                <div class="border-t border-slate-100 pt-4 flex justify-end gap-3">
                    <button type="button" @click="rotationModal = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-lg transition">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-blue-900 hover:bg-blue-950 text-white text-xs font-bold rounded-lg shadow transition">Save Rotation</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
