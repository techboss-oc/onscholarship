<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Share contact settings with all views so footer and contact page stay in sync with admin settings
        View::composer('*', function ($view) {
            try {
                $view->with([
                    'contactEmail'   => Setting::get('contact_email', 'info@onscholarship.com'),
                    'contactPhone'   => Setting::get('contact_phone', '+86 123 456 7890'),
                    'officeAddress'  => Setting::get('office_address', 'Haikou, Hainan Province, China'),
                    'companyName'    => Setting::get('company_name', 'Onscholarship'),
                ]);
            } catch (\Exception $e) {
                // Gracefully fall back if settings table doesn't exist yet (e.g. during migrations)
                $view->with([
                    'contactEmail'   => 'info@onscholarship.com',
                    'contactPhone'   => '+86 123 456 7890',
                    'officeAddress'  => 'Haikou, Hainan Province, China',
                    'companyName'    => 'Onscholarship',
                ]);
            }
        });
    }
}
