<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Country;
use App\Models\Setting;
use Illuminate\Http\Request;

class ApplicationFeeController extends Controller
{
    public function index(Request $request)
    {
        $query = Application::query()
            ->with(['student.user', 'program.university.countryRecord', 'agent']);

        if ($request->filled('fee_status')) {
            $query->where('application_fee_status', $request->string('fee_status')->toString());
        }

        if ($request->filled('country_id')) {
            $countryId = (int) $request->input('country_id');
            $query->whereHas('program.university', function ($universityQuery) use ($countryId) {
                $universityQuery->where('country_id', $countryId);
            });
        }

        if ($request->filled('q')) {
            $term = trim((string) $request->input('q'));
            $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $term);
            $like = '%' . $escaped . '%';

            $query->where(function ($builder) use ($like) {
                $builder->where('application_number', 'like', $like)
                    ->orWhere('application_fee_reference', 'like', $like)
                    ->orWhereHas('student.user', function ($studentQuery) use ($like) {
                        $studentQuery->where('name', 'like', $like)
                            ->orWhere('email', 'like', $like);
                    })
                    ->orWhereHas('program', function ($programQuery) use ($like) {
                        $programQuery->where('name', 'like', $like);
                    })
                    ->orWhereHas('program.university', function ($universityQuery) use ($like) {
                        $universityQuery->where('name', 'like', $like)
                            ->orWhere('country', 'like', $like);
                    });
            });
        }

        $applications = $query->latest()->paginate(15)->appends($request->query());

        $countries = Country::withCount('universities')
            ->orderBy('name')
            ->get();

        $collectedByCurrency = Application::where('application_fee_status', 'paid')
            ->selectRaw("COALESCE(NULLIF(application_fee_currency, ''), 'USD') as currency, SUM(application_fee_amount) as total")
            ->groupBy('currency')
            ->pluck('total', 'currency')
            ->map(fn ($total) => (float) $total)
            ->all();

        $defaultInstructions = (string) Setting::get(
            'application_fee_instructions',
            'Use the payment step to collect the application fee before admission processing begins.'
        );

        $stats = [
            'countries' => $countries->count(),
            'active_countries' => $countries->where('is_active', true)->count(),
            'total' => Application::count(),
            'paid' => Application::where('application_fee_status', 'paid')->count(),
            'unpaid' => Application::where('application_fee_status', 'unpaid')->count(),
            'waived' => Application::where('application_fee_status', 'waived')->count(),
        ];

        return view('admin.application_fees.index', compact(
            'applications',
            'countries',
            'collectedByCurrency',
            'defaultInstructions',
            'stats'
        ));
    }

    public function updateCountryFee(Request $request, $countryId)
    {
        $country = Country::findOrFail($countryId);

        $validated = $request->validate([
            'application_fee_amount' => 'required|numeric|min:0',
            'application_fee_currency' => 'required|string|max:10',
            'application_fee_instructions' => 'nullable|string|max:2000',
            'is_active' => 'nullable|boolean',
        ]);

        $country->update([
            'application_fee_amount' => number_format((float) $validated['application_fee_amount'], 2, '.', ''),
            'application_fee_currency' => strtoupper(trim($validated['application_fee_currency'])),
            'application_fee_instructions' => $validated['application_fee_instructions'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', "Application fee for {$country->name} updated successfully.");
    }

    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'application_fee_instructions' => 'nullable|string|max:2000',
        ]);

        Setting::set('application_fee_instructions', $validated['application_fee_instructions'] ?? '', 'text', 'fees');

        return back()->with('success', 'Default application fee instructions updated successfully.');
    }

    public function updateApplicationFee(Request $request, $id)
    {
        $application = Application::findOrFail($id);

        $validated = $request->validate([
            'application_fee_status' => 'required|in:unpaid,paid,waived',
            'application_fee_reference' => 'nullable|string|max:255',
            'application_fee_method' => 'nullable|string|max:100',
            'application_fee_notes' => 'nullable|string|max:1000',
        ]);

        $status = $validated['application_fee_status'];

        $application->update([
            'application_fee_status' => $status,
            'application_fee_paid_at' => in_array($status, ['paid', 'waived'], true) ? now() : null,
            'application_fee_reference' => $validated['application_fee_reference'] ?? $application->application_fee_reference,
            'application_fee_method' => $validated['application_fee_method'] ?? $application->application_fee_method,
            'application_fee_notes' => $validated['application_fee_notes'] ?? $application->application_fee_notes,
        ]);

        if ($application->student && $application->student->user) {
            $application->student->user->notify(new \App\Notifications\SystemNotification(
                'Application Fee Updated',
                'Your application fee for ' . $application->program->name . ' is now marked as ' . ucfirst($status) . '.',
                url('/dashboard')
            ));
        }

        return back()->with('success', 'Application fee status updated successfully.');
    }
}
