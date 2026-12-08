<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StaticPageController extends Controller
{
    public function about()
    {
        $page = \App\Models\Page::where('slug', 'about')->where('is_active', true)->first();
        $settings = \App\Models\Setting::pluck('value', 'key')->toArray();
        $aboutData = \App\Models\Setting::pluck('value', 'key')->toArray();
        
        // If no page found, create default content
        if (!$page) {
            $page = (object) [
                'title' => 'About Us',
                'content' => null,
                'meta_title' => 'About Us',
                'meta_description' => 'Learn more about our homestay'
            ];
        }
        
        return view('frontend.about', compact('page', 'settings', 'aboutData'));
    }
    
    public function contact()
    {
        $settings = \App\Models\Setting::pluck('value', 'key')->toArray();
        return view('frontend.contact', compact('settings'));
    }
    
    public function houseRules()
    {
        return view('frontend.house-rules');
    }
    
    public function showPage($slug)
    {
        $page = \App\Models\Page::where('slug', $slug)->where('is_active', true)->firstOrFail();
        return view('frontend.page', compact('page'));
    }
    
    public function faqs()
    {
        $faqs = \App\Models\Faq::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('created_at')
            ->get();
            
        return view('frontend.faqs', compact('faqs'));
    }
}