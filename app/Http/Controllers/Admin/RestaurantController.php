<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RestaurantController extends Controller
{
    public function index()
    {
        return view('admin.restaurants.index');
    }

    public function data()
    {
        $restaurants = Restaurant::all();
        
        $data = $restaurants->map(function($restaurant) {
            return [
                'id' => $restaurant->id,
                'image' => $restaurant->image ? 
                    '<img src="' . asset('storage/' . $restaurant->image) . '" class="w-16 h-12 object-cover rounded">' : 
                    '<div class="w-16 h-12 bg-gray-200 rounded flex items-center justify-center text-gray-400 text-xs">No Image</div>',
                'name' => $restaurant->name,
                'type' => $restaurant->type,
                'capacity' => $restaurant->capacity . ' pax',
                'timing' => $restaurant->timing . ' hrs',
                'rating' => $restaurant->rating . ' ⭐',
                'status' => $restaurant->is_active ? 
                    '<span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Active</span>' : 
                    '<span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Inactive</span>',
                'created_at' => $restaurant->created_at->format('M d, Y'),
                'actions' => '
                    <div class="flex space-x-2">
                        <button onclick="editRestaurant('.$restaurant->id.')" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-xs">
                            <i class="fa fa-edit mr-1"></i>Edit
                        </button>
                        <button onclick="deleteRestaurant('.$restaurant->id.')" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-xs">
                            <i class="fa fa-trash mr-1"></i>Delete
                        </button>
                    </div>'
            ];
        });
        
        return response()->json(['data' => $data]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'capacity' => 'required|integer',
            'type' => 'required|string',
            'timing' => 'required|string',
            'rating' => 'nullable|numeric|between:0,5',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->all();
        
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('restaurants', 'public');
        }

        Restaurant::create($data);
        return response()->json(['success' => true]);
    }

    public function show(Restaurant $restaurant)
    {
        return response()->json($restaurant);
    }

    public function update(Request $request, Restaurant $restaurant)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'capacity' => 'required|integer',
            'type' => 'required|string',
            'timing' => 'required|string',
            'rating' => 'nullable|numeric|between:0,5',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->except(['image']);
        
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($restaurant->image) {
                Storage::disk('public')->delete($restaurant->image);
            }
            $data['image'] = $request->file('image')->store('restaurants', 'public');
        }

        $restaurant->update($data);
        return response()->json(['success' => true]);
    }

    public function destroy(Restaurant $restaurant)
    {
        // Delete image if exists
        if ($restaurant->image) {
            Storage::disk('public')->delete($restaurant->image);
        }
        
        $restaurant->delete();
        return response()->json(['success' => true]);
    }
}