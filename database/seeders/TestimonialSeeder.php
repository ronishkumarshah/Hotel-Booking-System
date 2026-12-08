<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Testimonial;

class TestimonialSeeder extends Seeder
{
    public function run()
    {
        $testimonials = [
            [
                'name' => 'Sarah Johnson',
                'rating' => 5,
                'comment' => 'Exceptional service and beautiful rooms! The homestay exceeded all my expectations. Clean, comfortable, and the hosts were incredibly welcoming.',
                'location' => 'United States',
                'is_active' => true,
                'sort_order' => 1
            ],
            [
                'name' => 'Michael Chen',
                'rating' => 5,
                'comment' => 'Perfect location and amazing amenities. The booking process was smooth and the property was exactly as described. Highly recommend!',
                'location' => 'Canada',
                'is_active' => true,
                'sort_order' => 2
            ],
            [
                'name' => 'Emma Rodriguez',
                'rating' => 5,
                'comment' => 'Outstanding experience from start to finish. The room was spotless, well-equipped, and the host provided excellent local recommendations.',
                'location' => 'Spain',
                'is_active' => true,
                'sort_order' => 3
            ],
            [
                'name' => 'David Kim',
                'rating' => 4,
                'comment' => 'Great value for money and wonderful hospitality. The location was perfect for exploring the city. Will definitely book again!',
                'location' => 'South Korea',
                'is_active' => true,
                'sort_order' => 4
            ],
            [
                'name' => 'Lisa Thompson',
                'rating' => 5,
                'comment' => 'Absolutely loved our stay! The room was beautifully decorated and had everything we needed. The host was very responsive and helpful.',
                'location' => 'Australia',
                'is_active' => true,
                'sort_order' => 5
            ],
            [
                'name' => 'Marco Silva',
                'rating' => 4,
                'comment' => 'Comfortable accommodation with great facilities. The check-in process was seamless and the location was convenient for our business trip.',
                'location' => 'Brazil',
                'is_active' => true,
                'sort_order' => 6
            ]
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::create($testimonial);
        }
    }
}