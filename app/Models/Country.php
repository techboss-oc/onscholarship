<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Country extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'application_fee_amount',
        'application_fee_currency',
        'application_fee_instructions',
        'is_active',
    ];

    protected $casts = [
        'application_fee_amount' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function universities(): HasMany
    {
        return $this->hasMany(University::class, 'country_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Resolve the normalized application fee configuration for this country.
     */
    public function getApplicationFeeConfig(): array
    {
        return [
            'country_id' => $this->id,
            'country_name' => $this->name,
            'amount' => (float) $this->application_fee_amount,
            'currency' => strtoupper((string) ($this->application_fee_currency ?: 'USD')),
            'instructions' => (string) ($this->application_fee_instructions ?: Setting::get(
                'application_fee_instructions',
                'Use the payment form below to record the application fee required before documents and admission processing can begin.'
            )),
        ];
    }
}

