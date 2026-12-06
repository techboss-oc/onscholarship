<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\University;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UniversityController extends Controller
{
    public function index()
    {
        $universities = University::with('countryRecord')->withCount('programs')->paginate(15);
        return view('admin.universities.index', compact('universities'));
    }

    public function create()
    {
        $countries = Country::where('is_active', true)->orderBy('name')->get();
        return view('admin.universities.create', compact('countries'));
    }

    public function store(Request $request)
    {
        $request->validate($this->rules(), [], $this->validationAttributes());

        $country = Country::findOrFail($request->country_id);

        $data = $request->except('logo', 'cover_image');
        $data['country_id'] = $country->id;
        $data['country'] = $country->name;
        $data['is_active'] = $request->boolean('is_active', true);
        $data['slug'] = $this->generateUniqueSlug($request->name);

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('universities/logos', 'public');
        }
        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('universities/covers', 'public');
        }

        University::create($data);
        return redirect()->route('admin.universities.index')->with('success', 'University created successfully.');
    }

    public function edit($id)
    {
        $university = University::findOrFail($id);
        $countries = Country::where('is_active', true)
            ->when($university->country_id, fn ($query) => $query->orWhere('id', $university->country_id))
            ->orderBy('name')
            ->get();

        return view('admin.universities.edit', compact('university', 'countries'));
    }

    public function update(Request $request, $id)
    {
        $university = University::findOrFail($id);
        $request->validate($this->rules(), [], $this->validationAttributes());

        $country = Country::findOrFail($request->country_id);

        $data = $request->except('logo', 'cover_image', '_method');
        $data['country_id'] = $country->id;
        $data['country'] = $country->name;
        $data['is_active'] = $request->boolean('is_active');
        if ($request->name !== $university->name || empty($university->slug)) {
            $data['slug'] = $this->generateUniqueSlug($request->name, $university->id);
        }

        if ($request->hasFile('logo')) {
            if ($university->logo) Storage::disk('public')->delete($university->logo);
            $data['logo'] = $request->file('logo')->store('universities/logos', 'public');
        }
        if ($request->hasFile('cover_image')) {
            if ($university->cover_image) Storage::disk('public')->delete($university->cover_image);
            $data['cover_image'] = $request->file('cover_image')->store('universities/covers', 'public');
        }
        $university->update($data);
        return redirect()->route('admin.universities.index')->with('success', 'University updated successfully.');
    }

    public function destroy($id)
    {
        University::findOrFail($id)->delete();
        return back()->with('success', 'University deleted.');
    }

    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug !== '' ? $baseSlug : 'university';
        $originalSlug = $slug;
        $counter = 2;

        while (University::withTrashed()
            ->where('slug', $slug)
            ->when($ignoreId, fn($query) => $query->where('id', '!=', $ignoreId))
            ->exists()
        ) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    private function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'country_id' => 'required|exists:countries,id',
            'city' => 'required|string|max:100',
            'province' => 'required|string|max:100',
            'type' => 'required|in:public,private',
            'description' => 'required|string',
            'website' => 'nullable|url|max:255',
            'logo' => 'nullable|image|max:5120',
            'cover_image' => 'nullable|image|max:5120',
        ];
    }

    private function validationAttributes(): array
    {
        return [
            'name' => 'university name',
            'country_id' => 'country',
            'city' => 'city',
            'province' => 'province',
            'type' => 'university type',
            'description' => 'university description',
            'website' => 'website URL',
            'logo' => 'university logo',
            'cover_image' => 'cover image',
        ];
    }
}
