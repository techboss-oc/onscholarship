@extends('layouts.guest')

@section('title', 'Partner Universities')
@section('meta_description', 'Discover top universities for international students. Explore partner universities with Onscholarship.')
@section('meta_keywords', 'Partner Universities, Study Abroad, Onscholarship')

@section('content')
<div class="pt-28 pb-24 bg-gray-50 dark:bg-gray-900 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10" data-aos="fade-up">

        <div class="text-center mb-12">
            <h1 class="text-4xl md:text-5xl font-black text-[#0f2441] dark:text-white brand-font">Explore <span class="text-[#f15a24]">Universities</span></h1>
            <p class="text-gray-500 mt-4 max-w-2xl mx-auto">Discover top-ranking institutions across partner countries offering premium education for international students.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($universities as $university)
            @php $uniFee = $university->getApplicationFeeConfig(); @endphp
            <!-- Reused Card Layout from Homepage -->
            <div class="group bg-white dark:bg-gray-800 rounded-3xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-100 dark:border-gray-700 flex flex-col">
                <div class="relative h-48 overflow-hidden bg-gray-200 dark:bg-gray-700 flex items-center justify-center">
                    @if($university->cover_image)
                        <img
                            src="{{ Storage::url($university->cover_image) }}"
                            alt="{{ $university->name }}"
                            class="w-full h-full object-cover group-hover:scale-110 transition duration-700"
                        >
                    @elseif($university->logo)
                        <div class="w-full h-full bg-gradient-to-br from-[#0f2441] to-blue-900 flex items-center justify-center group-hover:scale-110 transition duration-700">
                            <img src="{{ Storage::url($university->logo) }}" alt="{{ $university->name }}" class="max-h-24 w-auto object-contain drop-shadow-xl">
                        </div>
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-[#0f2441] to-blue-900 flex items-center justify-center opacity-80 group-hover:scale-110 transition duration-700">
                            <span class="text-white text-5xl font-extrabold opacity-30">{{ substr($university->name, 0, 1) }}</span>
                        </div>
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-gray-900/80 to-transparent"></div>
                    <div class="absolute bottom-4 left-4 right-4 flex items-center justify-between gap-2">
                        <span class="px-3 py-1 bg-[#f15a24] text-white text-xs font-bold rounded-full shadow">{{ $university->city ?? 'City' }}, {{ $uniFee['country_name'] }}</span>
                        <span class="px-2.5 py-1 bg-black/60 text-white text-xs font-semibold rounded-full backdrop-blur-sm">App Fee: {{ $uniFee['currency'] }} {{ number_format($uniFee['amount'], 0) }}</span>
                    </div>
                </div>
                <div class="p-6 flex-grow flex flex-col">
                    <h4 class="text-xl font-bold text-gray-900 dark:text-white mb-2 brand-font line-clamp-1">{{ $university->name }}</h4>
                    <p class="text-gray-500 dark:text-gray-400 text-sm mb-4 line-clamp-2">{{ Str::limit($university->description ?? 'Discover exclusive programs and opportunities offered at this esteemed institution.', 80) }}</p>

                    <div class="mt-auto border-t border-gray-100 dark:border-gray-700 pt-4 flex justify-between items-center">
                        <span class="font-bold text-[#0f2441] dark:text-gray-200 text-sm">{{ $university->programs_count ?? 0 }} Programs</span>
                        <a href="{{ route('universities.show', $university->id) }}" class="text-[#f15a24] text-sm font-semibold hover:text-[#d94a1c] transition">View Details &rarr;</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-12 flex justify-center">
            {{ $universities->links() }}
        </div>
    </div>
</div>
@endsection
