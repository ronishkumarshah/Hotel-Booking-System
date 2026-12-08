<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class AboutSettingsSeeder extends Seeder
{
    public function run()
    {
        $settings = [
            'about_title' => 'Discover Serenity and Heritage at Sahi Land Hotel in Kathmandu',
            'about_subtitle' => 'LUXURY HOTEL IN KATHMANDU',
            'about_description' => 'Discover Sahi Land Hotel, nestled in the heart of Kathmandu, Nepal—a sanctuary where modern luxury meets the timeless heritage of Nepal\'s cultural capital. Surrounded by the majesty of the Himalayas, including views of the world\'s tallest peaks, our premium accommodation invites travelers to unwind amidst serene gardens, relish exquisite dining experiences, and retreat to cozy rooms offering breathtaking city vistas. Whether you\'re immersing yourself in the area\'s rich history or indulging in our array of amenities, Sahi Land Hotel promises an authentic Nepalese hospitality experience.',
            'about_description_2' => 'At Sahi Land Hotel, your comfort is paramount. Enjoy seamless connectivity with complimentary hotel-wide Wi-Fi, unwind with our premium amenities, and rest assured with hassle-free parking. Rejuvenate at our wellness center, equipped with rejuvenating treatments, or stay active in our fitness facility. Savor diverse beverages at our comfortable bar, host successful gatherings in our conference spaces, and enjoy our restaurant offerings. From your arrival, where you\'re greeted with welcome drinks and traditional hospitality, to your well-appointed room featuring daily essentials and modern comforts like flat-screen TVs and adjustable climate control, every detail at Sahi Land Hotel is crafted to ensure a memorable and enjoyable stay.',
            'about_faq_1_question' => 'What is the best way to reach Kathmandu?',
            'about_faq_1_answer' => 'To reach Kathmandu, you can fly directly to Tribhuvan International Airport from major international destinations. From within Nepal, buses from Pokhara or other cities take 6–8 hours. Private vehicles offer more comfort and flexibility. The airport is just 30 minutes from the city center.',
            'about_faq_2_question' => 'How to get to Sahi Land Hotel',
            'about_faq_2_answer' => 'Tribhuvan International Airport: Just 6 km away, Tribhuvan International Airport is a 30-minute drive from our hotel in Kathmandu. Ratna Park Bus Station: Local bus services are available 24/7 at a distance of just 2km from our hotel. Kathmandu Railway: The nearest railway connection is through the border towns, with bus connections to Kathmandu.',
            'facilities' => json_encode([
                ['name' => 'Airport Shuttle', 'description' => '(on charge)', 'icon' => 'fa-plane'],
                ['name' => 'Swimming Pool', 'description' => '', 'icon' => 'fa-swimming-pool'],
                ['name' => 'Travel & Tour', 'description' => '', 'icon' => 'fa-map'],
                ['name' => 'EV Charging Point', 'description' => '', 'icon' => 'fa-charging-station'],
                ['name' => 'Internet Access', 'description' => '', 'icon' => 'fa-wifi'],
                ['name' => 'On-site Parking', 'description' => '', 'icon' => 'fa-parking'],
                ['name' => 'Doctor on Call', 'description' => '', 'icon' => 'fa-user-md'],
                ['name' => 'Daily Housekeeping', 'description' => '', 'icon' => 'fa-broom'],
                ['name' => 'Credit Card Accepted', 'description' => '', 'icon' => 'fa-credit-card'],
                ['name' => 'Hot and Cold Water', 'description' => '', 'icon' => 'fa-tint'],
                ['name' => '24 Hour Front Desk', 'description' => '', 'icon' => 'fa-clock'],
                ['name' => 'Air Conditioner', 'description' => '', 'icon' => 'fa-snowflake'],
                ['name' => 'Coffee Shop', 'description' => '', 'icon' => 'fa-coffee'],
                ['name' => 'Gym', 'description' => '', 'icon' => 'fa-dumbbell'],
                ['name' => 'CCTV Security', 'description' => '', 'icon' => 'fa-video'],
                ['name' => 'Concierge Service', 'description' => '', 'icon' => 'fa-concierge-bell'],
                ['name' => 'Electricity Backup', 'description' => '', 'icon' => 'fa-bolt'],
                ['name' => 'Spa', 'description' => '', 'icon' => 'fa-spa'],
                ['name' => 'Sauna & Steam', 'description' => '', 'icon' => 'fa-hot-tub'],
                ['name' => 'Laundry Service', 'description' => '', 'icon' => 'fa-tshirt'],
                ['name' => 'Fire Extinguisher', 'description' => '', 'icon' => 'fa-fire-extinguisher'],
                ['name' => 'Event Hall', 'description' => '', 'icon' => 'fa-calendar'],
                ['name' => 'Restaurant & Bar', 'description' => '', 'icon' => 'fa-utensils'],
                ['name' => 'Room Service', 'description' => '', 'icon' => 'fa-room-service']
            ])
        ];

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}