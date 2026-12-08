@extends('frontend.layout')

@section('title', $gallery->name . ' - Gallery')

@section('content')
<!-- Breadcrumb -->
<div class="bg-gray-50 py-4">
    <div class="max-w-7xl mx-auto px-4">
        <nav class="flex items-center space-x-2 text-sm">
            <a href="{{ route('home') }}" class="text-gray-600 hover:text-gray-900">Home</a>
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
            <a href="{{ route('gallery.index') }}" class="text-gray-600 hover:text-gray-900">Gallery</a>
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
            <span class="text-gray-900 font-medium">{{ $gallery->name }}</span>
        </nav>
    </div>
</div>

<div class="bg-gray-50 py-16">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold mb-4" style="color: #333333;">{{ $gallery->name }}</h1>
            <p class="text-xl text-gray-600">{{ $gallery->images->count() }} {{ $gallery->images->count() == 1 ? 'Photo' : 'Photos' }}</p>
        </div>

        @if($gallery->images->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            @foreach($gallery->images as $image)
            <div class="bg-white rounded-lg overflow-hidden shadow-lg hover:shadow-xl transition-shadow duration-300 group cursor-pointer" onclick="openLightbox({{ $loop->index }})">
                <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $image->title ?? $gallery->name }}" class="w-full h-64 object-cover group-hover:scale-105 transition-transform duration-300">
                @if($image->title)
                <div class="p-3">
                    <p class="text-sm font-medium text-gray-800">{{ $image->title }}</p>
                </div>
                @endif
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-16">
            <div class="bg-white rounded-2xl shadow-lg p-12 max-w-md mx-auto">
                <i class="fa fa-images text-6xl text-gray-300 mb-6"></i>
                <h3 class="text-2xl font-semibold text-gray-600 mb-4">No photos in this album</h3>
                <p class="text-gray-500">This album is empty.</p>
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Lightbox Modal -->
@if($gallery->images->count() > 0)
<div id="lightbox" class="fixed inset-0 bg-black bg-opacity-90 hidden z-50 flex items-center justify-center">
    <div class="relative max-w-4xl max-h-full p-4">
        <button onclick="closeLightbox()" class="absolute top-4 right-4 text-white text-2xl hover:text-gray-300 z-10">
            <i class="fa fa-times"></i>
        </button>
        
        <button onclick="prevImage()" class="absolute left-4 top-1/2 transform -translate-y-1/2 text-white text-2xl hover:text-gray-300 z-10">
            <i class="fa fa-chevron-left"></i>
        </button>
        
        <button onclick="nextImage()" class="absolute right-4 top-1/2 transform -translate-y-1/2 text-white text-2xl hover:text-gray-300 z-10">
            <i class="fa fa-chevron-right"></i>
        </button>
        
        <img id="lightboxImage" src="" alt="" class="max-w-full max-h-full object-contain">
        
        <div id="lightboxTitle" class="absolute bottom-4 left-4 right-4 text-white text-center bg-black bg-opacity-50 p-2 rounded hidden"></div>
    </div>
</div>

<script>
let currentImageIndex = 0;
const images = @json($gallery->images->map(function($image) {
    return [
        'src' => asset('storage/' . $image->image_path),
        'title' => $image->title
    ];
}));

function openLightbox(index) {
    currentImageIndex = index;
    showCurrentImage();
    document.getElementById('lightbox').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeLightbox() {
    document.getElementById('lightbox').classList.add('hidden');
    document.body.style.overflow = 'auto';
}

function showCurrentImage() {
    const image = images[currentImageIndex];
    document.getElementById('lightboxImage').src = image.src;
    document.getElementById('lightboxImage').alt = image.title || '';
    
    const titleDiv = document.getElementById('lightboxTitle');
    if (image.title) {
        titleDiv.textContent = image.title;
        titleDiv.classList.remove('hidden');
    } else {
        titleDiv.classList.add('hidden');
    }
}

function nextImage() {
    currentImageIndex = (currentImageIndex + 1) % images.length;
    showCurrentImage();
}

function prevImage() {
    currentImageIndex = (currentImageIndex - 1 + images.length) % images.length;
    showCurrentImage();
}

// Keyboard navigation
document.addEventListener('keydown', function(e) {
    if (!document.getElementById('lightbox').classList.contains('hidden')) {
        if (e.key === 'Escape') {
            closeLightbox();
        } else if (e.key === 'ArrowRight') {
            nextImage();
        } else if (e.key === 'ArrowLeft') {
            prevImage();
        }
    }
});
</script>
@endif
@endsection