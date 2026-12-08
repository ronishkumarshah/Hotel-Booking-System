<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\VideoGallery;

class VideoGalleryController extends Controller
{
    public function index()
    {
        $videos = VideoGallery::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('frontend.video-gallery.index', compact('videos'));
    }
}