<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\RoomImage;
use App\Models\RoomPricing;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Storage;

class RoomController extends Controller
{
    public function index()
    {
        return view('admin.rooms.index');
    }

    public function data()
    {
        $rooms = Room::orderBy('created_at', 'desc')->get();
        
        return DataTables::of($rooms)
            ->addColumn('image', function ($room) {
                $firstImage = $room->roomImages->first();
                $imageUrl = $firstImage ? asset('storage/' . $firstImage->image_path) : 'https://via.placeholder.com/64x40?text=No+Image';
                return '<img src="' . $imageUrl . '" class="w-16 h-10 object-cover rounded">';
            })
            ->addColumn('price', function ($room) {
                $currencySymbol = \App\Models\Setting::get('currency_symbol') ?? 'Rs.';
                $pricing = $room->pricing()->orderBy('guest_count')->get();
                
                if ($pricing->isEmpty()) {
                    return 'No pricing set';
                }
                
                if ($pricing->count() === 1) {
                    return $currencySymbol . number_format($pricing->first()->price_per_night, 0) . ' (' . $pricing->first()->guest_count . ' guest' . ($pricing->first()->guest_count > 1 ? 's' : '') . ')';
                }
                
                $minPrice = $pricing->min('price_per_night');
                $maxPrice = $pricing->max('price_per_night');
                
                if ($minPrice == $maxPrice) {
                    return $currencySymbol . number_format($minPrice, 0);
                }
                
                return $currencySymbol . number_format($minPrice, 0) . ' - ' . $currencySymbol . number_format($maxPrice, 0);
            })
            ->addColumn('capacity', function ($room) {
                return $room->max_guests . ' guests';
            })
            ->addColumn('availability', function ($room) {
                $today = now()->format('Y-m-d');
                $nextWeek = now()->addDays(7)->format('Y-m-d');
                
                // Check current booking
                $currentBooking = $room->bookings()
                    ->where('status', '!=', 'cancelled')
                    ->where('check_in', '<=', $today)
                    ->where('check_out', '>', $today)
                    ->first();
                
                // Check upcoming bookings
                $upcomingBooking = $room->bookings()
                    ->where('status', '!=', 'cancelled')
                    ->where('check_in', '>', $today)
                    ->orderBy('check_in')
                    ->first();
                
                $statusText = 'Available';
                $todayClass = 'bg-green-100 text-green-800';
                
                if ($currentBooking) {
                    $statusText = 'Booked';
                    $todayClass = 'bg-orange-100 text-orange-800';
                } else {
                    $manualAvailability = $room->availability()->where('date', $today)->first();
                    if ($manualAvailability && !$manualAvailability->is_available) {
                        $statusText = 'Unavailable';
                        $todayClass = 'bg-red-100 text-red-800';
                    }
                }
                
                $statusColor = $currentBooking ? 'text-orange-600 bg-orange-50 border-orange-200' : ($statusText === 'Unavailable' ? 'text-red-600 bg-red-50 border-red-200' : 'text-green-600 bg-green-50 border-green-200');
                return '<div class="inline-flex items-center px-3 py-2 rounded-md text-sm font-medium border ' . $statusColor . '">' .
                       '<span class="text-gray-500 font-normal mr-1">Today:</span>' .
                       '<span class="font-semibold">' . $statusText . '</span>' .
                       '</div>';
            })
            ->addColumn('featured', function ($room) {
                $class = $room->is_featured ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800';
                $text = $room->is_featured ? 'Featured' : 'Regular';
                return '<span class="px-2 py-1 text-xs rounded-full ' . $class . '">' . $text . '</span>';
            })
            ->addColumn('status', function ($room) {
                $class = $room->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800';
                $text = $room->is_active ? 'Active' : 'Inactive';
                return '<span class="px-2 py-1 text-xs rounded-full ' . $class . '">' . $text . '</span>';
            })
            ->addColumn('actions', function ($room) {
                return '<div class="flex space-x-2">
                        <button onclick="editHomestay(' . $room->id . ')" class="text-blue-600 hover:text-blue-900" title="Edit">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </button>
                        <button onclick="manageAvailability(' . $room->id . ')" class="text-green-600 hover:text-green-900" title="Manage Availability">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </button>
                        <button onclick="managePricing(' . $room->id . ')" class="text-purple-600 hover:text-purple-900" title="Manage Pricing">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                            </svg>
                        </button>
                        <button onclick="deleteHomestay(' . $room->id . ')" class="text-red-600 hover:text-red-900" title="Delete">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </div>';
            })
            ->editColumn('created_at', function ($room) {
                return $room->created_at->format('M d, Y');
            })
            ->rawColumns(['image', 'availability', 'featured', 'status', 'actions'])
            ->make(true);
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255|unique:rooms,name',
                'description' => 'required|string',
                'room_details' => 'nullable|string',
                'location' => 'required|string|max:255',
                'max_guests' => 'required|integer|min:1',
                'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['success' => false, 'errors' => $e->errors()], 422);
        }

        $data = $request->all();
        $data['is_active'] = $request->boolean('is_active', true);
        $data['is_featured'] = $request->boolean('is_featured', false);
        $data['amenities'] = json_decode($request->amenities, true) ?? [];
        
        // Remove images from data array as we'll handle them separately
        unset($data['images']);

        $room = Room::create($data);

        // Handle images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('uploads/rooms', 'public');
                $room->roomImages()->create([
                    'image_path' => $path,
                    'sort_order' => $index
                ]);
            }
        }

        // Handle pricing data - now required
        if (!$request->has('pricing')) {
            return response()->json(['success' => false, 'message' => 'Pricing data is required'], 422);
        }
        
        $pricingData = json_decode($request->pricing, true);
        
        if (!is_array($pricingData) || empty($pricingData)) {
            return response()->json(['success' => false, 'message' => 'At least one pricing tier is required'], 422);
        }
        
        foreach ($pricingData as $price) {
            if (isset($price['guest_count']) && isset($price['price_per_night'])) {
                $room->pricing()->create([
                    'guest_count' => $price['guest_count'],
                    'price_per_night' => $price['price_per_night']
                ]);
            }
        }

        return response()->json(['success' => true, 'message' => 'Room created successfully!']);
    }

    public function show(Room $room)
    {
        return response()->json($room);
    }

    public function update(Request $request, Room $room)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255|unique:rooms,name,' . $room->id,
                'description' => 'required|string',
                'room_details' => 'nullable|string',
                'location' => 'required|string|max:255',
                'max_guests' => 'required|integer|min:1',
                'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['success' => false, 'errors' => $e->errors()], 422);
        }

        $data = $request->all();
        $data['is_active'] = $request->boolean('is_active', true);
        $data['is_featured'] = $request->boolean('is_featured', false);
        $data['amenities'] = json_decode($request->amenities, true) ?? [];
        
        // Remove images from data array
        unset($data['images']);
        
        if ($request->hasFile('images')) {
            // Delete old images
            foreach ($room->roomImages as $oldImage) {
                Storage::disk('public')->delete($oldImage->image_path);
            }
            $room->roomImages()->delete();
            
            // Add new images
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('uploads/rooms', 'public');
                $room->roomImages()->create([
                    'image_path' => $path,
                    'sort_order' => $index
                ]);
            }
        }

        $room->update($data);

        // Handle pricing data - now required
        if (!$request->has('pricing')) {
            return response()->json(['success' => false, 'message' => 'Pricing data is required'], 422);
        }
        
        $room->pricing()->delete();
        $pricingData = json_decode($request->pricing, true);
        
        if (!is_array($pricingData) || empty($pricingData)) {
            return response()->json(['success' => false, 'message' => 'At least one pricing tier is required'], 422);
        }
        
        foreach ($pricingData as $price) {
            if (isset($price['guest_count']) && isset($price['price_per_night'])) {
                $room->pricing()->create([
                    'guest_count' => $price['guest_count'],
                    'price_per_night' => $price['price_per_night']
                ]);
            }
        }

        return response()->json(['success' => true, 'message' => 'Room updated successfully!']);
    }

    public function destroy(Room $room)
    {
        foreach ($room->roomImages as $image) {
            Storage::disk('public')->delete($image->image_path);
        }
        
        $room->delete();
        return response()->json(['success' => true, 'message' => 'Room deleted successfully!']);
    }

    public function uploadImage(Request $request)
    {
        $request->validate([
            'file' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('rooms/images', 'public');
            return response()->json(['location' => asset('storage/' . $path)]);
        }

        return response()->json(['error' => 'No file uploaded'], 400);
    }

    public function availability(Room $room)
    {
        $availability = $room->availability()
            ->orderBy('date')
            ->get();
            
        // Get bookings for this room (including past bookings for calendar display)
        $bookings = $room->bookings()
            ->where('status', '!=', 'cancelled')
            ->get();
            
        // Create array of booked dates
        $bookedDates = [];
        foreach ($bookings as $booking) {
            $checkIn = \Carbon\Carbon::parse($booking->check_in);
            $checkOut = \Carbon\Carbon::parse($booking->check_out);
            $totalNights = $checkIn->diffInDays($checkOut);
            
            for ($date = $checkIn->copy(); $date->lte($checkOut->copy()->subDay()); $date->addDay()) {
                $currentNight = $checkIn->diffInDays($date) + 1;
                $bookedDates[$date->format('Y-m-d')] = [
                    'guest_name' => $booking->guest_name ?: ($booking->booking_type === 'whatsapp' ? 'WhatsApp Guest' : 'Guest'),
                    'booking_id' => $booking->id,
                    'status' => $booking->status,
                    'check_in' => $booking->check_in->format('Y-m-d'),
                    'check_out' => $booking->check_out->format('Y-m-d'),
                    'current_night' => $currentNight,
                    'total_nights' => $totalNights
                ];
            }
        }
        
        // Format availability data
        $formattedAvailability = $availability->map(function($item) {
            return [
                'date' => $item->date instanceof \Carbon\Carbon ? $item->date->format('Y-m-d') : $item->date,
                'is_available' => $item->is_available
            ];
        });
            
        return response()->json([
            'availability' => $formattedAvailability,
            'bookings' => $bookedDates
        ]);
    }

    public function updateAvailability(Request $request, Room $room)
    {
        $request->validate([
            'date' => 'required|date',
            'is_available' => 'required'
        ]);

        $room->availability()->updateOrCreate(
            ['date' => $request->date],
            ['is_available' => $request->boolean('is_available')]
        );

        return response()->json(['success' => true, 'message' => 'Availability updated successfully!']);
    }

    public function pricing(Room $room)
    {
        $pricing = $room->pricing()->orderBy('guest_count')->get();
        return response()->json($pricing);
    }

    public function updatePricing(Request $request, Room $room)
    {
        $request->validate([
            'pricing' => 'required|array',
            'pricing.*.guest_count' => 'required|integer|min:1',
            'pricing.*.price_per_night' => 'required|numeric|min:0'
        ]);

        // Delete existing pricing
        $room->pricing()->delete();

        // Create new pricing
        foreach ($request->pricing as $price) {
            $room->pricing()->create([
                'guest_count' => $price['guest_count'],
                'price_per_night' => $price['price_per_night']
            ]);
        }

        return response()->json(['success' => true, 'message' => 'Pricing updated successfully!']);
    }
    
    public function bulkAvailability(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'is_available' => 'required'
        ]);
        
        $room = Room::findOrFail($request->room_id);
        $startDate = \Carbon\Carbon::parse($request->start_date);
        $endDate = \Carbon\Carbon::parse($request->end_date);
        
        $dates = [];
        for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
            $room->availability()->updateOrCreate(
                ['date' => $date->format('Y-m-d')],
                ['is_available' => $request->boolean('is_available')]
            );
            $dates[] = $date->format('Y-m-d');
        }
        
        $status = $request->is_available ? 'available' : 'unavailable';
        $count = count($dates);
        
        return response()->json([
            'success' => true, 
            'message' => "Updated {$count} dates to {$status}"
        ]);
    }
}