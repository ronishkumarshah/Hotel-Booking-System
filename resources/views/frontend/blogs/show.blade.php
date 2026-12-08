@extends('frontend.layout')

@section('title', $blog->meta_title ?: $blog->title)

@section('content')
<!-- Hero Section -->
<section class="relative h-[60vh] bg-cover bg-center" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('{{ $blog->featured_image ? asset('storage/' . $blog->featured_image) : asset('images/blog-hero.jpg') }}');">
    <div class="absolute inset-0 flex items-center justify-center">
        <div class="text-center text-white max-w-4xl mx-auto px-4">
            <div class="mb-4">
                <span class="inline-block px-4 py-2 bg-white bg-opacity-20 rounded-full text-sm font-medium backdrop-blur-sm">
                    {{ $blog->published_at->format('F d, Y') }}
                </span>
            </div>
            <h1 class="text-4xl md:text-6xl font-bold mb-6 leading-tight">{{ $blog->title }}</h1>
            @if($blog->excerpt)
            <p class="text-xl md:text-2xl text-gray-200 max-w-3xl mx-auto leading-relaxed">{{ $blog->excerpt }}</p>
            @endif
        </div>
    </div>
</section>

<!-- Article Content -->
<article class="bg-white py-16">
    <div class="max-w-4xl mx-auto px-4">
        <!-- Author Info -->
        <div class="flex items-center mb-8 pb-8 border-b border-gray-200">
            <div class="w-16 h-16 rounded-full flex items-center justify-center text-white font-bold text-xl mr-4" style="background: linear-gradient(135deg, #0F6D5B, #c49744);">
                {{ strtoupper(substr($blog->author->name ?? 'A', 0, 1)) }}
            </div>
            <div>
                <h3 class="text-lg font-semibold text-gray-900">{{ $blog->author->name ?? 'Admin' }}</h3>
                <p class="text-gray-600">Published on {{ $blog->published_at->format('F d, Y') }}</p>
            </div>
        </div>

        <!-- Content -->
        <div class="prose prose-lg prose-gray max-w-none">
            <div class="text-gray-800 leading-relaxed text-lg">
                {!! $blog->content !!}
            </div>
        </div>
    </div>
</article>

<!-- Related Articles -->
@if(isset($relatedBlogs) && $relatedBlogs->count() > 0)
<section class="bg-gray-50 py-16">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Related Events</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Discover more exciting events and activities</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($relatedBlogs as $relatedBlog)
            <article class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="relative overflow-hidden h-48">
                    @if($relatedBlog->featured_image)
                    <img src="{{ asset('storage/' . $relatedBlog->featured_image) }}" alt="{{ $relatedBlog->title }}" class="w-full h-full object-cover hover:scale-110 transition-transform duration-300">
                    @else
                    <div class="w-full h-full flex items-center justify-center" style="background: linear-gradient(135deg, #0F6D5B, #c49744);">
                        <i class="fa fa-calendar text-4xl text-white opacity-70"></i>
                    </div>
                    @endif
                    <div class="absolute top-4 left-4">
                        <span class="inline-block px-3 py-1 bg-white bg-opacity-90 rounded-full text-xs font-semibold text-gray-800">
                            {{ $relatedBlog->published_at->format('M d') }}
                        </span>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-3 text-gray-900 hover:text-gray-700 transition-colors">
                        <a href="{{ route('blogs.show', $relatedBlog->slug) }}">{{ $relatedBlog->title }}</a>
                    </h3>
                    @if($relatedBlog->excerpt)
                    <p class="text-gray-600 mb-4 leading-relaxed">{{ Str::limit($relatedBlog->excerpt, 120) }}</p>
                    @endif
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500">{{ $relatedBlog->published_at->format('F d, Y') }}</span>
                        <a href="{{ route('blogs.show', $relatedBlog->slug) }}" class="text-sm font-semibold hover:underline" style="color: #0F6D5B;">
                            Read More →
                        </a>
                    </div>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Back to Events -->
<section class="bg-white py-12">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <a href="{{ route('blogs.index') }}" class="inline-flex items-center px-6 py-3 rounded-full font-semibold text-white hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-200" style="background-color: #0F6D5B;">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to All Events
        </a>
    </div>
</section>
@endsection