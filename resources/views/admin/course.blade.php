@extends('admin.layouts.admin')

@section('title', 'Course & Fee Structure Manager')
@section('header_title', 'Course & Fee Structure Manager')

@section('content')
<div class="space-y-8" x-data="{ 
    activeTab: new URLSearchParams(window.location.search).get('tab') || 'overview',
    curriculumModal: false,
    editCurriculum: null,
    feeModal: false,
    editFee: null,
    careerModal: false,
    editCareer: null,
    faqModal: false,
    editFaq: null
}">

    <!-- Top Action Bar & Tabs Navigation -->
    <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-200 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center gap-2 overflow-x-auto pb-2 md:pb-0 scrollbar-none">
            <button @click="activeTab = 'overview'" :class="activeTab === 'overview' ? 'bg-blue-900 text-white font-bold shadow' : 'bg-slate-100 text-slate-600 hover:bg-slate-200 font-semibold'" class="px-4 py-2.5 rounded-xl text-xs flex items-center gap-2 transition whitespace-nowrap cursor-pointer">
                <i data-lucide="graduation-cap" class="w-4 h-4"></i>
                <span>Course Overview & INC</span>
            </button>
            <button @click="activeTab = 'curriculum'" :class="activeTab === 'curriculum' ? 'bg-blue-900 text-white font-bold shadow' : 'bg-slate-100 text-slate-600 hover:bg-slate-200 font-semibold'" class="px-4 py-2.5 rounded-xl text-xs flex items-center gap-2 transition whitespace-nowrap cursor-pointer">
                <i data-lucide="book-open" class="w-4 h-4"></i>
                <span>Curriculum & Subjects</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px] bg-white/20 font-bold">{{ $curriculums->count() }}</span>
            </button>
            <button @click="activeTab = 'fees'" :class="activeTab === 'fees' ? 'bg-blue-900 text-white font-bold shadow' : 'bg-slate-100 text-slate-600 hover:bg-slate-200 font-semibold'" class="px-4 py-2.5 rounded-xl text-xs flex items-center gap-2 transition whitespace-nowrap cursor-pointer">
                <i data-lucide="indian-rupee" class="w-4 h-4"></i>
                <span>Fee Structure Matrix</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px] bg-white/20 font-bold">{{ $fees->count() }}</span>
            </button>
            <button @click="activeTab = 'career'" :class="activeTab === 'career' ? 'bg-blue-900 text-white font-bold shadow' : 'bg-slate-100 text-slate-600 hover:bg-slate-200 font-semibold'" class="px-4 py-2.5 rounded-xl text-xs flex items-center gap-2 transition whitespace-nowrap cursor-pointer">
                <i data-lucide="compass" class="w-4 h-4"></i>
                <span>Career Scope (9 Points)</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px] bg-white/20 font-bold">{{ $careers->count() }}</span>
            </button>
            <button @click="activeTab = 'faqs'" :class="activeTab === 'faqs' ? 'bg-blue-900 text-white font-bold shadow' : 'bg-slate-100 text-slate-600 hover:bg-slate-200 font-semibold'" class="px-4 py-2.5 rounded-xl text-xs flex items-center gap-2 transition whitespace-nowrap cursor-pointer">
                <i data-lucide="help-circle" class="w-4 h-4"></i>
                <span>Course FAQs</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px] bg-white/20 font-bold">{{ $faqs->count() }}</span>
            </button>
        </div>

        <a href="{{ route('courses') }}" target="_blank" class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold rounded-xl flex items-center gap-1.5 shadow transition shrink-0 self-start md:self-auto">
            <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
            <span>View Public Page</span>
        </a>
    </div>

    <!-- TAB 1: COURSE OVERVIEW & INC CRITERIA -->
    <div x-show="activeTab === 'overview'" class="space-y-6" style="display: none;">
        <form action="{{ route('admin.course.overview') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl p-6 md:p-8 shadow-sm border border-slate-200 space-y-6">
            @csrf

            <div class="border-b border-slate-100 pb-5">
                <h3 class="text-lg font-extrabold text-blue-950 flex items-center gap-2">
                    <i data-lucide="award" class="w-5 h-5 text-teal-600"></i>
                    B.Sc. Nursing Program Details & Council Approvals
                </h3>
                <p class="text-xs text-slate-500 mt-1">Manage program titles, duration, intake seats, INC eligibility requirements, and syllabus brochure.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Course Title *</label>
                    <input type="text" name="title" value="{{ old('title', $courseSetting->title) }}" required class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm font-semibold focus:ring-2 focus:ring-blue-900 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Badge Tagline</label>
                    <input type="text" name="badge_text" value="{{ old('badge_text', $courseSetting->badge_text) }}" class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-900 focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Header Subheading / Lead Text</label>
                <textarea name="subheading" rows="2" class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm text-slate-600 focus:ring-2 focus:ring-blue-900 focus:outline-none">{{ old('subheading', $courseSetting->subheading) }}</textarea>
            </div>

            <!-- Program Key Highlights Bar -->
            <div class="p-5 bg-slate-50 rounded-2xl border border-slate-200 space-y-4">
                <h4 class="font-extrabold text-xs uppercase text-blue-900 tracking-wider">Highlight Badges</h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Duration *</label>
                        <input type="text" name="duration" value="{{ old('duration', $courseSetting->duration) }}" required class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg text-xs font-semibold focus:ring-2 focus:ring-blue-900 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Approved Seats *</label>
                        <input type="text" name="intake_seats" value="{{ old('intake_seats', $courseSetting->intake_seats) }}" required class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg text-xs font-semibold focus:ring-2 focus:ring-blue-900 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Affiliation University *</label>
                        <input type="text" name="affiliation" value="{{ old('affiliation', $courseSetting->affiliation) }}" required class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg text-xs font-semibold focus:ring-2 focus:ring-blue-900 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Council Approvals *</label>
                        <input type="text" name="approvals" value="{{ old('approvals', $courseSetting->approvals) }}" required class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg text-xs font-semibold focus:ring-2 focus:ring-blue-900 focus:outline-none">
                    </div>
                </div>
            </div>

            <!-- Overview Section -->
            <div class="space-y-4 pt-2">
                <h4 class="font-extrabold text-sm text-blue-950 border-b border-slate-100 pb-2">Overview Section Copy</h4>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Overview Headline</label>
                    <input type="text" name="overview_title" value="{{ old('overview_title', $courseSetting->overview_title) }}" class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm font-semibold focus:ring-2 focus:ring-blue-900 focus:outline-none">
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Paragraph 1</label>
                        <textarea name="overview_p1" rows="3" class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-900 focus:outline-none">{{ old('overview_p1', $courseSetting->overview_p1) }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Paragraph 2</label>
                        <textarea name="overview_p2" rows="3" class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-900 focus:outline-none">{{ old('overview_p2', $courseSetting->overview_p2) }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Official INC Eligibility Criteria -->
            <div class="p-6 bg-teal-50/50 rounded-2xl border border-teal-100 space-y-4">
                <div class="flex items-center gap-2">
                    <i data-lucide="shield-check" class="w-5 h-5 text-teal-700"></i>
                    <h4 class="font-extrabold text-sm text-teal-950 uppercase">Indian Nursing Council (INC) Eligibility Criteria Box</h4>
                </div>
                
                <div class="space-y-3">
                    <div>
                        <label class="block text-[11px] font-bold text-teal-900 uppercase mb-1">Criterion 1 (Qualifying Exam)</label>
                        <input type="text" name="inc_eligibility_p1" value="{{ old('inc_eligibility_p1', $courseSetting->inc_eligibility_p1) }}" class="w-full px-3 py-2 bg-white border border-teal-200 rounded-lg text-xs focus:ring-2 focus:ring-teal-700 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-teal-900 uppercase mb-1">Criterion 2 (Required Subjects: PCB & English)</label>
                        <input type="text" name="inc_eligibility_p2" value="{{ old('inc_eligibility_p2', $courseSetting->inc_eligibility_p2) }}" class="w-full px-3 py-2 bg-white border border-teal-200 rounded-lg text-xs focus:ring-2 focus:ring-teal-700 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-teal-900 uppercase mb-1">Criterion 3 (Minimum Aggregate Percentage)</label>
                        <input type="text" name="inc_eligibility_p3" value="{{ old('inc_eligibility_p3', $courseSetting->inc_eligibility_p3) }}" class="w-full px-3 py-2 bg-white border border-teal-200 rounded-lg text-xs focus:ring-2 focus:ring-teal-700 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-teal-900 uppercase mb-1">Criterion 4 (Age Requirement)</label>
                        <input type="text" name="inc_eligibility_p4" value="{{ old('inc_eligibility_p4', $courseSetting->inc_eligibility_p4) }}" class="w-full px-3 py-2 bg-white border border-teal-200 rounded-lg text-xs focus:ring-2 focus:ring-teal-700 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-teal-900 uppercase mb-1">Criterion 5 (Medical Fitness)</label>
                        <input type="text" name="inc_eligibility_p5" value="{{ old('inc_eligibility_p5', $courseSetting->inc_eligibility_p5) }}" class="w-full px-3 py-2 bg-white border border-teal-200 rounded-lg text-xs focus:ring-2 focus:ring-teal-700 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-teal-900 uppercase mb-1">Official Regulatory Note</label>
                        <textarea name="inc_regulatory_note" rows="2" class="w-full px-3 py-2 bg-white border border-teal-200 rounded-lg text-xs focus:ring-2 focus:ring-teal-700 focus:outline-none">{{ old('inc_regulatory_note', $courseSetting->inc_regulatory_note) }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Brochure Attachment -->
            <div class="bg-slate-50 p-5 rounded-xl border border-slate-200 space-y-2">
                <label class="block text-xs font-bold text-slate-700 uppercase">Syllabus / Prospectus PDF Attachment</label>
                @if($courseSetting->brochure_url)
                <div class="flex items-center gap-3">
                    <a href="{{ $courseSetting->brochure_url }}" target="_blank" class="text-xs font-bold text-blue-900 hover:underline flex items-center gap-1">
                        <i data-lucide="file-text" class="w-4 h-4 text-teal-600"></i>
                        <span>Current Attached Brochure</span>
                    </a>
                </div>
                @endif
                <input type="file" name="brochure" accept=".pdf,.doc,.docx" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-900 file:text-white hover:file:bg-blue-950 cursor-pointer">
            </div>

            <!-- Save Button -->
            <div class="border-t border-slate-100 pt-5 flex justify-end">
                <button type="submit" class="px-6 py-2.5 bg-blue-900 hover:bg-blue-950 text-white text-xs font-bold rounded-xl shadow transition flex items-center gap-2">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    <span>Save Course Overview</span>
                </button>
            </div>
        </form>
    </div>

    <!-- TAB 2: CURRICULUM & YEAR-WISE SUBJECTS -->
    <div x-show="activeTab === 'curriculum'" class="space-y-6" style="display: none;">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-extrabold text-blue-950">Year-Wise Curriculum & Subjects</h3>
                <p class="text-xs text-slate-500">Manage syllabus breakdown and competency subjects for all 4 academic years.</p>
            </div>
            <button @click="editCurriculum = null; curriculumModal = true" class="px-4 py-2 bg-blue-900 hover:bg-blue-950 text-white text-xs font-bold rounded-xl shadow flex items-center gap-1.5 transition">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Add Curriculum Year</span>
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($curriculums as $item)
            <div class="bg-white rounded-2xl border {{ $item->is_active ? 'border-slate-200' : 'border-red-200 bg-red-50/20 opacity-70' }} shadow-sm p-6 flex flex-col justify-between space-y-4">
                <div class="space-y-3">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                        <h4 class="font-extrabold text-base text-blue-950">{{ $item->year_title }}</h4>
                        @if($item->badge)
                        <span class="text-[10px] font-bold px-2 py-0.5 bg-teal-50 text-teal-800 rounded">{{ $item->badge }}</span>
                        @endif
                    </div>

                    <ul class="text-xs text-slate-600 space-y-1.5 leading-relaxed">
                        @foreach($item->subjects_array as $subject)
                        <li class="flex items-start gap-1.5">
                            <span class="text-teal-600 font-bold">•</span>
                            <span>{{ $subject }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>

                <div class="flex items-center justify-between border-t border-slate-100 pt-3">
                    <form action="{{ route('admin.course.curriculum.toggle', $item) }}" method="POST">
                        @csrf
                        <button type="submit" class="px-2 py-0.5 rounded text-[10px] font-bold {{ $item->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                            {{ $item->is_active ? 'Active' : 'Disabled' }}
                        </button>
                    </form>

                    <div class="flex items-center gap-1">
                        <button @click="editCurriculum = {{ $item->toJson() }}; curriculumModal = true" class="p-1.5 text-blue-900 hover:bg-blue-50 rounded-lg transition" title="Edit">
                            <i data-lucide="edit-3" class="w-4 h-4"></i>
                        </button>
                        <form action="{{ route('admin.course.curriculum.destroy', $item) }}" method="POST" onsubmit="return confirm('Delete this curriculum year?')">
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
                <i data-lucide="book-open" class="w-10 h-10 mx-auto mb-2 opacity-50"></i>
                <p class="text-sm font-semibold">No curriculum years configured.</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- TAB 3: FEE STRUCTURE MATRIX -->
    <div x-show="activeTab === 'fees'" class="space-y-6" style="display: none;">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-extrabold text-blue-950">B.Sc. Nursing Fee Structure Breakdown</h3>
                <p class="text-xs text-slate-500">Manage tuition fee, caution deposit, lab charges, and hostel fees year-by-year.</p>
            </div>
            <button @click="editFee = null; feeModal = true" class="px-4 py-2 bg-blue-900 hover:bg-blue-950 text-white text-xs font-bold rounded-xl shadow flex items-center gap-1.5 transition">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Add Fee Component</span>
            </button>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <table class="w-full text-left border-collapse text-xs md:text-sm">
                <thead>
                    <tr class="bg-blue-950 text-white font-semibold">
                        <th class="p-4">Fee Component</th>
                        <th class="p-4 text-right">Year 1</th>
                        <th class="p-4 text-right">Year 2</th>
                        <th class="p-4 text-right">Year 3</th>
                        <th class="p-4 text-right">Year 4</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($fees as $fee)
                    <tr class="hover:bg-slate-50/60 transition {{ !$fee->is_active ? 'opacity-60 bg-red-50/10' : '' }}">
                        <td class="p-4">
                            <div class="font-bold text-blue-950">{{ $fee->component_name }}</div>
                            @if($fee->notes)
                            <div class="text-[10px] text-slate-400 mt-0.5">{{ $fee->notes }}</div>
                            @endif
                        </td>
                        <td class="p-4 text-right font-bold text-slate-700">{{ $fee->year_1 }}</td>
                        <td class="p-4 text-right font-bold text-slate-700">{{ $fee->year_2 }}</td>
                        <td class="p-4 text-right font-bold text-slate-700">{{ $fee->year_3 }}</td>
                        <td class="p-4 text-right font-bold text-slate-700">{{ $fee->year_4 }}</td>
                        <td class="p-4">
                            <form action="{{ route('admin.course.fees.toggle', $fee) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-2 py-0.5 rounded text-[10px] font-bold {{ $fee->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $fee->is_active ? 'Active' : 'Disabled' }}
                                </button>
                            </form>
                        </td>
                        <td class="p-4 text-right">
                            <div class="inline-flex items-center gap-1">
                                <button @click="editFee = {{ $fee->toJson() }}; feeModal = true" class="p-1.5 text-blue-900 hover:bg-blue-50 rounded-lg transition" title="Edit">
                                    <i data-lucide="edit-3" class="w-4 h-4"></i>
                                </button>
                                <form action="{{ route('admin.course.fees.destroy', $fee) }}" method="POST" onsubmit="return confirm('Delete this fee component?')">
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
                        <td colspan="7" class="p-8 text-center text-slate-400">No fee components configured yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- TAB 4: CAREER SCOPE (9 PATHWAYS) -->
    <div x-show="activeTab === 'career'" class="space-y-6" style="display: none;">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-extrabold text-blue-950">Career Opportunities & Scope (9 Pathways)</h3>
                <p class="text-xs text-slate-500">Manage the 9 career pathways, scopes, and descriptions from the client official guide.</p>
            </div>
            <button @click="editCareer = null; careerModal = true" class="px-4 py-2 bg-blue-900 hover:bg-blue-950 text-white text-xs font-bold rounded-xl shadow flex items-center gap-1.5 transition">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Add Career Pathway</span>
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($careers as $career)
            <div class="bg-white rounded-2xl border {{ $career->is_active ? 'border-slate-200' : 'border-red-200 bg-red-50/20 opacity-70' }} shadow-sm p-6 flex flex-col justify-between space-y-4">
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-900 flex items-center justify-center font-black text-sm">
                            {{ $career->badge_number }}
                        </div>
                        <form action="{{ route('admin.course.career.toggle', $career) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-2 py-0.5 rounded text-[10px] font-bold {{ $career->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                                {{ $career->is_active ? 'Active' : 'Disabled' }}
                            </button>
                        </form>
                    </div>

                    <h4 class="font-extrabold text-base text-blue-950">{{ $career->title }}</h4>

                    <ul class="text-xs text-slate-600 space-y-1.5 leading-relaxed">
                        @foreach($career->points_array as $point)
                        <li class="flex items-start gap-1.5">
                            <span class="text-teal-600 font-bold">•</span>
                            <span>{{ $point }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>

                <div class="flex items-center justify-between border-t border-slate-100 pt-3">
                    <span class="text-[10px] text-slate-400 font-bold">Order: {{ $career->order }}</span>
                    <div class="flex items-center gap-1">
                        <button @click="editCareer = {{ $career->toJson() }}; careerModal = true" class="p-1.5 text-blue-900 hover:bg-blue-50 rounded-lg transition" title="Edit">
                            <i data-lucide="edit-3" class="w-4 h-4"></i>
                        </button>
                        <form action="{{ route('admin.course.career.destroy', $career) }}" method="POST" onsubmit="return confirm('Delete this career pathway?')">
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
                <i data-lucide="compass" class="w-10 h-10 mx-auto mb-2 opacity-50"></i>
                <p class="text-sm font-semibold">No career pathways configured.</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- TAB 5: COURSE FAQS -->
    <div x-show="activeTab === 'faqs'" class="space-y-6" style="display: none;">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-extrabold text-blue-950">Course FAQs (Frequently Asked Questions)</h3>
                <p class="text-xs text-slate-500">Manage common questions asked by prospective students and parents.</p>
            </div>
            <button @click="editFaq = null; faqModal = true" class="px-4 py-2 bg-blue-900 hover:bg-blue-950 text-white text-xs font-bold rounded-xl shadow flex items-center gap-1.5 transition">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Add FAQ</span>
            </button>
        </div>

        <div class="space-y-4">
            @forelse($faqs as $faq)
            <div class="bg-white p-6 rounded-2xl border {{ $faq->is_active ? 'border-slate-200' : 'border-red-200 bg-red-50/20 opacity-70' }} shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="space-y-1.5 flex-grow">
                    <h4 class="font-extrabold text-sm text-blue-950 flex items-center gap-2">
                        <i data-lucide="help-circle" class="w-4 h-4 text-teal-600"></i>
                        <span>{{ $faq->question }}</span>
                    </h4>
                    <p class="text-xs text-slate-600 leading-relaxed">{{ $faq->answer }}</p>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <form action="{{ route('admin.course.faqs.toggle', $faq) }}" method="POST">
                        @csrf
                        <button type="submit" class="px-2.5 py-1 rounded text-[10px] font-bold {{ $faq->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                            {{ $faq->is_active ? 'Active' : 'Disabled' }}
                        </button>
                    </form>

                    <div class="flex items-center gap-1">
                        <button @click="editFaq = {{ $faq->toJson() }}; faqModal = true" class="p-1.5 text-blue-900 hover:bg-blue-50 rounded-lg transition" title="Edit">
                            <i data-lucide="edit-3" class="w-4 h-4"></i>
                        </button>
                        <form action="{{ route('admin.course.faqs.destroy', $faq) }}" method="POST" onsubmit="return confirm('Delete this FAQ?')">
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
            <div class="p-12 text-center text-slate-400 bg-white rounded-2xl border border-dashed border-slate-200">
                <i data-lucide="help-circle" class="w-10 h-10 mx-auto mb-2 opacity-50"></i>
                <p class="text-sm font-semibold">No FAQs added yet.</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- MODAL: CURRICULUM -->
    <div x-show="curriculumModal" class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl space-y-5" @click.away="curriculumModal = false">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-extrabold text-base text-blue-950" x-text="editCurriculum ? 'Edit Curriculum Year' : 'Add Curriculum Year'"></h3>
                <button @click="curriculumModal = false" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>

            <form :action="editCurriculum ? '/admin/course/curriculum/' + editCurriculum.id : '{{ route('admin.course.curriculum.store') }}'" method="POST" class="space-y-4">
                @csrf
                <template x-if="editCurriculum">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Year Number (1-4) *</label>
                        <input type="number" name="year_number" :value="editCurriculum ? editCurriculum.year_number : 1" required min="1" max="10" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Year Title *</label>
                        <input type="text" name="year_title" :value="editCurriculum ? editCurriculum.year_title : ''" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none" placeholder="e.g. 1st Year">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Badge Tag</label>
                        <input type="text" name="badge" :value="editCurriculum ? editCurriculum.badge : ''" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none" placeholder="e.g. Core Medical">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Order</label>
                        <input type="number" name="order" :value="editCurriculum ? editCurriculum.order : 0" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Subjects (One Subject Per Line) *</label>
                    <textarea name="subjects" rows="6" :value="editCurriculum ? editCurriculum.subjects : ''" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none font-mono" placeholder="Applied Anatomy&#10;Applied Physiology&#10;Nursing Foundation"></textarea>
                </div>

                <div class="flex items-center gap-2 pt-1">
                    <input type="checkbox" name="is_active" id="curriculum_is_active" value="1" :checked="!editCurriculum || editCurriculum.is_active" class="rounded text-blue-900 focus:ring-blue-900">
                    <label for="curriculum_is_active" class="text-xs font-bold text-slate-700">Display this curriculum year on Course page</label>
                </div>

                <div class="border-t border-slate-100 pt-4 flex justify-end gap-3">
                    <button type="button" @click="curriculumModal = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-lg transition">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-blue-900 hover:bg-blue-950 text-white text-xs font-bold rounded-lg shadow transition">Save Year</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL: FEE STRUCTURE COMPONENT -->
    <div x-show="feeModal" class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl space-y-5" @click.away="feeModal = false">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-extrabold text-base text-blue-950" x-text="editFee ? 'Edit Fee Component' : 'Add Fee Component'"></h3>
                <button @click="feeModal = false" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>

            <form :action="editFee ? '/admin/course/fees/' + editFee.id : '{{ route('admin.course.fees.store') }}'" method="POST" class="space-y-4">
                @csrf
                <template x-if="editFee">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Component Name *</label>
                    <input type="text" name="component_name" :value="editFee ? editFee.component_name : ''" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none" placeholder="e.g. Tuition Fee (Annual)">
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">Year 1 *</label>
                        <input type="text" name="year_1" :value="editFee ? editFee.year_1 : '₹ 0'" required class="w-full px-2.5 py-1.5 border border-slate-200 rounded-lg text-xs font-bold focus:ring-2 focus:ring-blue-900 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">Year 2 *</label>
                        <input type="text" name="year_2" :value="editFee ? editFee.year_2 : '₹ 0'" required class="w-full px-2.5 py-1.5 border border-slate-200 rounded-lg text-xs font-bold focus:ring-2 focus:ring-blue-900 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">Year 3 *</label>
                        <input type="text" name="year_3" :value="editFee ? editFee.year_3 : '₹ 0'" required class="w-full px-2.5 py-1.5 border border-slate-200 rounded-lg text-xs font-bold focus:ring-2 focus:ring-blue-900 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">Year 4 *</label>
                        <input type="text" name="year_4" :value="editFee ? editFee.year_4 : '₹ 0'" required class="w-full px-2.5 py-1.5 border border-slate-200 rounded-lg text-xs font-bold focus:ring-2 focus:ring-blue-900 focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Notes / Description</label>
                        <input type="text" name="notes" :value="editFee ? editFee.notes : ''" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none" placeholder="e.g. Refundable upon completion">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Order</label>
                        <input type="number" name="order" :value="editFee ? editFee.order : 0" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none">
                    </div>
                </div>

                <div class="flex items-center gap-2 pt-1">
                    <input type="checkbox" name="is_active" id="fee_is_active" value="1" :checked="!editFee || editFee.is_active" class="rounded text-blue-900 focus:ring-blue-900">
                    <label for="fee_is_active" class="text-xs font-bold text-slate-700">Display this fee item on table</label>
                </div>

                <div class="border-t border-slate-100 pt-4 flex justify-end gap-3">
                    <button type="button" @click="feeModal = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-lg transition">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-blue-900 hover:bg-blue-950 text-white text-xs font-bold rounded-lg shadow transition">Save Fee Row</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL: CAREER PATHWAY -->
    <div x-show="careerModal" class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl space-y-5" @click.away="careerModal = false">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-extrabold text-base text-blue-950" x-text="editCareer ? 'Edit Career Pathway' : 'Add Career Pathway'"></h3>
                <button @click="careerModal = false" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>

            <form :action="editCareer ? '/admin/course/career/' + editCareer.id : '{{ route('admin.course.career.store') }}'" method="POST" class="space-y-4">
                @csrf
                <template x-if="editCareer">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div class="grid grid-cols-4 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Number # *</label>
                        <input type="text" name="badge_number" :value="editCareer ? editCareer.badge_number : '1'" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs font-bold focus:ring-2 focus:ring-blue-900 focus:outline-none">
                    </div>
                    <div class="col-span-3">
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Pathway Title *</label>
                        <input type="text" name="title" :value="editCareer ? editCareer.title : ''" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs font-semibold focus:ring-2 focus:ring-blue-900 focus:outline-none" placeholder="e.g. Staff Nurse / Nursing Officer">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Points & Avenues (One Per Line) *</label>
                    <textarea name="points" rows="4" :value="editCareer ? editCareer.points : ''" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none font-mono" placeholder="Government and private hospitals&#10;Medical colleges and specialty hospitals"></textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Display Order</label>
                    <input type="number" name="order" :value="editCareer ? editCareer.order : 0" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none">
                </div>

                <div class="flex items-center gap-2 pt-1">
                    <input type="checkbox" name="is_active" id="career_is_active" value="1" :checked="!editCareer || editCareer.is_active" class="rounded text-blue-900 focus:ring-blue-900">
                    <label for="career_is_active" class="text-xs font-bold text-slate-700">Display this career pathway on page</label>
                </div>

                <div class="border-t border-slate-100 pt-4 flex justify-end gap-3">
                    <button type="button" @click="careerModal = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-lg transition">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-blue-900 hover:bg-blue-950 text-white text-xs font-bold rounded-lg shadow transition">Save Pathway</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL: FAQ -->
    <div x-show="faqModal" class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl space-y-5" @click.away="faqModal = false">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-extrabold text-base text-blue-950" x-text="editFaq ? 'Edit Course FAQ' : 'Add Course FAQ'"></h3>
                <button @click="faqModal = false" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>

            <form :action="editFaq ? '/admin/course/faqs/' + editFaq.id : '{{ route('admin.course.faqs.store') }}'" method="POST" class="space-y-4">
                @csrf
                <template x-if="editFaq">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Question *</label>
                    <input type="text" name="question" :value="editFaq ? editFaq.question : ''" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none" placeholder="e.g. What is the intake seat capacity?">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Answer / Response *</label>
                    <textarea name="answer" rows="4" :value="editFaq ? editFaq.answer : ''" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none" placeholder="Type answer details here..."></textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Display Order</label>
                    <input type="number" name="order" :value="editFaq ? editFaq.order : 0" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-900 focus:outline-none">
                </div>

                <div class="flex items-center gap-2 pt-1">
                    <input type="checkbox" name="is_active" id="faq_is_active" value="1" :checked="!editFaq || editFaq.is_active" class="rounded text-blue-900 focus:ring-blue-900">
                    <label for="faq_is_active" class="text-xs font-bold text-slate-700">Display this FAQ on page</label>
                </div>

                <div class="border-t border-slate-100 pt-4 flex justify-end gap-3">
                    <button type="button" @click="faqModal = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-lg transition">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-blue-900 hover:bg-blue-950 text-white text-xs font-bold rounded-lg shadow transition">Save FAQ</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
