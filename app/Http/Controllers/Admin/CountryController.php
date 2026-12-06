<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\University;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CountryController extends Controller
{
    public function index(Request $request)
    {
        $query = Country::query()->withCount('universities');

        if ($request->filled('q')) {
            $term = trim((string) $request->input('q'));
            $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $term);
            $like = '%' . $escaped . '%';

            $query->where(function ($builder) use ($like) {
                $builder->where('name', 'like', $like)
                    ->orWhere('code', 'like', $like)
                    ->orWhere('application_fee_currency', 'like', $like);
            });
        }

        $countries = $query->orderBy('name')->paginate(15)->appends($request->query());

        return view('admin.countries.index', compact('countries'));
    }

    public function create()
    {
        return view('admin.countries.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules(), [], $this->validationAttributes());

        Country::create([
            'name' => trim($validated['name']),
            'code' => ! empty($validated['code']) ? strtoupper(trim($validated['code'])) : null,
            'application_fee_amount' => number_format((float) $validated['application_fee_amount'], 2, '.', ''),
            'application_fee_currency' => strtoupper(trim($validated['application_fee_currency'])),
            'application_fee_instructions' => $validated['application_fee_instructions'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        if ($request->input('redirect_to') === 'application_fees') {
            return redirect()->route('admin.application_fees.index')
                ->with('success', 'Country and application fee added successfully.');
        }

        return redirect()->route('admin.countries.index')
            ->with('success', 'Country and application fee added successfully.');
    }

    public function edit($id)
    {
        $country = Country::withCount('universities')->findOrFail($id);

        return view('admin.countries.edit', compact('country'));
    }

    public function update(Request $request, $id)
    {
        $country = Country::findOrFail($id);
        $validated = $request->validate($this->rules($country->id), [], $this->validationAttributes());

        $newName = trim($validated['name']);

        $country->update([
            'name' => $newName,
            'code' => ! empty($validated['code']) ? strtoupper(trim($validated['code'])) : null,
            'application_fee_amount' => number_format((float) $validated['application_fee_amount'], 2, '.', ''),
            'application_fee_currency' => strtoupper(trim($validated['application_fee_currency'])),
            'application_fee_instructions' => $validated['application_fee_instructions'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        // Keep legacy university country text column synced with country name
        University::withTrashed()
            ->where('country_id', $country->id)
            ->update(['country' => $country->name]);

        if ($request->input('redirect_to') === 'application_fees') {
            return redirect()->route('admin.application_fees.index')
                ->with('success', 'Country and application fee updated successfully.');
        }

        return redirect()->route('admin.countries.index')
            ->with('success', 'Country and application fee updated successfully.');
    }

    public function destroy($id)
    {
        $country = Country::findOrFail($id);

        if ($country->universities()->withTrashed()->exists()) {
            return back()->with('error', 'Cannot delete this country because one or more universities are assigned to it.');
        }

        $country->delete();

        return back()->with('success', 'Country deleted successfully.');
    }

    private function rules(?int $ignoreId = null): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('countries', 'name')->ignore($ignoreId),
            ],
            'code' => 'nullable|string|max:10',
            'application_fee_amount' => 'required|numeric|min:0',
            'application_fee_currency' => 'required|string|max:10',
            'application_fee_instructions' => 'nullable|string|max:2000',
            'is_active' => 'nullable|boolean',
        ];
    }

    private function validationAttributes(): array
    {
        return [
            'name' => 'country name',
            'code' => 'country code',
            'application_fee_amount' => 'application fee amount',
            'application_fee_currency' => 'application fee currency',
            'application_fee_instructions' => 'payment instructions',
        ];
    }
}

