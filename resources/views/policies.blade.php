@extends('layouts.app')

@section('title', 'Institutional Policies & Governance | MB College of Nursing, Kota')

@section('content')
<!-- Page Header -->
<div class="bg-gradient-to-r from-blue-900 via-blue-800 to-teal-800 text-white py-16 md:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl md:text-5xl font-extrabold tracking-tight mb-2">Policies & Governance</h2>
        <p class="text-slate-200 text-sm md:text-base max-w-xl">Review our anti-ragging commitments, grievance redressal cells, refund policies, and online usage terms.</p>
    </div>
</div>

<!-- Navigation Breadcrumbs -->
<div class="bg-slate-100 py-3 border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-xs text-slate-500 flex gap-2">
        <a href="{{ route('home') }}" class="hover:text-blue-900">Home</a>
        <span>/</span>
        <span class="font-semibold text-slate-700">Policies & Governance</span>
    </div>
</div>

<!-- Main Section -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24 grid grid-cols-1 lg:grid-cols-12 gap-12" x-data="{ activePolicy: '{{ $type }}' }">

    <!-- Tab Controls (4 Columns) -->
    <div class="lg:col-span-4 space-y-4">
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm space-y-3">
            <h4 class="font-extrabold text-blue-950 text-base border-b border-slate-100 pb-3">Governance Index</h4>

            <div class="flex flex-col gap-1.5 text-xs md:text-sm">
                <button @click="activePolicy = 'anti-ragging'" :class="activePolicy === 'anti-ragging' ? 'bg-blue-50 text-blue-900 font-bold border-l-4 border-teal-500' : 'text-slate-600 hover:bg-slate-50'" class="px-4 py-3 rounded-lg text-left transition focus:outline-none flex justify-between items-center">
                    <span>Anti-Ragging Statement</span>
                    <i data-lucide="shield-alert" class="w-4 h-4 text-red-500"></i>
                </button>
                <button @click="activePolicy = 'grievance'" :class="activePolicy === 'grievance' ? 'bg-blue-50 text-blue-900 font-bold border-l-4 border-teal-500' : 'text-slate-600 hover:bg-slate-50'" class="px-4 py-3 rounded-lg text-left transition focus:outline-none flex justify-between items-center">
                    <span>Grievance Redressal Cell</span>
                    <i data-lucide="scale" class="w-4 h-4 text-teal-600"></i>
                </button>
                <button @click="activePolicy = 'refund'" :class="activePolicy === 'refund' ? 'bg-blue-50 text-blue-900 font-bold border-l-4 border-teal-500' : 'text-slate-600 hover:bg-slate-50'" class="px-4 py-3 rounded-lg text-left transition focus:outline-none flex justify-between items-center">
                    <span>Fee Refund Policy</span>
                    <i data-lucide="wallet" class="w-4 h-4 text-amber-500"></i>
                </button>
                <button @click="activePolicy = 'privacy'" :class="activePolicy === 'privacy' ? 'bg-blue-50 text-blue-900 font-bold border-l-4 border-teal-500' : 'text-slate-600 hover:bg-slate-50'" class="px-4 py-3 rounded-lg text-left transition focus:outline-none flex justify-between items-center">
                    <span>Privacy Policy</span>
                    <i data-lucide="lock" class="w-4 h-4 text-slate-500"></i>
                </button>
                <button @click="activePolicy = 'terms'" :class="activePolicy === 'terms' ? 'bg-blue-50 text-blue-900 font-bold border-l-4 border-teal-500' : 'text-slate-600 hover:bg-slate-50'" class="px-4 py-3 rounded-lg text-left transition focus:outline-none flex justify-between items-center">
                    <span>Terms & Conditions</span>
                    <i data-lucide="file-text" class="w-4 h-4 text-slate-500"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Policy Content display (8 Columns) -->
    <div class="lg:col-span-8 bg-white p-8 md:p-10 rounded-2xl border border-slate-100 shadow-sm min-h-[400px]">

        <!-- Anti-Ragging Policy Statement -->
        <div x-show="activePolicy === 'anti-ragging'" class="space-y-6">
            <span class="inline-block bg-red-100 text-red-800 text-[10px] font-bold px-2 py-0.5 rounded uppercase">Zero Tolerance Policy</span>
            <h3 class="text-2xl font-extrabold text-blue-950">Anti-Ragging Policy Statement</h3>

            <div class="text-xs md:text-sm text-slate-600 space-y-4 leading-relaxed">
                <p>
                    Ragging is strictly prohibited inside and outside the college campus as per directives from the Honorable Supreme Court of India and regulations of the Indian Nursing Council (INC) & UGC.
                </p>

                <h4 class="font-extrabold text-blue-900 text-base">Penalties for Ragging</h4>
                <p>
                    Any student found indulging in ragging will be subject to immediate disciplinary actions including:
                </p>
                <ul class="list-disc pl-5 space-y-2">
                    <li>Suspension or expulsion from the college and hostel.</li>
                    <li>Withholding results and scholarship grants.</li>
                    <li>Filing of a criminal First Information Report (FIR) with the local police station.</li>
                </ul>

                <div class="bg-red-50 p-4 border-l-4 border-red-500 text-red-900 rounded">
                    <strong>24/7 Helpline:</strong> In case of any ragging attempts, call the Anti-Ragging Squad Warden directly at <strong>+91 294 240 0010</strong> or email <strong>antiragging@mbnursing.org</strong>.
                </div>
            </div>
        </div>

        <!-- Grievance Redressal Committee -->
        <div x-show="activePolicy === 'grievance'" class="space-y-6" style="display: none;">
            <span class="inline-block bg-teal-100 text-teal-800 text-[10px] font-bold px-2 py-0.5 rounded uppercase">Student Welfare</span>
            <h3 class="text-2xl font-extrabold text-blue-950">Grievance Redressal Committee</h3>

            <div class="text-xs md:text-sm text-slate-600 space-y-4 leading-relaxed">
                <p>
                    We maintain a dedicated cell to address students' concerns regarding academic evaluations, hostel hygiene, dining services, and interpersonal safety.
                </p>

                <h4 class="font-extrabold text-blue-900 text-base">Committee Members</h4>
                <div class="overflow-x-auto rounded-lg border border-slate-200 mt-2">
                    <table class="w-full text-left border-collapse text-xs md:text-sm">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-slate-700 font-bold">
                                <th class="p-3">Member Name</th>
                                <th class="p-3">Designation</th>
                                <th class="p-3">Committee Role</th>
                                <th class="p-3">Email Address</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            <tr>
                                <td class="p-3 font-bold text-blue-950">Dr. Manthan Tiwari</td>
                                <td class="p-3">Principal</td>
                                <td class="p-3 text-teal-700 font-semibold">Chairperson</td>
                                <td class="p-3">manthantiwari1981@gmail.com</td>
                            </tr>
                            <tr>
                                <td class="p-3 font-bold text-blue-950">Mr. Pavan Kumar</td>
                                <td class="p-3">Vice Principal</td>
                                <td class="p-3 text-slate-700 font-semibold">Coordinator</td>
                                <td class="p-3">mbnursingkota@gmail.com</td>
                            </tr>
                            <tr>
                                <td class="p-3 font-bold text-blue-950">Mrs. Jisha Zachariah</td>
                                <td class="p-3">Associate Professor & HOD</td>
                                <td class="p-3 text-slate-700 font-semibold">Welfare Member</td>
                                <td class="p-3">mbnursingkota@gmail.com</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Refund Policy -->
        <div x-show="activePolicy === 'refund'" class="space-y-6" style="display: none;">
            <span class="inline-block bg-amber-100 text-amber-800 text-[10px] font-bold px-2 py-0.5 rounded uppercase">Fee Policies</span>
            <h3 class="text-2xl font-extrabold text-blue-950">Admission Fee Refund Policy</h3>

            <div class="text-xs md:text-sm text-slate-600 space-y-4 leading-relaxed">
                <p>
                    Refunds of admission fees upon withdrawal of admission adhere to guidelines set by the State Government and RUHS University:
                </p>
                <div class="overflow-x-auto rounded-lg border border-slate-200 mt-2">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-slate-700 font-bold">
                                <th class="p-3">Time of Withdrawal Request</th>
                                <th class="p-3">Refund Amount</th>
                                <th class="p-3">Deduction applied</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            <tr>
                                <td class="p-3 font-semibold">15 Days or more before term starts</td>
                                <td class="p-3 text-teal-600 font-bold">90% of tuition fee</td>
                                <td class="p-3">10% Processing charges</td>
                            </tr>
                            <tr>
                                <td class="p-3 font-semibold">Less than 15 days before term starts</td>
                                <td class="p-3 text-teal-600 font-bold">80% of tuition fee</td>
                                <td class="p-3">20% Processing charges</td>
                            </tr>
                            <tr>
                                <td class="p-3 font-semibold">Within 30 days after term starts</td>
                                <td class="p-3 text-teal-600 font-bold">50% of tuition fee</td>
                                <td class="p-3">50% Processing charges</td>
                            </tr>
                            <tr>
                                <td class="p-3 font-semibold">Beyond 30 days of term starts</td>
                                <td class="p-3 text-red-600 font-bold">No Refund</td>
                                <td class="p-3">100% Tuition fee forfeited</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <p class="text-[11px] text-slate-400">
                    * Caution money is refundable in full at any stage of withdrawal, subject to clearing library and hostel dues.
                </p>
            </div>
        </div>

        <!-- Privacy Policy -->
        <div x-show="activePolicy === 'privacy'" class="space-y-6" style="display: none;">
            <span class="inline-block bg-slate-100 text-slate-800 text-[10px] font-bold px-2 py-0.5 rounded uppercase">Legal Information</span>
            <h3 class="text-2xl font-extrabold text-blue-950">Privacy Policy</h3>

            <div class="text-xs md:text-sm text-slate-600 space-y-4 leading-relaxed">
                <p>
                    MB College of Nursing respects your privacy. This policy describes how we collect, use, and protect student information gathered during the application procedure and via our online portal.
                </p>
                <p>
                    We collect personal details (name, email, grades, identity cards) solely for evaluation and government registry compliance. We never sell or share student data with third-party advertising companies.
                </p>
            </div>
        </div>

        <!-- Terms & Conditions -->
        <div x-show="activePolicy === 'terms'" class="space-y-6" style="display: none;">
            <span class="inline-block bg-slate-100 text-slate-800 text-[10px] font-bold px-2 py-0.5 rounded uppercase">Legal Information</span>
            <h3 class="text-2xl font-extrabold text-blue-950">Terms & Conditions</h3>

            <div class="text-xs md:text-sm text-slate-600 space-y-4 leading-relaxed">
                <p>
                    By using this website, you agree to comply with our online usage guidelines. The content, logo, images, syllabus PDFs, and documents hosted here are the intellectual property of the MB Educational Trust, Kota.
                </p>
                <p>
                    Any unauthorized duplication of curriculum PDFs or gallery media without explicit written consent from the Principal is subject to intellectual property laws.
                </p>
            </div>
        </div>

    </div>

</div>
@endsection