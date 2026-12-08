<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Config;

class AvailabilityController extends Controller
{
    public function check(Request $request)
    {
        try {
            $request->validate([
                'room_id' => 'required|exists:rooms,id',
                'check_in' => 'required|date',
                'check_out' => 'required|date|after:check_in'
            ]);

            $room = Room::findOrFail($request->room_id);
            
            // For now, just return available to test the endpoint
            return response()->json([
                'available' => true,
                'message' => 'Room is available for selected dates'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'available' => false,
                'message' => 'Error checking availability: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function calendar(Request $request, Homestay $homestay)
    {
        // Set timezone to Asia/Kathmandu
        $timezone = 'Asia/Kathmandu';
        $now = Carbon::now($timezone);
        
        $month = $request->get('month', $now->month);
        $year = $request->get('year', $now->year);
        
        $startDate = Carbon::create($year, $month, 1, 0, 0, 0, $timezone);
        $endDate = $startDate->copy()->endOfMonth();
        
        // Get all bookings for this month
        $bookings = $homestay->bookings()
            ->where('status', '!=', 'cancelled')
            ->where(function($query) use ($startDate, $endDate) {
                $query->whereBetween('check_in', [$startDate, $endDate])
                      ->orWhereBetween('check_out', [$startDate, $endDate])
                      ->orWhere(function($q) use ($startDate, $endDate) {
                          $q->where('check_in', '<=', $startDate)
                            ->where('check_out', '>=', $endDate);
                      });
            })
            ->get();
        
        $availability = [];
        $bookingData = [];
        
        // Process bookings using exact database dates
        foreach ($bookings as $booking) {
            $checkIn = Carbon::parse($booking->check_in)->startOfDay();
            $checkOut = Carbon::parse($booking->check_out)->startOfDay();
            
            for ($date = $checkIn->copy(); $date->lt($checkOut); $date->addDay()) {
                if ($date->month == $month && $date->year == $year) {
                    $dateStr = $date->format('Y-m-d');
                    $bookingData[$dateStr] = [
                        'id' => $booking->id,
                        'guest_name' => $booking->guest_name,
                        'guest_email' => $booking->guest_email,
                        'guest_phone' => $booking->guest_phone,
                        'nationality' => $booking->nationality,
                        'check_in' => $booking->check_in->format('Y-m-d'),
                        'check_out' => $booking->check_out->format('Y-m-d'),
                        'guests' => $booking->guests,
                        'total_amount' => $booking->total_amount,
                        'status' => ucfirst($booking->status),
                        'notes' => $booking->notes,
                        'is_checkin' => $date->isSameDay($checkIn),
                        'is_checkout' => $date->isSameDay($checkOut)
                    ];
                }
            }
        }
        
        // Build availability data for all dates in month
        $availability = [];
        for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
            $dateStr = $date->format('Y-m-d');
            $availability[$dateStr] = [
                'available' => !isset($bookingData[$dateStr]),
                'is_past' => $date->isPast()
            ];
        }
        
        return response()->json([
            'bookings' => $bookingData,
            'availability' => $availability,
            'month' => $month,
            'year' => $year,
            'month_name' => $startDate->format('F'),
            'days_in_month' => $endDate->day,
            'first_day_of_week' => $startDate->dayOfWeek
        ]);
    }
    
    public function show($slug)
    {
        $homestay = Homestay::where('slug', $slug)->firstOrFail();
        
        $settings = [
            'currency_symbol' => \App\Models\Setting::get('currency_symbol', '$'),
            'site_name' => \App\Models\Setting::get('site_name', 'Homestay'),
        ];
        
        return view('frontend.homestays.calendar', compact('homestay', 'settings'));
    }
}