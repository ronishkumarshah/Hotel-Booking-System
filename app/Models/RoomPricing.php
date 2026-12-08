<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoomPricing extends Model
{
    protected $table = 'room_pricing';
    
    protected $fillable = [
        'room_id',
        'guest_count',
        'price_per_night'
    ];

    protected $casts = [
        'price_per_night' => 'decimal:2'
    ];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}