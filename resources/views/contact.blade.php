@extends('layouts.app')

@section('title', 'Contact Us | MB College of Nursing, Kota')

@section('content')
<!-- Page Header -->
<div class="bg-gradient-to-r from-blue-900 via-blue-800 to-teal-800 text-white py-16 md:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl md:text-5xl font-extrabold tracking-tight mb-2">Contact Our Office</h2>
        <p class="text-slate-200 text-sm md:text-base max-w-xl">Have queries? Reach out to our admissions counselor, principal's desk, or administrative head office.</p>
    </div>
</div>

<!-- Navigation Breadcrumbs -->
<div class="bg-slate-100 py-3 border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-xs text-slate-500 flex gap-2">
        <a href="{{ route('home') }}" class="hover:text-blue-900">Home</a>
        <span>/</span>
        <span class="font-semibold text-slate-700">Contact Us</span>
    </div>
</div>

<!-- Main Section -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24 grid grid-cols-1 lg:grid-cols-12 gap-12">

    <!-- Contact Info Cards (5 Columns) -->
    <div class="lg:col-span-5 space-y-8">

        <!-- Address & Hours Card -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm space-y-6">
            <h4 class="font-extrabold text-blue-950 text-base border-b border-slate-100 pb-3 flex items-center gap-2">
                <i data-lucide="map" class="text-teal-600"></i>
                College Location
            </h4>

            <div class="space-y-4 text-xs md:text-sm text-slate-600">
                <p class="flex items-start gap-2.5">
                    <i data-lucide="map-pin" class="w-5 h-5 text-teal-600 flex-shrink-0 mt-0.5"></i>
                    <span><strong>Campus Address:</strong><br>MB College of Paramedical & Nursing Education, Sector-B, Rangbari Road, Mahaveer Nagar-3, Kota (Raj.) 324005</span>
                </p>
                <hr class="border-slate-100">
                <p class="flex items-center gap-2.5">
                    <i data-lucide="clock" class="w-5 h-5 text-teal-600 flex-shrink-0"></i>
                    <span><strong>Office Hours:</strong> 10:00 AM - 5:00 PM (Mon - Sat)</span>
                </p>
            </div>
        </div>

        <!-- Phone & Email Contacts Card -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm space-y-6">
            <h4 class="font-extrabold text-blue-950 text-base border-b border-slate-100 pb-3 flex items-center gap-2">
                <i data-lucide="phone-call" class="text-teal-600"></i>
                Direct Contacts
            </h4>

            <div class="space-y-4 text-xs md:text-sm text-slate-600">
                <!-- Phone Numbers -->
                <div class="space-y-2">
                    <span class="block text-[10px] font-extrabold text-slate-400 uppercase tracking-widest">Phone Hotlines</span>
                    <p class="flex justify-between">
                        <span>Office Lines:</span>
                        <a href="tel:9950480602" class="font-bold text-blue-950 hover:underline">9950480602 / 9694230330</a>
                    </p>
                    <p class="flex justify-between">
                        <span>Principal Desk:</span>
                        <a href="tel:9694230330" class="font-bold text-blue-950 hover:underline">9694230330 (Dr. Manthan Tiwari)</a>
                    </p>
                    <p class="flex justify-between">
                        <span>General Enquiry:</span>
                        <a href="tel:9950480602" class="font-bold text-blue-950 hover:underline">9694230330 / 9950480602</a>
                    </p>
                </div>

                <hr class="border-slate-100">

                <!-- Emails -->
                <div class="space-y-2">
                    <span class="block text-[10px] font-extrabold text-slate-400 uppercase tracking-widest">Email Channels</span>
                    <p class="flex justify-between">
                        <span>Admissions:</span>
                        <a href="mailto:mbnursingkota@gmail.com" class="font-bold text-teal-600 hover:underline">mbnursingkota@gmail.com</a>
                    </p>
                    <p class="flex justify-between">
                        <span>HR & Dean Desk:</span>
                        <a href="mailto:manthantiwari1981@gmail.com" class="font-bold text-teal-600 hover:underline">manthantiwari1981@gmail.com</a>
                    </p>
                    <p class="flex justify-between">
                        <span>General Queries:</span>
                        <a href="mailto:mbnursingkota@gmail.com" class="font-bold text-teal-600 hover:underline">mbnursingkota@gmail.com</a>
                    </p>
                </div>
            </div>
        </div>

    </div>

    <!-- Map & Form Section (7 Columns) -->
    <div class="lg:col-span-7 space-y-12">

        <!-- Contact/Inquiry Form -->
        <div class="bg-white p-6 md:p-8 rounded-2xl shadow-lg border border-slate-100 space-y-6">
            <h3 class="text-xl md:text-2xl font-extrabold text-blue-950 flex items-center gap-2">
                <i data-lucide="mail" class="text-amber-500"></i>
                Submit Academic Inquiry
            </h3>

            @if(session('success'))
            <div class="p-4 bg-teal-50 border-l-4 border-teal-500 text-teal-800 text-xs md:text-sm font-semibold rounded-lg">
                {{ session('success') }}
            </div>
            @endif

            @if ($errors->any())
            <div class="p-4 bg-red-50 border-l-4 border-red-500 text-red-800 text-xs rounded-lg">
                <ul class="list-disc pl-4 space-y-1">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('contact.submit') }}" method="POST" class="space-y-6">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase">Full Name *</label>
                        <input type="text" name="name" required value="{{ old('name') }}" class="w-full px-4 py-2.5 border border-slate-200 rounded-lg text-xs md:text-sm focus:outline-none focus:ring-2 focus:ring-blue-900" placeholder="e.g. Priyanjali Vyas">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase">Email Address *</label>
                        <input type="email" name="email" required value="{{ old('email') }}" class="w-full px-4 py-2.5 border border-slate-200 rounded-lg text-xs md:text-sm focus:outline-none focus:ring-2 focus:ring-blue-900" placeholder="name@email.com">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase">Phone Number *</label>
                        <input type="text" name="phone" required value="{{ old('phone') }}" class="w-full px-4 py-2.5 border border-slate-200 rounded-lg text-xs md:text-sm focus:outline-none focus:ring-2 focus:ring-blue-900" placeholder="+91 XXXXX XXXXX">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase">Interested Course</label>
                        <select name="course" class="w-full px-4 py-2.5 border border-slate-200 rounded-lg text-xs md:text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-900">
                            <option value="">-- Choose Course --</option>
                            <option value="GNM" {{ old('course') == 'GNM' ? 'selected' : '' }}>General Nursing (GNM)</option>
                            <option value="BSc Nursing" {{ old('course') == 'BSc Nursing' ? 'selected' : '' }}>Bachelor Degree (B.Sc.)</option>
                            <option value="Post Basic BSc" {{ old('course') == 'Post Basic BSc' ? 'selected' : '' }}>Post Basic B.Sc.</option>
                            <option value="MSc Nursing" {{ old('course') == 'MSc Nursing' ? 'selected' : '' }}>Master Degree (M.Sc.)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase">Subject *</label>
                    <input type="text" name="subject" required value="{{ old('subject') }}" class="w-full px-4 py-2.5 border border-slate-200 rounded-lg text-xs md:text-sm focus:outline-none focus:ring-2 focus:ring-blue-900" placeholder="e.g. Hostel accommodation query, fee structure details">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase">Message *</label>
                    <textarea name="message" rows="4" required class="w-full px-4 py-2.5 border border-slate-200 rounded-lg text-xs md:text-sm focus:outline-none focus:ring-2 focus:ring-blue-900" placeholder="Type your inquiry details here...">{{ old('message') }}</textarea>
                </div>

                <button type="submit" class="w-full py-3 bg-gradient-to-r from-blue-900 to-blue-950 text-white font-bold rounded-lg text-sm hover:from-blue-950 hover:to-slate-900 transition-all shadow shadow-blue-950/20">
                    Send Inquiry Message
                </button>
            </form>
        </div>

        <!-- Google Maps Location Frame Mockup -->
        <div class="space-y-4">
            <h4 class="font-extrabold text-blue-950 text-lg flex items-center gap-2">
                <i data-lucide="map-pin" class="text-teal-600"></i>
                Google Maps Location
            </h4>
            <div class="h-64 w-full bg-slate-100 rounded-2xl overflow-hidden border border-slate-200 relative flex items-center justify-center text-center p-6 text-slate-500">
                <div class="space-y-2">
                    <i data-lucide="navigation" class="w-8 h-8 mx-auto text-slate-400 animate-bounce"></i>
                    <p class="font-bold text-xs md:text-sm text-blue-950">Kota, Rajasthan, India (Coordinates: 25.1800° N, 75.8300° E)</p>
                    <p class="text-[10px] text-slate-400">Located in Mahaveer Nagar area, Kota, Rajasthan.</p>
                    <a href="https://maps.google.com/?q=25.18,75.83" target="_blank" class="inline-block mt-3 px-4 py-1.5 bg-blue-900 text-white text-[10px] font-bold rounded-lg hover:bg-blue-950 transition">
                        Open in Google Maps Application
                    </a>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection