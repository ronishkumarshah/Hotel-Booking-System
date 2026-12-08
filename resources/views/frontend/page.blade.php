@extends('frontend.layout')

@section('title', $page->meta_title ?? $page->title)

@section('content')
@if($page->meta_description)
@push('meta')
<meta name="description" content="{{ $page->meta_description }}">
@endpush
@endif

<!-- Breadcrumb -->
<div class="bg-gray-50 py-4">
    <div class="max-w-7xl mx-auto px-4">
        <nav class="flex items-center space-x-2 text-sm">
            <a href="{{ route('home') }}" class="text-gray-600 hover:text-gray-900 transition-colors">Home</a>
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
            <span class="text-gray-900 font-medium">{{ $page->title }}</span>
        </nav>
    </div>
</div>

<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-gray-900 via-gray-800 to-gray-700 text-white overflow-hidden" style="background: linear-gradient(135deg, #333333 0%, #2a2a2a 100%);">
    <div class="absolute inset-0 bg-black opacity-30"></div>
    <div class="relative max-w-7xl mx-auto px-4 py-16">
        <div class="text-center">
            <div class="inline-block px-4 py-2 rounded-full text-sm font-semibold mb-4" style="background-color: rgba(195, 156, 120, 0.2); color: #c39c78;">
                Policy Information
            </div>
            <h1 class="text-4xl sm:text-5xl font-bold mb-4 leading-tight">{{ $page->title }}</h1>
            <p class="text-xl opacity-90">Important information for our guests</p>
        </div>
    </div>
</section>

<!-- Page Content -->
<section class="py-16 bg-gray-50">
    <div class="max-w-4xl mx-auto px-4">
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
            <div class="p-8 sm:p-12">
                <div class="prose prose-lg max-w-none">
                    <style>
                        .prose h2 { color: #333333; font-size: 1.875rem; font-weight: 700; margin-top: 2rem; margin-bottom: 1rem; }
                        .prose h3 { color: #c39c78; font-size: 1.5rem; font-weight: 600; margin-top: 1.5rem; margin-bottom: 0.75rem; }
                        .prose ul { margin: 1rem 0; }
                        .prose li { margin: 0.5rem 0; padding-left: 0.5rem; }
                        .prose p { margin: 1rem 0; line-height: 1.75; color: #4a5568; }
                        .prose strong { color: #333333; }
                    </style>
                    {!! $page->content !!}
                </div>
            </div>
            
            <!-- Contact Section -->
            <div class="bg-gradient-to-r from-gray-50 to-amber-50 p-8 sm:p-12 border-t border-gray-200">
                <div class="text-center">
                    <h3 class="text-2xl font-bold mb-4" style="color: #333333;">Questions?</h3>
                    <p class="text-gray-600 mb-6">If you have any questions about this policy, please don't hesitate to contact us.</p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="{{ route('contact') }}" class="inline-flex items-center px-6 py-3 rounded-xl font-semibold text-white transition-all hover:shadow-lg" style="background: linear-gradient(135deg, #333333, #c39c78);">
                            <i class="fa fa-envelope mr-2"></i>
                            Contact Us
                        </a>
                        <a href="https://wa.me/9779815310063" target="_blank" class="inline-flex items-center px-6 py-3 rounded-xl font-semibold bg-green-500 text-white hover:bg-green-600 transition-all hover:shadow-lg">
                            <i class="fa fa-whatsapp mr-2"></i>
                            WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection