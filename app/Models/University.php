<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class University extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'city',
        'province',
        'country',
        'country_id',
        'logo',
        'cover_image',
        'description',
        'website',
        'established_year',
        'type',
        'ranking',
        'facilities',
        'video_url',
        'is_featured',
        'accepts_scholarship',
        'language_of_instruction',
        'gallery',
        'is_active',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'accepts_scholarship' => 'boolean',
        'is_active' => 'boolean',
        'gallery' => 'array',
    ];

    public function countryRecord(): BelongsTo
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public function programs(): HasMany
    {
        return $this->hasMany(Program::class);
    }

    public function scholarships(): HasMany
    {
        return $this->hasMany(Scholarship::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function getDisplayCountryAttribute(): string
    {
        $country = $this->relationLoaded('countryRecord')
            ? $this->countryRecord
            : $this->countryRecord()->first();

        return $country?->name ?? ($this->country ?: 'China');
    }

    /**
     * Resolve the application fee configuration from the university's country.
     */
    public function getApplicationFeeConfig(): array
    {
        $country = $this->relationLoaded('countryRecord')
            ? $this->countryRecord
            : $this->countryRecord()->first();

        if (! $country && ! empty($this->country)) {
            $country = Country::where('name', $this->country)->first();
        }

        if ($country) {
            return $country->getApplicationFeeConfig();
        }

        return [
            'country_id' => null,
            'country_name' => $this->country ?: 'Unknown',
            'amount' => (float) Setting::get('application_fee_amount', 120),
            'currency' => strtoupper((string) Setting::get('application_fee_currency', 'USD')) ?: 'USD',
            'instructions' => (string) Setting::get(
                'application_fee_instructions',
                'Use the payment form below to record the application fee required before documents and admission processing can begin.'
            ),
        ];
    }
}
