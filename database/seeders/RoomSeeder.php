<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Room;

class RoomSeeder extends Seeder
{
    public function run()
    {
        $rooms = [
            [
                'name' => 'Deluxe Room',
                'description' => 'Deluxe rooms, are modern decorated, can accommodate up to 2 persons, totally soundproofed and equipped with high tech comforts such as high speed internet access, USB ports, smart TV, room cleaning service and private bathroom.',
                'room_details' => 'Modern decorated room with soundproof walls, smart TV with satellite channels, air conditioning system, coffee/tea maker, and private bathroom with branded amenities.',
                'location' => 'Hotel in Butwal, Nepal',
                'max_guests' => 2,
                'amenities' => ['Hair dryer', 'Bathrobe and slippers', 'Branded bathroom amenities', 'Smart TV with satellite channels', 'Air conditioning system', 'Coffee / Tea maker', 'Soundproof walls', 'Breakfast', 'Free internet'],
                'images' => ['https://images.unsplash.com/photo-1449824913935-59a10b8d2000?w=800', 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=800'],
                'is_active' => true
            ],
            [
                'name' => 'Standard Room',
                'description' => 'The Standard Room comprises of 2 Beds, 1 Bedside Tables and one Sofa. The room is furnished with wall to wall carpeting, trendy furnishings and a balcony. Our ultramodern glass bathroom is equipped with hairdryer, magnifying shaving and make up mirror as well as all the amenities you could possible need during your stay.',
                'room_details' => 'Standard room with 2 beds, bedside table, sofa, wall to wall carpeting, trendy furnishings, balcony, and ultramodern glass bathroom with hairdryer and magnifying mirror.',
                'location' => 'Hotel in Butwal, Nepal',
                'max_guests' => 2,
                'amenities' => ['Flat Screen TV', 'Air conditioning system', 'Soundproof walls', 'Bathrobe and slippers', 'Telephone', 'Tea & Coffee Facilities', '2 Beds', 'Free internet'],
                'images' => ['https://images.unsplash.com/photo-1582268611958-ebfd161ef9cf?w=800', 'https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=800'],
                'is_active' => true
            ],
            [
                'name' => 'Urban Loft Downtown',
                'description' => 'Modern loft in the heart of the city with exposed brick walls, high ceilings, and walking distance to restaurants and attractions.',
                'room_details' => 'Master loft bedroom with city skyline view, guest bedroom with exposed brick feature wall, open living space with 14-foot ceilings.',
                'location' => 'New York, NY',
                'max_guests' => 4,
                'amenities' => ['WiFi', 'Kitchen', 'Air Conditioning', 'Gym Access', 'Rooftop Terrace'],
                'images' => ['https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=800', 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?w=800'],
                'is_active' => true
            ],
            [
                'name' => 'Lakeside Cottage',
                'description' => 'Charming cottage by the lake with private dock, kayaks included, and beautiful sunset views. Great for fishing and water activities.',
                'room_details' => 'Cozy master bedroom with lake view, twin bedroom perfect for kids, rustic living room with stone fireplace and lake-facing windows.',
                'location' => 'Lake Tahoe, Nevada',
                'max_guests' => 4,
                'amenities' => ['WiFi', 'Kitchen', 'Fireplace', 'Kayaks', 'Fishing', 'Parking'],
                'images' => ['https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=800', 'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?w=800'],
                'is_active' => true
            ],
            [
                'name' => 'Desert Oasis',
                'description' => 'Unique desert retreat with stunning architecture, private pool, and incredible stargazing opportunities. A truly magical experience.',
                'room_details' => 'Master suite with desert views and private patio, two guest bedrooms with southwestern decor, great room with floor-to-ceiling windows.',
                'location' => 'Scottsdale, Arizona',
                'max_guests' => 6,
                'amenities' => ['WiFi', 'Pool', 'Kitchen', 'Air Conditioning', 'Hot Tub', 'Parking'],
                'images' => ['https://images.unsplash.com/photo-1564013799919-ab600027ffc6?w=800', 'https://images.unsplash.com/photo-1613490493576-7fde63acd811?w=800'],
                'is_active' => true
            ],
            [
                'name' => 'Historic Farmhouse',
                'description' => 'Restored 19th-century farmhouse on 50 acres with organic garden, farm animals, and authentic country experience.',
                'room_details' => 'Master bedroom with antique furnishings, three country-style guest bedrooms, farmhouse kitchen with original wood beams, cozy parlor with wood-burning stove.',
                'location' => 'Vermont',
                'max_guests' => 8,
                'amenities' => ['WiFi', 'Kitchen', 'Fireplace', 'Garden', 'Farm Animals', 'Parking'],
                'images' => ['https://images.unsplash.com/photo-1518780664697-55e3ad937233?w=800', 'https://images.unsplash.com/photo-1544984243-ec57ea16fe25?w=800'],
                'is_active' => true
            ]
        ];

        foreach ($rooms as $room) {
            $room['slug'] = \Illuminate\Support\Str::slug($room['name']);
            Room::create($room);
        }
    }
}