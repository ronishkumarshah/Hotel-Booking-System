@extends('frontend.layout')

@section('title', 'Events')

@section('content')
<!-- Breadcrumb -->
<div class="bg-gray-50 py-4">
    <div class="max-w-7xl mx-auto px-4">
        <nav class="flex items-center space-x-2 text-sm">
            <a href="{{ route('home') }}" class="text-gray-600 hover:text-gray-900">Home</a>
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
            <span class="text-gray-900 font-medium">Events</span>
        </nav>
    </div>
</div>

<div class="bg-gray-50 py-16">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold mb-4" style="color: #333333;">Our Events</h1>
            <p class="text-xl text-gray-600">Discover upcoming events, activities, and special occasions</p>
        </div>

        @if($blogs->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($blogs as $blog)
            <article class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300 group">
                <div class="relative overflow-hidden">
                    @if($blog->featured_image)
                    <img src="{{ asset('storage/' . $blog->featured_image) }}" alt="{{ $blog->title }}" class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-500">
                    @else
                    <div class="w-full h-64 flex items-center justify-center" style="background: linear-gradient(135deg, #c39c78, #333333);">
                        <i class="fa fa-file-text text-6xl text-white opacity-50"></i>
                    </div>
                    @endif
                    <div class="absolute top-4 left-4">
                        <span class="bg-white bg-opacity-90 px-3 py-1 rounded-full text-sm font-semibold" style="color: #333333;">
                            {{ $blog->published_at->format('M d, Y') }}
                        </span>
                    </div>
                </div>
                
                <div class="p-6">
                    <h2 class="text-xl font-bold mb-3 group-hover:text-opacity-80 transition-colors" style="color: #333333;">
                        <a href="{{ route('blogs.show', $blog->slug) }}">{{ $blog->title }}</a>
                    </h2>
                    
                    <p class="text-gray-600 mb-4 line-clamp-3">{{ $blog->excerpt }}</p>
                    
                    <div class="flex items-center justify-between">
                        <div class="flex items-center text-sm text-gray-500">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-white font-bold mr-3" style="background: linear-gradient(135deg, #333333, #c39c78);">
                                {{ strtoupper(substr($blog->author->name ?? 'A', 0, 1)) }}
                            </div>
                            <span>{{ $blog->author->name ?? 'Admin' }}</span>
                        </div>
                        
                        <a href="{{ route('blogs.show', $blog->slug) }}" class="text-white px-4 py-2 rounded-lg font-semibold text-sm transition-all hover:shadow-lg" style="background: linear-gradient(135deg, #333333, #c39c78);">
                            Read More
                        </a>
                    </div>
                </div>
            </article>
            @endforeach
        </div>
        
        <!-- Pagination -->
        @if($blogs->hasPages())
        <div class="mt-12 flex justify-center">
            {{ $blogs->links() }}
        </div>
        @endif
        
        @else
        <div class="text-center py-16">
            <div class="bg-white rounded-2xl shadow-lg p-12 max-w-md mx-auto">
                <i class="fa fa-file-text text-6xl text-gray-300 mb-6"></i>
                <h3 class="text-2xl font-semibold text-gray-600 mb-4">No events yet</h3>
                <p class="text-gray-500">Check back later for upcoming events and activities.</p>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection