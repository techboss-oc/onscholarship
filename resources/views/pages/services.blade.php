@extends('layouts.guest')

@section('title', 'Our Services')
@section('meta_description', 'Explore Onscholarship services including admission processing, scholarship placement, visa assistance, document authentication, and partner placements.')
@section('meta_keywords', 'Onscholarship, Services, Study Abroad, Admission Processing, Scholarships, Visa Assistance')

@section('content')
<div class="pt-28 pb-24 bg-slate-50 dark:bg-[#0b1120] border-b border-slate-200 dark:border-slate-800 relative z-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="text-sm font-bold text-[#f15a24] tracking-widest uppercase mb-2">What We Do</h2>
            <h3 class="text-3xl md:text-5xl font-black text-[#0f2441] dark:text-white brand-font">Our Premium Services</h3>
            <div class="w-24 h-1 bg-[#f15a24] mx-auto mt-6 rounded-full"></div>
            <p class="mt-6 text-slate-600 dark:text-slate-300 max-w-2xl mx-auto">We provide an end-to-end suite of services designed to ensure your transition to studying abroad is smooth, successful, and stress-free.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Service 1 -->
            <div class="p-8 rounded-[2rem] bg-white dark:bg-slate-800 shadow-lg hover:shadow-2xl transition duration-300 group border border-slate-200 dark:border-slate-700 hover:border-[#0f2441]/30 dark:hover:border-blue-400/30 relative overflow-hidden" data-aos="fade-up" data-aos-delay="100">
                <div class="absolute top-0 right-0 w-32 h-32 bg-blue-500/10 rounded-bl-[100px] pointer-events-none transition-transform group-hover:scale-110"></div>

                <div class="w-16 h-16 bg-[#0f2441] text-white rounded-2xl flex items-center justify-center mb-6 shadow-md">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                </div>
                <h4 class="text-2xl font-bold text-[#0f2441] dark:text-white mb-3 brand-font">Admission Processing</h4>
                <p class="text-slate-600 dark:text-slate-300 text-sm leading-relaxed">We handle your complete university application process, from document preparation to final submission, ensuring a higher acceptance rate.</p>
            </div>

            <!-- Service 2 -->
            <div class="p-8 rounded-[2rem] bg-white dark:bg-slate-800 shadow-lg hover:shadow-2xl transition duration-300 group border border-slate-200 dark:border-slate-700 hover:border-[#f15a24]/40 relative overflow-hidden" data-aos="fade-up" data-aos-delay="200">
                <div class="absolute top-0 right-0 w-32 h-32 bg-[#f15a24]/10 rounded-bl-[100px] pointer-events-none transition-transform group-hover:scale-110"></div>
                <div class="w-16 h-16 bg-[#f15a24] text-white rounded-2xl flex items-center justify-center mb-6 shadow-md">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h4 class="text-2xl font-bold text-[#0f2441] dark:text-white mb-3 brand-font">Scholarship Placement</h4>
                <p class="text-slate-600 dark:text-slate-300 text-sm leading-relaxed">We secure full and partial scholarships for eligible students, covering tuition, accommodation, and sometimes providing monthly stipends.</p>
            </div>

            <!-- Service 3 -->
            <div class="p-8 rounded-[2rem] bg-white dark:bg-slate-800 shadow-lg hover:shadow-2xl transition duration-300 group border border-slate-200 dark:border-slate-700 hover:border-blue-500/40 relative overflow-hidden" data-aos="fade-up" data-aos-delay="300">
                <div class="absolute top-0 right-0 w-32 h-32 bg-blue-500/10 rounded-bl-[100px] pointer-events-none transition-transform group-hover:scale-110"></div>
                <div class="w-16 h-16 bg-blue-600 text-white rounded-2xl flex items-center justify-center mb-6 shadow-md">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h4 class="text-2xl font-bold text-[#0f2441] dark:text-white mb-3 brand-font">Visa Assistance</h4>
                <p class="text-slate-600 dark:text-slate-300 text-sm leading-relaxed">From admission forms to your embassy interview, we guide you meticulously through the student visa application procedure.</p>
            </div>

            <!-- Service 4 -->
            <div class="p-8 rounded-[2rem] bg-white dark:bg-slate-800 shadow-lg hover:shadow-2xl transition duration-300 group border border-slate-200 dark:border-slate-700 hover:border-emerald-500/40 relative overflow-hidden" data-aos="fade-up" data-aos-delay="100">
                <div class="absolute top-0 right-0 w-32 h-32 bg-emerald-500/10 rounded-bl-[100px] pointer-events-none transition-transform group-hover:scale-110"></div>
                <div class="w-16 h-16 bg-emerald-600 text-white rounded-2xl flex items-center justify-center mb-6 shadow-md">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                </div>
                <h4 class="text-2xl font-bold text-[#0f2441] dark:text-white mb-3 brand-font">Document Authentication</h4>
                <p class="text-slate-600 dark:text-slate-300 text-sm leading-relaxed">We provide Notarization and Ministry of Foreign Affairs authentication services to ensure your documents meet international university standards.</p>
            </div>

            <!-- Service 5 -->
            <div class="p-8 rounded-[2rem] bg-white dark:bg-slate-800 shadow-lg hover:shadow-2xl transition duration-300 group border border-slate-200 dark:border-slate-700 hover:border-[#0f2441]/30 dark:hover:border-blue-400/30 relative overflow-hidden" data-aos="fade-up" data-aos-delay="200">
                <div class="absolute top-0 right-0 w-32 h-32 bg-indigo-500/10 rounded-bl-[100px] pointer-events-none transition-transform group-hover:scale-110"></div>
                <div class="w-16 h-16 bg-[#0f2441] text-white rounded-2xl flex items-center justify-center mb-6 shadow-md">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                    </svg>
                </div>
                <h4 class="text-2xl font-bold text-[#0f2441] dark:text-white mb-3 brand-font">Flight &amp; Arrival Support</h4>
                <p class="text-slate-600 dark:text-slate-300 text-sm leading-relaxed">We assist with flight bookings, airport pickup arrangements, and initial university registration and accommodation settling.</p>
            </div>

            <!-- Service 6 -->
            <div class="p-8 rounded-[2rem] bg-white dark:bg-slate-800 shadow-lg hover:shadow-2xl transition duration-300 group border border-slate-200 dark:border-slate-700 hover:border-[#f15a24]/40 relative overflow-hidden" data-aos="fade-up" data-aos-delay="300">
                <div class="absolute top-0 right-0 w-32 h-32 bg-[#f15a24]/10 rounded-bl-[100px] pointer-events-none transition-transform group-hover:scale-110"></div>
                <div class="w-16 h-16 bg-[#f15a24] text-white rounded-2xl flex items-center justify-center mb-6 shadow-md">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
                <h4 class="text-2xl font-bold text-[#0f2441] dark:text-white mb-3 brand-font">Partnership Placements</h4>
                <p class="text-slate-600 dark:text-slate-300 text-sm leading-relaxed">We work with educational agencies worldwide to process admissions in bulk, giving competitive commissions and B2B portal access.</p>
            </div>
        </div>
    </div>
</div>
@endsection
