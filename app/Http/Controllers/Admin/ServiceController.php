<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class ServiceController extends Controller
{
    public function index()
    {
        return view('admin.services.index');
    }

    public function data()
    {
        $services = Service::orderBy('created_at', 'desc')->get();
        
        return DataTables::of($services)
            ->addColumn('image', function ($service) {
                if ($service->image) {
                    return '<img src="' . asset('storage/' . $service->image) . '" class="w-16 h-12 object-cover rounded">';
                }
                return '<div class="w-16 h-12 bg-gray-200 rounded flex items-center justify-center text-gray-400 text-xs">No Image</div>';
            })
            ->addColumn('status', function ($service) {
                $class = $service->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800';
                $text = $service->is_active ? 'Active' : 'Inactive';
                return '<span class="px-2 py-1 text-xs rounded-full ' . $class . '">' . $text . '</span>';
            })
            ->editColumn('created_at', function ($service) {
                return $service->created_at->format('M d, Y');
            })
            ->addColumn('actions', function ($service) {
                return '<div class="flex space-x-2">
                        <button onclick="editService(\'' . $service->slug . '\')" class="text-blue-600 hover:text-blue-900">
                            <i class="fa fa-edit"></i>
                        </button>
                        <button onclick="deleteService(\'' . $service->slug . '\')" class="text-red-600 hover:text-red-900">
                            <i class="fa fa-trash"></i>
                        </button>
                    </div>';
            })
            ->rawColumns(['image', 'status', 'actions'])
            ->make(true);
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'required|string',
                'duration' => 'nullable|string',
                'features' => 'nullable|array',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            $data = [
                'name' => $request->name,
                'description' => $request->description,
                'duration' => $request->duration,
                'slug' => Str::slug($request->name),
                'is_active' => $request->boolean('is_active', true),
                'icon' => 'fa-service',
                'features' => array_filter($request->input('features', []), function($feature) {
                    return !empty(trim($feature));
                })
            ];

            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')->store('services', 'public');
            }

            Service::create($data);

            return response()->json(['success' => true, 'message' => 'Service created successfully!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function show($slug)
    {
        try {
            $service = Service::where('slug', $slug)->first();
            if (!$service) {
                return response()->json(['error' => 'Service not found'], 404);
            }
            return response()->json($service);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error loading service: ' . $e->getMessage()], 500);
        }
    }

    public function update(Request $request, Service $service)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'duration' => 'nullable|string',
            'features' => 'nullable|array',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->name);
        $data['is_active'] = $request->boolean('is_active');
        $data['features'] = $request->features ? array_filter($request->features) : [];

        if ($request->hasFile('image')) {
            if ($service->image) {
                Storage::disk('public')->delete($service->image);
            }
            $data['image'] = $request->file('image')->store('services', 'public');
        }

        $service->update($data);

        return response()->json(['success' => true, 'message' => 'Service updated successfully!']);
    }

    public function destroy(Service $service)
    {
        if ($service->image) {
            Storage::disk('public')->delete($service->image);
        }
        
        $service->delete();

        return response()->json(['success' => true, 'message' => 'Service deleted successfully!']);
    }
}