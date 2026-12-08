<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class BookingController extends Controller
{
    public function index()
    {
        return view('admin.bookings.index');
    }

    public function data(Request $request)
    {
        $query = Booking::with('room');
        
        // Apply filters
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }
        
        if ($request->has('booking_type') && $request->booking_type) {
            $query->where('booking_type', $request->booking_type);
        }
        
        if ($request->has('date') && $request->date) {
            $query->whereDate('check_in', '<=', $request->date)
                  ->whereDate('check_out', '>=', $request->date);
        }
        
        $bookings = $query->get();
        
        return DataTables::of($bookings)
            ->addColumn('checkbox', function ($booking) {
                return '<input type="checkbox" class="booking-checkbox rounded" value="' . $booking->id . '">';
            })
            ->addColumn('homestay_name', function ($booking) {
                return $booking->room ? $booking->room->name : 'N/A';
            })
            ->addColumn('booking_type', function ($booking) {
                if ($booking->booking_type === 'whatsapp') {
                    return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">' .
                           '<i class="fa fa-whatsapp mr-1"></i>WhatsApp</span>';
                }
                return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">' .
                       '<i class="fa fa-desktop mr-1"></i>Online Form</span>';
            })
            ->addColumn('guest_info', function ($booking) {
                if ($booking->booking_type === 'whatsapp') {
                    return '<div class="font-medium text-gray-900">WhatsApp Booking</div>' .
                           '<div class="text-sm text-gray-500">' . ($booking->whatsapp_number ?: 'N/A') . '</div>';
                }
                return '<div class="font-medium text-gray-900">' . ($booking->guest_name ?: 'N/A') . '</div>' .
                       '<div class="text-sm text-gray-500">' . ($booking->guest_email ?: 'N/A') . '</div>';
            })
            ->addColumn('dates', function ($booking) {
                $checkIn = \Carbon\Carbon::parse($booking->check_in);
                $checkOut = \Carbon\Carbon::parse($booking->check_out);
                $nights = $booking->nights; // Use the model accessor
                return $checkIn->format('M d') . ' - ' . $checkOut->format('M d, Y') . '<br><small class="text-gray-500">' . $nights . ' nights</small>';
            })
            ->addColumn('amount', function ($booking) {
                $currencySymbol = \App\Models\Setting::get('currency_symbol') ?? 'Rs. ';
                return $currencySymbol . number_format($booking->total_amount, 2);
            })
            ->addColumn('status', function ($booking) {
                $colors = [
                    'pending' => 'bg-yellow-100 text-yellow-800',
                    'confirmed' => 'bg-green-100 text-green-800',
                    'cancelled' => 'bg-red-100 text-red-800',
                    'completed' => 'bg-blue-100 text-blue-800'
                ];
                $class = $colors[$booking->status] ?? 'bg-gray-100 text-gray-800';
                return '<span class="px-2 py-1 text-xs rounded-full ' . $class . '">' . ucfirst($booking->status) . '</span>';
            })
            ->addColumn('actions', function ($booking) {
                return '<div class="flex space-x-2">
                        <button onclick="editBooking(' . $booking->id . ')" class="text-blue-600 hover:text-blue-900" title="Edit">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </button>
                        <button onclick="deleteBooking(' . $booking->id . ')" class="text-red-600 hover:text-red-900" title="Delete">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </div>';
            })
            ->editColumn('created_at', function ($booking) {
                return $booking->created_at->format('M d, Y');
            })
            ->rawColumns(['checkbox', 'booking_type', 'guest_info', 'dates', 'status', 'actions'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $rules = [
            'room_id' => 'required|exists:rooms,id',
            'booking_type' => 'required|in:whatsapp,form',
            'check_in' => 'required|date|after_or_equal:' . date('Y-m-d'),
            'check_out' => 'required|date|after:check_in',
            'guests' => 'required|integer|min:1',
            'status' => 'required|in:pending,confirmed,cancelled,completed',
            'notes' => 'nullable|string'
        ];
        
        if ($request->booking_type === 'whatsapp') {
            $rules['whatsapp_number'] = 'required|string|max:20';
        } else {
            $rules['guest_name'] = 'required|string|max:255';
            $rules['guest_email'] = 'required|email|max:255';
            $rules['guest_phone'] = 'required|string|max:20';
        }
        
        $request->validate($rules);
        
        // Validate minimum stay and date logic
        $checkIn = now()->parse($request->check_in);
        $checkOut = now()->parse($request->check_out);
        $nights = $checkIn->diffInDays($checkOut);
        
        if ($nights < 1) {
            return response()->json(['success' => false, 'message' => 'Minimum stay is 1 night.'], 422);
        }
        
        if ($checkOut <= $checkIn) {
            return response()->json(['success' => false, 'message' => 'Check-out date must be after check-in date.'], 422);
        }

        $room = Room::findOrFail($request->room_id);
        
        // Check if dates are available
        $checkIn = \Carbon\Carbon::parse($request->check_in);
        $checkOut = \Carbon\Carbon::parse($request->check_out);
        $unavailableDates = [];
        
        for ($date = $checkIn->copy(); $date->lt($checkOut); $date->addDay()) {
            $dateStr = $date->format('Y-m-d');
            
            // Check for existing bookings
            $existingBooking = $room->bookings()
                ->where('status', '!=', 'cancelled')
                ->where('check_in', '<=', $dateStr)
                ->where('check_out', '>', $dateStr)
                ->exists();
            if ($existingBooking) {
                $unavailableDates[] = $dateStr;
            }
        }
        
        if (!empty($unavailableDates)) {
            return response()->json(['success' => false, 'message' => 'Selected dates are not available: ' . implode(', ', array_unique($unavailableDates))], 422);
        }
        
        $pricePerNight = $room->calculatePrice($request->guests) ?: $room->getLowestPrice();
        $calculatedTotal = $pricePerNight * $nights;

        $data = $request->all();
        $data['total_amount'] = $calculatedTotal;

        try {
            Booking::create($data);
            return response()->json(['success' => true, 'message' => 'Booking created successfully!']);
        } catch (\Exception $e) {
            \Log::error('Booking creation error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error creating booking: ' . $e->getMessage()], 500);
        }
    }

    public function show(Booking $booking)
    {
        $booking->load('room');
        return response()->json([
            'id' => $booking->id,
            'room_id' => $booking->room_id,
            'booking_type' => $booking->booking_type,
            'guest_name' => $booking->guest_name,
            'guest_email' => $booking->guest_email,
            'guest_phone' => $booking->guest_phone,
            'whatsapp_number' => $booking->whatsapp_number,
            'check_in' => $booking->check_in->format('Y-m-d'),
            'check_out' => $booking->check_out->format('Y-m-d'),
            'guests' => $booking->guests,
            'total_amount' => $booking->total_amount,
            'status' => $booking->status,
            'notes' => $booking->notes,
            'room' => $booking->room
        ]);
    }

    public function update(Request $request, Booking $booking)
    {
        $rules = [
            'room_id' => 'required|exists:rooms,id',
            'booking_type' => 'required|in:whatsapp,form',
            'check_in' => 'required|date|after_or_equal:' . date('Y-m-d'),
            'check_out' => 'required|date|after:check_in',
            'guests' => 'required|integer|min:1',
            'status' => 'required|in:pending,confirmed,cancelled,completed',
            'notes' => 'nullable|string'
        ];
        
        if ($request->booking_type === 'whatsapp') {
            $rules['whatsapp_number'] = 'required|string|max:20';
        } else {
            $rules['guest_name'] = 'required|string|max:255';
            $rules['guest_email'] = 'required|email|max:255';
            $rules['guest_phone'] = 'required|string|max:20';
        }
        
        $request->validate($rules);
        
        // Validate minimum stay and date logic
        $checkIn = now()->parse($request->check_in);
        $checkOut = now()->parse($request->check_out);
        $nights = $checkIn->diffInDays($checkOut);
        
        if ($nights < 1) {
            return response()->json(['success' => false, 'message' => 'Minimum stay is 1 night.'], 422);
        }
        
        if ($checkOut <= $checkIn) {
            return response()->json(['success' => false, 'message' => 'Check-out date must be after check-in date.'], 422);
        }

        $room = Room::findOrFail($request->room_id);
        
        // Check if dates are available (exclude current booking)
        $checkIn = \Carbon\Carbon::parse($request->check_in);
        $checkOut = \Carbon\Carbon::parse($request->check_out);
        $unavailableDates = [];
        
        for ($date = $checkIn->copy(); $date->lt($checkOut); $date->addDay()) {
            $dateStr = $date->format('Y-m-d');
            
            // Check for existing bookings (exclude current booking)
            $existingBooking = $room->bookings()
                ->where('id', '!=', $booking->id)
                ->where('status', '!=', 'cancelled')
                ->where('check_in', '<=', $dateStr)
                ->where('check_out', '>', $dateStr)
                ->exists();
            if ($existingBooking) {
                $unavailableDates[] = $dateStr;
            }
        }
        
        if (!empty($unavailableDates)) {
            return response()->json(['success' => false, 'message' => 'Selected dates are not available: ' . implode(', ', array_unique($unavailableDates))], 422);
        }
        
        $pricePerNight = $room->calculatePrice($request->guests) ?: $room->getLowestPrice();
        $calculatedTotal = $pricePerNight * $nights;

        $data = $request->all();
        $data['total_amount'] = $calculatedTotal;

        try {
            $booking->update($data);
            return response()->json(['success' => true, 'message' => 'Booking updated successfully!']);
        } catch (\Exception $e) {
            \Log::error('Booking update error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error updating booking: ' . $e->getMessage()], 500);
        }
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();
        return response()->json(['success' => true, 'message' => 'Booking deleted successfully!']);
    }

    public function rooms()
    {
        try {
            $rooms = Room::where('is_active', true)
                ->select('id', 'name')
                ->with('pricing')
                ->get()
                ->map(function ($room) {
                    return [
                        'id' => $room->id,
                        'name' => $room->name,
                        'price_per_night' => $room->getLowestPrice() > 0 ? $room->getLowestPrice() : 0
                    ];
                });
            
            return response()->json($rooms);
        } catch (\Exception $e) {
            return response()->json([], 500);
        }
    }
    
    public function roomsWithPricing()
    {
        try {
            $rooms = Room::where('is_active', true)
                ->select('id', 'name', 'max_guests')
                ->with('pricing')
                ->get()
                ->map(function ($room) {
                    return [
                        'id' => $room->id,
                        'name' => $room->name,
                        'max_guests' => $room->max_guests,
                        'price_per_night' => $room->getLowestPrice() > 0 ? $room->getLowestPrice() : 0,
                        'pricing' => $room->pricing->map(function($pricing) {
                            return [
                                'guest_count' => $pricing->guest_count,
                                'price_per_night' => $pricing->price_per_night
                            ];
                        })
                    ];
                });
            
            return response()->json($rooms);
        } catch (\Exception $e) {
            return response()->json([], 500);
        }
    }
    

    
    public function checkAvailability(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
            'booking_id' => 'nullable|exists:bookings,id'
        ]);
        
        $room = Room::findOrFail($request->room_id);
        $bookingId = $request->booking_id;
        $checkIn = \Carbon\Carbon::parse($request->check_in);
        $checkOut = \Carbon\Carbon::parse($request->check_out);
        
        $conflicts = [];
        $unavailableDates = [];
        
        // Check each date in the range
        for ($date = $checkIn->copy(); $date->lt($checkOut); $date->addDay()) {
            $dateStr = $date->format('Y-m-d');
            
            // Check room_availability table
            $availability = $room->availability()->where('date', $dateStr)->first();
            if ($availability && !$availability->is_available) {
                $unavailableDates[] = $dateStr;
            }
        }
        
        // Check for overlapping bookings
        $conflictingBookings = $room->bookings()
            ->where('status', '!=', 'cancelled')
            ->when($bookingId, function($query, $bookingId) {
                return $query->where('id', '!=', $bookingId);
            })
            ->where(function($query) use ($request) {
                $query->where(function($q) use ($request) {
                    $q->whereDate('check_in', '<', $request->check_in)
                      ->whereDate('check_out', '>', $request->check_in);
                })->orWhere(function($q) use ($request) {
                    $q->whereDate('check_in', '>=', $request->check_in)
                      ->whereDate('check_in', '<', $request->check_out);
                });
            })
            ->get(['id', 'guest_name', 'check_in', 'check_out', 'status']);
        
        // Add unavailable dates to conflicts
        foreach ($unavailableDates as $date) {
            $conflicts[] = [
                'id' => null,
                'guest_name' => 'Date marked as unavailable',
                'check_in' => $date,
                'check_out' => $date,
                'status' => 'unavailable'
            ];
        }
        
        // Add booking conflicts
        foreach ($conflictingBookings as $booking) {
            $conflicts[] = [
                'id' => $booking->id,
                'guest_name' => $booking->guest_name ?: 'Existing booking',
                'check_in' => \Carbon\Carbon::parse($booking->check_in)->format('M d, Y'),
                'check_out' => \Carbon\Carbon::parse($booking->check_out)->format('M d, Y'),
                'status' => ucfirst($booking->status)
            ];
        }
            
        return response()->json([
            'available' => empty($conflicts),
            'conflicts' => $conflicts
        ]);
    }

    public function analytics()
    {
        $totalBookings = Booking::count();
        $whatsappBookings = Booking::where('booking_type', 'whatsapp')->count();
        $formBookings = Booking::where('booking_type', 'form')->count();
        
        $whatsappPercentage = $totalBookings > 0 ? round(($whatsappBookings / $totalBookings) * 100, 1) : 0;
        $formPercentage = $totalBookings > 0 ? round(($formBookings / $totalBookings) * 100, 1) : 0;
        
        $monthlyStats = Booking::selectRaw('booking_type, COUNT(*) as count, MONTH(created_at) as month')
            ->whereYear('created_at', date('Y'))
            ->groupBy('booking_type', 'month')
            ->get()
            ->groupBy('month');
        
        return response()->json([
            'total_bookings' => $totalBookings,
            'whatsapp_bookings' => $whatsappBookings,
            'form_bookings' => $formBookings,
            'whatsapp_percentage' => $whatsappPercentage,
            'form_percentage' => $formPercentage,
            'monthly_stats' => $monthlyStats
        ]);
    }

    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:confirm,cancel,complete,delete',
            'ids' => 'required|array',
            'ids.*' => 'exists:bookings,id'
        ]);

        $bookings = Booking::whereIn('id', $request->ids);
        $count = $bookings->count();

        switch ($request->action) {
            case 'confirm':
                $bookings->update(['status' => 'confirmed']);
                $message = "$count booking(s) confirmed successfully.";
                break;
            case 'cancel':
                $bookings->update(['status' => 'cancelled']);
                $message = "$count booking(s) cancelled successfully.";
                break;
            case 'complete':
                $bookings->update(['status' => 'completed']);
                $message = "$count booking(s) completed successfully.";
                break;
            case 'delete':
                $bookings->delete();
                $message = "$count booking(s) deleted successfully.";
                break;
        }

        return response()->json(['success' => true, 'message' => $message]);
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled,completed'
        ]);

        $booking->update(['status' => $request->status]);

        return response()->json(['success' => true, 'message' => 'Status updated successfully!']);
    }
}