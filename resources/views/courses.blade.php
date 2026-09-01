@extends('layouts.app')

@section('title', 'B.Sc. Nursing (4-Year Degree Programme) | MB College of Paramedical & Nursing Education, Kota')

@section('content')
<!-- Page Header -->
<div class="bg-gradient-to-r from-blue-950 via-blue-900 to-teal-900 text-white py-16 md:py-20 relative overflow-hidden">
    <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#fff_1px,transparent_1px)] [background-size:16px_16px]"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-teal-500/20 text-teal-300 text-xs font-bold uppercase tracking-wider mb-4 border border-teal-400/30">
            <i data-lucide="award" class="w-3.5 h-3.5"></i>
            Approved 4-Year Degree Programme
        </div>
        <h2 class="text-3xl md:text-5xl font-extrabold tracking-tight mb-3">Bachelor of Science in Nursing (B.Sc. Nursing)</h2>
        <p class="text-slate-200 text-sm md:text-base max-w-2xl leading-relaxed">
            Our premier 4-year undergraduate degree program recognized by the Indian Nursing Council (INC), Rajasthan Nursing Council (RNC), and affiliated to Rajasthan University of Health Sciences (RUHS), Jaipur.
        </p>
    </div>
</div>

<!-- Navigation Breadcrumbs -->
<div class="bg-slate-100 py-3 border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-xs text-slate-500 flex gap-2">
        <a href="{{ route('home') }}" class="hover:text-blue-900">Home</a>
        <span>/</span>
        <a href="{{ route('courses') }}" class="hover:text-blue-900">Academics</a>
        <span>/</span>
        <span class="font-semibold text-slate-700">B.Sc. Nursing (4 Years)</span>
    </div>
</div>

<!-- Main Content Area -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-20 space-y-16">

    <!-- Top Key Highlights Grid -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex flex-col items-center text-center">
            <div class="w-12 h-12 rounded-xl bg-blue-100 text-blue-900 flex items-center justify-center mb-3">
                <i data-lucide="clock" class="w-6 h-6"></i>
            </div>
            <span class="text-xs text-slate-500 font-semibold uppercase">Duration</span>
            <h4 class="text-lg font-extrabold text-blue-950 mt-1">4 Years</h4>
            <p class="text-[11px] text-slate-500 mt-0.5">Full-Time Degree</p>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex flex-col items-center text-center">
            <div class="w-12 h-12 rounded-xl bg-teal-100 text-teal-800 flex items-center justify-center mb-3">
                <i data-lucide="users" class="w-6 h-6"></i>
            </div>
            <span class="text-xs text-slate-500 font-semibold uppercase">Approved Intake</span>
            <h4 class="text-lg font-extrabold text-blue-950 mt-1">60 Seats</h4>
            <p class="text-[11px] text-slate-500 mt-0.5">Per Academic Year</p>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex flex-col items-center text-center">
            <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center mb-3">
                <i data-lucide="building" class="w-6 h-6"></i>
            </div>
            <span class="text-xs text-slate-500 font-semibold uppercase">Affiliation</span>
            <h4 class="text-lg font-extrabold text-blue-950 mt-1">RUHS, Jaipur</h4>
            <p class="text-[11px] text-slate-500 mt-0.5">State Health University</p>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex flex-col items-center text-center">
            <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center mb-3">
                <i data-lucide="check-circle-2" class="w-6 h-6"></i>
            </div>
            <span class="text-xs text-slate-500 font-semibold uppercase">Recognition</span>
            <h4 class="text-lg font-extrabold text-blue-950 mt-1">INC & RNC</h4>
            <p class="text-[11px] text-slate-500 mt-0.5">Govt. of Rajasthan</p>
        </div>
    </div>

    <!-- Overview & Eligibility Split Section -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
        
        <!-- Left: Course Description & Values (7 Cols) -->
        <div class="lg:col-span-7 space-y-6">
            <div class="space-y-3">
                <span class="text-xs font-extrabold text-teal-600 uppercase tracking-wider block">Course Overview</span>
                <h3 class="text-2xl md:text-3xl font-extrabold text-blue-950 leading-tight">
                    Preparing Tomorrow's Compassionate Nursing Leaders
                </h3>
                <p class="text-sm text-slate-600 leading-relaxed">
                    The Bachelor of Science in Nursing (B.Sc. Nursing) is a comprehensive four-year professional degree program designed to equip students with the advanced medical knowledge, clinical skills, critical thinking, and humanitarian values essential for modern patient-centered healthcare.
                </p>
                <p class="text-sm text-slate-600 leading-relaxed">
                    At <strong>MB College of Paramedical & Nursing Education, Kota</strong>, our B.Sc. Nursing scholars undergo intensive classroom instruction, state-of-the-art laboratory simulations, and extensive clinical rotations at Kota's premier multi-specialty government and private medical centers.
                </p>
            </div>

            <!-- Key Program Objectives -->
            <div class="bg-slate-50 p-6 rounded-2xl border border-slate-200/70 space-y-3">
                <h4 class="font-extrabold text-blue-900 text-base flex items-center gap-2">
                    <i data-lucide="target" class="w-5 h-5 text-teal-600"></i>
                    Program Objectives
                </h4>
                <ul class="text-xs md:text-sm text-slate-600 space-y-2">
                    <li class="flex items-start gap-2">
                        <i data-lucide="check" class="w-4 h-4 text-teal-600 flex-shrink-0 mt-0.5"></i>
                        <span>Deliver evidence-based clinical nursing care across primary, secondary, and tertiary healthcare sectors.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i data-lucide="check" class="w-4 h-4 text-teal-600 flex-shrink-0 mt-0.5"></i>
                        <span>Demonstrate professional leadership, ethical integrity, and effective interdisciplinary teamwork.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i data-lucide="check" class="w-4 h-4 text-teal-600 flex-shrink-0 mt-0.5"></i>
                        <span>Participate in research initiatives and community health programs to improve overall public well-being.</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Right: Official INC Eligibility Criteria Box (5 Cols) -->
        <div class="lg:col-span-5 bg-gradient-to-br from-slate-900 to-blue-950 text-white p-8 rounded-3xl shadow-xl space-y-6 border border-slate-800 self-start" id="eligibility">
            <div class="border-b border-slate-800 pb-4">
                <div class="inline-flex items-center gap-1.5 text-xs text-amber-400 font-bold uppercase tracking-wider mb-2">
                    <i data-lucide="shield-check" class="w-4 h-4"></i>
                    Official Council Norms
                </div>
                <h3 class="text-xl md:text-2xl font-extrabold text-white">Eligibility Criteria</h3>
                <p class="text-xs text-slate-300 mt-1">As per the <strong>Indian Nursing Council (INC)</strong>:</p>
            </div>

            <!-- Bulleted Eligibility Criteria exactly from the client document -->
            <ul class="space-y-3.5 text-xs md:text-sm text-slate-200">
                <li class="flex items-start gap-3">
                    <span class="w-2 h-2 rounded-full bg-teal-400 flex-shrink-0 mt-1.5"></span>
                    <span>Passed <strong>10+2 / equivalent examination</strong> from a recognized board.</span>
                </li>
                <li class="flex items-start gap-3">
                    <span class="w-2 h-2 rounded-full bg-teal-400 flex-shrink-0 mt-1.5"></span>
                    <span>Must have studied <strong>Physics, Chemistry, Biology (PCB) and English</strong>.</span>
                </li>
                <li class="flex items-start gap-3">
                    <span class="w-2 h-2 rounded-full bg-teal-400 flex-shrink-0 mt-1.5"></span>
                    <span>Minimum <strong>45% aggregate marks</strong> in the qualifying examination (40% for SC/ST/OBC candidates as applicable).</span>
                </li>
                <li class="flex items-start gap-3">
                    <span class="w-2 h-2 rounded-full bg-teal-400 flex-shrink-0 mt-1.5"></span>
                    <span><strong>Minimum age:</strong> 17 years on or before 31 December of the year of admission.</span>
                </li>
                <li class="flex items-start gap-3">
                    <span class="w-2 h-2 rounded-full bg-teal-400 flex-shrink-0 mt-1.5"></span>
                    <span>Candidate should be <strong>medically fit</strong>.</span>
                </li>
            </ul>

            <div class="pt-4 border-t border-slate-800 text-[11px] text-slate-400 leading-relaxed space-y-2 bg-slate-900/50 p-4 rounded-xl">
                <p class="text-amber-300 font-bold flex items-center gap-1.5">
                    <i data-lucide="info" class="w-3.5 h-3.5 flex-shrink-0"></i>
                    Important Regulatory Note:
                </p>
                <p>
                    Individual universities or state admission authorities may prescribe additional requirements, so their current admission notification should also be checked. The INC currently lists B.Sc. Nursing as a 4-year programme.
                </p>
            </div>

            <div class="pt-2">
                <a href="{{ route('admissions') }}" class="w-full py-3 bg-teal-500 hover:bg-teal-400 text-blue-950 font-bold rounded-xl text-xs flex items-center justify-center gap-2 uppercase tracking-wide transition shadow-lg">
                    <span>View Admission Procedure</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            </div>
        </div>

    </div>

    <hr class="border-slate-200">

    <!-- 4-Year Curriculum Overview -->
    <div class="space-y-6" id="curriculum">
        <div>
            <span class="text-xs font-extrabold text-teal-600 uppercase tracking-wider block mb-1">Academic Structure</span>
            <h3 class="text-2xl md:text-3xl font-extrabold text-blue-950">Year-Wise Curriculum Overview</h3>
            <p class="text-sm text-slate-500 mt-1">Structured in accordance with the revised Indian Nursing Council & RUHS competency-based curriculum.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- 1st Year -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition space-y-3">
                <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                    <h5 class="font-extrabold text-base text-blue-950">1st Year</h5>
                    <span class="text-[10px] font-bold px-2 py-0.5 bg-blue-100 text-blue-800 rounded">Foundation</span>
                </div>
                <ul class="text-xs text-slate-600 space-y-1.5 leading-relaxed">
                    <li>• Applied Anatomy & Applied Physiology</li>
                    <li>• Applied Sociology & Psychology</li>
                    <li>• Applied Biochemistry & Nutrition</li>
                    <li>• Nursing Foundations (Theory & Clinical)</li>
                    <li>• Communicative English</li>
                    <li>• Health/Nursing Informatics & Technology</li>
                </ul>
            </div>

            <!-- 2nd Year -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition space-y-3">
                <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                    <h5 class="font-extrabold text-base text-blue-950">2nd Year</h5>
                    <span class="text-[10px] font-bold px-2 py-0.5 bg-teal-100 text-teal-800 rounded">Core Medical</span>
                </div>
                <ul class="text-xs text-slate-600 space-y-1.5 leading-relaxed">
                    <li>• Applied Microbiology & Infection Control</li>
                    <li>• Pharmacology I & II</li>
                    <li>• Pathology I & II and Genetics</li>
                    <li>• Adult Health Nursing I (Med-Surg I)</li>
                    <li>• Adult Health Nursing II (Med-Surg II)</li>
                    <li>• Professional Values & Ethics</li>
                </ul>
            </div>

            <!-- 3rd Year -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition space-y-3">
                <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                    <h5 class="font-extrabold text-base text-blue-950">3rd Year</h5>
                    <span class="text-[10px] font-bold px-2 py-0.5 bg-amber-100 text-amber-800 rounded">Specializations</span>
                </div>
                <ul class="text-xs text-slate-600 space-y-1.5 leading-relaxed">
                    <li>• Child Health Nursing I & II (Pediatrics)</li>
                    <li>• Mental Health Nursing I & II (Psychiatry)</li>
                    <li>• Community Health Nursing I</li>
                    <li>• Nursing Educational Technology</li>
                    <li>• Introduction to Forensic Nursing</li>
                    <li>• Nursing Research & Statistics</li>
                </ul>
            </div>

            <!-- 4th Year -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition space-y-3">
                <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                    <h5 class="font-extrabold text-base text-blue-950">4th Year</h5>
                    <span class="text-[10px] font-bold px-2 py-0.5 bg-purple-100 text-purple-800 rounded">Internship & OBG</span>
                </div>
                <ul class="text-xs text-slate-600 space-y-1.5 leading-relaxed">
                    <li>• Midwifery / Obstetrics & Gynecology (OBG)</li>
                    <li>• Community Health Nursing II</li>
                    <li>• Nursing Management & Leadership</li>
                    <li>• Integrated Clinical Internship (Hospital Postings)</li>
                    <li>• Research Project Submission</li>
                    <li>• Comprehensive Clinical Competency Exam</li>
                </ul>
            </div>
        </div>
    </div>

    <hr class="border-slate-200">

    <!-- Fee Structure & Transparency -->
    <div class="space-y-6" id="fees">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <span class="text-xs font-extrabold text-teal-600 uppercase tracking-wider block mb-1">Tuition & Financials</span>
                <h3 class="text-2xl md:text-3xl font-extrabold text-blue-950">Fee Structure (B.Sc. Nursing)</h3>
                <p class="text-sm text-slate-500 mt-1">Regulated fee schedule conforming with State Govt. of Rajasthan guidelines.</p>
            </div>
            <a href="{{ route('downloads') }}" class="px-4 py-2.5 bg-blue-900 hover:bg-blue-950 text-white font-bold rounded-lg text-xs flex items-center gap-1.5 self-start md:self-auto shadow-sm">
                <i data-lucide="file-text" class="w-4 h-4"></i>
                <span>Download Prospectus & Fee Sheet</span>
            </a>
        </div>

        <div class="overflow-x-auto rounded-2xl border border-slate-200 shadow-sm">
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
                        <td class="p-4 font-semibold text-slate-800">Tuition Fee (Annual)</td>
                        <td class="p-4 text-right text-slate-600">₹ 85,000</td>
                        <td class="p-4 text-right text-slate-600">₹ 85,000</td>
                        <td class="p-4 text-right text-slate-600">₹ 85,000</td>
                        <td class="p-4 text-right text-slate-600">₹ 85,000</td>
                    </tr>
                    <tr>
                        <td class="p-4 font-semibold text-slate-800">Clinical Postings & Lab Practical Fee</td>
                        <td class="p-4 text-right text-slate-600">₹ 15,000</td>
                        <td class="p-4 text-right text-slate-600">₹ 15,000</td>
                        <td class="p-4 text-right text-slate-600">₹ 15,000</td>
                        <td class="p-4 text-right text-slate-600">₹ 15,000</td>
                    </tr>
                    <tr>
                        <td class="p-4 font-semibold text-slate-800">Library, Journals & E-Resources</td>
                        <td class="p-4 text-right text-slate-600">₹ 5,000</td>
                        <td class="p-4 text-right text-slate-600">₹ 5,000</td>
                        <td class="p-4 text-right text-slate-600">₹ 5,000</td>
                        <td class="p-4 text-right text-slate-600">₹ 5,000</td>
                    </tr>
                    <tr>
                        <td class="p-4 font-semibold text-slate-800">Caution Money (One-Time Refundable)</td>
                        <td class="p-4 text-right text-teal-600 font-bold">₹ 10,000</td>
                        <td class="p-4 text-right text-slate-400">--</td>
                        <td class="p-4 text-right text-slate-400">--</td>
                        <td class="p-4 text-right text-slate-400">--</td>
                    </tr>
                    <tr class="bg-slate-50 font-extrabold text-blue-950 text-sm">
                        <td class="p-4">Total Annual Academic Fee</td>
                        <td class="p-4 text-right text-blue-900">₹ 1,15,000</td>
                        <td class="p-4 text-right text-blue-900">₹ 1,05,000</td>
                        <td class="p-4 text-right text-blue-900">₹ 1,05,000</td>
                        <td class="p-4 text-right text-blue-900">₹ 1,05,000</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <p class="text-xs text-slate-500 italic">
            * Note: Examination fees and university enrollment charges are payable directly to RUHS as per university notifications. Scholarship benefits for SC/ST/OBC/EWS are facilitated as per state government rules.
        </p>
    </div>

    <hr class="border-slate-200">

    <!-- Clinical Training & Hospital Tie-Ups -->
    <div class="bg-gradient-to-r from-blue-50 to-teal-50 p-8 rounded-3xl border border-teal-100/80 space-y-6">
        <div class="max-w-3xl space-y-2">
            <span class="text-xs font-extrabold text-teal-700 uppercase tracking-wider block">Clinical Experience</span>
            <h3 class="text-2xl font-extrabold text-blue-950">Hands-on Rotations at Kota's Premier Hospitals</h3>
            <p class="text-sm text-slate-600 leading-relaxed">
                Practical exposure is the core of our nursing training. Our students undergo mandatory clinical postings under expert supervision at top government and multi-specialty hospitals:
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-2">
                <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-900 flex items-center justify-center font-bold">1</div>
                <h4 class="font-extrabold text-blue-950 text-sm">MBS Govt. General Hospital, Kota</h4>
                <p class="text-xs text-slate-500">800+ bedded tertiary hospital offering exposure in emergency, ICU, trauma, and surgical wings.</p>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-2">
                <div class="w-10 h-10 rounded-xl bg-teal-100 text-teal-800 flex items-center justify-center font-bold">2</div>
                <h4 class="font-extrabold text-blue-950 text-sm">JK Lon Mother & Child Hospital, Kota</h4>
                <p class="text-xs text-slate-500">Dedicated maternal, pediatric ICU (NICU/PICU), and obstetrics care practicals.</p>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-2">
                <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center font-bold">3</div>
                <h4 class="font-extrabold text-blue-950 text-sm">Community Health Centers (CHCs / PHCs)</h4>
                <p class="text-xs text-slate-500">Field rural and urban health postings for immunization, maternal care, and public hygiene.</p>
            </div>
        </div>
    </div>

    <!-- Career & Scope After B.Sc. Nursing -->
    <div class="space-y-8" id="career-scope">
        <div>
            <span class="text-xs font-extrabold text-teal-600 uppercase tracking-wider block mb-1">Career & Future Scope</span>
            <h3 class="text-2xl md:text-3xl font-extrabold text-blue-950">Career & Scope After B.Sc. Nursing</h3>
            <p class="text-sm text-slate-600 mt-2 max-w-3xl leading-relaxed">
                B.Sc. Nursing offers a wide range of career opportunities in hospitals, community health, education, research, administration, and public health.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            
            <!-- 1. Staff Nurse / Nursing Officer -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition space-y-3">
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-900 flex items-center justify-center font-extrabold text-sm">
                    1
                </div>
                <h4 class="font-extrabold text-base text-blue-950">Staff Nurse / Nursing Officer</h4>
                <ul class="text-xs text-slate-600 space-y-1.5 leading-relaxed">
                    <li class="flex items-start gap-2">• Government and private hospitals</li>
                    <li class="flex items-start gap-2">• Medical colleges and specialty hospitals</li>
                    <li class="flex items-start gap-2">• Community health centres</li>
                </ul>
            </div>

            <!-- 2. Community Health Nurse -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition space-y-3">
                <div class="w-10 h-10 rounded-xl bg-teal-50 text-teal-800 flex items-center justify-center font-extrabold text-sm">
                    2
                </div>
                <h4 class="font-extrabold text-base text-blue-950">Community Health Nurse</h4>
                <ul class="text-xs text-slate-600 space-y-1.5 leading-relaxed">
                    <li class="flex items-start gap-2">• Primary Health Centres (PHCs)</li>
                    <li class="flex items-start gap-2">• Community health programmes</li>
                    <li class="flex items-start gap-2">• School and public health services</li>
                </ul>
            </div>

            <!-- 3. Nursing Educator -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition space-y-3">
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-800 flex items-center justify-center font-extrabold text-sm">
                    3
                </div>
                <h4 class="font-extrabold text-base text-blue-950">Nursing Educator</h4>
                <ul class="text-xs text-slate-600 space-y-1.5 leading-relaxed">
                    <li class="flex items-start gap-2">• Nursing colleges and schools</li>
                    <li class="flex items-start gap-2">• Clinical teaching and student supervision</li>
                    <li class="flex items-start gap-2">• With higher qualifications and experience, opportunities may include Tutor, Lecturer, and Principal roles, subject to applicable regulations.</li>
                </ul>
            </div>

            <!-- 4. Specialized Nursing -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition space-y-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-800 flex items-center justify-center font-extrabold text-sm">
                    4
                </div>
                <h4 class="font-extrabold text-base text-blue-950">Specialized Nursing</h4>
                <ul class="text-xs text-slate-600 space-y-1.5 leading-relaxed">
                    <li class="flex items-start gap-2">• Intensive Care Unit (ICU)</li>
                    <li class="flex items-start gap-2">• Operation theatre</li>
                    <li class="flex items-start gap-2">• Emergency and trauma care</li>
                    <li class="flex items-start gap-2">• Paediatric, psychiatric, oncology, and cardiac nursing</li>
                </ul>
            </div>

            <!-- 5. Government Sector -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition space-y-3">
                <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-800 flex items-center justify-center font-extrabold text-sm">
                    5
                </div>
                <h4 class="font-extrabold text-base text-blue-950">Government Sector</h4>
                <ul class="text-xs text-slate-600 space-y-1.5 leading-relaxed">
                    <li class="flex items-start gap-2">• Opportunities through government hospitals, health departments, AIIMS and other public healthcare institutions, depending on recruitment notifications and eligibility.</li>
                </ul>
            </div>

            <!-- 6. Nursing Administration -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition space-y-3">
                <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-800 flex items-center justify-center font-extrabold text-sm">
                    6
                </div>
                <h4 class="font-extrabold text-base text-blue-950">Nursing Administration</h4>
                <ul class="text-xs text-slate-600 space-y-1.5 leading-relaxed">
                    <li class="flex items-start gap-2">• Ward in-charge</li>
                    <li class="flex items-start gap-2">• Nursing supervisor</li>
                    <li class="flex items-start gap-2">• Nursing administrator/manager with appropriate experience and qualifications.</li>
                </ul>
            </div>

            <!-- 7. Higher Education -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition space-y-3">
                <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-800 flex items-center justify-center font-extrabold text-sm">
                    7
                </div>
                <h4 class="font-extrabold text-base text-blue-950">Higher Education</h4>
                <ul class="text-xs text-slate-600 space-y-1.5 leading-relaxed">
                    <li class="flex items-start gap-2">• M.Sc. Nursing</li>
                    <li class="flex items-start gap-2">• Post Basic B.Sc. Nursing (for eligible candidates)</li>
                    <li class="flex items-start gap-2">• Postgraduate/specialty programmes and research-oriented study</li>
                </ul>
            </div>

            <!-- 8. Research & Public Health -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition space-y-3">
                <div class="w-10 h-10 rounded-xl bg-cyan-50 text-cyan-800 flex items-center justify-center font-extrabold text-sm">
                    8
                </div>
                <h4 class="font-extrabold text-base text-blue-950">Research & Public Health</h4>
                <ul class="text-xs text-slate-600 space-y-1.5 leading-relaxed">
                    <li class="flex items-start gap-2">• Clinical research</li>
                    <li class="flex items-start gap-2">• Public health programmes</li>
                    <li class="flex items-start gap-2">• Research organizations and NGOs</li>
                </ul>
            </div>

            <!-- 9. International Opportunities -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition space-y-3">
                <div class="w-10 h-10 rounded-xl bg-teal-50 text-teal-900 flex items-center justify-center font-extrabold text-sm">
                    9
                </div>
                <h4 class="font-extrabold text-base text-blue-950">International Opportunities</h4>
                <ul class="text-xs text-slate-600 space-y-1.5 leading-relaxed">
                    <li class="flex items-start gap-2">• B.Sc. Nursing graduates may pursue nursing careers abroad, subject to the destination country's registration, licensing, examination, language, and immigration requirements.</li>
                </ul>
            </div>

        </div>
    </div>

    <!-- Call to Action Banner -->
    <div class="bg-gradient-to-r from-blue-950 to-blue-900 text-white p-8 md:p-12 rounded-3xl text-center space-y-6">
        <h3 class="text-2xl md:text-3xl font-extrabold">Ready to Begin Your Nursing Career?</h3>
        <p class="text-slate-300 text-xs md:text-sm max-w-xl mx-auto leading-relaxed">
            Admissions for the 2026-27 session of B.Sc. Nursing (4-Year Degree) are currently open. Contact our admission desk or submit your inquiry online.
        </p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="{{ route('admissions') }}" class="px-6 py-3 bg-teal-500 hover:bg-teal-400 text-blue-950 font-bold rounded-xl text-sm transition shadow-lg flex items-center gap-2">
                <span>Admission Guidelines</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
            <a href="{{ route('contact') }}" class="px-6 py-3 bg-white/10 hover:bg-white/20 text-white font-bold rounded-xl text-sm border border-white/20 transition flex items-center gap-2">
                <span>Contact Admission Cell</span>
                <i data-lucide="phone" class="w-4 h-4"></i>
            </a>
        </div>
    </div>

</div>
@endsection