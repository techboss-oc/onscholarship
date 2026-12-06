@extends('layouts.student')

@section('content')
<div class="mb-6">
    <a href="{{ route('student.applications.index') }}" class="text-sm text-[#f15a24] font-semibold hover:underline">&larr; Back to Applications</a>
    <h1 class="text-2xl font-black text-[#0f2441] dark:text-white brand-font mt-3">Create New Application</h1>
</div>

<div class="max-w-2xl bg-white dark:bg-gray-800 p-8 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700"
     x-data="{
        programFees: {{ \Illuminate\Support\Js::from($programFees) }},
        selectedProgramId: '{{ (string) old('program_id', $selectedProgramId ?? '') }}',
        get currentFee() {
            return this.programFees[this.selectedProgramId] || null;
        },
        formatAmount(val) {
            return Number(val || 0).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }
     }">
    <form action="{{ route('student.applications.store') }}" method="POST">
        @csrf

        <div class="mb-6 rounded-2xl border border-[#f15a24]/20 bg-[#f15a24]/10 px-4 py-4 text-sm text-[#0f2441] dark:text-white">
            <template x-if="currentFee">
                <div>
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <p class="font-bold">
                            Application Fee (<span x-text="currentFee.country"></span>):
                            <span class="text-[#f15a24]" x-text="currentFee.amount > 0 ? (currentFee.currency + ' ' + formatAmount(currentFee.amount)) : 'Free (No Fee)'"></span>
                        </p>
                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-[#f15a24]/15 text-[#f15a24]" x-text="currentFee.university"></span>
                    </div>
                    <p class="mt-1 text-xs text-gray-600 dark:text-gray-300">After this form, you will continue to the application fee step for <span class="font-semibold" x-text="currentFee.country"></span> before your documents and admission can be processed.</p>
                </div>
            </template>
            <template x-if="!currentFee">
                <div>
                    <p class="font-bold">Application Fee Varies by Country</p>
                    <p class="mt-1 text-xs text-gray-600 dark:text-gray-300">Select a university and program below to view the fixed application fee for that university's country.</p>
                </div>
            </template>
        </div>

        <div class="mb-5">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">University &amp; Program <span class="text-red-500">*</span></label>
            <select name="program_id" x-model="selectedProgramId" required class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-[#f15a24] focus:border-[#f15a24]">
                <option value="">-- Select a Program --</option>
                @foreach($universities as $uni)
                    @if($uni->programs->count())
                        @php $uniFee = $uni->getApplicationFeeConfig(); @endphp
                        <optgroup label="{{ $uni->name }} ({{ $uniFee['country_name'] }} — {{ $uniFee['currency'] }} {{ number_format($uniFee['amount'], 2) }})">
                            @foreach($uni->programs as $prog)
                                <option value="{{ $prog->id }}" {{ (string) old('program_id', $selectedProgramId ?? '') === (string) $prog->id ? 'selected' : '' }}>
                                    {{ $prog->name }} ({{ ucfirst($prog->degree_level) }}, {{ $prog->duration_years }}yr)
                                </option>
                            @endforeach
                        </optgroup>
                    @endif
                @endforeach
            </select>
            @error('program_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="grid grid-cols-2 gap-5 mb-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Intake Year <span class="text-red-500">*</span></label>
                <input type="number" name="intake_year" value="{{ old('intake_year', date('Y')) }}" min="2024" max="2030" required
                       class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-[#f15a24] focus:border-[#f15a24]">
                @error('intake_year')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Semester <span class="text-red-500">*</span></label>
                <select name="intake_semester" required class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-[#f15a24] focus:border-[#f15a24]">
                    <option value="fall" {{ old('intake_semester') === 'fall' ? 'selected' : '' }}>Fall (September)</option>
                    <option value="spring" {{ old('intake_semester') === 'spring' ? 'selected' : '' }}>Spring (March)</option>
                </select>
                @error('intake_semester')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Cover Letter / Personal Statement</label>
            <textarea name="cover_letter" rows="5" placeholder="Briefly explain your motivation and suitability for this program..."
                      class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-[#f15a24] focus:border-[#f15a24] text-sm">{{ old('cover_letter') }}</textarea>
        </div>

        <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-xl p-4 mb-6 text-sm text-blue-800 dark:text-blue-300">
            <strong>Note:</strong> Make sure you have uploaded all required documents before submitting. Your application will be reviewed by our team.
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('student.applications.index') }}" class="px-6 py-2.5 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 font-medium rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                Cancel
            </a>
            <button type="submit" class="px-8 py-2.5 bg-[#f15a24] text-white font-bold rounded-xl hover:bg-[#d94a1c] transition shadow-md">
                Continue to Fee Payment
            </button>
        </div>
    </form>
</div>
@endsection
