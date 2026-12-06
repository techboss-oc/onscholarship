<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Program;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    // ─────────────────────────────────────────────────────────────────────
    // APPLICATION FEE — INITIATE
    // ─────────────────────────────────────────────────────────────────────

    public function initiateApplicationFee(Request $request)
    {
        $request->validate(['payment_gateway' => 'required|in:paystack,flutterwave']);

        $gateway = $request->payment_gateway;

        // Determine the session key based on role
        $user = auth()->user();
        $sessionKey = $user->hasRole('agent') ? 'agent_application_checkout' : 'student_application_checkout';
        $payload = session($sessionKey);

        if (! $payload) {
            return redirect()->back()->with('error', 'Session expired. Please fill the application form again.');
        }

        $program = Program::with('university.countryRecord')->findOrFail($payload['program_id']);
        $feeConfig = $program->university->getApplicationFeeConfig();
        $amount = $feeConfig['amount'];
        $currency = $feeConfig['currency'];

        if ($amount <= 0) {
            return redirect()->back()->with('error', 'No application fee is required for ' . $feeConfig['country_name'] . '. Please submit your application directly.');
        }

        // Store metadata in session for callback
        session([
            'payment_meta' => [
                'type'         => 'application_fee',
                'session_key'  => $sessionKey,
                'payload'      => $payload,
                'gateway'      => $gateway,
                'amount'       => $amount,
                'currency'     => $currency,
                'country_id'   => $feeConfig['country_id'],
                'country_name' => $feeConfig['country_name'],
                'program_id'   => $program->id,
                'role'         => $user->hasRole('agent') ? 'agent' : 'student',
            ],
        ]);

        $callbackUrl = route('payment.app_fee.callback');
        $email = $user->email;
        $reference = 'APP-' . strtoupper(Str::random(12));

        if ($gateway === 'paystack') {
            return $this->paystackInitiate($email, $amount, $currency, $reference, $callbackUrl);
        }

        return $this->flutterwaveInitiate($email, $amount, $currency, $reference, $callbackUrl, $program->name);
    }

    // ─────────────────────────────────────────────────────────────────────
    // APPLICATION FEE — CALLBACK
    // ─────────────────────────────────────────────────────────────────────

    public function callbackApplicationFee(Request $request)
    {
        $meta = session('payment_meta');

        if (! $meta || ($meta['type'] ?? '') !== 'application_fee') {
            return redirect()->route('dashboard')->with('error', 'Payment session not found.');
        }

        $gateway   = $meta['gateway'];
        $payload   = $meta['payload'];
        $sessionKey= $meta['session_key'];
        $role      = $meta['role'];

        // Verify payment
        $reference = $this->resolveReference($request, $gateway);
        $verified  = $this->verifyPayment($gateway, $reference);

        if (! $verified['success']) {
            return redirect()
                ->route($role === 'agent' ? 'agent.applications.payment' : 'student.applications.payment')
                ->with('error', 'Payment could not be verified: ' . ($verified['message'] ?? 'Unknown error. Please try again.'));
        }

        // Create the application
        $user    = auth()->user();
        $program = Program::with('university.countryRecord')->findOrFail($payload['program_id']);
        $feeConfig = $program->university->getApplicationFeeConfig();

        $createData = [
            'university_id'              => $program->university_id,
            'program_id'                 => $program->id,
            'intake_year'                => $payload['intake_year'],
            'intake_semester'            => $payload['intake_semester'],
            'cover_letter'               => $payload['cover_letter'] ?: null,
            'status'                     => 'submitted',
            'submitted_at'               => now(),
            'application_fee_amount'     => $feeConfig['amount'],
            'application_fee_currency'   => $feeConfig['currency'],
            'application_fee_status'     => $feeConfig['amount'] > 0 ? 'paid' : 'waived',
            'application_fee_paid_at'    => now(),
            'application_fee_reference'  => $verified['reference'],
            'application_fee_method'     => $gateway,
            'service_charge_amount'      => (float) ($program->service_charge_usd ?? 0),
            'service_charge_currency'    => 'USD',
            'service_charge_status'      => ((float) ($program->service_charge_usd ?? 0) > 0) ? 'unpaid' : 'waived',
        ];

        if ($role === 'agent') {
            $agent   = $user;
            $student = $agent->agentStudents()->with('user')->findOrFail($payload['student_profile_id']);
            $createData['user_id']  = $student->user_id;
            $createData['agent_id'] = $agent->id;
        } else {
            $createData['user_id'] = $user->id;
        }

        $application = Application::create($createData);
        session()->forget([$sessionKey, 'payment_meta']);

        $indexRoute = $role === 'agent' ? 'agent.applications.index' : 'student.applications.index';

        return redirect()->route($indexRoute)
            ->with('success', 'Payment confirmed by ' . ucfirst($gateway) . '. Application ' . $application->application_number . ' submitted successfully.');
    }

    // ─────────────────────────────────────────────────────────────────────
    // SERVICE CHARGE — INITIATE
    // ─────────────────────────────────────────────────────────────────────

    public function initiateServiceCharge(Request $request, $id)
    {
        $request->validate(['payment_gateway' => 'required|in:paystack,flutterwave']);

        $gateway = $request->payment_gateway;
        $user    = auth()->user();
        $role    = $user->hasRole('agent') ? 'agent' : 'student';

        $application = $role === 'agent'
            ? $user->agentApplications()->with('program.university')->findOrFail($id)
            : Application::where('user_id', $user->id)->with('program.university')->findOrFail($id);

        $amount   = (float) ($application->service_charge_amount ?: ($application->program->service_charge_usd ?? 0));
        $currency = strtoupper($application->service_charge_currency ?: 'USD');

        session([
            'payment_meta' => [
                'type'           => 'service_charge',
                'application_id' => $application->id,
                'gateway'        => $gateway,
                'amount'         => $amount,
                'currency'       => $currency,
                'role'           => $role,
            ],
        ]);

        $callbackUrl = route('payment.service_charge.callback', $id);
        $reference   = 'SC-' . strtoupper(Str::random(12));
        $email       = $user->email;

        if ($gateway === 'paystack') {
            return $this->paystackInitiate($email, $amount, $currency, $reference, $callbackUrl);
        }

        return $this->flutterwaveInitiate($email, $amount, $currency, $reference, $callbackUrl, $application->program->name);
    }

    // ─────────────────────────────────────────────────────────────────────
    // SERVICE CHARGE — CALLBACK
    // ─────────────────────────────────────────────────────────────────────

    public function callbackServiceCharge(Request $request, $id)
    {
        $meta = session('payment_meta');

        if (! $meta || ($meta['type'] ?? '') !== 'service_charge') {
            return redirect()->route('dashboard')->with('error', 'Payment session not found.');
        }

        $gateway = $meta['gateway'];
        $role    = $meta['role'];
        $user    = auth()->user();

        $application = $role === 'agent'
            ? $user->agentApplications()->with('program.university')->findOrFail($id)
            : Application::where('user_id', $user->id)->with('program.university')->findOrFail($id);

        $reference = $this->resolveReference($request, $gateway);
        $verified  = $this->verifyPayment($gateway, $reference);

        if (! $verified['success']) {
            $backRoute = $role === 'agent'
                ? route('agent.applications.service_charge', $id)
                : route('student.applications.service_charge', $id);

            return redirect($backRoute)
                ->with('error', 'Payment could not be verified: ' . ($verified['message'] ?? 'Unknown error. Please try again.'));
        }

        $amount = (float) ($application->service_charge_amount ?: ($application->program->service_charge_usd ?? 0));

        $application->update([
            'service_charge_amount'    => $amount,
            'service_charge_currency'  => $application->service_charge_currency ?: 'USD',
            'service_charge_status'    => $amount > 0 ? 'paid' : 'waived',
            'service_charge_paid_at'   => now(),
            'service_charge_reference' => $verified['reference'],
            'service_charge_method'    => $gateway,
        ]);

        session()->forget('payment_meta');

        $indexRoute = $role === 'agent' ? 'agent.applications.show' : 'student.applications.index';

        return $role === 'agent'
            ? redirect()->route($indexRoute, $id)->with('success', ucfirst($gateway) . ' payment confirmed. Service charge paid for this application.')
            : redirect()->route($indexRoute)->with('success', ucfirst($gateway) . ' payment confirmed. Your service charge has been paid.');
    }

    // ─────────────────────────────────────────────────────────────────────
    // PRIVATE HELPERS
    // ─────────────────────────────────────────────────────────────────────

    private function paystackInitiate(string $email, float $amount, string $currency, string $reference, string $callbackUrl)
    {
        $secretKey = (string) Setting::get('paystack_secret_key', '');

        // Paystack expects amount in kobo (NGN) or lowest denomination
        // For USD/GHS etc, amount should also be in minor units (cents)
        $amountMinor = (int) round($amount * 100);

        $response = Http::withToken($secretKey)
            ->post('https://api.paystack.co/transaction/initialize', [
                'email'        => $email,
                'amount'       => $amountMinor,
                'currency'     => $currency,
                'reference'    => $reference,
                'callback_url' => $callbackUrl,
            ]);

        $data = $response->json();

        if (! $response->successful() || ! ($data['status'] ?? false)) {
            return redirect()->back()->with('error', 'Could not connect to Paystack: ' . ($data['message'] ?? 'Unknown error.'));
        }

        return redirect($data['data']['authorization_url']);
    }

    private function flutterwaveInitiate(string $email, float $amount, string $currency, string $reference, string $callbackUrl, string $programName = '')
    {
        $secretKey = (string) Setting::get('flutterwave_secret_key', '');

        $response = Http::withToken($secretKey)
            ->post('https://api.flutterwave.com/v3/payments', [
                'tx_ref'        => $reference,
                'amount'        => $amount,
                'currency'      => $currency,
                'redirect_url'  => $callbackUrl,
                'customer'      => ['email' => $email],
                'customizations'=> ['title' => 'Onscholarship', 'description' => 'Payment for ' . $programName],
            ]);

        $data = $response->json();

        if (! $response->successful() || ($data['status'] ?? '') !== 'success') {
            return redirect()->back()->with('error', 'Could not connect to Flutterwave: ' . ($data['message'] ?? 'Unknown error.'));
        }

        return redirect($data['data']['link']);
    }

    private function resolveReference(Request $request, string $gateway): string
    {
        if ($gateway === 'paystack') {
            return (string) $request->get('reference', $request->get('trxref', ''));
        }

        // Flutterwave
        return (string) $request->get('tx_ref', '');
    }

    private function verifyPayment(string $gateway, string $reference): array
    {
        if (empty($reference)) {
            return ['success' => false, 'message' => 'No payment reference received from gateway.'];
        }

        if ($gateway === 'paystack') {
            return $this->paystackVerify($reference);
        }

        return $this->flutterwaveVerify($reference);
    }

    private function paystackVerify(string $reference): array
    {
        $secretKey = (string) Setting::get('paystack_secret_key', '');

        $response = Http::withToken($secretKey)
            ->get('https://api.paystack.co/transaction/verify/' . urlencode($reference));

        $data = $response->json();

        if (! $response->successful() || ! ($data['status'] ?? false)) {
            return ['success' => false, 'message' => $data['message'] ?? 'Paystack verification failed.'];
        }

        $txData = $data['data'] ?? [];
        $txStatus = strtolower($txData['status'] ?? '');

        if ($txStatus !== 'success') {
            return ['success' => false, 'message' => 'Transaction status is ' . $txStatus . '. Payment not confirmed.'];
        }

        return [
            'success'   => true,
            'reference' => $txData['reference'] ?? $reference,
            'amount'    => ($txData['amount'] ?? 0) / 100,
        ];
    }

    private function flutterwaveVerify(string $txRef): array
    {
        $secretKey = (string) Setting::get('flutterwave_secret_key', '');

        // Flutterwave: verify by tx_ref using the verify-by-reference endpoint
        $response = Http::withToken($secretKey)
            ->get('https://api.flutterwave.com/v3/transactions', ['tx_ref' => $txRef]);

        $data = $response->json();

        if (! $response->successful() || ($data['status'] ?? '') !== 'success') {
            return ['success' => false, 'message' => $data['message'] ?? 'Flutterwave verification failed.'];
        }

        $txList = $data['data'] ?? [];
        if (empty($txList)) {
            return ['success' => false, 'message' => 'No matching Flutterwave transaction found.'];
        }

        $tx = $txList[0];
        $txStatus = strtolower($tx['status'] ?? '');

        if ($txStatus !== 'successful') {
            return ['success' => false, 'message' => 'Transaction status is ' . $txStatus . '. Payment not confirmed.'];
        }

        return [
            'success'   => true,
            'reference' => $tx['tx_ref'] ?? $txRef,
            'amount'    => $tx['amount'] ?? 0,
        ];
    }
}
