<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class Booking extends Model
{
    protected $fillable = [
        'room_id',
        'booking_type',
        'guest_name',
        'guest_email',
        'guest_phone',
        'whatsapp_number',
        'check_in',
        'check_out',
        'guests',
        'total_amount',
        'status',
        'notes'
    ];

    protected $casts = [
        'check_in' => 'date',
        'check_out' => 'date',
        'total_amount' => 'decimal:2'
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::created(function ($booking) {
            $booking->syncAvailability();
        });
        
        static::updated(function ($booking) {
            if ($booking->isDirty(['check_in', 'check_out', 'status'])) {
                $booking->syncAvailability();
            }
        });
        
        static::deleted(function ($booking) {
            $booking->clearAvailability();
        });
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }
    
    public function homestay(): BelongsTo
    {
        return $this->room();
    }
    
    public function getNightsAttribute()
    {
        if (!$this->check_in || !$this->check_out) {
            return 0;
        }
        
        $checkIn = Carbon::parse($this->check_in);
        $checkOut = Carbon::parse($this->check_out);
        $nights = $checkIn->diffInDays($checkOut);
        
        return max(0, $nights); // Ensure we never return negative nights
    }
    
    public function syncAvailability()
    {
        if ($this->status === 'cancelled') {
            $this->clearAvailability();
            return;
        }
        
        $checkIn = Carbon::parse($this->check_in);
        $checkOut = Carbon::parse($this->check_out);
        
        for ($date = $checkIn->copy(); $date->lt($checkOut); $date->addDay()) {
            $this->room->availability()->updateOrCreate(
                ['date' => $date->format('Y-m-d')],
                ['is_available' => false]
            );
        }
    }
    
    public function clearAvailability()
    {
        $checkIn = Carbon::parse($this->check_in);
        $checkOut = Carbon::parse($this->check_out);
        
        for ($date = $checkIn->copy(); $date->lt($checkOut); $date->addDay()) {
            $dateStr = $date->format('Y-m-d');
            
            // Check if there are other active bookings for this date
            $otherBookings = $this->room->bookings()
                ->where('id', '!=', $this->id)
                ->where('status', '!=', 'cancelled')
                ->where('check_in', '<=', $dateStr)
                ->where('check_out', '>', $dateStr)
                ->exists();
                
            if (!$otherBookings) {
                $this->room->availability()->where('date', $dateStr)->delete();
            }
        }
    }
}
