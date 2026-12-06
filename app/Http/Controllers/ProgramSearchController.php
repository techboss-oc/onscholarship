<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\Program;
use App\Models\University;
use Illuminate\Http\Request;

class ProgramSearchController extends Controller
{
    public function index(Request $request)
    {
        $query = Program::with('university.countryRecord')->active();

        // Keyword Search
        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhereHas('university', function ($uq) use ($keyword) {
                      $uq->where('name', 'like', "%{$keyword}%")
                         ->orWhere('country', 'like', "%{$keyword}%");
                  });
            });
        }

        if ($request->filled('country')) {
            $countryFilter = trim((string) $request->country);
            $query->whereHas('university', function ($uq) use ($countryFilter) {
                if (is_numeric($countryFilter)) {
                    $uq->where('country_id', (int) $countryFilter);
                } else {
                    $uq->where('country', $countryFilter)
                       ->orWhereHas('countryRecord', fn ($cq) => $cq->where('name', $countryFilter));
                }
            });
        }

        if ($request->filled('city')) {
            $cityFilter = trim((string) $request->city);
            $query->whereHas('university', fn ($uq) => $uq->where('city', $cityFilter));
        }

        if ($request->filled('degree_level')) {
            $query->where('degree_level', $request->degree_level);
        }

        if ($request->filled('language')) {
            $query->where('language', $request->language);
        }

        if ($request->filled('duration')) {
            $query->where('duration_years', $request->duration);
        }

        if ($request->filled('min_price')) {
            $query->where('tuition_fee_usd', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('tuition_fee_usd', '<=', $request->max_price);
        }

        $programs = $query->latest()->paginate(10)->withQueryString();

        $degreeTypes = Program::select('degree_level')->distinct()->pluck('degree_level');
        $languages = Program::select('language')->distinct()->pluck('language');
        $countries = Country::where('is_active', true)->orderBy('name')->get();
        $cities = University::where('is_active', true)
            ->whereNotNull('city')
            ->where('city', '!=', '')
            ->distinct()
            ->orderBy('city')
            ->pluck('city');
        $universityCount = University::where('is_active', true)->count();

        $layoutName = auth()->user()->hasRole('agent') ? 'layouts.agent' : 'layouts.student';

        return view('shared.programs-search', compact(
            'programs',
            'degreeTypes',
            'languages',
            'countries',
            'cities',
            'universityCount',
            'layoutName'
        ));
    }
}
