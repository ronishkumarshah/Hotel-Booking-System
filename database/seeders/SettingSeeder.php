<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            'site_name' => 'Sahi Land Hotel Pvt. Ltd.',
            'site_tagline' => 'Experience Luxury & Comfort',
            'site_description' => 'Premium hotel in Butwal with exceptional service and luxury accommodation',
            'site_keywords' => 'hotel in Butwal, luxury hotel Butwal, booking, accommodation, hospitality, Nepal hotel',
            'site_email' => 'info@sahilandhotel.com',
            'site_phone' => '+977-9815310063',
            'site_address' => 'Butwal, Nepal',
            'contact_email' => 'info@sahilandhotel.com',
            'contact_phone' => '+977-9815310063',
            'currency_symbol' => 'Rs.',
            'currency_code' => 'NPR',
            'site_logo' => '',
            'site_favicon' => '',
            'meta_title' => 'Sahi Land Hotel - Premium Hotel in Butwal, Nepal',
            'meta_description' => 'Experience luxury and comfort at Sahi Land Hotel in Butwal. Premium hotel accommodation with exceptional service in Nepal.',
            'meta_keywords' => 'hotel in Butwal, luxury hotel Butwal, Nepal hotel, accommodation, hospitality, premium service',
            'google_analytics' => '',
            'facebook_url' => '',
            'instagram_url' => '',
            'tripadvisor_url' => '',
            'booking_url' => '',
            'about_title' => 'Welcome to Sahi Land Hotel',
            'about_subtitle' => 'Experience Luxury & Comfort',
            'about_description' => 'Premium hotel accommodation with exceptional service',
            'about_content' => 'Experience world-class hospitality with modern amenities, comfortable rooms, and exceptional service. Create unforgettable memories in our luxurious environment.',
            'about_rating' => '4.9',
            'about_location_text' => 'Prime Location',
            'about_property_name' => 'Sahi Land Hotel Pvt. Ltd.',
            'about_property_description' => 'Premium hotel with modern amenities and exceptional service',
            'about_bedrooms' => '2',
            'about_max_guests' => '6',
            'host_name' => 'Sahi Land Hotel Team',
            'host_title' => 'Hospitality Professionals',
            'host_description' => 'Dedicated team of hospitality professionals committed to providing exceptional service and memorable experiences.',
            'host_bio' => 'Our experienced team of hospitality professionals is dedicated to ensuring your stay is comfortable, memorable, and exceeds your expectations. We pride ourselves on delivering personalized service and attention to detail.',
            'host_years_hosting' => '10+',
            'host_happy_guests' => '1000+',
            'host_languages' => '5',
            'host_image' => ''
        ];

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
