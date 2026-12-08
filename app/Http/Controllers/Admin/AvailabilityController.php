<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\Request;

class AvailabilityController extends Controller
{
    public function index()
    {
        $homestays = Homestay::where('is_active', true)->with(['bookings', 'availability'])->get();
        
        // Get availability data for each homestay
        $availabilityData = [];
        foreach ($homestays as $homestay) {
            $today = now()->format('Y-m-d');
            $nextMonth = now()->addMonth()->format('Y-m-d');
            
            // Get bookings for next month
            $bookings = $homestay->bookings()
                ->where('status', '!=', 'cancelled')
                ->where('check_out', '>=', $today)
                ->where('check_in', '<=', $nextMonth)
                ->get();
                
            // Get manual availability settings
            $manualAvailability = $homestay->availability()
                ->whereBetween('date', [$today, $nextMonth])
                ->get()
                ->keyBy('date');
                
            $availabilityData[$homestay->id] = [
                'bookings' => $bookings,
                'manual' => $manualAvailability
            ];
        }
        
        return view('admin.availability.index', compact('homestays', 'availabilityData'));
    }
}