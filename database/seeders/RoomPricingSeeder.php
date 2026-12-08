<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Room;
use App\Models\RoomPricing;

class RoomPricingSeeder extends Seeder
{
    public function run()
    {
        $deluxeRoom = Room::where('name', 'Deluxe Room')->first();
        
        if ($deluxeRoom) {
            RoomPricing::create([
                'room_id' => $deluxeRoom->id,
                'guest_count' => 1,
                'price_per_night' => 2199
            ]);
            
            RoomPricing::create([
                'room_id' => $deluxeRoom->id,
                'guest_count' => 2,
                'price_per_night' => 2199
            ]);
        }
        
        $standardRoom = Room::where('name', 'Standard Room')->first();
        
        if ($standardRoom) {
            RoomPricing::create([
                'room_id' => $standardRoom->id,
                'guest_count' => 1,
                'price_per_night' => 1999
            ]);
            
            RoomPricing::create([
                'room_id' => $standardRoom->id,
                'guest_count' => 2,
                'price_per_night' => 1999
            ]);
        }
    }
}