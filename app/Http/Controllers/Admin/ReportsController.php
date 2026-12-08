<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Room;
use App\Models\Guest;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportsController extends Controller
{
    public function index()
    {
        $stats = [
            'total_bookings' => Booking::count(),
            'total_revenue' => Booking::where('status', 'completed')->sum('total_amount'),
            'total_homestays' => Room::count(),
            'total_guests' => Guest::count(),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
            'confirmed_bookings' => Booking::where('status', 'confirmed')->count(),
        ];

        $monthlyRevenue = Booking::where('status', 'completed')
            ->whereYear('created_at', Carbon::now()->year)
            ->selectRaw('MONTH(created_at) as month, SUM(total_amount) as revenue')
            ->groupBy('month')
            ->pluck('revenue', 'month')
            ->toArray();

        $recentBookings = Booking::with('room')
            ->latest()
            ->take(10)
            ->get();

        return view('admin.reports.index', compact('stats', 'monthlyRevenue', 'recentBookings'));
    }

    public function bookings(Request $request)
    {
        $query = Booking::with('room');

        if ($request->start_date) {
            $query->whereDate('check_in', '>=', $request->start_date);
        }

        if ($request->end_date) {
            $query->whereDate('check_out', '<=', $request->end_date);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $bookings = $query->get();
        $totalRevenue = $bookings->where('status', 'completed')->sum('total_amount');

        return response()->json([
            'bookings' => $bookings,
            'total_revenue' => $totalRevenue,
            'total_count' => $bookings->count()
        ]);
    }
}