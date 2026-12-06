@extends($layoutName)

@section('content')
<div class="mb-6">
    <a href="{{ $backRoute }}" class="text-sm text-[#f15a24] font-semibold hover:underline">&larr; Back to Application Form</a>
    <h1 class="text-2xl font-black text-[#0f2441] dark:text-white brand-font mt-3">{{ $flowLabel }}</h1>
    <p class="text-sm text-gray-500 mt-2">
        {{ $program->name }} — {{ $program->university->name }} ({{ $applicationFee['country_name'] }})
    </p>
</div>

<div class="grid grid-cols-1 xl:grid-cols-[minmax(0,1.2fr)_380px] gap-6" x-data="{ selectedGateway: '{{ count($gatewayOptions) === 1 ? array_key_first($gatewayOptions) : '' }}' }">
    <div class="bg-white dark:bg-gray-800 p-8 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700">

        <div class="mb-6 rounded-2xl border border-[#0D47A1]/20 bg-[#0D47A1]/10 px-5 py-4">
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#0D47A1] dark:text-blue-300">Processing Notice</p>
            <p class="mt-2 text-sm text-[#0f2441] dark:text-white">{{ $applicationFee['instructions'] }}</p>
        </div>

        @if($showStudentContext)
            <div class="mb-5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-800/60 dark:bg-emerald-900/20 dark:text-emerald-300">
                This application is being submitted by the agent on behalf of <strong>{{ $studentName }}</strong>.
            </div>
        @endif

        @if($applicationFee['amount'] <= 0)
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 dark:border-emerald-800/50 dark:bg-emerald-900/20 px-5 py-5 mb-6">
                <p class="font-bold text-emerald-800 dark:text-emerald-300">No Application Fee Required for {{ $applicationFee['country_name'] }}</p>
                <p class="text-sm text-emerald-700 dark:text-emerald-400 mt-1">You can submit this application immediately without payment.</p>
            </div>
            <form action="{{ $submitRoute }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Optional Notes</label>
                    <textarea name="payment_notes" rows="3" placeholder="Any remarks for the admissions team..."
                        class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-[#f15a24] focus:border-[#f15a24] text-sm">{{ old('payment_notes') }}</textarea>
                </div>
                <div class="flex justify-end gap-3 pt-2">
                    <a href="{{ $dashboardRoute }}" class="px-6 py-2.5 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 font-medium rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 transition">Cancel</a>
                    <button type="submit" class="px-8 py-2.5 bg-[#f15a24] text-white font-bold rounded-xl hover:bg-[#d94a1c] transition shadow-md">Submit Application</button>
                </div>
            </form>
        @elseif(count($gatewayOptions) === 0)
            <div class="rounded-2xl border border-red-200 bg-red-50 dark:border-red-800/50 dark:bg-red-900/20 px-5 py-5 text-center">
                <svg class="w-10 h-10 text-red-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="font-bold text-gray-800 dark:text-white">No Payment Methods Configured</p>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">The administrator has not enabled any payment methods yet. Please contact support to proceed.</p>
            </div>
        @else

        {{-- Gateway Selection --}}
        <p class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">Choose Payment Method <span class="text-red-500">*</span></p>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
            @foreach($gatewayOptions as $gatewayKey => $gateway)
                <label @click="selectedGateway = '{{ $gatewayKey }}'"
                       :class="selectedGateway === '{{ $gatewayKey }}' ? 'border-[#f15a24] bg-[#f15a24]/5' : 'border-gray-200 dark:border-gray-700'"
                       class="rounded-2xl border px-4 py-4 cursor-pointer transition">
                    <div class="flex items-start gap-3">
                        <input type="radio" name="_selected_gateway_display" value="{{ $gatewayKey }}"
                               {{ count($gatewayOptions) === 1 ? 'checked' : '' }}
                               class="mt-1 text-[#f15a24] focus:ring-[#f15a24] pointer-events-none">
                        <div>
                            <p class="font-bold text-gray-900 dark:text-white">{{ $gateway['label'] }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                @if($gatewayKey === 'bank_transfer')
                                    Manual bank transfer — submit reference for admin confirmation
                                @else
                                    Secure online payment — you'll be redirected to complete checkout
                                @endif
                            </p>
                            @if($gatewayKey === 'bank_transfer' && !empty($gateway['bank_name']))
                                <div class="mt-2 p-2 bg-gray-50 dark:bg-gray-700/50 rounded-lg text-xs space-y-0.5">
                                    <p class="text-gray-600 dark:text-gray-300"><span class="font-semibold">Bank:</span> {{ $gateway['bank_name'] }}</p>
                                    <p class="text-gray-600 dark:text-gray-300"><span class="font-semibold">Account Name:</span> {{ $gateway['account_name'] }}</p>
                                    <p class="text-gray-600 dark:text-gray-300"><span class="font-semibold">Account No:</span> {{ $gateway['account_number'] }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </label>
            @endforeach
        </div>

        {{-- Bank Transfer: Manual Reference Form --}}
        @if(isset($gatewayOptions['bank_transfer']))
        <div x-show="selectedGateway === 'bank_transfer'" x-transition>
            <form action="{{ $submitRoute }}" method="POST" class="space-y-5">
                @csrf
                <input type="hidden" name="payment_gateway" value="bank_transfer">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Payment Reference / Transaction ID <span class="text-red-500">*</span></label>
                    <input type="text" name="payment_reference" value="{{ old('payment_reference') }}" placeholder="Your bank transfer reference or receipt number" required
                        class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-[#f15a24] focus:border-[#f15a24]">
                    @error('payment_reference')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Payment Notes</label>
                    <textarea name="payment_notes" rows="3" placeholder="Optional: payer name, transfer date, bank remarks..."
                        class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-[#f15a24] focus:border-[#f15a24] text-sm">{{ old('payment_notes') }}</textarea>
                </div>
                <div class="flex justify-end gap-3 pt-2">
                    <a href="{{ $dashboardRoute }}" class="px-6 py-2.5 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 font-medium rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 transition">Cancel</a>
                    <button type="submit" class="px-8 py-2.5 bg-[#f15a24] text-white font-bold rounded-xl hover:bg-[#d94a1c] transition shadow-md">Submit Reference</button>
                </div>
            </form>
        </div>
        @endif

        {{-- Paystack: Redirect to Gateway --}}
        @if(isset($gatewayOptions['paystack']))
        <div x-show="selectedGateway === 'paystack'" x-transition>
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 dark:border-emerald-800/50 dark:bg-emerald-900/20 px-5 py-4 mb-5">
                <p class="text-sm text-emerald-800 dark:text-emerald-300">
                    You will be securely redirected to <strong>Paystack</strong> to complete your payment.
                    Your application will be confirmed automatically once your payment is verified.
                </p>
            </div>
            <form action="{{ $gatewayInitiateRoute }}" method="POST">
                @csrf
                <input type="hidden" name="payment_gateway" value="paystack">
                <div class="flex justify-end gap-3">
                    <a href="{{ $dashboardRoute }}" class="px-6 py-2.5 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 font-medium rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 transition">Cancel</a>
                    <button type="submit" class="px-8 py-2.5 bg-emerald-600 text-white font-bold rounded-xl hover:bg-emerald-700 transition shadow-md flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        Pay Now with Paystack
                    </button>
                </div>
            </form>
        </div>
        @endif

        {{-- Flutterwave: Redirect to Gateway --}}
        @if(isset($gatewayOptions['flutterwave']))
        <div x-show="selectedGateway === 'flutterwave'" x-transition>
            <div class="rounded-2xl border border-blue-200 bg-blue-50 dark:border-blue-800/50 dark:bg-blue-900/20 px-5 py-4 mb-5">
                <p class="text-sm text-blue-800 dark:text-blue-300">
                    You will be securely redirected to <strong>Flutterwave</strong> to complete your payment.
                    Your application will be confirmed automatically once your payment is verified.
                </p>
            </div>
            <form action="{{ $gatewayInitiateRoute }}" method="POST">
                @csrf
                <input type="hidden" name="payment_gateway" value="flutterwave">
                <div class="flex justify-end gap-3">
                    <a href="{{ $dashboardRoute }}" class="px-6 py-2.5 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 font-medium rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 transition">Cancel</a>
                    <button type="submit" class="px-8 py-2.5 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 transition shadow-md flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        Pay Now with Flutterwave
                    </button>
                </div>
            </form>
        </div>
        @endif

        {{-- No gateway selected yet --}}
        <div x-show="selectedGateway === ''" x-transition class="text-center py-4 text-gray-400 text-sm">
            Select a payment method above to continue.
        </div>

        @endif {{-- end gatewayOptions check --}}
    </div>

    {{-- Sidebar --}}
    <div class="space-y-6">
        <div class="bg-white dark:bg-gray-800 p-6 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700">
            <div class="flex items-center justify-between gap-2">
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-gray-500">Application Fee</p>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-[#f15a24]/10 text-[#f15a24]">{{ $applicationFee['country_name'] }}</span>
            </div>
            <div class="mt-3 flex items-end gap-2">
                <p class="text-3xl font-black text-[#0f2441] dark:text-white brand-font">{{ $applicationFee['currency'] }}</p>
                <p class="text-4xl font-black text-[#f15a24] brand-font">{{ number_format($applicationFee['amount'], 2) }}</p>
            </div>
            <p class="mt-3 text-sm text-gray-500 dark:text-gray-400">This application fee is fixed for <strong>{{ $applicationFee['country_name'] }}</strong> ({{ $program->university->name }}).</p>
        </div>

        <div class="bg-white dark:bg-gray-800 p-6 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700">
            <h2 class="text-base font-bold text-[#0f2441] dark:text-white brand-font">What Happens Next</h2>
            <ul class="mt-4 space-y-3 text-sm text-gray-600 dark:text-gray-300">
                <li>1. Complete payment via your chosen method.</li>
                <li>2. Online gateways confirm payment instantly and automatically.</li>
                <li>3. Bank transfer payments are confirmed manually by the admin.</li>
                <li>4. Once confirmed, admission processing begins.</li>
            </ul>
        </div>
    </div>
</div>
@endsection
