<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VideoGallery;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class VideoGalleryController extends Controller
{
    public function index()
    {
        return view('admin.video-galleries.index');
    }

    public function data()
    {
        $videos = VideoGallery::orderBy('sort_order')->get();
        
        return DataTables::of($videos)
            ->addColumn('status', function ($video) {
                $class = $video->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800';
                $text = $video->is_active ? 'Active' : 'Inactive';
                return '<span class="px-2 py-1 text-xs rounded-full ' . $class . '">' . $text . '</span>';
            })
            ->addColumn('actions', function ($video) {
                return '<div class="flex space-x-1">
                        <button onclick="editVideo(' . $video->id . ')" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm font-medium" title="Edit Video">
                            <i class="fa fa-edit mr-1"></i>Edit
                        </button>
                        <button onclick="deleteVideo(' . $video->id . ')" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm font-medium" title="Delete Video">
                            <i class="fa fa-trash mr-1"></i>Delete
                        </button>
                    </div>';
            })
            ->rawColumns(['status', 'actions'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'video_url' => 'required|url',
        ]);

        $data = $request->all();
        $data['is_active'] = $request->boolean('is_active', true);

        VideoGallery::create($data);

        return response()->json(['success' => true, 'message' => 'Video added successfully!']);
    }

    public function show(VideoGallery $videoGallery)
    {
        return response()->json($videoGallery);
    }

    public function update(Request $request, VideoGallery $videoGallery)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'video_url' => 'required|url',
        ]);

        $data = $request->all();
        $data['is_active'] = $request->boolean('is_active', true);

        $videoGallery->update($data);

        return response()->json(['success' => true, 'message' => 'Video updated successfully!']);
    }

    public function destroy(VideoGallery $videoGallery)
    {
        $videoGallery->delete();
        return response()->json(['success' => true, 'message' => 'Video deleted successfully!']);
    }
}