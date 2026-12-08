<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\GalleryImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class GalleryController extends Controller
{
    public function index()
    {
        return view('admin.galleries.index');
    }

    public function data()
    {
        $galleries = Gallery::withCount('images')->orderBy('sort_order')->get();
        
        return DataTables::of($galleries)
            ->addColumn('status', function ($gallery) {
                $class = $gallery->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800';
                $text = $gallery->is_active ? 'Active' : 'Inactive';
                return '<span class="px-2 py-1 text-xs rounded-full ' . $class . '">' . $text . '</span>';
            })
            ->addColumn('images_count', function ($gallery) {
                return $gallery->images_count . ' images';
            })
            ->addColumn('actions', function ($gallery) {
                return '<div class="flex space-x-1">
                        <button onclick="editGallery(' . $gallery->id . ')" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm font-medium" title="Edit Gallery">
                            <i class="fa fa-edit mr-1"></i>Edit
                        </button>
                        <button onclick="addGalleryImages(' . $gallery->id . ')" class="bg-purple-500 hover:bg-purple-600 text-white px-3 py-1 rounded text-sm font-medium" title="Add Gallery Images">
                            <i class="fa fa-plus mr-1"></i>Add
                        </button>
                        <button onclick="deleteGallery(' . $gallery->id . ')" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm font-medium" title="Delete Gallery">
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
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();
        $data['is_active'] = $request->boolean('is_active', true);

        $gallery = Gallery::create($data);

        // Handle gallery images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('galleries/' . $gallery->id, 'public');
                $gallery->images()->create([
                    'image_path' => $path,
                    'sort_order' => $index
                ]);
            }
        }

        return response()->json(['success' => true, 'message' => 'Gallery created successfully!']);
    }

    public function show(Gallery $gallery)
    {
        return response()->json($gallery);
    }

    public function update(Request $request, Gallery $gallery)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $data = $request->all();
        $data['is_active'] = $request->boolean('is_active', true);

        $gallery->update($data);

        return response()->json(['success' => true, 'message' => 'Gallery updated successfully!']);
    }

    public function destroy(Gallery $gallery)
    {
        foreach ($gallery->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }
        
        $gallery->delete();

        return response()->json(['success' => true, 'message' => 'Gallery deleted successfully!']);
    }

    public function images(Gallery $gallery)
    {
        $images = $gallery->images()->orderBy('sort_order')->get();
        return response()->json($images);
    }

    public function storeImage(Request $request, Gallery $gallery)
    {
        $request->validate([
            'images.*' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $images = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('galleries/' . $gallery->id, 'public');
                $images[] = $gallery->images()->create([
                    'image_path' => $path,
                    'sort_order' => $index
                ]);
            }
        }

        return response()->json(['success' => true, 'message' => 'Images uploaded successfully!', 'images' => $images]);
    }

    public function deleteImage(GalleryImage $image)
    {
        Storage::disk('public')->delete($image->image_path);
        $image->delete();

        return response()->json(['success' => true, 'message' => 'Image deleted successfully!']);
    }
}