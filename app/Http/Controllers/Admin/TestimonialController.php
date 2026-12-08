<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Repositories\TestimonialRepository;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use App\Models\Testimonial;

class TestimonialController extends Controller
{
    protected $testimonialRepository;

    public function __construct(TestimonialRepository $testimonialRepository)
    {
        $this->testimonialRepository = $testimonialRepository;
    }

    public function index()
    {
        return view('admin.testimonials.index');
    }

    public function data()
    {
        $testimonials = $this->testimonialRepository->getAll();
        
        return DataTables::of($testimonials)
            ->addColumn('rating_display', function ($testimonial) {
                $stars = str_repeat('⭐', $testimonial->rating);
                return $stars . ' (' . $testimonial->rating . '/5)';
            })
            ->addColumn('comment_preview', function ($testimonial) {
                return \Str::limit($testimonial->comment, 50);
            })
            ->addColumn('status', function ($testimonial) {
                $class = $testimonial->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800';
                $text = $testimonial->is_active ? 'Active' : 'Inactive';
                return '<span class="px-2 py-1 text-xs rounded-full ' . $class . '">' . $text . '</span>';
            })
            ->editColumn('created_at', function ($testimonial) {
                return $testimonial->created_at->format('M d, Y');
            })
            ->addColumn('actions', function ($testimonial) {
                return '<div class="flex space-x-2">
                        <button onclick="editTestimonial(' . $testimonial->id . ')" class="text-blue-600 hover:text-blue-900">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </button>
                        <button onclick="deleteTestimonial(' . $testimonial->id . ')" class="text-red-600 hover:text-red-900">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </div>';
            })
            ->rawColumns(['status', 'actions'])
            ->make(true);
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'comment' => 'required|string',
                'rating' => 'required|integer|min:1|max:5',
                'location' => 'nullable|string|max:255',
                'sort_order' => 'nullable|integer|min:0',
                'is_active' => 'nullable|boolean'
            ]);

            $data = $validated;
            $data['sort_order'] = $data['sort_order'] ?? 0;
            $data['is_active'] = $request->has('is_active') ? (bool)$request->input('is_active') : true;
            
            $this->testimonialRepository->create($data);
            
            return response()->json(['success' => true, 'message' => 'Testimonial created successfully!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error creating testimonial: ' . $e->getMessage()], 500);
        }
    }

    public function show($id)
    {
        $testimonial = $this->testimonialRepository->find($id);
        return response()->json($testimonial);
    }

    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'comment' => 'required|string',
                'rating' => 'required|integer|min:1|max:5',
                'location' => 'nullable|string|max:255',
                'sort_order' => 'nullable|integer|min:0',
                'is_active' => 'nullable|boolean'
            ]);

            $data = $validated;
            $data['sort_order'] = $data['sort_order'] ?? 0;
            $data['is_active'] = $request->has('is_active') ? (bool)$request->input('is_active') : true;
            
            $testimonial = $this->testimonialRepository->find($id);
            $this->testimonialRepository->update($testimonial, $data);

            return response()->json(['success' => true, 'message' => 'Testimonial updated successfully!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error updating testimonial: ' . $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        $testimonial = $this->testimonialRepository->find($id);
        $this->testimonialRepository->delete($testimonial);

        return response()->json(['success' => true, 'message' => 'Testimonial deleted successfully']);
    }
}