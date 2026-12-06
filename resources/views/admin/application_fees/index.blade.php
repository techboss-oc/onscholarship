@extends('layouts.admin')

@section('content')
<div class="mb-8 flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
    <div>
        <h1 class="text-2xl md:text-3xl font-black text-[#0f2441] dark:text-white brand-font">Country Application Fees</h1>
        <p class="text-sm mt-2 text-gray-500 dark:text-gray-400">Add countries, configure a fixed application fee per country, and monitor payment status across all submitted applications.</p>
    </div>
    <div class="flex flex-wrap items-center gap-3 self-start">
        <a href="{{ route('admin.countries.index') }}" class="inline-flex items-center gap-2 rounded-2xl border px-4 py-3 text-sm font-bold transition hover:bg-white/5" style="border-color: var(--border); background: var(--bg-card); color: var(--text-primary);">
            Manage Countries ({{ $stats['countries'] }})
        </a>
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-5 mb-8">
    <div class="stat-card">
        <div>
            <p class="stat-label">Active Countries</p>
            <p class="stat-value text-[#f15a24]">{{ number_format($stats['active_countries']) }}</p>
            <p class="text-xs mt-2" style="color: var(--text-muted);">{{ $stats['countries'] }} total configured</p>
        </div>
        <div class="stat-icon" style="background: rgba(241,90,36,0.12);">
            <svg class="w-6 h-6 text-[#f15a24]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
    </div>
    <div class="stat-card">
        <div>
            <p class="stat-label">Total Applications</p>
            <p class="stat-value">{{ number_format($stats['total']) }}</p>
            <p class="text-xs mt-2" style="color: var(--text-muted);">Tracked for fee monitoring</p>
        </div>
        <div class="stat-icon" style="background: rgba(59,130,246,0.12);">
            <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
        </div>
    </div>
    <div class="stat-card">
        <div>
            <p class="stat-label">Paid</p>
            <p class="stat-value text-emerald-500">{{ number_format($stats['paid']) }}</p>
            <p class="text-xs mt-2" style="color: var(--text-muted);">Ready for full processing</p>
        </div>
        <div class="stat-icon" style="background: rgba(16,185,129,0.12);">
            <svg class="w-6 h-6 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
        </div>
    </div>
    <div class="stat-card">
        <div>
            <p class="stat-label">Unpaid</p>
            <p class="stat-value text-amber-500">{{ number_format($stats['unpaid']) }}</p>
            <p class="text-xs mt-2" style="color: var(--text-muted);">Need fee confirmation</p>
        </div>
        <div class="stat-icon" style="background: rgba(245,158,11,0.12);">
            <svg class="w-6 h-6 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01m-7.938 4h15.876c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L2.34 17c-.77 1.333.192 3 1.732 3z" />
            </svg>
        </div>
    </div>
    <div class="stat-card">
        <div>
            <p class="stat-label">Collected</p>
            @if(count($collectedByCurrency))
                <div class="space-y-1">
                    @foreach($collectedByCurrency as $curr => $total)
                        <p class="text-lg font-extrabold brand-font leading-tight" style="color: var(--text-primary);">{{ $curr }} {{ number_format($total, 2) }}</p>
                    @endforeach
                </div>
            @else
                <p class="stat-value">0.00</p>
            @endif
            <p class="text-xs mt-2" style="color: var(--text-muted);">Paid application fee total</p>
        </div>
        <div class="stat-icon" style="background: rgba(139,92,246,0.12);">
            <svg class="w-6 h-6 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a5 5 0 00-10 0v2m-2 0h14a2 2 0 012 2v7a2 2 0 01-2 2H5a2 2 0 01-2-2v-7a2 2 0 012-2z" />
            </svg>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 gap-6 xl:grid-cols-[440px_minmax(0,1fr)]">
    <div class="space-y-6">
        {{-- Add New Country + Fee --}}
        <div class="admin-card p-6">
            <h2 class="brand-font text-base font-bold" style="color: var(--text-primary);">Add Country &amp; Application Fee</h2>
            <p class="mt-1 text-xs" style="color: var(--text-muted);">Add any study destination country and define its fixed application fee. Universities assigned to this country will automatically inherit this fee.</p>

            <form action="{{ route('admin.countries.store') }}" method="POST" class="mt-5 space-y-4" novalidate data-admin-validate="true">
                @csrf
                <input type="hidden" name="redirect_to" value="application_fees">

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold uppercase tracking-[0.18em]" style="color: var(--text-muted);">Country Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" required data-field-label="Country Name" value="{{ old('name') }}" placeholder="e.g. United Kingdom" class="mt-2 w-full rounded-2xl border px-4 py-3 text-sm outline-none transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-[0.18em]" style="color: var(--text-muted);">Code</label>
                        <input type="text" name="code" maxlength="10" value="{{ old('code') }}" placeholder="GB" class="mt-2 w-full rounded-2xl border px-4 py-3 text-sm uppercase outline-none transition">
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-[0.18em]" style="color: var(--text-muted);">Fee Amount <span class="text-red-500">*</span></label>
                        <input type="number" step="0.01" min="0" name="application_fee_amount" required data-field-label="Fee Amount" value="{{ old('application_fee_amount', '120.00') }}" class="mt-2 w-full rounded-2xl border px-4 py-3 text-sm outline-none transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-[0.18em]" style="color: var(--text-muted);">Currency <span class="text-red-500">*</span></label>
                        <input type="text" name="application_fee_currency" required maxlength="10" data-field-label="Currency" value="{{ old('application_fee_currency', 'USD') }}" class="mt-2 w-full rounded-2xl border px-4 py-3 text-sm uppercase outline-none transition">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-[0.18em]" style="color: var(--text-muted);">Payment Instructions (Optional)</label>
                    <textarea name="application_fee_instructions" rows="2" placeholder="Optional instructions for applicants choosing universities in this country..." class="mt-2 w-full rounded-2xl border px-4 py-3 text-sm outline-none transition">{{ old('application_fee_instructions') }}</textarea>
                </div>

                <div class="flex items-center gap-2">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" id="new_country_active" value="1" checked class="rounded border-gray-300 text-[#f15a24] focus:ring-[#f15a24]">
                    <label for="new_country_active" class="text-xs font-semibold" style="color: var(--text-secondary);">Active for university selection</label>
                </div>

                <button type="submit" class="w-full inline-flex items-center justify-center rounded-2xl px-5 py-3 text-sm font-bold text-white transition hover:opacity-95" style="background: var(--accent);">
                    + Add Country &amp; Fee
                </button>
            </form>
        </div>

        {{-- Existing Country Fees --}}
        <div class="admin-card p-6">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <h2 class="brand-font text-base font-bold" style="color: var(--text-primary);">Configured Country Fees</h2>
                    <p class="mt-1 text-xs" style="color: var(--text-muted);">Update any country's fixed application fee below.</p>
                </div>
            </div>

            <div class="mt-4 space-y-4">
                @forelse($countries as $country)
                    <form action="{{ route('admin.application_fees.country_fee.update', $country->id) }}" method="POST" class="rounded-2xl border p-4 space-y-3" style="border-color: var(--border);">
                        @csrf
                        @method('PUT')

                        <div class="flex items-center justify-between gap-2">
                            <div>
                                <p class="text-sm font-bold" style="color: var(--text-primary);">
                                    {{ $country->name }}
                                    @if($country->code)
                                        <span class="ml-1 text-xs font-mono" style="color: var(--text-muted);">({{ $country->code }})</span>
                                    @endif
                                </p>
                                <p class="text-xs" style="color: var(--text-muted);">{{ $country->universities_count }} {{ Str::plural('university', $country->universities_count) }}</p>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold uppercase {{ $country->is_active ? 'bg-emerald-500/15 text-emerald-400' : 'bg-gray-500/15 text-gray-400' }}">
                                {{ $country->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[11px] font-bold uppercase tracking-wider" style="color: var(--text-muted);">Amount</label>
                                <input type="number" step="0.01" min="0" name="application_fee_amount" value="{{ $country->application_fee_amount }}" required class="mt-1 w-full rounded-xl border px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold uppercase tracking-wider" style="color: var(--text-muted);">Currency</label>
                                <input type="text" name="application_fee_currency" value="{{ $country->application_fee_currency }}" required maxlength="10" class="mt-1 w-full rounded-xl border px-3 py-2 text-sm uppercase">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider" style="color: var(--text-muted);">Instructions</label>
                            <textarea name="application_fee_instructions" rows="2" class="mt-1 w-full rounded-xl border px-3 py-2 text-xs">{{ $country->application_fee_instructions }}</textarea>
                        </div>

                        <div class="flex items-center justify-between gap-3 pt-1">
                            <label class="inline-flex items-center gap-2 text-xs" style="color: var(--text-secondary);">
                                <input type="hidden" name="is_active" value="0">
                                <input type="checkbox" name="is_active" value="1" {{ $country->is_active ? 'checked' : '' }} class="rounded border-gray-300 text-[#f15a24] focus:ring-[#f15a24]">
                                Active
                            </label>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.countries.edit', $country->id) }}" class="rounded-xl border px-3 py-2 text-xs font-semibold transition hover:bg-white/5" style="border-color: var(--border); color: var(--text-secondary);">Edit</a>
                                <button type="submit" class="rounded-xl px-4 py-2 text-xs font-bold text-white transition hover:opacity-95" style="background: var(--accent);">Save Fee</button>
                            </div>
                        </div>
                    </form>
                @empty
                    <p class="text-sm" style="color: var(--text-muted);">No countries added yet. Use the form above to add your first country.</p>
                @endforelse
            </div>
        </div>

        {{-- Default Fallback Instructions --}}
        <div class="admin-card p-6">
            <h2 class="brand-font text-sm font-bold" style="color: var(--text-primary);">Default Payment Instructions</h2>
            <p class="mt-1 text-xs" style="color: var(--text-muted);">Used when a country does not have custom instructions set.</p>
            <form action="{{ route('admin.application_fees.settings') }}" method="POST" class="mt-4 space-y-3">
                @csrf
                @method('PUT')
                <textarea name="application_fee_instructions" rows="3" class="w-full rounded-2xl border px-4 py-3 text-sm outline-none transition">{{ old('application_fee_instructions', $defaultInstructions) }}</textarea>
                <button type="submit" class="rounded-2xl border px-4 py-2.5 text-xs font-bold transition hover:bg-white/5" style="border-color: var(--border); color: var(--text-primary);">Save Default Instructions</button>
            </form>
        </div>
    </div>

    <div class="admin-card p-0 overflow-hidden self-start">
        <div class="flex flex-col gap-4 border-b px-5 py-5" style="border-color: var(--border);">
            <div>
                <h2 class="brand-font text-base font-bold" style="color: var(--text-primary);">Fee Monitoring</h2>
                <p class="text-xs mt-1" style="color: var(--text-muted);">Review the payment state of every application and fix exceptions from one place.</p>
            </div>

            <form method="GET" action="{{ route('admin.application_fees.index') }}" class="grid grid-cols-1 gap-3 md:grid-cols-[minmax(0,1.4fr)_160px_160px_auto]">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Search app ID, student, university, country, ref" class="rounded-2xl border px-4 py-3 text-sm outline-none transition">
                <select name="country_id" class="rounded-2xl border px-4 py-3 text-sm outline-none transition">
                    <option value="">All countries</option>
                    @foreach($countries as $country)
                        <option value="{{ $country->id }}" @selected((string) request('country_id') === (string) $country->id)>{{ $country->name }}</option>
                    @endforeach
                </select>
                <select name="fee_status" class="rounded-2xl border px-4 py-3 text-sm outline-none transition">
                    <option value="">All statuses</option>
                    <option value="paid" @selected(request('fee_status') === 'paid')>Paid</option>
                    <option value="unpaid" @selected(request('fee_status') === 'unpaid')>Unpaid</option>
                    <option value="waived" @selected(request('fee_status') === 'waived')>Waived</option>
                </select>
                <div class="flex gap-2">
                    <button type="submit" class="rounded-2xl px-4 py-3 text-sm font-bold text-white transition hover:opacity-95" style="background: var(--accent);">Filter</button>
                    <a href="{{ route('admin.application_fees.index') }}" class="rounded-2xl border px-4 py-3 text-sm font-bold transition hover:bg-gray-50 dark:hover:bg-white/5" style="border-color: var(--border); color: var(--text-primary);">Reset</a>
                </div>
            </form>
        </div>

        @if($applications->count())
            <div class="divide-y divide-gray-200 dark:divide-gray-700">
                @foreach($applications as $application)
                    @php
                        $feeStatusStyle = match ($application->application_fee_status) {
                            'paid' => 'background: rgba(16,185,129,0.12); color: #10b981;',
                            'waived' => 'background: rgba(59,130,246,0.12); color: #3b82f6;',
                            default => 'background: rgba(245,158,11,0.12); color: #f59e0b;',
                        };
                        $countryLabel = $application->program?->university?->display_country ?? 'N/A';
                    @endphp
                    <div class="p-5">
                        <div class="flex flex-col gap-5 xl:flex-row xl:items-start xl:justify-between">
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-3">
                                    <p class="text-base font-black brand-font" style="color: var(--text-primary);">{{ $application->application_number }}</p>
                                    <span class="inline-flex items-center rounded-full px-2.5 py-1 text-[11px] font-bold uppercase tracking-wide" style="{{ $feeStatusStyle }}">
                                        {{ $application->application_fee_status ?: 'unpaid' }}
                                    </span>
                                    <span class="inline-flex items-center rounded-full bg-blue-500/10 px-2.5 py-1 text-[11px] font-bold text-blue-400">
                                        {{ $countryLabel }}
                                    </span>
                                </div>
                                <div class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs" style="color: var(--text-muted);">
                                    <span class="font-semibold" style="color: var(--text-secondary);">{{ $application->student?->user?->name ?? 'Unknown Student' }}</span>
                                    <span class="hidden sm:inline">•</span>
                                    <span>{{ $application->program?->name ?? 'Program not available' }}</span>
                                    <span class="hidden sm:inline">•</span>
                                    <span>{{ $application->program?->university?->name ?? 'University not available' }}</span>
                                    @if($application->agent)
                                        <span class="hidden sm:inline">•</span>
                                        <span>Agent: {{ $application->agent->name }}</span>
                                    @endif
                                </div>
                                <div class="mt-3 flex flex-wrap gap-2 text-xs">
                                    <span class="inline-flex items-center rounded-xl border px-3 py-2" style="border-color: var(--border); color: var(--text-secondary);">
                                        Amount: {{ $application->application_fee_currency ?: 'USD' }} {{ number_format((float) $application->application_fee_amount, 2) }}
                                    </span>
                                    <span class="inline-flex items-center rounded-xl border px-3 py-2" style="border-color: var(--border); color: var(--text-secondary);">
                                        Method: {{ $application->application_fee_method ? ucwords(str_replace('_', ' ', $application->application_fee_method)) : 'Not set' }}
                                    </span>
                                    <span class="inline-flex items-center rounded-xl border px-3 py-2 break-all" style="border-color: var(--border); color: var(--text-secondary);">
                                        Reference: {{ $application->application_fee_reference ?: 'Not provided' }}
                                    </span>
                                </div>
                            </div>

                            <form action="{{ route('admin.application_fees.update', $application->id) }}" method="POST" class="grid w-full gap-3 xl:w-[320px]">
                                @csrf
                                @method('PATCH')
                                <select name="application_fee_status" class="rounded-2xl border px-4 py-3 text-sm outline-none transition">
                                    <option value="paid" @selected($application->application_fee_status === 'paid')>Paid</option>
                                    <option value="unpaid" @selected($application->application_fee_status === 'unpaid')>Unpaid</option>
                                    <option value="waived" @selected($application->application_fee_status === 'waived')>Waived</option>
                                </select>
                                <input type="text" name="application_fee_reference" value="{{ $application->application_fee_reference }}" placeholder="Reference" class="rounded-2xl border px-4 py-3 text-sm outline-none transition">
                                <input type="text" name="application_fee_method" value="{{ $application->application_fee_method }}" placeholder="Method" class="rounded-2xl border px-4 py-3 text-sm outline-none transition">
                                <textarea name="application_fee_notes" rows="2" placeholder="Optional admin note" class="rounded-2xl border px-4 py-3 text-sm outline-none transition">{{ $application->application_fee_notes }}</textarea>
                                <button type="submit" class="rounded-2xl px-4 py-3 text-sm font-bold text-white transition hover:opacity-95" style="background: #0f2441;">
                                    Update Fee Status
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="border-t p-5" style="border-color: var(--border);">
                {{ $applications->links() }}
            </div>
        @else
            <div class="p-12 text-center">
                <p class="text-base font-semibold" style="color: var(--text-secondary);">No applications found</p>
                <p class="mt-2 text-sm" style="color: var(--text-muted);">Once students or agents submit applications, their fee records will appear here for monitoring.</p>
            </div>
        @endif
    </div>
</div>
@endsection
