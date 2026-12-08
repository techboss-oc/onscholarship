@extends('layouts.guest')

@section('title', $scholarship->name)

@section('content')
<div class="pt-28 pb-24 bg-slate-50 dark:bg-[#0b1120] border-b border-slate-200 dark:border-slate-800 min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10" data-aos="fade-up">

        <a href="{{ route('scholarships.index') }}" class="inline-flex items-center text-[#f15a24] dark:text-orange-400 font-semibold text-sm hover:underline mb-8">
            &larr; Back to Scholarships
        </a>

        @php
            $typeLabel = strtoupper((string) ($scholarship->type ?: 'scholarship'));
            $coverageLabel = $scholarship->coverage ? ucfirst($scholarship->coverage) : 'Scholarship';
            $deadlineLabel = $scholarship->deadline
                ? \Carbon\Carbon::parse($scholarship->deadline)->format('F j, Y')
                : 'Open / Rolling';
        @endphp

        <div class="p-8 md:p-12 rounded-3xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xl relative overflow-hidden">
            <div class="absolute top-0 right-0 w-64 h-64 bg-[#f15a24]/10 rounded-full filter blur-3xl pointer-events-none"></div>

            <div class="flex flex-wrap gap-2 mb-6 relative z-10">
                <span class="px-3 py-1 bg-[#0f2441] text-white dark:bg-slate-700 text-xs font-bold rounded-full shadow tracking-wide uppercase">{{ $typeLabel }}</span>
                <span class="px-3 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-500/15 dark:text-emerald-300 dark:border-emerald-500/30 text-xs font-bold rounded-full tracking-wide uppercase">{{ $coverageLabel }} Coverage</span>
                @if((float) $scholarship->amount_usd > 0)
                    <span class="px-3 py-1 bg-orange-50 text-[#d94a1c] border border-orange-200 dark:bg-orange-500/15 dark:text-orange-300 dark:border-orange-500/30 text-xs font-bold rounded-full tracking-wide">
                        Value: ${{ number_format((float) $scholarship->amount_usd, 0) }}
                    </span>
                @endif
            </div>

            <h1 class="text-3xl md:text-5xl font-black text-[#0f2441] dark:text-white brand-font mb-4 relative z-10 leading-tight">
                {{ $scholarship->name }}
            </h1>

            @if($scholarship->university)
                <p class="text-base font-semibold text-slate-600 dark:text-slate-300 mb-4 relative z-10">
                    Hosted by <a href="{{ route('universities.show', $scholarship->university->id) }}" class="text-[#f15a24] hover:underline">{{ $scholarship->university->name }}</a>
                    ({{ $scholarship->university->display_country }})
                </p>
            @endif

            <div class="flex flex-wrap items-center gap-6 text-sm font-semibold mb-8 border-b border-slate-200 dark:border-slate-700 pb-8 relative z-10">
                <div class="flex items-center text-rose-600 dark:text-rose-400">
                    <svg class="w-5 h-5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Deadline: {{ $deadlineLabel }}
                </div>
                @if($scholarship->duration)
                    <div class="text-slate-600 dark:text-slate-300">Duration: {{ $scholarship->duration }}</div>
                @endif
            </div>

            <div class="prose dark:prose-invert max-w-none mb-12 relative z-10">
                <h3 class="text-xl font-bold brand-font text-[#0f2441] dark:text-white">About this Scholarship</h3>
                <p class="text-slate-600 dark:text-slate-300 leading-relaxed text-lg">
                    {!! nl2br(e($scholarship->description)) !!}
                </p>
                <div class="mt-8 p-6 bg-blue-50 dark:bg-blue-900/20 rounded-2xl border border-blue-200 dark:border-blue-800/50">
                    <h4 class="text-blue-900 dark:text-blue-300 font-bold mb-2 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        What it covers
                    </h4>
                    <p class="text-blue-800 dark:text-blue-200 text-sm">
                        {{ $scholarship->coverage ? ucfirst($scholarship->coverage) . ' scholarship coverage.' : 'Full coverage typically includes tuition fees, accommodation on campus, comprehensive medical insurance, and a monthly stipend for living expenses.' }}
                    </p>
                </div>

                <h3 class="text-xl font-bold brand-font text-[#0f2441] dark:text-white mt-8">Eligibility &amp; Requirements</h3>
                <p class="text-slate-600 dark:text-slate-300">
                    {!! nl2br(e($scholarship->eligibility ?: "Standard documents are required: Passport, Highest Degree Certificate, Academic Transcripts, Physical Examination Form, Non-Criminal Record, Study Plan, and Recommendation Letters.")) !!}
                </p>
            </div>

            <div class="text-center relative z-10">
                <a href="{{ route('register') }}" class="inline-block px-12 py-5 bg-[#f15a24] text-white rounded-xl font-bold text-lg hover:bg-[#d94a1c] transition shadow-xl hover:shadow-[0_0_20px_rgba(241,90,36,0.6)] hover:-translate-y-1 transform duration-300">
                    Apply Through Our Portal
                </a>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-4">Creating an account allows our team and agents to process your application directly to the university.</p>
            </div>
        </div>
    </div>
</div>
@endsection
