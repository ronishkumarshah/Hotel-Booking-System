@extends('frontend.layout')

@section('title', 'About Us')

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-gray-900 via-gray-800 to-gray-700 text-white overflow-hidden py-20">
    <div class="absolute inset-0 bg-black opacity-30"></div>
    <div class="relative max-w-7xl mx-auto px-4 text-center">
        <h1 class="text-5xl font-bold mb-4">ABOUT US</h1>
        <h2 class="text-3xl font-light mb-6">{{ $settings['about_title'] ?? 'Discover Serenity and Heritage at Sahi Land Hotel in Kathmandu' }}</h2>
        <p class="text-xl font-semibold text-yellow-400">{{ $settings['about_subtitle'] ?? 'LUXURY HOTEL IN KATHMANDU' }}</p>
    </div>
</section>

<!-- Main Content -->
<section class="py-16 bg-white">
    <div class="max-w-6xl mx-auto px-4">
        <div class="prose prose-lg max-w-none">
            <p class="text-lg leading-relaxed mb-8">
                {{ $settings['about_description'] ?? 'Discover Sahi Land Hotel, nestled in the heart of Kathmandu, Nepal—a sanctuary where modern luxury meets the timeless heritage of Nepal\'s cultural capital.' }}
            </p>
            
            <p class="text-lg leading-relaxed mb-12">
                {{ $settings['about_description_2'] ?? 'At Sahi Land Hotel, your comfort is paramount. Enjoy seamless connectivity with complimentary hotel-wide Wi-Fi, unwind with our premium amenities, and rest assured with hassle-free parking.' }}
            </p>
        </div>
        
        <!-- Images Section -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-16">
            <div class="bg-gray-200 h-64 rounded-lg flex items-center justify-center overflow-hidden">
                @if(isset($settings['about_building_image']) && $settings['about_building_image'])
                    <img src="{{ asset('storage/' . $settings['about_building_image']) }}" alt="Building" class="w-full h-full object-cover">
                @else
                    <span class="text-gray-500 text-lg">Building</span>
                @endif
            </div>
            <div class="bg-gray-200 h-64 rounded-lg flex items-center justify-center overflow-hidden">
                @if(isset($settings['about_interior_image']) && $settings['about_interior_image'])
                    <img src="{{ asset('storage/' . $settings['about_interior_image']) }}" alt="Interior" class="w-full h-full object-cover">
                @else
                    <span class="text-gray-500 text-lg">Interior</span>
                @endif
            </div>
        </div>
        
        <!-- FAQ Section -->
        <div class="mb-16">
            <div class="bg-gray-50 p-8 rounded-lg mb-6">
                <h3 class="text-xl font-bold mb-4">{{ $settings['about_faq_1_question'] ?? 'What is the best way to reach Kathmandu?' }}</h3>
                <p class="text-gray-700">{{ $settings['about_faq_1_answer'] ?? 'To reach Kathmandu, you can fly directly to Tribhuvan International Airport from major international destinations.' }}</p>
            </div>
            
            <div class="bg-gray-50 p-8 rounded-lg">
                <h3 class="text-xl font-bold mb-4">{{ $settings['about_faq_2_question'] ?? 'How to get to Sahi Land Hotel' }}</h3>
                <p class="text-gray-700">{{ $settings['about_faq_2_answer'] ?? 'Tribhuvan International Airport: Just 6 km away, Tribhuvan International Airport is a 30-minute drive from our hotel in Kathmandu.' }}</p>
            </div>
        </div>
    </div>
</section>

<!-- Facilities Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold mb-4">OUR FACILITIES</h2>
            <p class="text-xl text-gray-600">Elegant accommodations with unparalleled comfort. Experience luxury and convenience in every stay.</p>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-6">
            @php
                $facilities = json_decode($settings['facilities'] ?? '[]', true);
            @endphp
            @foreach($facilities as $facility)
            <div class="bg-white p-6 rounded-lg shadow-md text-center hover:shadow-lg transition-shadow">
                <div class="w-12 h-12 mx-auto mb-4 flex items-center justify-center bg-blue-100 rounded-full">
                    <i class="fa {{ $facility['icon'] ?? 'fa-star' }} text-blue-600 text-xl"></i>
                </div>
                <h3 class="font-semibold text-sm mb-2">{{ $facility['name'] }}</h3>
                @if(!empty($facility['description']))
                <p class="text-xs text-gray-500">{{ $facility['description'] }}</p>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection