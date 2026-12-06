<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('countries', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->string('code', 10)->nullable();
            $table->decimal('application_fee_amount', 10, 2)->default(0);
            $table->string('application_fee_currency', 10)->default('USD');
            $table->text('application_fee_instructions')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::table('universities', function (Blueprint $table) {
            $table->foreignId('country_id')
                ->nullable()
                ->after('province')
                ->constrained('countries')
                ->nullOnDelete();
        });

        // Migrate existing global application fee settings and existing university countries
        $defaultAmount = 120.00;
        $defaultCurrency = 'USD';
        $defaultInstructions = 'Use the payment form below to record the application fee required before documents and admission processing can begin.';

        if (Schema::hasTable('settings')) {
            $amountSetting = DB::table('settings')->where('key', 'application_fee_amount')->value('value');
            $currencySetting = DB::table('settings')->where('key', 'application_fee_currency')->value('value');
            $instructionsSetting = DB::table('settings')->where('key', 'application_fee_instructions')->value('value');

            if ($amountSetting !== null && is_numeric($amountSetting)) {
                $defaultAmount = (float) $amountSetting;
            }
            if (! empty($currencySetting)) {
                $defaultCurrency = strtoupper((string) $currencySetting);
            }
            if (! empty($instructionsSetting)) {
                $defaultInstructions = (string) $instructionsSetting;
            }
        }

        $distinctCountries = DB::table('universities')
            ->whereNotNull('country')
            ->where('country', '!=', '')
            ->distinct()
            ->pluck('country')
            ->map(fn ($name) => trim((string) $name))
            ->filter()
            ->unique()
            ->values();

        if ($distinctCountries->isEmpty()) {
            $distinctCountries = collect(['China']);
        }

        $now = now();

        foreach ($distinctCountries as $countryName) {
            $countryId = DB::table('countries')->where('name', $countryName)->value('id');

            if (! $countryId) {
                $countryId = DB::table('countries')->insertGetId([
                    'name' => $countryName,
                    'code' => strcasecmp($countryName, 'China') === 0 ? 'CN' : null,
                    'application_fee_amount' => $defaultAmount,
                    'application_fee_currency' => $defaultCurrency,
                    'application_fee_instructions' => $defaultInstructions,
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            DB::table('universities')
                ->where('country', $countryName)
                ->update(['country_id' => $countryId]);
        }
    }

    public function down(): void
    {
        Schema::table('universities', function (Blueprint $table) {
            $table->dropConstrainedForeignId('country_id');
        });

        Schema::dropIfExists('countries');
    }
};

