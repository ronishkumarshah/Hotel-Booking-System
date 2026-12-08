<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Restaurant;

class RestaurantSeeder extends Seeder
{
    public function run()
    {
        Restaurant::create([
            'name' => 'LOTUS RESTAURANT',
            'description' => 'Imagine candlelit tables, exquisite flavors, and hushed conversations. Picture fresh herbs, sizzling pans, and chefs in a symphony. Lotus invites you to savor life\'s finest moments, whether it\'s a celebration or an intimate dinner.',
            'capacity' => 100,
            'type' => 'Fine Dining',
            'timing' => '24',
            'rating' => 4.9,
            'is_active' => true
        ]);
    }
}