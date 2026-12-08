<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\Booking;
use App\Models\User;
use App\Models\Testimonial;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_rooms' => Room::count(),
            'active_rooms' => Room::where('is_active', true)->count(),
            'total_bookings' => Booking::count(),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
            'confirmed_bookings' => Booking::where('status', 'confirmed')->count(),
            'total_revenue' => Booking::where('status', 'confirmed')->sum('total_amount'),
            'monthly_revenue' => Booking::where('status', 'confirmed')
                ->whereMonth('created_at', Carbon::now()->month)
                ->sum('total_amount'),
            'total_users' => User::count(),
            'total_testimonials' => Testimonial::count()
        ];

        $recent_bookings = Booking::with('room')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $monthly_bookings = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $monthly_bookings[] = [
                'month' => $date->format('M Y'),
                'count' => Booking::whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)
                    ->count()
            ];
        }

        $booking_status = [
            'pending' => Booking::where('status', 'pending')->count(),
            'confirmed' => Booking::where('status', 'confirmed')->count(),
            'cancelled' => Booking::where('status', 'cancelled')->count(),
            'completed' => Booking::where('status', 'completed')->count()
        ];

        return view('admin.dashboard', compact('stats', 'recent_bookings', 'monthly_bookings', 'booking_status'));
    }
}