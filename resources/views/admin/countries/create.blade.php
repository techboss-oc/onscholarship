@extends('layouts.admin')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.countries.index') }}" class="text-sm text-[#f15a24] hover:underline">&larr; Back to Countries</a>
    <h1 class="text-2xl font-black text-[#0f2441] dark:text-white brand-font mt-2">Add New Country</h1>
    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Create a country and set the fixed application fee for all universities in that country.</p>
</div>

<div class="max-w-3xl admin-glass p-8 rounded-3xl border border-gray-200 dark:border-gray-700">
    <form action="{{ route('admin.countries.store') }}" method="POST" novalidate data-admin-validate="true">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Country Name <span class="text-red-500">*</span></label>
                <input type="text" name="name" required data-field-label="Country Name" placeholder="e.g. China, United Kingdom, Malaysia"
                    class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-[#f15a24] focus:border-[#f15a24]" value="{{ old('name') }}">
                @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Country Code (Optional)</label>
                <input type="text" name="code" maxlength="10" placeholder="e.g. CN, GB, MY"
                    class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-[#f15a24] focus:border-[#f15a24] uppercase" value="{{ old('code') }}">
                @error('code')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Application Fee Amount <span class="text-red-500">*</span></label>
                <input type="number" step="0.01" min="0" name="application_fee_amount" required data-field-label="Application Fee Amount"
                    placeholder="e.g. 120.00"
                    class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-[#f15a24] focus:border-[#f15a24]" value="{{ old('application_fee_amount', '120.00') }}">
                @error('application_fee_amount')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Currency <span class="text-red-500">*</span></label>
                <input type="text" name="application_fee_currency" required maxlength="10" data-field-label="Currency"
                    placeholder="e.g. USD, NGN, GBP, EUR"
                    class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-[#f15a24] focus:border-[#f15a24] uppercase" value="{{ old('application_fee_currency', 'USD') }}">
                @error('application_fee_currency')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div class="col-span-1 sm:col-span-2">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Payment Instructions (Optional)</label>
                <textarea name="application_fee_instructions" rows="3" placeholder="Country-specific payment instructions shown to students and agents at checkout..."
                    class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-[#f15a24] focus:border-[#f15a24] text-sm">{{ old('application_fee_instructions') }}</textarea>
                @error('application_fee_instructions')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div class="col-span-1 sm:col-span-2 flex items-center gap-2">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', '1') == '1' ? 'checked' : '' }} class="rounded border-gray-300 text-[#f15a24] focus:ring-[#f15a24]">
                <label for="is_active" class="text-sm font-medium text-gray-700 dark:text-gray-300">Active (available when adding universities and browsing programs)</label>
            </div>
        </div>
        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.countries.index') }}" class="px-6 py-2.5 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 font-medium rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 transition">Cancel</a>
            <button type="submit" class="px-8 py-2.5 bg-[#f15a24] text-white font-bold rounded-xl hover:bg-[#d94a1c] transition shadow-md">Create Country</button>
        </div>
    </form>
</div>
@endsection

