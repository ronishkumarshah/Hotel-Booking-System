<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Setting;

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
        try {
            $settings = Setting::pluck('value', 'key')->toArray();
            
            // Add default values for missing settings
            $defaults = [
                'currency_symbol' => 'Rs.',
                'currency_code' => 'NPR',
                'site_name' => 'Sahi Land Hotel Pvt. Ltd.',
                'site_description' => 'Premium hotel accommodation with exceptional service',
                'site_keywords' => 'hotel, luxury, booking, accommodation, hospitality',
                'site_phone' => '+977-9815310063',
                'site_email' => 'info@sahilandhotel.com',
                'site_address' => 'Nagarjun municipality, 1 Raniban Rd, Kathmandu 44600',
                'site_tagline' => 'Experience Luxury & Comfort',
                'whatsapp' => '9779815310063',
                'facebook_url' => '#',
                'instagram_url' => '#',
                'tripadvisor_url' => '#',
                'booking_url' => '#'
            ];
            
            $settings = array_merge($defaults, $settings);
            View::share('settings', $settings);
        } catch (\Exception $e) {
            // Handle case when settings table doesn't exist yet
            View::share('settings', [
                'currency_symbol' => 'Rs.',
                'site_name' => 'Sahi Land Hotel Pvt. Ltd.',
                'site_description' => 'Premium hotel accommodation with exceptional service'
            ]);
        }
    }
}
