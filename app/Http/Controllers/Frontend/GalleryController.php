<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Gallery;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::active()->with('images')->orderBy('sort_order')->get();
        return view('frontend.gallery.index', compact('galleries'));
    }

    public function show(Gallery $gallery)
    {
        if (!$gallery->is_active) {
            abort(404);
        }
        
        $gallery->load('images');
        return view('frontend.gallery.show', compact('gallery'));
    }
}