<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use App\Repositories\SliderRepository;
use App\Http\Requests\SliderRequest;
use Yajra\DataTables\Facades\DataTables;

class SliderController extends Controller
{
    protected $sliderRepository;

    public function __construct(SliderRepository $sliderRepository)
    {
        $this->sliderRepository = $sliderRepository;
    }

    public function index()
    {
        return view('admin.sliders.index');
    }

    public function data()
    {
        $sliders = Slider::orderBy('sort_order')->get();
        
        return DataTables::of($sliders)
            ->addColumn('image', function ($slider) {
                return '<img src="' . asset('storage/' . $slider->image) . '" class="w-16 h-10 object-cover rounded">';
            })
            ->addColumn('status', function ($slider) {
                $class = $slider->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800';
                $text = $slider->is_active ? 'Active' : 'Inactive';
                return '<span class="px-2 py-1 text-xs rounded-full ' . $class . '">' . $text . '</span>';
            })
            ->editColumn('created_at', function ($slider) {
                return $slider->created_at->format('M d, Y');
            })
            ->addColumn('actions', function ($slider) {
                return '<div class="flex space-x-2">
                        <button onclick="editSlider(' . $slider->id . ')" class="text-blue-600 hover:text-blue-900">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </button>
                        <button onclick="deleteSlider(' . $slider->id . ')" class="text-red-600 hover:text-red-900">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </div>';
            })
            ->rawColumns(['image', 'status', 'actions'])
            ->make(true);
    }

    public function store(SliderRequest $request)
    {
        $data = $request->validated();
        
        if ($request->hasFile('image')) {
            $data['image'] = $this->sliderRepository->uploadImage($request->file('image'));
        }
        
        $this->sliderRepository->create($data);
        
        return response()->json(['success' => true, 'message' => 'Slider created successfully!']);
    }

    public function show(Slider $slider)
    {
        return response()->json($slider);
    }

    public function update(SliderRequest $request, Slider $slider)
    {
        $data = $request->validated();
        
        if ($request->hasFile('image')) {
            $data['image'] = $this->sliderRepository->uploadImage($request->file('image'), $slider->image);
        }
        
        $this->sliderRepository->update($slider, $data);
        
        return response()->json(['success' => true, 'message' => 'Slider updated successfully!']);
    }

    public function destroy(Slider $slider)
    {
        $this->sliderRepository->delete($slider);
        
        return response()->json(['success' => true, 'message' => 'Slider deleted successfully!']);
    }
}
