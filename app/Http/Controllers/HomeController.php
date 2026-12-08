<?php

namespace App\Http\Controllers;

use App\Models\Slider;
use App\Models\Room;
use App\Models\Testimonial;
use App\Models\Service;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $sliders = Slider::where('is_active', true)
            ->orderBy('sort_order')
            ->get();
            
        $featuredRooms = Room::where('is_active', true)
            ->where('is_featured', true)
            ->take(6)
            ->get();
            
        $testimonials = Testimonial::active()
            ->ordered()
            ->take(6)
            ->get();
            
        $services = Service::where('is_active', true)
            ->take(8)
            ->get();
            
        return view('frontend.home', compact('sliders', 'featuredRooms', 'testimonials', 'services'));
    }
}