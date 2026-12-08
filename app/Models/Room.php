<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Room extends Model
{

    protected $fillable = [
        'name',
        'slug',
        'description',
        'room_details',
        'location',
        'price_per_night',
        'max_guests',
        'amenities',
        'images',
        'is_active',
        'is_featured'
    ];

    protected $casts = [
        'amenities' => 'array',
        'images' => 'array',
        'is_active' => 'boolean',
        'is_featured' => 'boolean'
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($room) {
            $room->slug = Str::slug($room->name);
        });
        
        static::updating(function ($room) {
            if ($room->isDirty('name')) {
                $room->slug = Str::slug($room->name);
            }
        });
    }

    public function availability()
    {
        return $this->hasMany(RoomAvailability::class);
    }

    public function pricing()
    {
        return $this->hasMany(RoomPricing::class);
    }
    
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function roomImages()
    {
        return $this->hasMany(RoomImage::class)->orderBy('sort_order');
    }

    public function isAvailableOn($date)
    {
        // Ensure date is in proper format
        $dateString = is_string($date) ? $date : $date->format('Y-m-d');
        
        // Check if room is booked on this date (only based on bookings table)
        $booking = $this->bookings()
            ->where('status', '!=', 'cancelled')
            ->whereDate('check_in', '<=', $dateString)
            ->whereDate('check_out', '>', $dateString)
            ->exists();
            
        return !$booking;
    }
    
    public function isAvailableForPeriod($checkIn, $checkOut)
    {
        // Ensure dates are in proper format
        $checkInDate = is_string($checkIn) ? $checkIn : $checkIn->format('Y-m-d');
        $checkOutDate = is_string($checkOut) ? $checkOut : $checkOut->format('Y-m-d');
        
        // Check if any confirmed booking overlaps with the requested period
        $overlappingBooking = $this->bookings()
            ->where('status', '!=', 'cancelled')
            ->where(function($query) use ($checkInDate, $checkOutDate) {
                $query->where(function($q) use ($checkInDate, $checkOutDate) {
                    // Booking starts before our period and ends during our period
                    $q->whereDate('check_in', '<', $checkInDate)
                      ->whereDate('check_out', '>', $checkInDate);
                })->orWhere(function($q) use ($checkInDate, $checkOutDate) {
                    // Booking starts during our period
                    $q->whereDate('check_in', '>=', $checkInDate)
                      ->whereDate('check_in', '<', $checkOutDate);
                });
            })
            ->exists();
            
        return !$overlappingBooking;
    }

    public function calculatePrice($guests = null)
    {
        if (!$guests) {
            // Return first pricing tier if no guest count specified
            $firstPricing = $this->pricing()->orderBy('guest_count')->first();
            return $firstPricing ? $firstPricing->price_per_night : 0;
        }
        
        // Check if dynamic pricing exists for this guest count
        $pricing = $this->pricing()->where('guest_count', $guests)->first();
        if ($pricing) {
            return $pricing->price_per_night;
        }
        
        // Return 0 if no pricing found
        return 0;
    }

    public function getLowestPrice()
    {
        $lowestPricing = $this->pricing()->orderBy('price_per_night')->first();
        return $lowestPricing ? $lowestPricing->price_per_night : 0;
    }
}