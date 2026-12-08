<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;

class DiningController extends Controller
{
    public function index()
    {
        $restaurants = Restaurant::where('is_active', true)->get();
        return view('frontend.dining', compact('restaurants'));
    }
}