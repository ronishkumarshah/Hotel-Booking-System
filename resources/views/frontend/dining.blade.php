@extends('frontend.layout')

@section('title', 'Ultimate Dining')
@section('meta_description', 'Experience ultimate dining at Sahi Land Hotel with our modern restaurant featuring traditional Nepali cuisine and international dishes in an elegant atmosphere with traditional art and subtle jazz.')

@section('content')
<!-- Hero Section -->
<section class="relative h-96 bg-cover bg-center" style="background-image: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('{{ asset('images/dining-hero.jpg') }}');">
    <div class="absolute inset-0 flex items-center justify-center">
        <div class="text-center text-white">
            <h1 class="text-5xl font-bold mb-4">ULTIMATE DINING</h1>
            <p class="text-xl max-w-2xl mx-auto px-4">Our modern dining rooms are spacious, with the interiors elevated by traditional art and subtle jazz to transform a simple meal into a full dining experience</p>
        </div>
    </div>
</section>

<!-- Lotus Restaurant Section -->
<section class="py-16 bg-white">
    <div class="max-w-6xl mx-auto px-4">
        @forelse($restaurants as $restaurant)
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center mb-16">
            <div>
                <h2 class="text-4xl font-bold text-gray-800 mb-6">{{ $restaurant->name }}</h2>
                <div class="grid grid-cols-3 gap-4 mb-6">
                    <div class="text-center p-4 bg-gray-50 rounded-lg">
                        <div class="text-xl font-bold" style="color: #c49744;">{{ $restaurant->capacity }}</div>
                        <div class="text-sm text-gray-600">Capacity</div>
                        <div class="text-xs text-gray-500">pax</div>
                    </div>
                    <div class="text-center p-4 bg-gray-50 rounded-lg">
                        <div class="text-sm font-bold" style="color: #c49744;">{{ $restaurant->type }}</div>
                        <div class="text-sm text-gray-600">Type</div>
                        <div class="text-xs text-gray-500">Restaurant</div>
                    </div>
                    <div class="text-center p-4 bg-gray-50 rounded-lg">
                        <div class="text-xl font-bold" style="color: #c49744;">{{ $restaurant->timing }}</div>
                        <div class="text-sm text-gray-600">Timing</div>
                        <div class="text-xs text-gray-500">hrs</div>
                    </div>
                </div>
                <p class="text-gray-600 leading-relaxed">
                    {{ $restaurant->description }}
                </p>
            </div>
            <div class="relative">
                @if($restaurant->image)
                    <img src="{{ asset('storage/' . $restaurant->image) }}" alt="{{ $restaurant->name }}" class="rounded-2xl shadow-lg w-full h-96 object-cover">
                @else
                    <div class="rounded-2xl shadow-lg w-full h-96 bg-gray-200 flex items-center justify-center">
                        <div class="text-center text-gray-500">
                            <i class="fa fa-image text-4xl mb-2"></i>
                            <p>No Image Available</p>
                        </div>
                    </div>
                @endif
                <div class="absolute -bottom-6 -left-6 w-32 h-32 bg-white rounded-2xl shadow-lg flex items-center justify-center">
                    <div class="text-center">
                        <div class="text-2xl font-bold" style="color: #c49744;">{{ $restaurant->rating }}★</div>
                        <div class="text-xs text-gray-600">Guest Rating</div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="text-center py-16">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">No Restaurants Available</h2>
            <p class="text-gray-600">Please check back later for dining options.</p>
        </div>
        @endforelse
    </div>
</section>



@endsection