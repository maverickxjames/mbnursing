@extends('admin.layouts.admin')

@section('title', 'Placements & Alumni Manager')
@section('header_title', 'Placements & Alumni Manager')

@section('content')
<div class="space-y-8" x-data="{ 
    activeTab: new URLSearchParams(window.location.search).get('tab') || 'settings',
    partnerModal: false,
    editPartner: null,
    alumniModal: false,
    editAlumni: null
}">

    <!-- Top Navigation Tabs & View Public Link -->
    <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-200 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center gap-2 overflow-x-auto pb-2 md:pb-0 scrollbar-none">
            <button @click="activeTab = 'settings'" :class="activeTab === 'settings' ? 'bg-blue-900 text-white font-bold shadow' : 'bg-slate-100 text-slate-600 hover:bg-slate-200 font-semibold'" class="px-4 py-2.5 rounded-xl text-xs flex items-center gap-2 transition whitespace-nowrap cursor-pointer">
                <i data-lucide="trending-up" class="w-4 h-4"></i>
                <span>Stats & Training Cell</span>
            </button>
            <button @click="activeTab = 'partners'" :class="activeTab === 'partners' ? 'bg-blue-900 text-white font-bold shadow' : 'bg-slate-100 text-slate-600 hover:bg-slate-200 font-semibold'" class="px-4 py-2.5 rounded-xl text-xs flex items-center gap-2 transition whitespace-nowrap cursor-pointer">
                <i data-lucide="briefcase" class="w-4 h-4"></i>
                <span>Recruiting Partners</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px] bg-white/20 font-bold">{{ $partners->count() }}</span>
            </button>
            <button @click="activeTab = 'alumni'" :class="activeTab === 'alumni' ? 'bg-blue-900 text-white font-bold shadow' : 'bg-slate-100 text-slate-600 hover:bg-slate-200 font-semibold'" class="px-4 py-2.5 rounded-xl text-xs flex items-center gap-2 transition whitespace-nowrap cursor-pointer">
                <i data-lucide="award" class="w-4 h-4"></i>
                <span>Alumni Success Stories</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px] bg-white/20 font-bold">{{ $alumni->count() }}</span>
            </button>
        </div>

        <a href="{{ route('placements') }}" target="_blank" class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold rounded-xl flex items-center gap-1.5 shadow transition shrink-0 self-start md:self-auto">
            <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
            <span>View Public Page</span>
        </a>
    </div>

    <!-- TAB 1: PLACEMENT STATS & GUIDANCE CELL -->
    <div x-show="activeTab === 'settings'" class="space-y-6" style="display: none;">
        <form action="{{ route('admin.placements.settings') }}" method="POST" class="bg-white rounded-2xl p-6 md:p-8 shadow-sm border border-slate-200 space-y-6">
            @csrf

            <div class="border-b border-slate-100 pb-4">
                <h3 class="text-lg font-extrabold text-blue-950 flex items-center gap-2">
                    <i data-lucide="bar-chart-3" class="w-5 h-5 text-teal-600"></i>
                    Placement Track Record & Salary Highlights
                </h3>
                <p class="text-xs text-slate-500 mt-1">Configure the main salary packages, placement rate percentage, and training cell services.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Page Header Title *</label>
                    <input type="text" name="header_title" value="{{ old('header_title', $settings->header_title) }}" required class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm font-semibold focus:ring-2 focus:ring-blue-900 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Cell Section Title *</label>
                    <input type="text" name="cell_title" value="{{ old('cell_title', $settings->cell_title) }}" required class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm font-semibold focus:ring-2 focus:ring-blue-900 focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Header Subtitle</label>
                <textarea name="header_subtitle" rows="2" class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-900 focus:outline-none">{{ old('header_subtitle', $settings->header_subtitle) }}</textarea>
            </div>

            <!-- 3 Stat Highlight Badges -->
            <div class="p-5 bg-slate-50 rounded-2xl border border-slate-200 space-y-4">
                <h4 class="font-extrabold text-xs text-blue-950 uppercase tracking-wider">Placement Record Key Figures</h4>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-white p-4 rounded-xl border border-slate-200 space-y-2">
                        <label class="block text-[11px] font-bold text-slate-600 uppercase">Stat 1 (Value) *</label>
                        <input type="text" name="stat1_value" value="{{ old('stat1_value', $settings->stat1_value) }}" required class="w-full px-3 py-1.5 border border-slate-200 rounded-lg text-xs font-bold text-blue-900 focus:ring-2 focus:ring-blue-900 focus:outline-none">
                        <label class="block text-[11px] font-bold text-slate-600 uppercase">Stat 1 Label *</label>
                        <input type="text" name="stat1_label" value="{{ old('stat1_label', $settings->stat1_label) }}" required class="w-full px-3 py-1.5 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none">
                    </div>
                    <div class="bg-white p-4 rounded-xl border border-slate-200 space-y-2">
                        <label class="block text-[11px] font-bold text-slate-600 uppercase">Stat 2 (Value) *</label>
                        <input type="text" name="stat2_value" value="{{ old('stat2_value', $settings->stat2_value) }}" required class="w-full px-3 py-1.5 border border-slate-200 rounded-lg text-xs font-bold text-blue-900 focus:ring-2 focus:ring-blue-900 focus:outline-none">
                        <label class="block text-[11px] font-bold text-slate-600 uppercase">Stat 2 Label *</label>
                        <input type="text" name="stat2_label" value="{{ old('stat2_label', $settings->stat2_label) }}" required class="w-full px-3 py-1.5 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none">
                    </div>
                    <div class="bg-white p-4 rounded-xl border border-slate-200 space-y-2">
                        <label class="block text-[11px] font-bold text-slate-600 uppercase">Stat 3 (Value) *</label>
                        <input type="text" name="stat3_value" value="{{ old('stat3_value', $settings->stat3_value) }}" required class="w-full px-3 py-1.5 border border-slate-200 rounded-lg text-xs font-bold text-teal-600 focus:ring-2 focus:ring-blue-900 focus:outline-none">
                        <label class="block text-[11px] font-bold text-slate-600 uppercase">Stat 3 Label *</label>
                        <input type="text" name="stat3_label" value="{{ old('stat3_label', $settings->stat3_label) }}" required class="w-full px-3 py-1.5 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none">
                    </div>
                </div>
            </div>

            <!-- Training & Guidance Cell Details -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Guidance Cell Paragraph 1</label>
                    <textarea name="cell_p1" rows="4" class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-900 focus:outline-none">{{ old('cell_p1', $settings->cell_p1) }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Guidance Cell Paragraph 2 (Overseas & NCLEX)</label>
                    <textarea name="cell_p2" rows="4" class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-900 focus:outline-none">{{ old('cell_p2', $settings->cell_p2) }}</textarea>
                </div>
            </div>

            <div class="p-5 bg-slate-50 rounded-2xl border border-slate-200 space-y-3">
                <label class="block text-xs font-bold text-blue-950 uppercase">Cell Services (One Service Per Line)</label>
                <textarea name="cell_services" rows="4" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg text-xs font-mono text-slate-700 focus:ring-2 focus:ring-blue-900 focus:outline-none">{{ old('cell_services', $settings->cell_services) }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Partners Section Title *</label>
                    <input type="text" name="partners_title" value="{{ old('partners_title', $settings->partners_title) }}" required class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm font-semibold focus:ring-2 focus:ring-blue-900 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Alumni Section Title *</label>
                    <input type="text" name="alumni_title" value="{{ old('alumni_title', $settings->alumni_title) }}" required class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm font-semibold focus:ring-2 focus:ring-blue-900 focus:outline-none">
                </div>
            </div>

            <!-- Save Button -->
            <div class="border-t border-slate-100 pt-5 flex justify-end">
                <button type="submit" class="px-6 py-2.5 bg-blue-900 hover:bg-blue-950 text-white text-xs font-bold rounded-xl shadow transition flex items-center gap-2">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    <span>Save Placement Settings</span>
                </button>
            </div>
        </form>
    </div>

    <!-- TAB 2: RECRUITMENT PARTNERS -->
    <div x-show="activeTab === 'partners'" class="space-y-6" style="display: none;">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-extrabold text-blue-950">Leading Recruitment Partners</h3>
                <p class="text-xs text-slate-500">Manage hospitals, healthcare groups, and corporate placement partners.</p>
            </div>
            <button @click="editPartner = null; partnerModal = true" class="px-4 py-2 bg-blue-900 hover:bg-blue-950 text-white text-xs font-bold rounded-xl shadow flex items-center gap-1.5 transition">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Add Partner</span>
            </button>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @forelse($partners as $partner)
            <div class="bg-white rounded-2xl border {{ $partner->is_active ? 'border-slate-200' : 'border-red-200 bg-red-50/20 opacity-70' }} shadow-sm p-5 flex flex-col justify-between space-y-3">
                <div class="flex items-center justify-between">
                    <h4 class="font-extrabold text-sm text-blue-950">{{ $partner->name }}</h4>
                    <form action="{{ route('admin.placements.partners.toggle', $partner) }}" method="POST">
                        @csrf
                        <button type="submit" class="px-1.5 py-0.5 rounded text-[9px] font-bold {{ $partner->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                            {{ $partner->is_active ? 'Active' : 'Disabled' }}
                        </button>
                    </form>
                </div>

                <div class="flex items-center justify-between border-t border-slate-100 pt-2 text-xs">
                    <span class="text-[10px] text-slate-400 font-bold">Order: {{ $partner->order }}</span>
                    <div class="flex items-center gap-1">
                        <button @click="editPartner = {{ $partner->toJson() }}; partnerModal = true" class="p-1 text-blue-900 hover:bg-blue-50 rounded" title="Edit">
                            <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                        </button>
                        <form action="{{ route('admin.placements.partners.destroy', $partner) }}" method="POST" onsubmit="return confirm('Delete this partner?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-1 text-red-600 hover:bg-red-50 rounded" title="Delete">
                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full py-12 text-center text-slate-400 bg-white rounded-2xl border border-dashed border-slate-200">
                <i data-lucide="briefcase" class="w-10 h-10 mx-auto mb-2 opacity-50"></i>
                <p class="text-sm font-semibold">No recruitment partners added yet.</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- TAB 3: ALUMNI SUCCESS STORIES -->
    <div x-show="activeTab === 'alumni'" class="space-y-6" style="display: none;">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-extrabold text-blue-950">Notable Alumni & Success Stories</h3>
                <p class="text-xs text-slate-500">Manage alumni testimonials, current designations, hospital postings, and feedback.</p>
            </div>
            <button @click="editAlumni = null; alumniModal = true" class="px-4 py-2 bg-blue-900 hover:bg-blue-950 text-white text-xs font-bold rounded-xl shadow flex items-center gap-1.5 transition">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Add Alumni Story</span>
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse($alumni as $alumnus)
            <div class="bg-white rounded-2xl border {{ $alumnus->is_active ? 'border-slate-200' : 'border-red-200 bg-red-50/20 opacity-70' }} shadow-sm p-6 flex flex-col justify-between space-y-4">
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            @if($alumnus->photo_url)
                            <img src="{{ $alumnus->photo_url }}" alt="{{ $alumnus->name }}" class="w-10 h-10 rounded-full object-cover border border-slate-200">
                            @else
                            <div class="w-10 h-10 rounded-full bg-blue-50 text-blue-900 font-bold text-xs flex items-center justify-center border border-blue-100">
                                {{ $alumnus->initials ?: 'AL' }}
                            </div>
                            @endif
                            <div>
                                <h4 class="font-extrabold text-sm text-blue-950">{{ $alumnus->name }}</h4>
                                <p class="text-[10px] text-slate-400 font-semibold">{{ $alumnus->batch_degree }}</p>
                            </div>
                        </div>

                        <form action="{{ route('admin.placements.alumni.toggle', $alumnus) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-2 py-0.5 rounded text-[10px] font-bold {{ $alumnus->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                                {{ $alumnus->is_active ? 'Active' : 'Disabled' }}
                            </button>
                        </form>
                    </div>

                    <p class="text-xs text-slate-500 italic leading-relaxed">
                        "{{ $alumnus->quote }}"
                    </p>
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-[10px] text-teal-700 font-bold uppercase">{{ $alumnus->current_role }}</span>
                    <div class="flex items-center gap-1">
                        <button @click="editAlumni = {{ $alumnus->toJson() }}; alumniModal = true" class="p-1.5 text-blue-900 hover:bg-blue-50 rounded-lg transition" title="Edit">
                            <i data-lucide="edit-3" class="w-4 h-4"></i>
                        </button>
                        <form action="{{ route('admin.placements.alumni.destroy', $alumnus) }}" method="POST" onsubmit="return confirm('Delete this alumni story?')">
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
                <i data-lucide="award" class="w-10 h-10 mx-auto mb-2 opacity-50"></i>
                <p class="text-sm font-semibold">No alumni stories added yet.</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- MODAL: RECRUITMENT PARTNER -->
    <div x-show="partnerModal" class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl space-y-5" @click.away="partnerModal = false">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-extrabold text-base text-blue-950" x-text="editPartner ? 'Edit Recruitment Partner' : 'Add Recruitment Partner'"></h3>
                <button @click="partnerModal = false" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>

            <form :action="editPartner ? '/admin/placements/partners/' + editPartner.id : '{{ route('admin.placements.partners.store') }}'" method="POST" class="space-y-4">
                @csrf
                <template x-if="editPartner">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Company / Hospital Name *</label>
                    <input type="text" name="name" :value="editPartner ? editPartner.name : ''" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs font-semibold focus:ring-2 focus:ring-blue-900 focus:outline-none" placeholder="e.g. Apollo Hospitals">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Display Order</label>
                    <input type="number" name="order" :value="editPartner ? editPartner.order : 0" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none">
                </div>

                <div class="flex items-center gap-2 pt-1">
                    <input type="checkbox" name="is_active" id="partner_is_active" value="1" :checked="!editPartner || editPartner.is_active" class="rounded text-blue-900 focus:ring-blue-900">
                    <label for="partner_is_active" class="text-xs font-bold text-slate-700">Display this partner on page</label>
                </div>

                <div class="border-t border-slate-100 pt-4 flex justify-end gap-3">
                    <button type="button" @click="partnerModal = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-lg transition">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-blue-900 hover:bg-blue-950 text-white text-xs font-bold rounded-lg shadow transition">Save Partner</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL: ALUMNI SUCCESS STORY -->
    <div x-show="alumniModal" class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl space-y-5" @click.away="alumniModal = false">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-extrabold text-base text-blue-950" x-text="editAlumni ? 'Edit Alumni Story' : 'Add Alumni Story'"></h3>
                <button @click="alumniModal = false" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>

            <form :action="editAlumni ? '/admin/placements/alumni/' + editAlumni.id : '{{ route('admin.placements.alumni.store') }}'" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <template x-if="editAlumni">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Alumni Name *</label>
                        <input type="text" name="name" :value="editAlumni ? editAlumni.name : ''" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs font-semibold focus:ring-2 focus:ring-blue-900 focus:outline-none" placeholder="e.g. Ms. Anjali Nair">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Batch / Class *</label>
                        <input type="text" name="batch_degree" :value="editAlumni ? editAlumni.batch_degree : ''" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs font-semibold focus:ring-2 focus:ring-blue-900 focus:outline-none" placeholder="e.g. B.Sc. Class of 2020">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Current Role / Hospital *</label>
                        <input type="text" name="current_role" :value="editAlumni ? editAlumni.current_role : ''" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs font-semibold focus:ring-2 focus:ring-blue-900 focus:outline-none" placeholder="e.g. Currently: Staff Nurse @ Apollo">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Order</label>
                        <input type="number" name="order" :value="editAlumni ? editAlumni.order : 0" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Testimonial Quote / Review *</label>
                    <textarea name="quote" rows="4" :value="editAlumni ? editAlumni.quote : ''" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none" placeholder="Feedback about clinical practice, faculty mentoring, and career growth..."></textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Alumni Photo (Optional)</label>
                    <input type="file" name="photo" accept="image/*" class="w-full text-xs text-slate-500 file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-900 file:text-white hover:file:bg-blue-950 cursor-pointer">
                </div>

                <div class="flex items-center gap-2 pt-1">
                    <input type="checkbox" name="is_active" id="alumni_is_active" value="1" :checked="!editAlumni || editAlumni.is_active" class="rounded text-blue-900 focus:ring-blue-900">
                    <label for="alumni_is_active" class="text-xs font-bold text-slate-700">Display this alumni testimonial on page</label>
                </div>

                <div class="border-t border-slate-100 pt-4 flex justify-end gap-3">
                    <button type="button" @click="alumniModal = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-lg transition">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-blue-900 hover:bg-blue-950 text-white text-xs font-bold rounded-lg shadow transition">Save Alumni Story</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
