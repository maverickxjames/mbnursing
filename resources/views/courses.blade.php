@extends('layouts.app')

@section('title', 'Courses & Fee Structure | MB College of Nursing, Kota')

@section('content')
<!-- Page Header -->
<div class="bg-gradient-to-r from-blue-900 via-blue-800 to-teal-800 text-white py-16 md:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl md:text-5xl font-extrabold tracking-tight mb-2">Our Academic Programs</h2>
        <p class="text-slate-200 text-sm md:text-base max-w-xl">Fully accredited undergraduate and postgraduate nursing programs designed to comply with INC guidelines.</p>
    </div>
</div>

<!-- Navigation Breadcrumbs -->
<div class="bg-slate-100 py-3 border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-xs text-slate-500 flex gap-2">
        <a href="{{ route('home') }}" class="hover:text-blue-900">Home</a>
        <span>/</span>
        <span class="font-semibold text-slate-700">Programs & Academics</span>
    </div>
</div>

<!-- Main Section -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24" x-data="{ activeTab: 'bsc' }">

    <!-- Tab Navigation Header -->
    <div class="flex flex-wrap border-b border-slate-200 mb-12">
        <button @click="activeTab = 'bsc'" :class="activeTab === 'bsc' ? 'border-teal-500 text-teal-600 border-b-2 font-extrabold' : 'text-slate-500 hover:text-blue-950 font-semibold'" class="px-6 py-4 text-sm md:text-base transition focus:outline-none">
            B.Sc. Nursing (4 Years)
        </button>
        <button @click="activeTab = 'gnm'" :class="activeTab === 'gnm' ? 'border-teal-500 text-teal-600 border-b-2 font-extrabold' : 'text-slate-500 hover:text-blue-950 font-semibold'" class="px-6 py-4 text-sm md:text-base transition focus:outline-none">
            GNM (3 Years)
        </button>
        <button @click="activeTab = 'postbasic'" :class="activeTab === 'postbasic' ? 'border-teal-500 text-teal-600 border-b-2 font-extrabold' : 'text-slate-500 hover:text-blue-950 font-semibold'" class="px-6 py-4 text-sm md:text-base transition focus:outline-none">
            Post Basic B.Sc. (2 Years)
        </button>
        <button @click="activeTab = 'msc'" :class="activeTab === 'msc' ? 'border-teal-500 text-teal-600 border-b-2 font-extrabold' : 'text-slate-500 hover:text-blue-950 font-semibold'" class="px-6 py-4 text-sm md:text-base transition focus:outline-none">
            M.Sc. Nursing (2 Years)
        </button>
    </div>

    <!-- Tab Contents -->
    <div>

        <!-- Tab: B.Sc Nursing -->
        <div x-show="activeTab === 'bsc'" class="space-y-12" id="bsc">
            <!-- Summary Overview Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                <div class="lg:col-span-8 space-y-6">
                    <span class="inline-block bg-teal-100 text-teal-800 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">Bachelor Degree</span>
                    <h3 class="text-2xl md:text-3xl font-extrabold text-blue-950">Bachelor of Science in Nursing (B.Sc. Nursing)</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        The Bachelor of Science in Nursing is a four-year undergraduate degree program. It prepares students to become professional clinicians, healthcare team leaders, and researchers. The program focuses on promoting health, preventing diseases, and nursing care in medical, surgical, pediatric, and psychiatric settings.
                    </p>

                    <h4 class="font-extrabold text-blue-900 text-lg">Eligibility Criteria</h4>
                    <ul class="text-xs md:text-sm text-slate-600 space-y-2 bg-slate-50 p-5 rounded-xl border border-slate-200/60">
                        <li class="flex items-start gap-2">✓ <strong>Age Limit:</strong> Must have completed 17 years of age on or before 31st December of the admission year.</li>
                        <li class="flex items-start gap-2">✓ <strong>Qualification:</strong> Passed 10+2 / Senior Secondary Exam with Physics, Chemistry, Biology, and English.</li>
                        <li class="flex items-start gap-2">✓ <strong>Minimum Marks:</strong> Aggregate of 45% marks in PCB (40% for SC/ST candidates).</li>
                        <li class="flex items-start gap-2">✓ <strong>Medical Fitness:</strong> Candidate must be medically fit (certificate from government health practitioner).</li>
                    </ul>
                </div>

                <!-- Quick Info Panel -->
                <div class="lg:col-span-4 bg-white p-6 rounded-2xl border border-slate-100 shadow-lg space-y-6 self-start">
                    <h4 class="font-extrabold text-blue-950 text-base border-b border-slate-100 pb-3">Course Key Facts</h4>
                    <div class="space-y-4 text-sm">
                        <div class="flex justify-between py-1.5 border-b border-slate-50">
                            <span class="text-slate-500 font-semibold">Course Duration</span>
                            <span class="font-bold text-blue-950">4 Academic Years</span>
                        </div>
                        <div class="flex justify-between py-1.5 border-b border-slate-50">
                            <span class="text-slate-500 font-semibold">Council Seats Intake</span>
                            <span class="font-bold text-blue-950">60 Seats Approved</span>
                        </div>
                        <div class="flex justify-between py-1.5 border-b border-slate-50">
                            <span class="text-slate-500 font-semibold">Affiliated University</span>
                            <span class="font-bold text-blue-950">RUHS, Jaipur</span>
                        </div>
                        <div class="flex justify-between py-1.5 border-b border-slate-50">
                            <span class="text-slate-500 font-semibold">Approval Bodies</span>
                            <span class="font-bold text-teal-600">INC & RNC</span>
                        </div>
                    </div>
                    <div class="pt-4 flex flex-col gap-2">
                        <a href="{{ route('downloads') }}" class="w-full text-center py-2.5 bg-blue-900 hover:bg-blue-950 text-white font-bold rounded-lg text-xs flex items-center justify-center gap-1.5 shadow">
                            <i data-lucide="download" class="w-3.5 h-3.5"></i> Download Syllabus PDF
                        </a>
                        <a href="{{ route('admissions') }}" class="w-full text-center py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-lg text-xs flex items-center justify-center gap-1.5">
                            Admission Procedure
                        </a>
                    </div>
                </div>
            </div>

            <!-- Syllabus details -->
            <div class="space-y-4">
                <h4 class="font-extrabold text-blue-950 text-lg">Year-Wise Curriculum Overview</h4>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="bg-slate-50 p-5 rounded-xl border border-slate-200/50">
                        <h5 class="font-bold text-xs text-teal-600 uppercase mb-2">1st Year</h5>
                        <p class="text-xs text-slate-500 leading-relaxed">Anatomy, Physiology, Nutrition, Biochemistry, Nursing Foundations, Psychology, English.</p>
                    </div>
                    <div class="bg-slate-50 p-5 rounded-xl border border-slate-200/50">
                        <h5 class="font-bold text-xs text-teal-600 uppercase mb-2">2nd Year</h5>
                        <p class="text-xs text-slate-500 leading-relaxed">Sociology, Pharmacology, Pathology, Genetics, Medical-Surgical Nursing I, Community Health I.</p>
                    </div>
                    <div class="bg-slate-50 p-5 rounded-xl border border-slate-200/50">
                        <h5 class="font-bold text-xs text-teal-600 uppercase mb-2">3rd Year</h5>
                        <p class="text-xs text-slate-500 leading-relaxed">Medical-Surgical Nursing II, Child Health Nursing, Mental Health Nursing, Nursing Research.</p>
                    </div>
                    <div class="bg-slate-50 p-5 rounded-xl border border-slate-200/50">
                        <h5 class="font-bold text-xs text-teal-600 uppercase mb-2">4th Year</h5>
                        <p class="text-xs text-slate-500 leading-relaxed">Obstetrics & Gynecological Nursing, Community Health II, Management of Nursing Services.</p>
                    </div>
                </div>
            </div>

            <!-- Fee Structure Table -->
            <div class="space-y-4">
                <h4 class="font-extrabold text-blue-950 text-lg">Fee Structure</h4>
                <div class="overflow-x-auto rounded-xl border border-slate-200">
                    <table class="w-full text-left border-collapse text-xs md:text-sm">
                        <thead>
                            <tr class="bg-blue-950 text-white font-semibold">
                                <th class="p-4">Fee Component</th>
                                <th class="p-4 text-right">Year 1</th>
                                <th class="p-4 text-right">Year 2</th>
                                <th class="p-4 text-right">Year 3</th>
                                <th class="p-4 text-right">Year 4</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            <tr>
                                <td class="p-4 font-semibold text-slate-700">Tuition Fee (Annual)</td>
                                <td class="p-4 text-right">₹ 85,000</td>
                                <td class="p-4 text-right">₹ 85,000</td>
                                <td class="p-4 text-right">₹ 85,000</td>
                                <td class="p-4 text-right">₹ 85,000</td>
                            </tr>
                            <tr>
                                <td class="p-4 font-semibold text-slate-700">Clinical & Lab Fee</td>
                                <td class="p-4 text-right">₹ 15,000</td>
                                <td class="p-4 text-right">₹ 15,000</td>
                                <td class="p-4 text-right">₹ 15,000</td>
                                <td class="p-4 text-right">₹ 15,000</td>
                            </tr>
                            <tr>
                                <td class="p-4 font-semibold text-slate-700">Library & E-Resources</td>
                                <td class="p-4 text-right">₹ 5,000</td>
                                <td class="p-4 text-right">₹ 5,000</td>
                                <td class="p-4 text-right">₹ 5,000</td>
                                <td class="p-4 text-right">₹ 5,000</td>
                            </tr>
                            <tr>
                                <td class="p-4 font-semibold text-slate-700">Caution Money (Refundable)</td>
                                <td class="p-4 text-right text-teal-600 font-bold">₹ 10,000</td>
                                <td class="p-4 text-right text-slate-400">--</td>
                                <td class="p-4 text-right text-slate-400">--</td>
                                <td class="p-4 text-right text-slate-400">--</td>
                            </tr>
                            <tr class="bg-slate-50 font-bold text-blue-900">
                                <td class="p-4">Total Tuition/Academic Fees</td>
                                <td class="p-4 text-right">₹ 1,15,000</td>
                                <td class="p-4 text-right">₹ 1,05,000</td>
                                <td class="p-4 text-right">₹ 1,05,000</td>
                                <td class="p-4 text-right">₹ 1,05,000</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Career Scope -->
            <div class="bg-teal-50 p-6 rounded-2xl border border-teal-100 space-y-3">
                <h4 class="font-extrabold text-blue-950 text-base">Career Scope after B.Sc. Nursing</h4>
                <p class="text-xs md:text-sm text-slate-700 leading-relaxed">
                    Upon successfully completing the program, graduates are registered as professional nurses under the State Nursing Council. Career pathways include Staff Nurse in major hospitals, Clinical Nurse Specialists, Community Health Officers (CHOs), Military Nurse Officers, Nursing Educators in academic institutions, and opportunities to practice abroad in the US, UK, Canada, and Gulf countries after qualifying for licensure examinations (NCLEX, IELTS/OET).
                </p>
            </div>
        </div>

        <!-- Tab: GNM -->
        <div x-show="activeTab === 'gnm'" class="space-y-12" id="gnm" style="display: none;">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                <div class="lg:col-span-8 space-y-6">
                    <span class="inline-block bg-teal-100 text-teal-800 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">Diploma Program</span>
                    <h3 class="text-2xl md:text-3xl font-extrabold text-blue-950">General Nursing & Midwifery (GNM)</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        The GNM course is a three-year diploma program that prepares students to provide basic clinical nursing care. It equips them with the skills required to support surgical units, pediatric care units, community clinics, and midwifery departments.
                    </p>

                    <h4 class="font-extrabold text-blue-900 text-lg">Eligibility Criteria</h4>
                    <ul class="text-xs md:text-sm text-slate-600 space-y-2 bg-slate-50 p-5 rounded-xl border border-slate-200/60">
                        <li class="flex items-start gap-2">✓ <strong>Age Limit:</strong> Between 17 and 35 years of age as of 31st December of the admission year.</li>
                        <li class="flex items-start gap-2">✓ <strong>Qualification:</strong> Passed 10+2 / Senior Secondary Exam with Science/Arts/Commerce stream.</li>
                        <li class="flex items-start gap-2">✓ <strong>Minimum Marks:</strong> Aggregate of 40% marks in Board Exams.</li>
                    </ul>
                </div>

                <div class="lg:col-span-4 bg-white p-6 rounded-2xl border border-slate-100 shadow-lg space-y-6 self-start">
                    <h4 class="font-extrabold text-blue-950 text-base border-b border-slate-100 pb-3">Course Key Facts</h4>
                    <div class="space-y-4 text-sm">
                        <div class="flex justify-between py-1.5 border-b border-slate-50">
                            <span class="text-slate-500 font-semibold">Course Duration</span>
                            <span class="font-bold text-blue-950">3 Academic Years</span>
                        </div>
                        <div class="flex justify-between py-1.5 border-b border-slate-50">
                            <span class="text-slate-500 font-semibold">Council Seats Intake</span>
                            <span class="font-bold text-blue-950">60 Seats Approved</span>
                        </div>
                    </div>
                    <div class="pt-4 flex flex-col gap-2">
                        <a href="{{ route('downloads') }}" class="w-full text-center py-2.5 bg-blue-900 hover:bg-blue-950 text-white font-bold rounded-lg text-xs flex items-center justify-center gap-1.5 shadow">
                            <i data-lucide="download" class="w-3.5 h-3.5"></i> Download Syllabus PDF
                        </a>
                    </div>
                </div>
            </div>

            <!-- Fee Structure Table -->
            <div class="space-y-4">
                <h4 class="font-extrabold text-blue-950 text-lg">Fee Structure</h4>
                <div class="overflow-x-auto rounded-xl border border-slate-200">
                    <table class="w-full text-left border-collapse text-xs md:text-sm">
                        <thead>
                            <tr class="bg-blue-950 text-white font-semibold">
                                <th class="p-4">Fee Component</th>
                                <th class="p-4 text-right">Year 1</th>
                                <th class="p-4 text-right">Year 2</th>
                                <th class="p-4 text-right">Year 3</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            <tr>
                                <td class="p-4 font-semibold text-slate-700">Tuition Fee (Annual)</td>
                                <td class="p-4 text-right">₹ 55,000</td>
                                <td class="p-4 text-right">₹ 55,000</td>
                                <td class="p-4 text-right">₹ 55,000</td>
                            </tr>
                            <tr>
                                <td class="p-4 font-semibold text-slate-700">Clinical & Lab Fee</td>
                                <td class="p-4 text-right">₹ 10,000</td>
                                <td class="p-4 text-right">₹ 10,000</td>
                                <td class="p-4 text-right">₹ 10,000</td>
                            </tr>
                            <tr class="bg-slate-50 font-bold text-blue-900">
                                <td class="p-4">Total Tuition/Academic Fees</td>
                                <td class="p-4 text-right">₹ 65,000</td>
                                <td class="p-4 text-right">₹ 65,000</td>
                                <td class="p-4 text-right">₹ 65,000</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Tab: Post Basic B.Sc -->
        <div x-show="activeTab === 'postbasic'" class="space-y-12" id="postbasic" style="display: none;">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                <div class="lg:col-span-8 space-y-6">
                    <span class="inline-block bg-teal-100 text-teal-800 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">Post Diploma Degree</span>
                    <h3 class="text-2xl md:text-3xl font-extrabold text-blue-950">Post Basic B.Sc. Nursing</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        A two-year degree program tailored for candidates who have completed their GNM diploma. This program upgrades their skills and qualification to a degree standard, unlocking higher-tier management and nursing officer jobs.
                    </p>

                    <h4 class="font-extrabold text-blue-900 text-lg">Eligibility Criteria</h4>
                    <ul class="text-xs md:text-sm text-slate-600 space-y-2 bg-slate-50 p-5 rounded-xl border border-slate-200/60">
                        <li class="flex items-start gap-2">✓ Passed General Nursing & Midwifery (GNM) course.</li>
                        <li class="flex items-start gap-2">✓ Registered as a Nurse & Midwife with any State Nursing Council.</li>
                    </ul>
                </div>

                <div class="lg:col-span-4 bg-white p-6 rounded-2xl border border-slate-100 shadow-lg space-y-6 self-start">
                    <h4 class="font-extrabold text-blue-950 text-base border-b border-slate-100 pb-3">Course Key Facts</h4>
                    <div class="space-y-4 text-sm">
                        <div class="flex justify-between py-1.5 border-b border-slate-50">
                            <span class="text-slate-500 font-semibold">Course Duration</span>
                            <span class="font-bold text-blue-950">2 Academic Years</span>
                        </div>
                        <div class="flex justify-between py-1.5 border-b border-slate-50">
                            <span class="text-slate-500 font-semibold">Council Seats Intake</span>
                            <span class="font-bold text-blue-950">30 Seats Approved</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab: M.Sc Nursing -->
        <div x-show="activeTab === 'msc'" class="space-y-12" id="msc" style="display: none;">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                <div class="lg:col-span-8 space-y-6">
                    <span class="inline-block bg-teal-100 text-teal-800 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">Postgraduate Degree</span>
                    <h3 class="text-2xl md:text-3xl font-extrabold text-blue-950">Master of Science in Nursing (M.Sc. Nursing)</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        The postgraduate course designed to create academic leaders, clinical nurse specialists, and medical researchers. Specializations offered include Medical-Surgical Nursing, Community Health Nursing, Pediatric Nursing, and Obstetrics Nursing.
                    </p>

                    <h4 class="font-extrabold text-blue-900 text-lg">Eligibility Criteria</h4>
                    <ul class="text-xs md:text-sm text-slate-600 space-y-2 bg-slate-50 p-5 rounded-xl border border-slate-200/60">
                        <li class="flex items-start gap-2">✓ Must have passed B.Sc. Nursing or Post Basic B.Sc. with minimum 55% aggregate marks.</li>
                        <li class="flex items-start gap-2">✓ Minimum 1 year of clinical or teaching work experience after B.Sc. registration.</li>
                    </ul>
                </div>

                <div class="lg:col-span-4 bg-white p-6 rounded-2xl border border-slate-100 shadow-lg space-y-6 self-start">
                    <h4 class="font-extrabold text-blue-950 text-base border-b border-slate-100 pb-3">Course Key Facts</h4>
                    <div class="space-y-4 text-sm">
                        <div class="flex justify-between py-1.5 border-b border-slate-50">
                            <span class="text-slate-500 font-semibold">Course Duration</span>
                            <span class="font-bold text-blue-950">2 Academic Years</span>
                        </div>
                        <div class="flex justify-between py-1.5 border-b border-slate-50">
                            <span class="text-slate-500 font-semibold">Council Seats Intake</span>
                            <span class="font-bold text-blue-950">25 Seats Approved</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection