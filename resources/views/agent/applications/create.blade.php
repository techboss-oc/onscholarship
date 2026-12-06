@extends('layouts.agent')

@section('content')
<div class="mb-6">
    <a href="{{ route('agent.applications.index') }}" class="text-sm text-[#f15a24] font-semibold hover:underline">&larr; Back to Applications</a>
    <h1 class="text-2xl font-black text-[#0f2441] dark:text-white brand-font mt-3">Create Student Application</h1>
    <p class="text-sm text-gray-500 mt-1">Fill in the applicant's details and select a program. You can add a new student directly below.</p>
</div>

<div class="max-w-4xl space-y-6" x-data="{ showAddStudent: false }">

    {{-- ── STEP 1: Applicant Details ─────────────────────────────── --}}
    <div class="bg-white dark:bg-gray-800 p-8 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-8 h-8 rounded-full bg-[#f15a24] text-white flex items-center justify-center font-black text-sm flex-shrink-0">1</div>
            <h2 class="text-lg font-black text-[#0f2441] dark:text-white brand-font">Applicant Information</h2>
        </div>

        @if($students->isEmpty())
            <div class="rounded-2xl border border-amber-200 bg-amber-50 dark:border-amber-700/50 dark:bg-amber-900/20 px-5 py-4 mb-5">
                <p class="text-sm font-semibold text-amber-800 dark:text-amber-300">You haven't added any students yet.</p>
                <p class="text-xs text-amber-700 dark:text-amber-400 mt-1">Use the "Add New Student" form below to create an applicant account first.</p>
            </div>
        @endif

        {{-- Select existing student --}}
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                Select Existing Student <span class="text-red-500">*</span>
            </label>
            <select id="selected_student_id" name="_student_select_preview" class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-[#f15a24] focus:border-[#f15a24]">
                <option value="">-- Choose a student --</option>
                @foreach($students as $student)
                    <option value="{{ $student->id }}" {{ (string) old('_student_select_preview', $selectedStudentId) === (string) $student->id ? 'selected' : '' }}>
                        {{ $student->user?->name ?? 'Unnamed' }} — {{ $student->user?->email ?? 'No email' }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Add new student toggle --}}
        <button type="button" @click="showAddStudent = !showAddStudent"
            class="inline-flex items-center gap-2 text-sm font-semibold text-[#f15a24] hover:underline focus:outline-none transition mt-1">
            <svg class="w-4 h-4 transition-transform" :class="showAddStudent ? 'rotate-45' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            <span x-text="showAddStudent ? 'Cancel — I\'ll use an existing student' : 'Add New Student Instead'"></span>
        </button>

        {{-- Inline Add Student Panel --}}
        <div x-show="showAddStudent" x-transition x-cloak
             class="mt-6 rounded-2xl border border-dashed border-[#f15a24]/40 bg-[#f15a24]/5 p-6">
            <h3 class="text-sm font-black uppercase tracking-wider text-[#f15a24] mb-5">Create New Student Account</h3>
            <form action="{{ route('agent.students.store') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="redirect_to_application" value="1">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Full Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" required placeholder="e.g. John Smith"
                            class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-[#f15a24] focus:border-[#f15a24] text-sm">
                        @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email Address <span class="text-red-500">*</span></label>
                        <input type="email" name="email" required placeholder="student@example.com"
                            class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-[#f15a24] focus:border-[#f15a24] text-sm">
                        @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Default Password <span class="text-red-500">*</span></label>
                        <input type="password" name="password" required placeholder="Min. 8 characters"
                            class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-[#f15a24] focus:border-[#f15a24] text-sm">
                        <p class="text-xs text-gray-400 mt-1">Student can change this after first login.</p>
                        @error('password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="flex items-end">
                        <button type="submit"
                            class="w-full px-6 py-3 bg-[#0f2441] text-white font-bold rounded-xl hover:bg-[#1a3a5c] transition shadow-md text-sm">
                            Create Student &amp; Continue →
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- ── STEP 2: Application Details ──────────────────────────── --}}
    <div class="bg-white dark:bg-gray-800 p-8 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700"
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
        <div class="flex items-center gap-3 mb-6">
            <div class="w-8 h-8 rounded-full bg-[#0f2441] dark:bg-gray-600 text-white flex items-center justify-center font-black text-sm flex-shrink-0">2</div>
            <h2 class="text-lg font-black text-[#0f2441] dark:text-white brand-font">Application Details</h2>
        </div>

        <div class="mb-5 rounded-2xl border border-blue-100 bg-blue-50 dark:border-blue-800/50 dark:bg-blue-900/20 px-4 py-3">
            <template x-if="currentFee">
                <div>
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <p class="text-xs font-bold text-blue-700 dark:text-blue-300">
                            Application Fee (<span x-text="currentFee.country"></span>):
                            <span x-text="currentFee.amount > 0 ? (currentFee.currency + ' ' + formatAmount(currentFee.amount)) : 'Free (No Fee)'"></span>
                        </p>
                        <span class="text-[11px] font-semibold text-blue-600 dark:text-blue-300" x-text="currentFee.university"></span>
                    </div>
                    <p class="text-xs text-blue-600 dark:text-blue-400 mt-0.5">After submitting this form you will proceed to the payment step for <span class="font-semibold" x-text="currentFee.country"></span>.</p>
                </div>
            </template>
            <template x-if="!currentFee">
                <div>
                    <p class="text-xs font-bold text-blue-700 dark:text-blue-300">Application Fee Varies by Country</p>
                    <p class="text-xs text-blue-600 dark:text-blue-400 mt-0.5">Select a university and program below to see the fixed application fee for that country.</p>
                </div>
            </template>
        </div>

        <form action="{{ route('agent.applications.store') }}" method="POST" class="space-y-5">
            @csrf
            <input type="hidden" name="student_profile_id" id="student_profile_id_hidden" value="{{ old('student_profile_id', $selectedStudentId) }}">

            {{-- Mirror the select value into the hidden field --}}
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const sel = document.getElementById('selected_student_id');
                    const hid = document.getElementById('student_profile_id_hidden');
                    if (sel) sel.addEventListener('change', () => { hid.value = sel.value; });
                });
            </script>

            @error('student_profile_id')
                <p class="text-red-500 text-xs -mt-3">{{ $message }}</p>
            @enderror

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">University &amp; Program <span class="text-red-500">*</span></label>
                <select name="program_id" x-model="selectedProgramId" required class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-[#f15a24] focus:border-[#f15a24]">
                    <option value="">-- Select Program --</option>
                    @foreach($universities as $uni)
                        @if($uni->programs->count())
                            @php $uniFee = $uni->getApplicationFeeConfig(); @endphp
                            <optgroup label="{{ $uni->name }} ({{ $uniFee['country_name'] }} — {{ $uniFee['currency'] }} {{ number_format($uniFee['amount'], 2) }})">
                                @foreach($uni->programs as $prog)
                                    <option value="{{ $prog->id }}" {{ (string) old('program_id', $selectedProgramId) === (string) $prog->id ? 'selected' : '' }}>
                                        {{ $prog->name }} ({{ ucfirst($prog->degree_level) }}, {{ $prog->duration_years }}yr)
                                    </option>
                                @endforeach
                            </optgroup>
                        @endif
                    @endforeach
                </select>
                @error('program_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Intake Year <span class="text-red-500">*</span></label>
                    <input type="number" name="intake_year" value="{{ old('intake_year', date('Y')) }}" min="2024" max="2035" required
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

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Application Notes / Cover Letter</label>
                <textarea name="cover_letter" rows="5" placeholder="Add the student's motivation or any important notes for processing..."
                    class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-[#f15a24] focus:border-[#f15a24] text-sm">{{ old('cover_letter') }}</textarea>
                @error('cover_letter')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('agent.applications.index') }}"
                    class="px-6 py-2.5 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 font-medium rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                    Cancel
                </a>
                <button type="submit"
                    class="px-8 py-2.5 bg-[#f15a24] text-white font-bold rounded-xl hover:bg-[#d94a1c] transition shadow-md">
                    Continue to Fee Payment →
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
