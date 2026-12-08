<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'name' => 'Airport Shuttle',
                'slug' => 'airport-shuttle',
                'description' => 'Convenient airport transfer service available 24/7. Our professional drivers ensure safe and comfortable transportation to and from Tribhuvan International Airport.',
                'duration' => '30 minutes',
                'features' => json_encode(['Professional drivers', '24/7 availability', 'Comfortable vehicles', 'Meet & greet service']),
                'icon' => 'fa-plane',
                'is_active' => true
            ],
            [
                'name' => 'Room Service',
                'slug' => 'room-service',
                'description' => 'Enjoy delicious meals and beverages delivered directly to your room. Our extensive menu features local and international cuisine.',
                'duration' => '24 hours',
                'features' => json_encode(['24/7 service', 'Extensive menu', 'Local & international cuisine', 'Quick delivery']),
                'icon' => 'fa-room-service',
                'is_active' => true
            ],
            [
                'name' => 'Laundry Service',
                'slug' => 'laundry-service',
                'description' => 'Professional laundry and dry cleaning services to keep your clothes fresh during your stay.',
                'duration' => '24 hours',
                'features' => json_encode(['Same-day service', 'Dry cleaning', 'Ironing', 'Eco-friendly products']),
                'icon' => 'fa-tshirt',
                'is_active' => true
            ],
            [
                'name' => 'Spa & Wellness',
                'slug' => 'spa-wellness',
                'description' => 'Relax and rejuvenate with our comprehensive spa treatments and wellness services in a tranquil environment.',
                'duration' => '1-3 hours',
                'features' => json_encode(['Massage therapy', 'Facial treatments', 'Body treatments', 'Wellness consultation']),
                'icon' => 'fa-spa',
                'is_active' => true
            ],
            [
                'name' => 'Tour & Travel',
                'slug' => 'tour-travel',
                'description' => 'Discover the beauty of Nepal with our guided tours and travel packages. From cultural sites to mountain adventures.',
                'duration' => 'Full day',
                'features' => json_encode(['Expert guides', 'Cultural tours', 'Adventure packages', 'Custom itineraries']),
                'icon' => 'fa-map',
                'is_active' => true
            ],
            [
                'name' => 'Business Center',
                'slug' => 'business-center',
                'description' => 'Fully equipped business center with meeting rooms, high-speed internet, and professional support services.',
                'duration' => 'As needed',
                'features' => json_encode(['Meeting rooms', 'High-speed internet', 'Printing services', 'Secretarial support']),
                'icon' => 'fa-briefcase',
                'is_active' => true
            ],
            [
                'name' => 'Concierge Service',
                'slug' => 'concierge-service',
                'description' => 'Our knowledgeable concierge team is here to assist with reservations, recommendations, and special arrangements.',
                'duration' => '24 hours',
                'features' => json_encode(['Restaurant reservations', 'Local recommendations', 'Event planning', 'Special arrangements']),
                'icon' => 'fa-concierge-bell',
                'is_active' => true
            ],
            [
                'name' => 'Fitness Center',
                'slug' => 'fitness-center',
                'description' => 'Stay active during your stay with our modern fitness center equipped with state-of-the-art equipment.',
                'duration' => '24 hours',
                'features' => json_encode(['Modern equipment', '24/7 access', 'Personal training', 'Group classes']),
                'icon' => 'fa-dumbbell',
                'is_active' => true
            ]
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(
                ['slug' => $service['slug']],
                $service
            );
        }
    }
}