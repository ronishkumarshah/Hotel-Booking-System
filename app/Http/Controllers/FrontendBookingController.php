<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use App\Models\Setting;
use Illuminate\Http\Request;
use Carbon\Carbon;

class FrontendBookingController extends Controller
{
    public function create($slug)
    {
        $room = Room::where('slug', $slug)->where('is_active', true)->firstOrFail();
        
        $settings = [
            'currency_symbol' => Setting::get('currency_symbol', '$'),
            'whatsapp' => Setting::get('whatsapp', '9779815310063'),
            'site_name' => Setting::get('site_name', 'Sahi Land Hotel Pvt. Ltd.'),
            'site_description' => Setting::get('site_description', 'Premium hotel accommodation with exceptional service'),
            'site_keywords' => Setting::get('site_keywords', 'hotel, luxury, booking, accommodation, hospitality'),
            'site_logo' => Setting::get('site_logo'),
            'site_favicon' => Setting::get('site_favicon'),
            'site_phone' => Setting::get('site_phone', '984-0266633'),
            'site_email' => Setting::get('site_email', 'info@sahilandhotel.com'),
            'site_address' => Setting::get('site_address', 'Nagarjun municipality, 1 Raniban Rd, Kathmandu 44600'),
            'site_tagline' => Setting::get('site_tagline', 'Experience Luxury & Comfort'),
            'facebook_url' => Setting::get('facebook_url', '#'),
            'instagram_url' => Setting::get('instagram_url', '#'),
            'tripadvisor_url' => Setting::get('tripadvisor_url', '#'),
            'booking_url' => Setting::get('booking_url', '#')
        ];
        
        return view('frontend.bookings.create', compact('room', 'settings'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'booking_type' => 'required|in:whatsapp,form',
            'guest_name' => 'required|string|max:255',
            'guest_email' => 'required_if:booking_type,form|email',
            'guest_phone' => 'required_if:booking_type,form|string',
            'whatsapp_number' => 'nullable|string',

            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'guests' => 'required|integer|min:1',
        ]);
        
        // Validate minimum 1 night stay
        $checkIn = Carbon::parse($request->check_in);
        $checkOut = Carbon::parse($request->check_out);
        $nights = $checkIn->diffInDays($checkOut);
        
        if ($nights < 1) {
            return back()->withErrors(['check_out' => 'Minimum stay is 1 night.'])->withInput();
        }
        
        // Ensure checkout is after checkin
        if ($checkOut <= $checkIn) {
            return back()->withErrors(['check_out' => 'Check-out date must be after check-in date.'])->withInput();
        }
        
        $room = Room::findOrFail($request->room_id);
        
        // Check if dates are available
        $conflicts = [];
        for ($date = $checkIn->copy(); $date->lt($checkOut); $date->addDay()) {
            $dateStr = $date->format('Y-m-d');
            
            // Check room_availability table
            $availability = $room->availability()->where('date', $dateStr)->first();
            if ($availability && $availability->is_available === false) {
                $conflicts[] = $date->format('M d, Y') . ' (marked as unavailable)';
            }
            
            // Check for existing bookings
            $existingBooking = $room->bookings()
                ->where('status', '!=', 'cancelled')
                ->where('check_in', '<=', $dateStr)
                ->where('check_out', '>', $dateStr)
                ->first();
            if ($existingBooking) {
                $guestName = $existingBooking->guest_name ?: 'Another guest';
                $conflicts[] = $date->format('M d, Y') . ' (booked by ' . $guestName . ')';
            }
        }
        
        if (!empty($conflicts)) {
            $errorMessage = 'The following dates are not available: ' . implode(', ', array_unique($conflicts));
            return back()->withErrors(['check_in' => $errorMessage])->withInput();
        }
        
        // Calculate total amount using dynamic pricing
        $pricePerNight = $room->calculatePrice($request->guests);
        if ($pricePerNight == 0) {
            $pricePerNight = $room->getLowestPrice();
        }
        $totalAmount = $nights * $pricePerNight;
        
        // Add source tracking
        $source = $request->header('referer');
        $bookingSource = 'direct';
        if ($source) {
            if (strpos($source, '/apartments/') !== false && strpos($source, '/book') === false) {
                $bookingSource = 'apartment_page';
            } elseif (strpos($source, '/apartments') !== false) {
                $bookingSource = 'listing_page';
            }
        }
        
        $notes = $request->notes;
        if ($request->booking_type === 'whatsapp') {
            $notes = ($notes ? $notes . ' | ' : '') . 'Source: WhatsApp booking from ' . $bookingSource;
        } else {
            $notes = ($notes ? $notes . ' | ' : '') . 'Source: Form booking from ' . $bookingSource;
        }
        
        $booking = Booking::create([
            'room_id' => $request->room_id,
            'booking_type' => $request->booking_type,
            'guest_name' => $request->guest_name,
            'guest_email' => $request->guest_email,
            'guest_phone' => $request->guest_phone,
            'whatsapp_number' => $request->whatsapp_number,

            'check_in' => $request->check_in,
            'check_out' => $request->check_out,
            'guests' => $request->guests,
            'total_amount' => $totalAmount,
            'status' => 'pending',
            'notes' => $notes
        ]);
        
        if ($request->booking_type === 'whatsapp') {
            $currencySymbol = \App\Models\Setting::get('currency_symbol') ?? 'Rs. ';
            $whatsappMessage = "Hi! I'd like to book {$room->name} from {$request->check_in} to {$request->check_out} for {$request->guests} guests. Total: {$currencySymbol}" . number_format($totalAmount, 2);
            $whatsappUrl = "https://wa.me/{$request->whatsapp_number}?text=" . urlencode($whatsappMessage);
            
            return redirect($whatsappUrl);
        }
        
        return redirect()->route('bookings.success', $booking->room->slug);
    }
    
    public function success($slug)
    {
        $room = Room::where('slug', $slug)->firstOrFail();
        $booking = Booking::where('room_id', $room->id)
                         ->latest()
                         ->firstOrFail();
        
        $settings = [
            'currency_symbol' => Setting::get('currency_symbol', '$'),
            'site_name' => Setting::get('site_name', 'Sahi Land Hotel Pvt. Ltd.'),
            'site_description' => Setting::get('site_description', 'Premium hotel accommodation with exceptional service'),
            'site_keywords' => Setting::get('site_keywords', 'hotel, luxury, booking, accommodation, hospitality'),
            'site_logo' => Setting::get('site_logo'),
            'site_favicon' => Setting::get('site_favicon'),
            'site_phone' => Setting::get('site_phone', '984-0266633'),
            'site_email' => Setting::get('site_email', 'info@sahilandhotel.com'),
            'site_address' => Setting::get('site_address', 'Nagarjun municipality, 1 Raniban Rd, Kathmandu 44600'),
            'site_tagline' => Setting::get('site_tagline', 'Experience Luxury & Comfort'),
            'facebook_url' => Setting::get('facebook_url', '#'),
            'instagram_url' => Setting::get('instagram_url', '#'),
            'tripadvisor_url' => Setting::get('tripadvisor_url', '#'),
            'booking_url' => Setting::get('booking_url', '#')
        ];
        
        return view('frontend.bookings.success', compact('booking', 'settings'));
    }
    
    public function checkAvailability(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in'
        ]);
        
        $room = Room::findOrFail($request->room_id);
        $checkIn = Carbon::parse($request->check_in);
        $checkOut = Carbon::parse($request->check_out);
        
        $conflicts = [];
        
        for ($date = $checkIn->copy(); $date->lt($checkOut); $date->addDay()) {
            $dateStr = $date->format('Y-m-d');
            
            // Check room_availability table
            $availability = $room->availability()->where('date', $dateStr)->first();
            if ($availability && $availability->is_available === false) {
                $conflicts[] = [
                    'date' => $date->format('M d, Y'),
                    'reason' => 'marked as unavailable'
                ];
            }
            
            // Check for existing bookings
            $existingBooking = $room->bookings()
                ->where('status', '!=', 'cancelled')
                ->where('check_in', '<=', $dateStr)
                ->where('check_out', '>', $dateStr)
                ->first();
            if ($existingBooking) {
                $guestName = $existingBooking->guest_name ?: 'Another guest';
                $conflicts[] = [
                    'date' => $date->format('M d, Y'),
                    'reason' => 'booked by ' . $guestName
                ];
            }
        }
        
        return response()->json([
            'available' => empty($conflicts),
            'conflicts' => $conflicts
        ]);
    }
}