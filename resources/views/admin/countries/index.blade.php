@extends('layouts.admin')

@section('content')
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h1 class="text-2xl font-black text-[#0f2441] dark:text-white brand-font">Countries &amp; Application Fees</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Manage study destination countries and configure the fixed application fee for each country.</p>
    </div>
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.application_fees.index') }}" class="px-4 py-2.5 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 font-semibold rounded-xl hover:bg-gray-50 dark:hover:bg-white/5 transition text-sm">
            Fee Monitoring
        </a>
        <a href="{{ route('admin.countries.create') }}" class="px-5 py-2.5 bg-[#f15a24] text-white font-bold rounded-xl hover:bg-[#d94a1c] transition shadow-sm text-sm">
            + Add Country
        </a>
    </div>
</div>

<div class="admin-glass rounded-3xl border border-gray-200 dark:border-gray-700 overflow-hidden shadow-sm">
    <div class="p-4 sm:p-5 border-b border-gray-200 dark:border-gray-700">
        <form method="GET" action="{{ route('admin.countries.index') }}" class="flex flex-col sm:flex-row gap-3">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search by country name, code, or currency..." class="flex-1 rounded-xl border px-4 py-2.5 text-sm">
            <div class="flex gap-2">
                <button type="submit" class="px-4 py-2.5 bg-[#f15a24] text-white font-bold rounded-xl text-sm hover:bg-[#d94a1c] transition">Search</button>
                @if(request()->filled('q'))
                    <a href="{{ route('admin.countries.index') }}" class="px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-xl text-sm font-semibold">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gray-50/80 dark:bg-gray-800/80 text-xs uppercase text-gray-500 tracking-wider border-b border-gray-200 dark:border-gray-700">
                <tr>
                    <th class="p-4">Country</th>
                    <th class="p-4">Code</th>
                    <th class="p-4">Application Fee</th>
                    <th class="p-4">Universities</th>
                    <th class="p-4">Status</th>
                    <th class="p-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                @forelse($countries as $country)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition">
                    <td class="p-4">
                        <p class="font-semibold text-gray-900 dark:text-white text-sm">{{ $country->name }}</p>
                        @if($country->application_fee_instructions)
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1 line-clamp-1 max-w-md">{{ $country->application_fee_instructions }}</p>
                        @endif
                    </td>
                    <td class="p-4 text-sm font-mono text-gray-600 dark:text-gray-300">{{ $country->code ?: '—' }}</td>
                    <td class="p-4">
                        <span class="inline-flex items-center px-3 py-1 rounded-xl bg-[#f15a24]/10 text-[#f15a24] font-bold text-sm">
                            {{ strtoupper($country->application_fee_currency) }} {{ number_format((float) $country->application_fee_amount, 2) }}
                        </span>
                    </td>
                    <td class="p-4 text-sm font-bold text-gray-800 dark:text-gray-200">{{ $country->universities_count }}</td>
                    <td class="p-4">
                        @if($country->is_active)
                            <span class="px-2.5 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-md">Active</span>
                        @else
                            <span class="px-2.5 py-1 bg-gray-100 text-gray-600 text-xs font-bold rounded-md">Inactive</span>
                        @endif
                    </td>
                    <td class="p-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.countries.edit', $country->id) }}" class="px-3 py-1.5 bg-blue-100 text-blue-700 hover:bg-blue-200 rounded-lg text-xs font-medium transition">Edit</a>
                            <form action="{{ route('admin.countries.destroy', $country->id) }}" method="POST" onsubmit="return confirm('Delete {{ $country->name }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 bg-red-100 text-red-700 hover:bg-red-200 rounded-lg text-xs font-medium transition">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-8 text-center text-gray-400">
                        No countries configured yet. <a href="{{ route('admin.countries.create') }}" class="text-[#f15a24] font-bold">Add one now &rarr;</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-6 flex justify-center">{{ $countries->links() }}</div>
@endsection

