<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Guest extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'id_type',
        'id_number',
        'date_of_birth',
        'gender',
        'nationality',
        'notes'
    ];

    protected $casts = [
        'date_of_birth' => 'date'
    ];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'guest_email', 'email');
    }
}
