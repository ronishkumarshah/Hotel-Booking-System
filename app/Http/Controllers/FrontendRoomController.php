<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Setting;
use Illuminate\Http\Request;

class FrontendRoomController extends Controller
{
    public function index(Request $request)
    {
        $query = Room::where('is_active', true);
        
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'like', '%' . $searchTerm . '%')
                  ->orWhere('description', 'like', '%' . $searchTerm . '%')
                  ->orWhere('location', 'like', '%' . $searchTerm . '%');
            });
        }
        
        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }
        
        if ($request->filled('max_guests')) {
            $query->where('max_guests', '>=', $request->max_guests);
        }
        
        if ($request->filled('max_price')) {
            $query->whereHas('pricing', function($pricingQuery) use ($request) {
                $pricingQuery->where('price_per_night', '<=', $request->max_price);
            });
        }
        
        $rooms = $query->paginate(12)->appends($request->query());
        
        return view('frontend.rooms.index', compact('rooms'));
    }
    
    public function show($slug)
    {
        $room = Room::where('slug', $slug)->where('is_active', true)->firstOrFail();
        
        return view('frontend.rooms.show', compact('room'));
    }

    public function calculatePrice(Request $request)
    {
        $room = Room::findOrFail($request->room_id);
        $guests = $request->guests ?? 2;
        $price = $room->calculatePrice($guests);
        
        return response()->json([
            'price' => $price,
            'formatted_price' => number_format($price, 0)
        ]);
    }
}