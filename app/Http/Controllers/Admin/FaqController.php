<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Repositories\FaqRepository;
use App\Http\Requests\FaqRequest;
use Yajra\DataTables\Facades\DataTables;

class FaqController extends Controller
{
    protected $faqRepository;

    public function __construct(FaqRepository $faqRepository)
    {
        $this->faqRepository = $faqRepository;
    }

    public function index()
    {
        return view('admin.faqs.index');
    }

    public function data()
    {
        $faqs = Faq::orderBy('sort_order')->orderBy('created_at', 'desc')->get();
        
        return DataTables::of($faqs)
            ->addColumn('answer_preview', function ($faq) {
                return \Str::limit($faq->answer, 50);
            })
            ->addColumn('status', function ($faq) {
                $class = $faq->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800';
                $text = $faq->is_active ? 'Active' : 'Inactive';
                return '<span class="px-2 py-1 text-xs rounded-full ' . $class . '">' . $text . '</span>';
            })
            ->editColumn('created_at', function ($faq) {
                return $faq->created_at->format('M d, Y');
            })
            ->addColumn('actions', function ($faq) {
                return '<div class="flex space-x-2">
                        <button onclick="editFaq(' . $faq->id . ')" class="text-blue-600 hover:text-blue-900">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </button>
                        <button onclick="deleteFaq(' . $faq->id . ')" class="text-red-600 hover:text-red-900">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </div>';
            })
            ->rawColumns(['status', 'actions'])
            ->make(true);
    }

    public function store(FaqRequest $request)
    {
        $data = $request->validated();
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active', true);
        
        $this->faqRepository->create($data);
        
        return response()->json(['success' => true, 'message' => 'FAQ created successfully!']);
    }

    public function show(Faq $faq)
    {
        return response()->json($faq);
    }

    public function update(FaqRequest $request, Faq $faq)
    {
        $data = $request->validated();
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active', true);
        
        $this->faqRepository->update($faq, $data);
        
        return response()->json(['success' => true, 'message' => 'FAQ updated successfully!']);
    }

    public function destroy(Faq $faq)
    {
        $this->faqRepository->delete($faq);
        
        return response()->json(['success' => true, 'message' => 'FAQ deleted successfully!']);
    }
}