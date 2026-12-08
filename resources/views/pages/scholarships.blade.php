@extends('layouts.guest')

@section('title', 'Scholarships')
@section('meta_description', 'Explore available international scholarships for students worldwide. Find government, university, and private scholarships with Onscholarship.')
@section('meta_keywords', 'International Scholarships, Study Abroad Scholarships, Government Scholarships, University Scholarships, Onscholarship')

@section('content')
<div class="pt-28 pb-24 bg-slate-50 dark:bg-[#0b1120] min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10" data-aos="fade-up">

        <div class="text-center mb-12">
            <h1 class="text-4xl md:text-5xl font-black text-[#0f2441] dark:text-white brand-font">Available <span class="text-[#f15a24]">Scholarships</span></h1>
            <p class="text-slate-600 dark:text-slate-300 mt-4 max-w-2xl mx-auto">Explore full and partial funding options provided by governments, partner universities, and international institutions.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @forelse($scholarships as $scholarship)
            @php
                $typeLabel = strtoupper((string) ($scholarship->type ?: 'scholarship'));
                $coverageLabel = $scholarship->coverage ? ucfirst($scholarship->coverage) : null;
                $deadlineLabel = $scholarship->deadline
                    ? \Carbon\Carbon::parse($scholarship->deadline)->format('M d, Y')
                    : 'Open / Rolling';
            @endphp
            <div class="relative p-6 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-sm hover:shadow-xl hover:border-[#f15a24]/40 transition flex flex-col md:flex-row gap-5">
                <div class="w-14 h-14 shrink-0 bg-[#0f2441] dark:bg-[#f15a24]/15 rounded-2xl flex items-center justify-center text-white dark:text-[#f15a24] shadow-sm">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="flex-grow flex flex-col min-w-0">
                    <div class="flex flex-wrap items-center gap-2 mb-3">
                        <span class="px-2.5 py-1 bg-[#0f2441] text-white dark:bg-slate-700 dark:text-slate-100 text-xs font-bold rounded-lg tracking-wide">{{ $typeLabel }}</span>
                        @if($coverageLabel)
                            <span class="px-2.5 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-500/15 dark:text-emerald-300 dark:border-emerald-500/30 text-xs font-semibold rounded-lg">
                                Coverage: {{ $coverageLabel }}
                            </span>
                        @endif
                        @if((float) $scholarship->amount_usd > 0)
                            <span class="px-2.5 py-1 bg-orange-50 text-[#d94a1c] border border-orange-200 dark:bg-orange-500/15 dark:text-orange-300 dark:border-orange-500/30 text-xs font-bold rounded-lg">
                                ${{ number_format((float) $scholarship->amount_usd, 0) }}
                            </span>
                        @endif
                    </div>

                    <h4 class="text-xl font-bold text-[#0f2441] dark:text-white mb-1.5 brand-font line-clamp-1">{{ $scholarship->name }}</h4>

                    @if($scholarship->university)
                        <p class="text-xs font-semibold text-slate-600 dark:text-slate-300 mb-2">
                            {{ $scholarship->university->name }} &bull; {{ $scholarship->university->display_country }}
                        </p>
                    @endif

                    <p class="text-slate-600 dark:text-slate-300 text-sm mb-4 line-clamp-2 leading-relaxed">{{ $scholarship->description }}</p>

                    <div class="flex justify-between items-center mt-auto pt-3 border-t border-slate-100 dark:border-slate-700">
                        <div class="text-xs text-rose-600 dark:text-rose-400 font-semibold">
                            Deadline: {{ $deadlineLabel }}
                        </div>
                        <a href="{{ route('scholarships.show', $scholarship->id) }}" class="text-sm font-bold text-[#f15a24] hover:text-[#d94a1c] dark:text-orange-400 dark:hover:text-orange-300 transition">
                            More info &rsaquo;
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-12 text-center">
                <p class="text-lg font-bold text-[#0f2441] dark:text-white">No Scholarships Available Yet</p>
                <p class="text-sm text-slate-600 dark:text-slate-300 mt-1">Check back soon for new international scholarship opportunities.</p>
            </div>
            @endforelse
        </div>

        <div class="mt-12 flex justify-center">
            {{ $scholarships->links() }}
        </div>
    </div>
</div>
@endsection
