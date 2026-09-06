@extends('admin.layouts.admin')

@section('title', 'Campus Infrastructure & Labs Manager')
@section('header_title', 'Campus Infrastructure & Labs Manager')

@section('content')
<div class="space-y-8" x-data="{ 
    activeTab: new URLSearchParams(window.location.search).get('tab') || 'settings',
    labModal: false,
    editLab: null,
    amenityModal: false,
    editAmenity: null
}">

    <!-- Top Navigation Tabs & View Public Link -->
    <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-200 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center gap-2 overflow-x-auto pb-2 md:pb-0 scrollbar-none">
            <button @click="activeTab = 'settings'" :class="activeTab === 'settings' ? 'bg-blue-900 text-white font-bold shadow' : 'bg-slate-100 text-slate-600 hover:bg-slate-200 font-semibold'" class="px-4 py-2.5 rounded-xl text-xs flex items-center gap-2 transition whitespace-nowrap cursor-pointer">
                <i data-lucide="building" class="w-4 h-4"></i>
                <span>Page & Library Settings</span>
            </button>
            <button @click="activeTab = 'labs'" :class="activeTab === 'labs' ? 'bg-blue-900 text-white font-bold shadow' : 'bg-slate-100 text-slate-600 hover:bg-slate-200 font-semibold'" class="px-4 py-2.5 rounded-xl text-xs flex items-center gap-2 transition whitespace-nowrap cursor-pointer">
                <i data-lucide="microscope" class="w-4 h-4"></i>
                <span>Advanced Labs</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px] bg-white/20 font-bold">{{ $labs->count() }}</span>
            </button>
            <button @click="activeTab = 'amenities'" :class="activeTab === 'amenities' ? 'bg-blue-900 text-white font-bold shadow' : 'bg-slate-100 text-slate-600 hover:bg-slate-200 font-semibold'" class="px-4 py-2.5 rounded-xl text-xs flex items-center gap-2 transition whitespace-nowrap cursor-pointer">
                <i data-lucide="home" class="w-4 h-4"></i>
                <span>Campus Amenities</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px] bg-white/20 font-bold">{{ $amenities->count() }}</span>
            </button>
        </div>

        <a href="{{ route('infrastructure') }}" target="_blank" class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold rounded-xl flex items-center gap-1.5 shadow transition shrink-0 self-start md:self-auto">
            <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
            <span>View Public Page</span>
        </a>
    </div>

    <!-- TAB 1: OVERVIEW & CENTRAL LIBRARY SETTINGS -->
    <div x-show="activeTab === 'settings'" class="space-y-6" style="display: none;">
        <form action="{{ route('admin.infrastructure.settings') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl p-6 md:p-8 shadow-sm border border-slate-200 space-y-6">
            @csrf

            <div class="border-b border-slate-100 pb-4">
                <h3 class="text-lg font-extrabold text-blue-950 flex items-center gap-2">
                    <i data-lucide="layout" class="w-5 h-5 text-teal-600"></i>
                    Page Header & Sections Intro
                </h3>
                <p class="text-xs text-slate-500 mt-1">Configure the main headings and descriptions displayed on the Infrastructure page.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Page Header Title *</label>
                    <input type="text" name="header_title" value="{{ old('header_title', $settings->header_title) }}" required class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm font-semibold focus:ring-2 focus:ring-blue-900 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Laboratories Section Title *</label>
                    <input type="text" name="labs_title" value="{{ old('labs_title', $settings->labs_title) }}" required class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm font-semibold focus:ring-2 focus:ring-blue-900 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Header Subtitle</label>
                    <textarea name="header_subtitle" rows="3" class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-900 focus:outline-none">{{ old('header_subtitle', $settings->header_subtitle) }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Laboratories Intro Description</label>
                    <textarea name="labs_description" rows="3" class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-900 focus:outline-none">{{ old('labs_description', $settings->labs_description) }}</textarea>
                </div>
            </div>

            <!-- Central Library Knowledge Center Section -->
            <div class="p-6 bg-slate-50 rounded-2xl border border-slate-200 space-y-5">
                <div class="border-b border-slate-200 pb-3">
                    <h4 class="font-extrabold text-sm text-blue-950 uppercase flex items-center gap-2">
                        <i data-lucide="book-open" class="w-4 h-4 text-teal-600"></i>
                        Central College Library Knowledge Hub
                    </h4>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Library Tagline</label>
                        <input type="text" name="library_tagline" value="{{ old('library_tagline', $settings->library_tagline) }}" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg text-xs font-semibold focus:ring-2 focus:ring-blue-900 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Library Title *</label>
                        <input type="text" name="library_title" value="{{ old('library_title', $settings->library_title) }}" required class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg text-xs font-semibold focus:ring-2 focus:ring-blue-900 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Library Detailed Description</label>
                    <textarea name="library_description" rows="3" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg text-xs text-slate-600 focus:ring-2 focus:ring-blue-900 focus:outline-none">{{ old('library_description', $settings->library_description) }}</textarea>
                </div>

                <!-- 3 Stat Badges -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-white p-4 rounded-xl border border-slate-200 space-y-2">
                        <label class="block text-[11px] font-bold text-slate-600 uppercase">Stat 1 (Count / Value) *</label>
                        <input type="text" name="library_stat1_value" value="{{ old('library_stat1_value', $settings->library_stat1_value) }}" required class="w-full px-3 py-1.5 border border-slate-200 rounded-lg text-xs font-bold focus:ring-2 focus:ring-blue-900 focus:outline-none">
                        <label class="block text-[11px] font-bold text-slate-600 uppercase">Stat 1 Label *</label>
                        <input type="text" name="library_stat1_label" value="{{ old('library_stat1_label', $settings->library_stat1_label) }}" required class="w-full px-3 py-1.5 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none">
                    </div>
                    <div class="bg-white p-4 rounded-xl border border-slate-200 space-y-2">
                        <label class="block text-[11px] font-bold text-slate-600 uppercase">Stat 2 (Count / Value) *</label>
                        <input type="text" name="library_stat2_value" value="{{ old('library_stat2_value', $settings->library_stat2_value) }}" required class="w-full px-3 py-1.5 border border-slate-200 rounded-lg text-xs font-bold focus:ring-2 focus:ring-blue-900 focus:outline-none">
                        <label class="block text-[11px] font-bold text-slate-600 uppercase">Stat 2 Label *</label>
                        <input type="text" name="library_stat2_label" value="{{ old('library_stat2_label', $settings->library_stat2_label) }}" required class="w-full px-3 py-1.5 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none">
                    </div>
                    <div class="bg-white p-4 rounded-xl border border-slate-200 space-y-2">
                        <label class="block text-[11px] font-bold text-slate-600 uppercase">Stat 3 (Count / Value) *</label>
                        <input type="text" name="library_stat3_value" value="{{ old('library_stat3_value', $settings->library_stat3_value) }}" required class="w-full px-3 py-1.5 border border-slate-200 rounded-lg text-xs font-bold focus:ring-2 focus:ring-blue-900 focus:outline-none">
                        <label class="block text-[11px] font-bold text-slate-600 uppercase">Stat 3 Label *</label>
                        <input type="text" name="library_stat3_label" value="{{ old('library_stat3_label', $settings->library_stat3_label) }}" required class="w-full px-3 py-1.5 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none">
                    </div>
                </div>

                <!-- Library Photo Upload -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Library Featured Photo</label>
                    @if($settings->library_image)
                    <div class="mb-3">
                        <img src="{{ $settings->library_image }}" alt="Current Library Photo" class="h-28 w-48 object-cover rounded-xl border border-slate-200">
                    </div>
                    @endif
                    <input type="file" name="library_image_file" accept="image/*" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-900 file:text-white hover:file:bg-blue-950 cursor-pointer">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Amenities Section Title *</label>
                <input type="text" name="amenities_title" value="{{ old('amenities_title', $settings->amenities_title) }}" required class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm font-semibold focus:ring-2 focus:ring-blue-900 focus:outline-none">
            </div>

            <!-- Save Button -->
            <div class="border-t border-slate-100 pt-5 flex justify-end">
                <button type="submit" class="px-6 py-2.5 bg-blue-900 hover:bg-blue-950 text-white text-xs font-bold rounded-xl shadow transition flex items-center gap-2">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    <span>Save Infrastructure Settings</span>
                </button>
            </div>
        </form>
    </div>

    <!-- TAB 2: ADVANCED NURSING LABORATORIES -->
    <div x-show="activeTab === 'labs'" class="space-y-6" style="display: none;">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-extrabold text-blue-950">Advanced Practical Laboratories</h3>
                <p class="text-xs text-slate-500">Manage labs, equipment details, capacity badges, and Lucide icon representations.</p>
            </div>
            <button @click="editLab = null; labModal = true" class="px-4 py-2 bg-blue-900 hover:bg-blue-950 text-white text-xs font-bold rounded-xl shadow flex items-center gap-1.5 transition">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Add Laboratory</span>
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($labs as $lab)
            <div class="bg-white rounded-2xl border {{ $lab->is_active ? 'border-slate-200' : 'border-red-200 bg-red-50/20 opacity-70' }} shadow-sm p-6 flex flex-col justify-between space-y-4">
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-900 flex items-center justify-center">
                            <i data-lucide="{{ $lab->icon ?: 'microscope' }}" class="w-5 h-5"></i>
                        </div>
                        <form action="{{ route('admin.infrastructure.labs.toggle', $lab) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-2 py-0.5 rounded text-[10px] font-bold {{ $lab->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                                {{ $lab->is_active ? 'Active' : 'Disabled' }}
                            </button>
                        </form>
                    </div>

                    <h4 class="font-extrabold text-base text-blue-950">{{ $lab->name }}</h4>
                    <p class="text-xs text-slate-600 leading-relaxed">{{ $lab->description }}</p>

                    @if($lab->capacity_badge)
                    <span class="inline-block text-[10px] bg-slate-100 px-2 py-0.5 rounded text-slate-600 font-semibold uppercase">{{ $lab->capacity_badge }}</span>
                    @endif
                </div>

                <div class="flex items-center justify-between border-t border-slate-100 pt-3">
                    <span class="text-[10px] text-slate-400 font-bold">Order: {{ $lab->order }}</span>
                    <div class="flex items-center gap-1">
                        <button @click="editLab = {{ $lab->toJson() }}; labModal = true" class="p-1.5 text-blue-900 hover:bg-blue-50 rounded-lg transition" title="Edit">
                            <i data-lucide="edit-3" class="w-4 h-4"></i>
                        </button>
                        <form action="{{ route('admin.infrastructure.labs.destroy', $lab) }}" method="POST" onsubmit="return confirm('Delete this laboratory?')">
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
                <i data-lucide="microscope" class="w-10 h-10 mx-auto mb-2 opacity-50"></i>
                <p class="text-sm font-semibold">No laboratories configured yet.</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- TAB 3: CAMPUS AMENITIES & FACILITIES -->
    <div x-show="activeTab === 'amenities'" class="space-y-6" style="display: none;">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-extrabold text-blue-950">Campus Amenities & Student Facilities</h3>
                <p class="text-xs text-slate-500">Manage hostel wings, bus transport fleet, smart classrooms, and cafeteria info.</p>
            </div>
            <button @click="editAmenity = null; amenityModal = true" class="px-4 py-2 bg-blue-900 hover:bg-blue-950 text-white text-xs font-bold rounded-xl shadow flex items-center gap-1.5 transition">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Add Amenity</span>
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($amenities as $amenity)
            <div class="bg-white rounded-2xl border {{ $amenity->is_active ? 'border-slate-200' : 'border-red-200 bg-red-50/20 opacity-70' }} shadow-sm p-6 flex flex-col justify-between space-y-4">
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <i data-lucide="{{ $amenity->icon ?: 'home' }}" class="w-6 h-6 text-teal-600"></i>
                        <form action="{{ route('admin.infrastructure.amenities.toggle', $amenity) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-2 py-0.5 rounded text-[10px] font-bold {{ $amenity->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                                {{ $amenity->is_active ? 'Active' : 'Disabled' }}
                            </button>
                        </form>
                    </div>

                    <h4 class="font-bold text-sm text-blue-950">{{ $amenity->title }}</h4>
                    <p class="text-xs text-slate-500 leading-relaxed">{{ $amenity->description }}</p>
                </div>

                <div class="flex items-center justify-between border-t border-slate-100 pt-3">
                    <span class="text-[10px] text-slate-400 font-bold">Order: {{ $amenity->order }}</span>
                    <div class="flex items-center gap-1">
                        <button @click="editAmenity = {{ $amenity->toJson() }}; amenityModal = true" class="p-1.5 text-blue-900 hover:bg-blue-50 rounded-lg transition" title="Edit">
                            <i data-lucide="edit-3" class="w-4 h-4"></i>
                        </button>
                        <form action="{{ route('admin.infrastructure.amenities.destroy', $amenity) }}" method="POST" onsubmit="return confirm('Delete this amenity?')">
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
                <i data-lucide="home" class="w-10 h-10 mx-auto mb-2 opacity-50"></i>
                <p class="text-sm font-semibold">No campus amenities added yet.</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- MODAL: LABORATORY -->
    <div x-show="labModal" class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl space-y-5" @click.away="labModal = false">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-extrabold text-base text-blue-950" x-text="editLab ? 'Edit Laboratory' : 'Add Laboratory'"></h3>
                <button @click="labModal = false" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>

            <form :action="editLab ? '/admin/infrastructure/labs/' + editLab.id : '{{ route('admin.infrastructure.labs.store') }}'" method="POST" class="space-y-4">
                @csrf
                <template x-if="editLab">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Lab Name *</label>
                    <input type="text" name="name" :value="editLab ? editLab.name : ''" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs font-semibold focus:ring-2 focus:ring-blue-900 focus:outline-none" placeholder="e.g. Nursing Foundations Lab">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Capacity Badge</label>
                        <input type="text" name="capacity_badge" :value="editLab ? editLab.capacity_badge : ''" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none" placeholder="e.g. Capacity: 30 Students">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Lucide Icon Name</label>
                        <input type="text" name="icon" :value="editLab ? editLab.icon : 'microscope'" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none" placeholder="e.g. heart-pulse, baby, microscope">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Description & Training Equipment *</label>
                    <textarea name="description" rows="4" :value="editLab ? editLab.description : ''" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none" placeholder="Details about CPR manikins, models, and practical simulators..."></textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Order</label>
                    <input type="number" name="order" :value="editLab ? editLab.order : 0" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none">
                </div>

                <div class="flex items-center gap-2 pt-1">
                    <input type="checkbox" name="is_active" id="lab_is_active" value="1" :checked="!editLab || editLab.is_active" class="rounded text-blue-900 focus:ring-blue-900">
                    <label for="lab_is_active" class="text-xs font-bold text-slate-700">Display this laboratory on page</label>
                </div>

                <div class="border-t border-slate-100 pt-4 flex justify-end gap-3">
                    <button type="button" @click="labModal = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-lg transition">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-blue-900 hover:bg-blue-950 text-white text-xs font-bold rounded-lg shadow transition">Save Laboratory</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL: AMENITY -->
    <div x-show="amenityModal" class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl space-y-5" @click.away="amenityModal = false">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-extrabold text-base text-blue-950" x-text="editAmenity ? 'Edit Campus Amenity' : 'Add Campus Amenity'"></h3>
                <button @click="amenityModal = false" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>

            <form :action="editAmenity ? '/admin/infrastructure/amenities/' + editAmenity.id : '{{ route('admin.infrastructure.amenities.store') }}'" method="POST" class="space-y-4">
                @csrf
                <template x-if="editAmenity">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div class="grid grid-cols-3 gap-4">
                    <div class="col-span-2">
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Amenity Title *</label>
                        <input type="text" name="title" :value="editAmenity ? editAmenity.title : ''" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs font-semibold focus:ring-2 focus:ring-blue-900 focus:outline-none" placeholder="e.g. Hostel Accommodations">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Lucide Icon</label>
                        <input type="text" name="icon" :value="editAmenity ? editAmenity.icon : 'home'" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none" placeholder="e.g. home, bus, laptop, coffee">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Description *</label>
                    <textarea name="description" rows="3" :value="editAmenity ? editAmenity.description : ''" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none" placeholder="Details about capacity, safety, 24/7 security, WiFi..."></textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Order</label>
                    <input type="number" name="order" :value="editAmenity ? editAmenity.order : 0" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none">
                </div>

                <div class="flex items-center gap-2 pt-1">
                    <input type="checkbox" name="is_active" id="amenity_is_active" value="1" :checked="!editAmenity || editAmenity.is_active" class="rounded text-blue-900 focus:ring-blue-900">
                    <label for="amenity_is_active" class="text-xs font-bold text-slate-700">Display this amenity on page</label>
                </div>

                <div class="border-t border-slate-100 pt-4 flex justify-end gap-3">
                    <button type="button" @click="amenityModal = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-lg transition">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-blue-900 hover:bg-blue-950 text-white text-xs font-bold rounded-lg shadow transition">Save Amenity</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
