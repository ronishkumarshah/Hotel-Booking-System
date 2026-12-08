<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Blog;
use App\Models\Service;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index()
    {
        $sitemap = '<?xml version="1.0" encoding="UTF-8"?>';
        $sitemap .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        
        // Homepage
        $sitemap .= '<url>';
        $sitemap .= '<loc>' . route('home') . '</loc>';
        $sitemap .= '<changefreq>daily</changefreq>';
        $sitemap .= '<priority>1.0</priority>';
        $sitemap .= '</url>';
        
        // Homestays
        $homestays = Homestay::where('status', 'active')->get();
        foreach ($homestays as $homestay) {
            $sitemap .= '<url>';
            $sitemap .= '<loc>' . route('homestays.show', $homestay->slug) . '</loc>';
            $sitemap .= '<lastmod>' . $homestay->updated_at->toISOString() . '</lastmod>';
            $sitemap .= '<changefreq>weekly</changefreq>';
            $sitemap .= '<priority>0.8</priority>';
            $sitemap .= '</url>';
        }
        
        // Blogs
        $blogs = Blog::where('status', 'published')->get();
        foreach ($blogs as $blog) {
            $sitemap .= '<url>';
            $sitemap .= '<loc>' . route('blogs.show', $blog->slug) . '</loc>';
            $sitemap .= '<lastmod>' . $blog->updated_at->toISOString() . '</lastmod>';
            $sitemap .= '<changefreq>monthly</changefreq>';
            $sitemap .= '<priority>0.6</priority>';
            $sitemap .= '</url>';
        }
        
        $sitemap .= '</urlset>';
        
        return response($sitemap, 200, ['Content-Type' => 'application/xml']);
    }
}