@extends('layouts.app')

@section('title', 'Home | MB College of Nursing, Kota')

@section('content')
<div x-data="{ currentSlide: 0, slides: [
    { image: 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=1920&q=80', title: 'Empowering Care, Inspiring Hope', subtitle: 'Pioneering excellence in nursing education and clinical practice.' },
    { image: 'https://images.unsplash.com/photo-1584515979956-d9f6e5d09982?auto=format&fit=crop&w=1920&q=80', title: 'World-Class Clinical Training', subtitle: 'Practical training at 500-bed affiliated hospitals with modern amenities.' },
    { image: 'https://images.unsplash.com/photo-1582750433449-648ed127bb54?auto=format&fit=crop&w=1920&q=80', title: '100% Placement Record', subtitle: 'Our graduates are serving in premier healthcare institutions globally.' }
] }" x-init="setInterval(() => currentSlide = (currentSlide + 1) % slides.length, 6000)" class="relative h-[480px] md:h-[600px] overflow-hidden bg-blue-950">

    <!-- Hero Slides -->
    <template x-for="(slide, index) in slides" :key="index">
        <div x-show="currentSlide === index"
            x-transition:enter="transition ease-out duration-1000"
            x-transition:enter-start="opacity-0 scale-105"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-500"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="absolute inset-0 w-full h-full">
            <!-- Background Image with Overlay -->
            <div class="absolute inset-0 bg-gradient-to-r from-blue-950/90 via-blue-900/60 to-transparent z-10"></div>
            <img :src="slide.image" :alt="slide.title" class="w-full h-full object-cover">

            <!-- Hero Content -->
            <div class="absolute inset-0 z-20 flex items-center">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
                    <div class="max-w-2xl text-white">
                        <span class="inline-block bg-amber-400 text-blue-950 text-xs font-bold uppercase tracking-widest px-3 py-1 rounded-full mb-4">
                            Admissions Open 2026-27
                        </span>
                        <h2 class="text-3xl md:text-5xl lg:text-6xl font-extrabold tracking-tight mb-4 leading-tight" x-text="slide.title"></h2>
                        <p class="text-sm md:text-lg text-slate-200 mb-8 max-w-xl leading-relaxed" x-text="slide.subtitle"></p>
                        <div class="flex flex-wrap gap-4">
                            <a href="{{ route('admissions') }}" class="px-6 py-3 bg-gradient-to-r from-teal-500 to-teal-600 hover:from-teal-600 hover:to-teal-700 text-white font-bold rounded-lg shadow-lg hover:shadow-teal-500/20 transition-all flex items-center gap-2">
                                <i data-lucide="file-text" class="w-4 h-4"></i>
                                Apply Now
                            </a>
                            <a href="{{ route('courses') }}" class="px-6 py-3 bg-white/10 hover:bg-white/20 border border-white/20 text-white font-bold rounded-lg backdrop-blur-sm transition flex items-center gap-2">
                                <i data-lucide="book-open" class="w-4 h-4 text-amber-400"></i>
                                Explore Courses
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </template>

    <!-- Slide Indicators -->
    <div class="absolute bottom-6 left-0 right-0 z-25 flex justify-center gap-2">
        <template x-for="(slide, index) in slides" :key="index">
            <button @click="currentSlide = index"
                :class="currentSlide === index ? 'bg-amber-400 w-8' : 'bg-white/40 w-2.5'"
                class="h-2.5 rounded-full transition-all duration-300 focus:outline-none"></button>
        </template>
    </div>
</div>

<!-- Stat Banner -->
<section class="relative z-30 -mt-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-2xl shadow-xl border border-slate-100 p-6 md:p-8 grid grid-cols-2 lg:grid-cols-4 gap-6 text-center">
        <div class="p-4 border-r border-slate-100 last:border-0">
            <div class="text-3xl md:text-4xl font-extrabold text-blue-900 mb-1">14+ Years</div>
            <div class="text-xs md:text-sm font-semibold text-slate-500 uppercase tracking-wider">Educational Legacy</div>
        </div>
        <div class="p-4 lg:border-r border-slate-100">
            <div class="text-3xl md:text-4xl font-extrabold text-blue-900 mb-1">1,800+</div>
            <div class="text-xs md:text-sm font-semibold text-slate-500 uppercase tracking-wider">Alumni Working Globally</div>
        </div>
        <div class="p-4 border-r border-slate-100 last:border-0">
            <div class="text-3xl md:text-4xl font-extrabold text-blue-900 mb-1">500+ Beds</div>
            <div class="text-xs md:text-sm font-semibold text-slate-500 uppercase tracking-wider">Affiliated Teaching Hospital</div>
        </div>
        <div class="p-4">
            <div class="text-3xl md:text-4xl font-extrabold text-teal-600 mb-1">100%</div>
            <div class="text-xs md:text-sm font-semibold text-slate-500 uppercase tracking-wider">Clinical Posting Placement</div>
        </div>
    </div>
</section>

<!-- Welcome Section -->
<section class="py-16 md:py-24 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        <!-- Message Image Column -->
        <div class="lg:col-span-5 relative">
            <div class="absolute -top-4 -left-4 w-24 h-24 bg-amber-400 rounded-2xl -z-10 opacity-70"></div>
            <div class="absolute -bottom-4 -right-4 w-32 h-32 bg-teal-500 rounded-2xl -z-10 opacity-70"></div>
            <img src="{{ $principalMessage->photo_url ?? 'https://images.unsplash.com/photo-1594824813573-246434de83fb?auto=format&fit=crop&w=600&q=80' }}" alt="Principal Photo" class="w-full h-[400px] object-cover rounded-2xl shadow-lg border-4 border-white">
            <div class="absolute bottom-4 left-4 right-4 bg-blue-950/90 backdrop-blur-sm p-4 rounded-xl text-white">
                <h4 class="font-extrabold text-base">{{ $principalMessage->name ?? 'Dr. Mary D\'Souza' }}</h4>
                <p class="text-xs text-amber-400 font-semibold">{{ $principalMessage->designation ?? 'Principal, MB College of Paramedical & Nursing Education' }}</p>
            </div>
        </div>
        <!-- Welcome Text Column -->
        <div class="lg:col-span-7">
            <span class="text-xs font-extrabold text-teal-600 uppercase tracking-wider block mb-2">Message from Leadership</span>
            <h3 class="text-2xl md:text-3xl lg:text-4xl font-extrabold text-blue-950 leading-tight mb-6">
                Leading the Way in Compassionate Healthcare Education
            </h3>
            <p class="text-sm md:text-base text-slate-600 leading-relaxed mb-6">
                {{ $principalMessage->message ?? 'Welcome to MB College of Paramedical & Nursing Education, where we prepare students to meet the challenges of modern clinical practice. Nursing is not just a profession; it is a calling that requires a unique blend of scientific knowledge, technological capability, and deep human compassion. Our institution provides students with cutting-edge laboratories, smart classrooms, and clinical posting opportunities at Kota\'s top government and private medical institutions.' }}
            </p>
            <div class="flex items-center gap-4">
                <a href="{{ route('about') }}" class="px-5 py-2.5 bg-blue-900 text-white font-bold rounded-lg text-sm hover:bg-blue-950 transition flex items-center gap-1.5 shadow">
                    Read Full Message
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
                <a href="{{ route('about') }}#approvals" class="text-sm font-semibold text-slate-600 hover:text-blue-900 flex items-center gap-1.5">
                    View Approvals & Govt NOC
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Course Showcase -->
<section class="py-16 md:py-24 bg-white border-y border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-16">
            <span class="text-xs font-extrabold text-teal-600 uppercase tracking-wider block mb-2">Our Programs</span>
            <h3 class="text-2xl md:text-3xl font-extrabold text-blue-950 mb-4">Nursing Programs Offered</h3>
            <p class="text-sm text-slate-500">
                Explore our state-approved, council-recognized undergraduate and postgraduate nursing programs designed to prepare you for global healthcare careers.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- GNM -->
            <div class="bg-slate-50 rounded-2xl border border-slate-100 hover:border-blue-100 hover:shadow-lg transition-all duration-300 p-6 flex flex-col h-full group">
                <div class="bg-amber-400/20 text-amber-800 w-12 h-12 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition duration-300">
                    <i data-lucide="heart-pulse" class="w-6 h-6"></i>
                </div>
                <h4 class="font-extrabold text-lg text-blue-950 mb-2">GNM</h4>
                <p class="text-xs font-semibold text-teal-600 mb-4 uppercase tracking-wider">General Nursing & Midwifery</p>
                <ul class="text-xs text-slate-500 space-y-2 mb-6 flex-grow">
                    <li class="flex items-center gap-1.5"><i data-lucide="calendar" class="w-3.5 h-3.5 text-blue-900"></i> Duration: 3 Years</li>
                    <li class="flex items-center gap-1.5"><i data-lucide="users" class="w-3.5 h-3.5 text-blue-900"></i> Intake: 60 Seats</li>
                    <li class="flex items-center gap-1.5"><i data-lucide="check" class="w-3.5 h-3.5 text-teal-600"></i> 10+2 with PCB (40% marks)</li>
                </ul>
                <a href="{{ route('courses') }}#gnm" class="text-xs font-bold text-blue-900 hover:text-amber-500 flex items-center gap-1 mt-auto">
                    Details & Fee Structure <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                </a>
            </div>

            <!-- B.Sc Nursing -->
            <div class="bg-slate-50 rounded-2xl border border-slate-100 hover:border-blue-100 hover:shadow-lg transition-all duration-300 p-6 flex flex-col h-full group">
                <div class="bg-teal-500/20 text-teal-800 w-12 h-12 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition duration-300">
                    <i data-lucide="award" class="w-6 h-6"></i>
                </div>
                <h4 class="font-extrabold text-lg text-blue-950 mb-2">B.Sc. Nursing</h4>
                <p class="text-xs font-semibold text-teal-600 mb-4 uppercase tracking-wider">Bachelor of Science in Nursing</p>
                <ul class="text-xs text-slate-500 space-y-2 mb-6 flex-grow">
                    <li class="flex items-center gap-1.5"><i data-lucide="calendar" class="w-3.5 h-3.5 text-blue-900"></i> Duration: 4 Years</li>
                    <li class="flex items-center gap-1.5"><i data-lucide="users" class="w-3.5 h-3.5 text-blue-900"></i> Intake: 60 Seats</li>
                    <li class="flex items-center gap-1.5"><i data-lucide="check" class="w-3.5 h-3.5 text-teal-600"></i> 10+2 with PCB (45% marks)</li>
                </ul>
                <a href="{{ route('courses') }}#bsc" class="text-xs font-bold text-blue-900 hover:text-amber-500 flex items-center gap-1 mt-auto">
                    Details & Fee Structure <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                </a>
            </div>

            <!-- Post Basic B.Sc -->
            <div class="bg-slate-50 rounded-2xl border border-slate-100 hover:border-blue-100 hover:shadow-lg transition-all duration-300 p-6 flex flex-col h-full group">
                <div class="bg-blue-500/20 text-blue-800 w-12 h-12 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition duration-300">
                    <i data-lucide="graduation-cap" class="w-6 h-6"></i>
                </div>
                <h4 class="font-extrabold text-lg text-blue-950 mb-2">Post Basic B.Sc.</h4>
                <p class="text-xs font-semibold text-teal-600 mb-4 uppercase tracking-wider">Post Basic B.Sc. Nursing</p>
                <ul class="text-xs text-slate-500 space-y-2 mb-6 flex-grow">
                    <li class="flex items-center gap-1.5"><i data-lucide="calendar" class="w-3.5 h-3.5 text-blue-900"></i> Duration: 2 Years</li>
                    <li class="flex items-center gap-1.5"><i data-lucide="users" class="w-3.5 h-3.5 text-blue-900"></i> Intake: 30 Seats</li>
                    <li class="flex items-center gap-1.5"><i data-lucide="check" class="w-3.5 h-3.5 text-teal-600"></i> Registered GNM Passout</li>
                </ul>
                <a href="{{ route('courses') }}#postbasic" class="text-xs font-bold text-blue-900 hover:text-amber-500 flex items-center gap-1 mt-auto">
                    Details & Fee Structure <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                </a>
            </div>

            <!-- M.Sc Nursing -->
            <div class="bg-slate-50 rounded-2xl border border-slate-100 hover:border-blue-100 hover:shadow-lg transition-all duration-300 p-6 flex flex-col h-full group">
                <div class="bg-purple-500/20 text-purple-800 w-12 h-12 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition duration-300">
                    <i data-lucide="stethoscope" class="w-6 h-6"></i>
                </div>
                <h4 class="font-extrabold text-lg text-blue-950 mb-2">M.Sc. Nursing</h4>
                <p class="text-xs font-semibold text-teal-600 mb-4 uppercase tracking-wider">Master of Science in Nursing</p>
                <ul class="text-xs text-slate-500 space-y-2 mb-6 flex-grow">
                    <li class="flex items-center gap-1.5"><i data-lucide="calendar" class="w-3.5 h-3.5 text-blue-900"></i> Duration: 2 Years</li>
                    <li class="flex items-center gap-1.5"><i data-lucide="users" class="w-3.5 h-3.5 text-blue-900"></i> Intake: 25 Seats</li>
                    <li class="flex items-center gap-1.5"><i data-lucide="check" class="w-3.5 h-3.5 text-teal-600"></i> B.Sc Nursing + 1 Yr Exp.</li>
                </ul>
                <a href="{{ route('courses') }}#msc" class="text-xs font-bold text-blue-900 hover:text-amber-500 flex items-center gap-1 mt-auto">
                    Details & Fee Structure <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Dual Layout: News & Events AND Quick Inquiry -->
<section class="py-16 md:py-24 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12">

        <!-- News & Announcements (7 Columns) -->
        <div class="lg:col-span-7">
            <h3 class="text-xl md:text-2xl font-extrabold text-blue-950 mb-8 flex items-center gap-2">
                <i data-lucide="clipboard-list" class="text-teal-600"></i>
                News & Announcements
            </h3>

            <div class="space-y-4">
                <div class="bg-white p-5 rounded-xl border border-slate-100 hover:shadow-md transition flex items-start gap-4">
                    <div class="bg-blue-50 text-blue-900 w-16 h-16 rounded-xl flex-shrink-0 flex flex-col items-center justify-center font-bold">
                        <span class="text-lg leading-none">15</span>
                        <span class="text-[10px] uppercase font-bold text-teal-600">Sep</span>
                    </div>
                    <div>
                        <span class="inline-block bg-teal-100 text-teal-800 text-[10px] font-bold px-2 py-0.5 rounded mb-1.5">Academics</span>
                        <h4 class="font-bold text-sm md:text-base text-blue-950 mb-1">National Level Nursing Seminar - registration open</h4>
                        <p class="text-xs text-slate-500">Keynote lectures on advanced clinical emergency nursing practices by global speakers.</p>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-xl border border-slate-100 hover:shadow-md transition flex items-start gap-4">
                    <div class="bg-blue-50 text-blue-900 w-16 h-16 rounded-xl flex-shrink-0 flex flex-col items-center justify-center font-bold">
                        <span class="text-lg leading-none">20</span>
                        <span class="text-[10px] uppercase font-bold text-teal-600">Sep</span>
                    </div>
                    <div>
                        <span class="inline-block bg-amber-100 text-amber-800 text-[10px] font-bold px-2 py-0.5 rounded mb-1.5">Event</span>
                        <h4 class="font-bold text-sm md:text-base text-blue-950 mb-1">Convocation & Graduation Ceremony 2026</h4>
                        <p class="text-xs text-slate-500">Honoring the passing out batch with excellence awards. Chief Guest: RUHS VC.</p>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-xl border border-slate-100 hover:shadow-md transition flex items-start gap-4">
                    <div class="bg-blue-50 text-blue-900 w-16 h-16 rounded-xl flex-shrink-0 flex flex-col items-center justify-center font-bold">
                        <span class="text-lg leading-none">30</span>
                        <span class="text-[10px] uppercase font-bold text-teal-600">Sep</span>
                    </div>
                    <div>
                        <span class="inline-block bg-red-100 text-red-800 text-[10px] font-bold px-2 py-0.5 rounded mb-1.5">Admission</span>
                        <h4 class="font-bold text-sm md:text-base text-blue-950 mb-1">Last Date to Submit Application Forms</h4>
                        <p class="text-xs text-slate-500">Admissions portal closes for the session 2026-2027. Offline submissions till 4 PM.</p>
                    </div>
                </div>
            </div>

            <div class="mt-6 text-right">
                <a href="{{ route('downloads') }}" class="text-sm font-bold text-teal-600 hover:text-blue-950 inline-flex items-center gap-1.5">
                    View Academic Calendar <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            </div>
        </div>

        <!-- Quick Inquiry Form (5 Columns) -->
        <div class="lg:col-span-5 bg-white p-6 md:p-8 rounded-2xl shadow-lg border border-slate-100">
            <h3 class="text-xl font-extrabold text-blue-950 mb-2 flex items-center gap-2">
                <i data-lucide="send" class="text-amber-500"></i>
                Admissions Inquiry
            </h3>
            <p class="text-xs text-slate-500 mb-6">Have questions? Fill this simple form and our counselor will call you within 24 hours.</p>

            @if(session('success'))
            <div class="mb-6 p-4 bg-teal-50 border-l-4 border-teal-500 text-teal-800 text-xs font-semibold rounded">
                {{ session('success') }}
            </div>
            @endif

            <form action="{{ route('contact.submit') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase">Full Name *</label>
                    <input type="text" name="name" required class="w-full px-4 py-2.5 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-900" placeholder="e.g. Rahul Sharma">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase">Email Address *</label>
                        <input type="email" name="email" required class="w-full px-4 py-2.5 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-900" placeholder="name@email.com">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase">Phone Number *</label>
                        <input type="text" name="phone" required class="w-full px-4 py-2.5 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-900" placeholder="+91 94140 XXXXX">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase">Select Course *</label>
                    <select name="course" required class="w-full px-4 py-2.5 border border-slate-200 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-900">
                        <option value="">-- Choose Course --</option>
                        <option value="GNM">General Nursing & Midwifery (GNM)</option>
                        <option value="BSc Nursing">Bachelor of Science in Nursing (B.Sc.)</option>
                        <option value="Post Basic BSc">Post Basic B.Sc. Nursing</option>
                        <option value="MSc Nursing">Master of Science in Nursing (M.Sc.)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase">Short Message / Query</label>
                    <textarea name="message" rows="3" required class="w-full px-4 py-2.5 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-900" placeholder="Ask about syllabus, hostels, fees, etc."></textarea>
                </div>
                <button type="submit" class="w-full py-3 bg-gradient-to-r from-blue-900 to-blue-950 text-white font-bold rounded-lg text-sm hover:from-blue-950 hover:to-slate-900 shadow-md transition-all">
                    Submit Inquiry Request
                </button>
            </form>
        </div>

    </div>
</section>

<!-- Clinical Posting & Testimonials Banner -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h3 class="text-center text-xs font-extrabold text-teal-600 uppercase tracking-widest mb-10">Affiliated Practical Posting Partners</h3>
        <div class="flex flex-wrap justify-center items-center gap-8 md:gap-16 opacity-60 grayscale hover:grayscale-0 transition duration-300">
            <span class="text-lg md:text-xl font-extrabold text-slate-400 tracking-wider">MBS Gov Hospital Kota (1000 Bed)</span>
            <span class="text-lg md:text-xl font-extrabold text-slate-400 tracking-wider">JK Lon Mother & Child Hospital (350 Bed)</span>
            <span class="text-lg md:text-xl font-extrabold text-slate-400 tracking-wider">New Medical College Hospital (500 Bed)</span>
            <span class="text-lg md:text-xl font-extrabold text-slate-400 tracking-wider">Kota Multispecialty Hospital</span>
        </div>
    </div>
</section>
@endsection