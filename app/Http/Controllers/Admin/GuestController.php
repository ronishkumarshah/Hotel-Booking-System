<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use Illuminate\Http\Request;

class GuestController extends Controller
{
    public function index()
    {
        return view('admin.guests.index');
    }

    public function data()
    {
        $guests = Guest::withCount('bookings')->get();
        $data = [];
        
        foreach ($guests as $guest) {
            $data[] = [
                'name' => $guest->name,
                'email' => $guest->email,
                'phone' => $guest->phone,
                'bookings' => '<span class="px-2 py-1 text-xs bg-blue-100 text-blue-800 rounded-full">' . $guest->bookings_count . '</span>',
                'created_at' => $guest->created_at->format('M d, Y'),
                'actions' => '<div class="flex space-x-2">
                    <button onclick="editGuest(' . $guest->id . ')" class="text-blue-600 hover:text-blue-900">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </button>
                    <button onclick="deleteGuest(' . $guest->id . ')" class="text-red-600 hover:text-red-900">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                    </button>
                </div>'
            ];
        }
        
        return response()->json(['data' => $data]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:guests',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string',
            'id_type' => 'nullable|string|max:50',
            'id_number' => 'nullable|string|max:50',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'nationality' => 'nullable|string|max:100',
            'notes' => 'nullable|string'
        ]);

        Guest::create($request->all());

        return response()->json(['success' => true, 'message' => 'Guest created successfully!']);
    }

    public function show(Guest $guest)
    {
        return response()->json($guest);
    }

    public function update(Request $request, Guest $guest)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:guests,email,' . $guest->id,
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string',
            'id_type' => 'nullable|string|max:50',
            'id_number' => 'nullable|string|max:50',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'nationality' => 'nullable|string|max:100',
            'notes' => 'nullable|string'
        ]);

        $guest->update($request->all());

        return response()->json(['success' => true, 'message' => 'Guest updated successfully!']);
    }

    public function destroy(Guest $guest)
    {
        $guest->delete();
        return response()->json(['success' => true, 'message' => 'Guest deleted successfully!']);
    }
}