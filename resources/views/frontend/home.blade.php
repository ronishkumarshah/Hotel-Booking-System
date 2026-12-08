@extends('frontend.layout')

@section('title', 'Welcome')

@section('content')
<!-- Hero Section with Slider -->
<div class="relative h-[60vh] sm:h-[70vh] lg:h-[78vh] overflow-hidden">
    @if($sliders->count() > 0)
    <div class="slider-container h-full relative">
        @foreach($sliders as $index => $slider)
        <div class="slide {{ $index === 0 ? 'active' : '' }} h-full bg-cover bg-center relative" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.3)), url('{{ $slider->image ? asset('storage/' . $slider->image) : 'https://images.unsplash.com/photo-1564013799919-ab600027ffc6?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80' }}')">

        </div>
        @endforeach
        
        <!-- Navigation Arrows -->
        @if($sliders->count() > 1)
        <button class="slider-prev absolute left-2 sm:left-6 top-1/2 transform -translate-y-1/2 w-10 h-10 sm:w-16 sm:h-16 bg-white bg-opacity-25 backdrop-blur-md rounded-full flex items-center justify-center text-white hover:bg-opacity-40 transition-all duration-300 group shadow-lg z-10">
            <i class="fa fa-chevron-left text-sm sm:text-2xl group-hover:scale-125 transition-transform"></i>
        </button>
        <button class="slider-next absolute right-2 sm:right-6 top-1/2 transform -translate-y-1/2 w-10 h-10 sm:w-16 sm:h-16 bg-white bg-opacity-25 backdrop-blur-md rounded-full flex items-center justify-center text-white hover:bg-opacity-40 transition-all duration-300 group shadow-lg z-10">
            <i class="fa fa-chevron-right text-sm sm:text-2xl group-hover:scale-125 transition-transform"></i>
        </button>
        
        <!-- Slider Dots -->
        <div class="absolute bottom-20 sm:bottom-32 left-1/2 transform -translate-x-1/2 flex space-x-2 sm:space-x-3 z-10">
            @foreach($sliders as $index => $slider)
            <button class="slider-dot w-3 h-3 sm:w-4 sm:h-4 rounded-full bg-white transition-all duration-300 {{ $index === 0 ? 'bg-opacity-100 scale-110' : 'bg-opacity-50 hover:bg-opacity-75' }}" data-slide="{{ $index }}"></button>
            @endforeach
        </div>
        @endif
    </div>
    @else
    <div class="h-full flex items-center justify-center relative" style="background: linear-gradient(135deg, #333333, #c39c78, #333333); background-size: 400% 400%; animation: gradientMove 15s ease infinite;">
    </div>
    @endif
    
    <!-- Responsive Search Form -->
    <div class="absolute bottom-4 sm:bottom-12 left-1/2 transform -translate-x-1/2 w-full max-w-4xl px-4 z-10">
        <div class="bg-white bg-opacity-95 backdrop-blur-lg rounded-2xl sm:rounded-full shadow-2xl border border-white border-opacity-30 p-3 sm:p-2">
            <form action="{{ route('rooms.index') }}" method="GET" class="flex flex-col sm:flex-row items-stretch sm:items-center space-y-3 sm:space-y-0 sm:space-x-2">
                <!-- Mobile: Stacked Layout -->
                <div class="flex flex-col sm:flex-row sm:items-center space-y-3 sm:space-y-0 sm:space-x-2 flex-1">
                    <div class="flex items-center px-3 sm:px-4 py-2 sm:py-3 min-w-0 flex-1">
                        <i class="fa fa-search text-amber-500 mr-2 text-sm"></i>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search rooms..." class="bg-transparent border-none outline-none text-gray-700 font-medium w-full text-sm sm:text-base placeholder-gray-500">
                    </div>
                    <div class="hidden sm:block w-px h-8 bg-gray-300"></div>

                    <div class="flex items-center px-3 sm:px-4 py-2 sm:py-3 flex-1">
                        <i class="fa fa-users text-amber-500 mr-2 text-sm"></i>
                        <select name="max_guests" class="bg-transparent border-none outline-none text-gray-700 font-medium w-full text-sm sm:text-base">
                            <option value="">Guests</option>
                            <option value="1" {{ request('max_guests') == '1' ? 'selected' : '' }}>1</option>
                            <option value="2" {{ request('max_guests') == '2' ? 'selected' : '' }}>2</option>
                            <option value="4" {{ request('max_guests') == '4' ? 'selected' : '' }}>4</option>
                            <option value="6" {{ request('max_guests') == '6' ? 'selected' : '' }}>6+</option>
                        </select>
                    </div>
                    <div class="hidden sm:block w-px h-8 bg-gray-300"></div>
                    <div class="flex items-center px-3 sm:px-4 py-2 sm:py-3 flex-1">
                        <i class="fa fa-dollar-sign text-amber-500 mr-2 text-sm"></i>
                        <select name="max_price" class="bg-transparent border-none outline-none text-gray-700 font-medium w-full text-sm sm:text-base">
                            <option value="">Max Price</option>
                            <option value="1000" {{ request('max_price') == '1000' ? 'selected' : '' }}>Rs 1,000</option>
                            <option value="2500" {{ request('max_price') == '2500' ? 'selected' : '' }}>Rs 2,500</option>
                            <option value="5000" {{ request('max_price') == '5000' ? 'selected' : '' }}>Rs 5,000</option>
                            <option value="10000" {{ request('max_price') == '10000' ? 'selected' : '' }}>Rs 10,000</option>
                            <option value="20000" {{ request('max_price') == '20000' ? 'selected' : '' }}>Rs 20,000</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="text-white px-4 sm:px-6 py-3 rounded-xl sm:rounded-full font-semibold hover:shadow-lg transform hover:scale-105 transition-all duration-200 flex items-center justify-center text-sm sm:text-base" style="background-color: #c39c78; hover:background-color: #b8926f;">
                    <i class="fa fa-search mr-2"></i>Search
                </button>
            </form>
        </div>
    </div>
</div>

<style>
@keyframes gradientMove {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}
.slide {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    opacity: 0;
    z-index: 1;
}
.slide.active {
    opacity: 1;
    z-index: 2;
}
</style>

<!-- Featured Homestays -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Featured Rooms</h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">Discover our handpicked selection of exceptional rooms around the world</p>
        </div>
        
        @if($featuredRooms->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($featuredRooms->take(3) as $homestay)
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden homestay-card group">
                <div class="relative overflow-hidden">
                    @if($homestay->roomImages && $homestay->roomImages->count() > 0)
                    <img src="{{ asset('storage/' . $homestay->roomImages->first()->image_path) }}" alt="{{ $homestay->name }}" class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-500">
                    @else
                    <div class="w-full h-64 flex items-center justify-center" style="background: linear-gradient(to bottom right, #c39c78, #333333);">
                        <i class="fa fa-home text-6xl text-white opacity-50"></i>
                    </div>
                    @endif
                    <div class="absolute top-4 right-4">
                        <span class="bg-white bg-opacity-90 px-3 py-1 rounded-full text-sm font-semibold" style="color: #333333;">
                            @if($homestay->getLowestPrice() > 0)
                                From {{ $settings['currency_symbol'] ?? 'Rs ' }}{{ number_format($homestay->getLowestPrice(), 0) }}/night
                            @else
                                Price on request
                            @endif
                        </span>
                    </div>
                </div>
                
                <div class="p-6">
                    <div class="flex items-start justify-between mb-3">
                        <h3 class="text-xl font-bold text-gray-900 transition-colors" style="group-hover:color: #c39c78;">{{ $homestay->name }}</h3>
                        <div class="flex text-yellow-400">
                            @for($i = 0; $i < 5; $i++)
                            <i class="fa fa-star text-sm"></i>
                            @endfor
                        </div>
                    </div>
                    
                    <p class="text-gray-600 mb-2 flex items-center">
                        <i class="fa fa-map-marker mr-2" style="color: #c39c78;"></i>
                        {{ $homestay->location }}
                    </p>
                    
                    <p class="text-gray-700 mb-4 line-clamp-2">{{ Str::limit(strip_tags($homestay->description), 80) }}</p>
                    
                    <div class="flex items-center justify-between text-sm text-gray-600 mb-4 bg-gray-50 rounded-lg p-3">
                        <span class="flex items-center">
                            <i class="fa fa-users mr-1" style="color: #c39c78;"></i>
                            {{ $homestay->max_guests }} guests
                        </span>

                    </div>
                    
                    @if($homestay->amenities && count($homestay->amenities) > 0)
                    <div class="mb-4">
                        <div class="flex flex-wrap gap-1">
                            @foreach(array_slice($homestay->amenities, 0, 3) as $amenity)
                            <span class="px-2 py-1 rounded-full text-xs font-medium" style="background-color: rgba(195, 156, 120, 0.2); color: #333333;">{{ $amenity }}</span>
                            @endforeach
                            @if(count($homestay->amenities) > 3)
                            <span class="text-gray-500 text-xs font-medium">+{{ count($homestay->amenities) - 3 }} more</span>
                            @endif
                        </div>
                    </div>
                    @endif
                    
                    <a href="{{ route('rooms.show', $homestay->slug) }}" class="block w-full text-white text-center py-3 rounded-xl font-semibold transition-all transform hover:scale-105 shadow-md" style="background-color: #c39c78; hover:background-color: #b8926f;">
                        View Details
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="text-center mt-12">
            <a href="{{ route('rooms.index') }}" class="inline-flex items-center bg-white hover:bg-gray-800 text-gray-800 hover:text-white px-8 py-4 rounded-xl font-semibold transition-all transform hover:scale-105 shadow-lg border-2 border-gray-800">
                View All Rooms
                <i class="fa fa-arrow-right ml-2"></i>
            </a>
        </div>
        @else
        <div class="text-center py-16">
            <div class="bg-white rounded-2xl shadow-lg p-12 max-w-md mx-auto">
                <i class="fa fa-home text-6xl text-gray-300 mb-6"></i>
                <h3 class="text-2xl font-semibold text-gray-600 mb-4">No rooms available</h3>
                <p class="text-gray-500">Check back later for new listings.</p>
            </div>
        </div>
        @endif
    </div>
</section>

<!-- Services Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Other Services</h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">Discover the exceptional services we offer to make your stay memorable</p>
        </div>
        
        @if($services && $services->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($services->take(8) as $service)
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                <div class="relative overflow-hidden">
                    @if($service->image)
                    <img src="{{ str_contains($service->image, 'http') ? $service->image : asset('storage/' . $service->image) }}" alt="{{ $service->name }}" class="w-full h-48 object-cover group-hover:scale-110 transition-transform duration-500">
                    @else
                    <div class="w-full h-48 flex items-center justify-center" style="background: linear-gradient(135deg, rgba(195, 156, 120, 0.1), rgba(195, 156, 120, 0.05));">
                        <span class="text-2xl font-semibold" style="color: #c39c78;">{{ substr($service->name, 0, 1) }}</span>
                    </div>
                    @endif
                </div>
                
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-3" style="color: #333333;">{{ $service->name }}</h3>
                    @if($service->duration)
                    <p class="text-sm text-gray-500 mb-3">
                        <i class="fa fa-clock mr-1" style="color: #c39c78;"></i>
                        {{ $service->duration }}
                    </p>
                    @endif
                    <p class="text-gray-600 mb-4 leading-relaxed">{{ Str::limit($service->description, 100) }}</p>
                    
                    @if($service->features && is_array($service->features) && count($service->features) > 0)
                    <div class="mb-4">
                        <div class="flex flex-wrap gap-1">
                            @foreach(array_slice($service->features, 0, 3) as $feature)
                            <span class="px-2 py-1 rounded-full text-xs font-medium" style="background-color: rgba(195, 156, 120, 0.2); color: #333333;">{{ $feature }}</span>
                            @endforeach
                            @if(count($service->features) > 3)
                            <span class="text-gray-500 text-xs font-medium">+{{ count($service->features) - 3 }} more</span>
                            @endif
                        </div>
                    </div>
                    @endif
                    
                    <a href="{{ route('services.show', $service->slug) }}" class="block w-full text-white text-center py-3 rounded-xl font-semibold transition-all transform hover:scale-105 shadow-md" style="background-color: #c39c78; hover:background-color: #b8926f;">
                        Learn More
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="text-center mt-12">
            <a href="{{ route('services.index') }}" class="inline-flex items-center bg-white px-8 py-4 rounded-xl font-semibold transition-all transform hover:scale-105 shadow-lg border-2" style="color: #333333; border-color: #333333; hover:background-color: #333333; hover:color: white;">
                View All Services
                <i class="fa fa-arrow-right ml-2"></i>
            </a>
        </div>
        @else
        <div class="text-center py-16">
            <div class="bg-gray-50 rounded-2xl shadow-lg p-12 max-w-md mx-auto">
                <i class="fa fa-cogs text-6xl text-gray-300 mb-6"></i>
                <h3 class="text-2xl font-semibold text-gray-600 mb-4">No services available</h3>
                <p class="text-gray-500">Check back later for new services.</p>
            </div>
        </div>
        @endif
    </div>
</section>

<!-- Testimonials Section -->
<section class="py-8 sm:py-12 lg:py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-8 sm:mb-12">
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold mb-2 sm:mb-4" style="color: #333333;">What Our Guests Say</h2>
            <p class="text-base sm:text-lg lg:text-xl text-gray-600">Trusted by thousands of travelers worldwide</p>
        </div>
        
        @if($testimonials->count() > 0)
        <div class="relative bg-gradient-to-br from-gray-50 to-white rounded-2xl sm:rounded-3xl p-4 sm:p-6 lg:p-8 shadow-inner">
            <!-- Decorative Elements -->
            <div class="absolute top-0 left-0 w-16 h-16 sm:w-24 sm:h-24 lg:w-32 lg:h-32 opacity-5" style="background: radial-gradient(circle, #c39c78 0%, transparent 70%);"></div>
            <div class="absolute bottom-0 right-0 w-12 h-12 sm:w-16 sm:h-16 lg:w-24 lg:h-24 opacity-5" style="background: radial-gradient(circle, #333333 0%, transparent 70%);"></div>
            
            <div class="testimonial-slider overflow-hidden relative">
                <div class="testimonial-track flex transition-all duration-700 ease-out">
                    @foreach($testimonials as $testimonial)
                    <div class="testimonial-slide flex-shrink-0 w-full sm:w-1/2 lg:w-1/3 px-2 sm:px-3 lg:px-4">
                        <div class="relative bg-white rounded-xl sm:rounded-2xl shadow-lg sm:shadow-xl p-4 sm:p-6 lg:p-8 border border-gray-100 hover:shadow-2xl hover:-translate-y-1 sm:hover:-translate-y-2 transition-all duration-300 h-full group overflow-hidden">
                            <!-- Quote Icon -->
                            <div class="absolute top-2 right-2 sm:top-4 sm:right-4 text-3xl sm:text-4xl lg:text-6xl opacity-10 group-hover:opacity-20 transition-opacity" style="color: #c39c78;">
                                <i class="fa fa-quote-right"></i>
                            </div>
                            
                            <!-- Rating Stars at Top -->
                            <div class="flex justify-center mb-3 sm:mb-4">
                                <div class="flex text-yellow-400 text-sm sm:text-base lg:text-lg">
                                    @for($i = 0; $i < $testimonial->rating; $i++)
                                    <i class="fa fa-star mx-0.5 sm:mx-1 transform hover:scale-125 transition-transform"></i>
                                    @endfor
                                    @for($i = $testimonial->rating; $i < 5; $i++)
                                    <i class="fa fa-star-o mx-0.5 sm:mx-1 text-gray-300"></i>
                                    @endfor
                                </div>
                            </div>
                            
                            <!-- Comment -->
                            <div class="text-center mb-4 sm:mb-6">
                                <p class="text-gray-700 text-sm sm:text-base lg:text-lg leading-relaxed italic font-medium line-clamp-4">"{{ $testimonial->comment }}"</p>
                            </div>
                            
                            <!-- User Info -->
                            <div class="flex flex-col items-center">
                                <div class="w-12 h-12 sm:w-14 sm:h-14 lg:w-16 lg:h-16 rounded-full flex items-center justify-center text-white font-bold text-sm sm:text-lg lg:text-xl mb-2 sm:mb-3 shadow-lg transform group-hover:scale-110 transition-transform" style="background: linear-gradient(135deg, #333333, #c39c78);">
                                    {{ strtoupper(substr($testimonial->name, 0, 1)) }}
                                </div>
                                <h4 class="font-bold text-sm sm:text-base lg:text-lg mb-1" style="color: #333333;">{{ $testimonial->name }}</h4>
                                @if($testimonial->location)
                                <p class="text-xs sm:text-sm text-gray-500 flex items-center">
                                    <i class="fa fa-map-marker mr-1" style="color: #c39c78;"></i>
                                    {{ $testimonial->location }}
                                </p>
                                @endif
                            </div>
                            
                            <!-- Hover Effect Border -->
                            <div class="absolute inset-0 rounded-xl sm:rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300" style="background: linear-gradient(135deg, transparent, rgba(195, 156, 120, 0.1), transparent); border: 2px solid rgba(195, 156, 120, 0.3);"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            
            @if($testimonials->count() > 1)
            <!-- Navigation Arrows - Hidden on mobile, visible on larger screens -->
            <button class="testimonial-prev hidden sm:flex absolute -left-2 sm:-left-4 top-1/2 transform -translate-y-1/2 w-8 h-8 sm:w-10 sm:h-10 lg:w-12 lg:h-12 rounded-full bg-white shadow-md items-center justify-center hover:shadow-lg transition-all z-10">
                <i class="fa fa-chevron-left text-gray-600 text-xs sm:text-sm lg:text-base"></i>
            </button>
            <button class="testimonial-next hidden sm:flex absolute -right-2 sm:-right-4 top-1/2 transform -translate-y-1/2 w-8 h-8 sm:w-10 sm:h-10 lg:w-12 lg:h-12 rounded-full bg-white shadow-md items-center justify-center hover:shadow-lg transition-all z-10">
                <i class="fa fa-chevron-right text-gray-600 text-xs sm:text-sm lg:text-base"></i>
            </button>
            
            <!-- Slider Dots -->
            <div class="flex justify-center mt-6 sm:mt-8 space-x-2 sm:space-x-3">
                @php
                    $slidesPerView = 1; // Mobile: 1 slide
                    $totalDots = ceil($testimonials->count() / $slidesPerView);
                @endphp
                @for($i = 0; $i < $totalDots; $i++)
                <button class="testimonial-dot w-2 h-2 sm:w-3 sm:h-3 rounded-full transition-all duration-300 {{ $i === 0 ? 'scale-110 sm:scale-125' : 'bg-gray-300 hover:bg-gray-400' }}" data-slide="{{ $i }}" style="{{ $i === 0 ? 'background-color: #c39c78;' : '' }}"></button>
                @endfor
            </div>
            @endif
        </div>
        @else
        <div class="text-center py-8 sm:py-12">
            <div class="bg-gray-50 rounded-xl p-6 sm:p-8 max-w-md mx-auto">
                <i class="fa fa-comments text-3xl sm:text-4xl text-gray-300 mb-3 sm:mb-4"></i>
                <h3 class="text-lg sm:text-xl font-semibold text-gray-600 mb-2">No testimonials yet</h3>
                <p class="text-sm sm:text-base text-gray-500">Be the first to share your experience!</p>
            </div>
        </div>
        @endif
        
        <!-- Trust Indicators -->
        <div class="mt-8 sm:mt-12 text-center">
            <div class="flex flex-col sm:flex-row justify-center items-center space-y-4 sm:space-y-0 sm:space-x-6 lg:space-x-8 text-gray-600">
                <div class="flex items-center">
                    <div class="text-xl sm:text-2xl font-bold" style="color: #c39c78;">4.9</div>
                    <div class="ml-2">
                        <div class="flex text-yellow-400">
                            <i class="fa fa-star text-xs sm:text-sm"></i>
                            <i class="fa fa-star text-xs sm:text-sm"></i>
                            <i class="fa fa-star text-xs sm:text-sm"></i>
                            <i class="fa fa-star text-xs sm:text-sm"></i>
                            <i class="fa fa-star text-xs sm:text-sm"></i>
                        </div>
                        <div class="text-xs sm:text-sm">Average Rating</div>
                    </div>
                </div>
                <div class="text-center">
                    <div class="text-xl sm:text-2xl font-bold" style="color: #c39c78;">50+</div>
                    <div class="text-xs sm:text-sm">Happy Guests</div>
                </div>
                <div class="text-center">
                    <div class="text-xl sm:text-2xl font-bold" style="color: #c39c78;">{{ $testimonials->count() > 0 ? round(($testimonials->where('rating', '>=', 4)->count() / $testimonials->count()) * 100) : 100 }}%</div>
                    <div class="text-xs sm:text-sm">Satisfaction Rate</div>
                </div>
            </div>
        </div>
    </div>
</section>



<!-- FAQ Toggle Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const faqToggles = document.querySelectorAll('.faq-toggle');
    
    faqToggles.forEach(toggle => {
        toggle.addEventListener('click', function() {
            const targetId = this.getAttribute('data-target');
            const content = document.getElementById(targetId);
            const icon = this.querySelector('i');
            
            if (content.classList.contains('hidden')) {
                content.classList.remove('hidden');
                icon.style.transform = 'rotate(180deg)';
            } else {
                content.classList.add('hidden');
                icon.style.transform = 'rotate(0deg)';
            }
        });
    });
});
</script>

<!-- Testimonial Slider Script -->
@if($testimonials->count() > 1)
<script>
let testimonialCurrentSlide = 0;
const testimonialSlides = document.querySelectorAll('.testimonial-slide');
const testimonialTrack = document.querySelector('.testimonial-track');
const testimonialPrevBtn = document.querySelector('.testimonial-prev');
const testimonialNextBtn = document.querySelector('.testimonial-next');
const testimonialDots = document.querySelectorAll('.testimonial-dot');
const testimonialTotalSlides = testimonialSlides.length;
let testimonialSlidesPerView = window.innerWidth >= 1024 ? 3 : (window.innerWidth >= 640 ? 2 : 1);
let testimonialMaxSlides = Math.max(0, testimonialTotalSlides - testimonialSlidesPerView);
let testimonialAutoSlideInterval;
let testimonialTouchStartX = 0;
let testimonialTouchEndX = 0;

function updateTestimonialResponsive() {
    testimonialSlidesPerView = window.innerWidth >= 1024 ? 3 : (window.innerWidth >= 640 ? 2 : 1);
    testimonialMaxSlides = Math.max(0, testimonialTotalSlides - testimonialSlidesPerView);
    if (testimonialCurrentSlide > testimonialMaxSlides) {
        testimonialCurrentSlide = testimonialMaxSlides;
    }
    showTestimonialSlide(testimonialCurrentSlide);
}

function updateTestimonialDots() {
    testimonialDots.forEach((dot, index) => {
        if (index === testimonialCurrentSlide) {
            dot.style.backgroundColor = '#c39c78';
            dot.classList.add('scale-110', 'sm:scale-125');
            dot.classList.remove('bg-gray-300');
        } else {
            dot.style.backgroundColor = '';
            dot.classList.remove('scale-110', 'sm:scale-125');
            dot.classList.add('bg-gray-300');
        }
    });
}

function showTestimonialSlide(index) {
    testimonialCurrentSlide = Math.max(0, Math.min(index, testimonialMaxSlides));
    const translateX = -(testimonialCurrentSlide * (100 / testimonialSlidesPerView));
    testimonialTrack.style.transform = `translateX(${translateX}%)`;
    updateTestimonialDots();
}

function nextTestimonialSlide() {
    if (testimonialCurrentSlide >= testimonialMaxSlides) {
        showTestimonialSlide(0);
    } else {
        showTestimonialSlide(testimonialCurrentSlide + 1);
    }
}

function prevTestimonialSlide() {
    if (testimonialCurrentSlide <= 0) {
        showTestimonialSlide(testimonialMaxSlides);
    } else {
        showTestimonialSlide(testimonialCurrentSlide - 1);
    }
}

function startTestimonialAutoSlide() {
    testimonialAutoSlideInterval = setInterval(nextTestimonialSlide, 8000);
}

function stopTestimonialAutoSlide() {
    clearInterval(testimonialAutoSlideInterval);
}

function handleTestimonialTouchStart(e) {
    testimonialTouchStartX = e.changedTouches[0].screenX;
}

function handleTestimonialTouchEnd(e) {
    testimonialTouchEndX = e.changedTouches[0].screenX;
    handleTestimonialSwipe();
}

function handleTestimonialSwipe() {
    const swipeThreshold = 50;
    const diff = testimonialTouchStartX - testimonialTouchEndX;
    
    if (Math.abs(diff) > swipeThreshold) {
        if (diff > 0) {
            nextTestimonialSlide();
        } else {
            prevTestimonialSlide();
        }
        stopTestimonialAutoSlide();
        setTimeout(startTestimonialAutoSlide, 3000);
    }
}

// Event listeners
if (testimonialNextBtn) {
    testimonialNextBtn.addEventListener('click', () => {
        nextTestimonialSlide();
        stopTestimonialAutoSlide();
        setTimeout(startTestimonialAutoSlide, 3000);
    });
}

if (testimonialPrevBtn) {
    testimonialPrevBtn.addEventListener('click', () => {
        prevTestimonialSlide();
        stopTestimonialAutoSlide();
        setTimeout(startTestimonialAutoSlide, 3000);
    });
}

// Touch events for mobile
if (testimonialTrack) {
    testimonialTrack.addEventListener('touchstart', handleTestimonialTouchStart, { passive: true });
    testimonialTrack.addEventListener('touchend', handleTestimonialTouchEnd, { passive: true });
}

// Dot navigation
testimonialDots.forEach((dot, index) => {
    dot.addEventListener('click', () => {
        showTestimonialSlide(index);
        stopTestimonialAutoSlide();
        setTimeout(startTestimonialAutoSlide, 3000);
    });
});

// Keyboard navigation
document.addEventListener('keydown', (e) => {
    if (e.key === 'ArrowLeft') {
        prevTestimonialSlide();
        stopTestimonialAutoSlide();
        setTimeout(startTestimonialAutoSlide, 3000);
    } else if (e.key === 'ArrowRight') {
        nextTestimonialSlide();
        stopTestimonialAutoSlide();
        setTimeout(startTestimonialAutoSlide, 3000);
    }
});

// Responsive handling
window.addEventListener('resize', updateTestimonialResponsive);

// Initialize
startTestimonialAutoSlide();
updateTestimonialDots();
</script>
@endif



@if($sliders->count() > 1)
<script>
let currentSlide = 0;
const slides = document.querySelectorAll('.slide');
const dots = document.querySelectorAll('.slider-dot');
const prevBtn = document.querySelector('.slider-prev');
const nextBtn = document.querySelector('.slider-next');
const totalSlides = slides.length;
let autoSlideInterval;

function showSlide(index) {
    slides.forEach(slide => {
        slide.classList.remove('active');
        slide.style.opacity = '0';
        slide.style.transform = 'scale(1.1)';
    });
    dots.forEach(dot => {
        dot.classList.remove('bg-opacity-100', 'scale-110');
        dot.classList.add('bg-opacity-50');
    });
    
    slides[index].classList.add('active');
    slides[index].style.opacity = '1';
    slides[index].style.transform = 'scale(1)';
    dots[index].classList.remove('bg-opacity-50');
    dots[index].classList.add('bg-opacity-100', 'scale-110');
    currentSlide = index;
}

function nextSlide() {
    currentSlide = (currentSlide + 1) % totalSlides;
    showSlide(currentSlide);
}

function prevSlide() {
    currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
    showSlide(currentSlide);
}

function startAutoSlide() {
    autoSlideInterval = setInterval(nextSlide, 8000);
}

function stopAutoSlide() {
    clearInterval(autoSlideInterval);
}

// Navigation controls
if (nextBtn) nextBtn.addEventListener('click', () => {
    nextSlide();
    stopAutoSlide();
    setTimeout(startAutoSlide, 3000);
});

if (prevBtn) prevBtn.addEventListener('click', () => {
    prevSlide();
    stopAutoSlide();
    setTimeout(startAutoSlide, 3000);
});

// Dot navigation
dots.forEach((dot, index) => {
    dot.addEventListener('click', () => {
        showSlide(index);
        stopAutoSlide();
        setTimeout(startAutoSlide, 3000);
    });
});

// Keyboard navigation
document.addEventListener('keydown', (e) => {
    if (e.key === 'ArrowLeft') {
        prevSlide();
        stopAutoSlide();
        setTimeout(startAutoSlide, 3000);
    } else if (e.key === 'ArrowRight') {
        nextSlide();
        stopAutoSlide();
        setTimeout(startAutoSlide, 3000);
    }
});

// Initialize
startAutoSlide();

// Add CSS transitions
slides.forEach(slide => {
    slide.style.transition = 'opacity 0.8s ease-in-out, transform 0.8s ease-in-out';
});
</script>
@endif
@endsection
