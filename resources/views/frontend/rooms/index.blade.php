@extends('frontend.layout')

@section('title', 'Browse Rooms')

@section('content')
<!-- Breadcrumb -->
<div class="bg-gray-50 py-4">
    <div class="max-w-7xl mx-auto px-4">
        <nav class="flex items-center space-x-2 text-sm">
            <a href="{{ route('home') }}" class="text-gray-600 hover:text-gray-900">Home</a>
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
            <span class="text-gray-900 font-medium">Browse Rooms</span>
        </nav>
    </div>
</div>

<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-gray-900 via-gray-800 to-gray-700 text-white overflow-hidden" style="background: linear-gradient(135deg, #333333 0%, #2a2a2a 100%);">
    <div class="absolute inset-0 bg-black opacity-30"></div>
    <div class="relative max-w-7xl mx-auto px-4 py-24">
        <div class="text-center">
            <div class="inline-block px-4 py-2 rounded-full text-sm font-semibold mb-6" style="background-color: rgba(195, 156, 120, 0.2); color: #c39c78;">
                Discover Your Stay
            </div>
            <h1 class="text-6xl font-bold mb-6 leading-tight">Browse Our Rooms</h1>
            <p class="text-2xl mb-8 opacity-90">Find the perfect room for your Nepalese adventure</p>
        </div>
    </div>
</section>

<!-- Search Filters -->
<section class="py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="bg-white rounded-3xl shadow-2xl p-8">
            <div class="text-center mb-8">
                <div class="inline-block px-4 py-2 rounded-full text-sm font-semibold mb-4" style="background-color: rgba(195, 156, 120, 0.1); color: #c39c78;">
                    Filter & Search
                </div>
                <h2 class="text-2xl font-bold" style="color: #333333;">Find Your Perfect Room</h2>
            </div>
            
            <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-6">
                <div>
                    <label class="block text-sm font-semibold mb-3" style="color: #333333;">Search</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search rooms..." class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none transition-colors" style="focus:border-color: #c39c78;">
                </div>
               
                <div>
                    <label class="block text-sm font-semibold mb-3" style="color: #333333;">Guests</label>
                    <select name="max_guests" class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none transition-colors" style="focus:border-color: #c39c78;">
                        <option value="">Any Number</option>
                        <option value="1" {{ request('max_guests') == '1' ? 'selected' : '' }}>1 Guest</option>
                        <option value="2" {{ request('max_guests') == '2' ? 'selected' : '' }}>2 Guests</option>
                        <option value="4" {{ request('max_guests') == '4' ? 'selected' : '' }}>4 Guests</option>
                        <option value="6" {{ request('max_guests') == '6' ? 'selected' : '' }}>6+ Guests</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-3" style="color: #333333;">Max Price</label>
                    <select name="max_price" class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none transition-colors" style="focus:border-color: #c39c78;">
                        <option value="">Any Price</option>
                        <option value="1000" {{ request('max_price') == '1000' ? 'selected' : '' }}>Under Rs 1,000</option>
                        <option value="2500" {{ request('max_price') == '2500' ? 'selected' : '' }}>Under Rs 2,500</option>
                        <option value="5000" {{ request('max_price') == '5000' ? 'selected' : '' }}>Under Rs 5,000</option>
                        <option value="10000" {{ request('max_price') == '10000' ? 'selected' : '' }}>Under Rs 10,000</option>
                        <option value="20000" {{ request('max_price') == '20000' ? 'selected' : '' }}>Under Rs 20,000</option>
                    </select>
                </div>
                <div class="flex flex-col justify-end space-y-3">
                    <button type="submit" class="text-white px-6 py-3 rounded-xl font-semibold transition-all hover:shadow-lg" style="background: linear-gradient(135deg, #333333, #c39c78);">
                        <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        Search
                    </button>
                    @if(request()->hasAny(['search', 'location', 'max_guests', 'max_price']))
                    <a href="{{ route('rooms.index') }}" class="bg-gray-500 text-white px-6 py-3 rounded-xl font-semibold text-center hover:bg-gray-600 transition-colors">
                        Clear Filters
                    </a>
                    @endif
                </div>
            </form>
        </div>
    </div>
</section>

<!-- Results -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between items-center mb-12">
            <div>
                <h2 class="text-3xl font-bold mb-2" style="color: #333333;">Available Rooms</h2>
                <p class="text-lg text-gray-600">{{ $rooms->total() }} {{ $rooms->total() == 1 ? 'room' : 'rooms' }} found</p>
            </div>
        </div>
    
        @if($rooms->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($rooms as $homestay)
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 border border-gray-100">
                <div class="relative overflow-hidden group">
                    @if($homestay->roomImages && $homestay->roomImages->count() > 0)
                    <img src="{{ asset('storage/' . $homestay->roomImages->first()->image_path) }}" alt="{{ $homestay->name }}" class="w-full h-56 object-cover transition-transform duration-500 group-hover:scale-105">
                    @else
                    <div class="w-full h-56 flex items-center justify-center" style="background: linear-gradient(135deg, #c39c78, rgba(195, 156, 120, 0.3));">
                        <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                    </div>
                    @endif
                    <div class="absolute top-3 right-3">
                        <div class="bg-white/95 backdrop-blur-sm rounded-lg px-3 py-2 shadow-lg">
                            <span class="text-sm font-bold" style="color: #c39c78;" id="price-{{ $homestay->id }}">
                                @if($homestay->getLowestPrice() > 0)
                                    {{ $settings['currency_symbol'] ?? 'Rs.' }}{{ number_format($homestay->getLowestPrice(), 0) }}
                                @else
                                    {{ $settings['currency_symbol'] ?? 'Rs.' }}{{ number_format($homestay->price_per_night, 0) }}
                                @endif
                            </span>
                            <span class="text-xs text-gray-500">/night</span>
                        </div>
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>
                
                <div class="p-5">
                    <div class="flex items-start justify-between mb-3">
                        <h3 class="text-xl font-bold" style="color: #333333;">{{ $homestay->name }}</h3>
                        <div class="flex text-yellow-400 text-sm">
                            @for($i = 0; $i < 5; $i++)
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                            </svg>
                            @endfor
                        </div>
                    </div>
                    
                    <div class="flex items-center mb-3">
                        <svg class="w-4 h-4 mr-2" style="color: #c39c78;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        </svg>
                        <span class="text-gray-600 text-sm">{{ $homestay->location }}</span>
                    </div>
                    
                    <p class="text-gray-600 mb-4 text-sm leading-relaxed">{{ Str::limit(strip_tags($homestay->description), 100) }}</p>
                    
                    <div class="flex items-center justify-between mb-4 p-3 bg-gray-50 rounded-lg">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-2" style="color: #c39c78;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            <span class="text-sm font-medium text-gray-700">{{ $homestay->max_guests }} guests</span>
                        </div>
                    </div>
                    
                    @if($homestay->amenities && count($homestay->amenities) > 0)
                    <div class="mb-6">
                        <div class="flex flex-wrap gap-2">
                            @foreach(array_slice($homestay->amenities, 0, 3) as $amenity)
                            <span class="px-3 py-1 rounded-full text-xs font-medium" style="background-color: rgba(195, 156, 120, 0.1); color: #c39c78;">{{ $amenity }}</span>
                            @endforeach
                            @if(count($homestay->amenities) > 3)
                            <span class="px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600">+{{ count($homestay->amenities) - 3 }} more</span>
                            @endif
                        </div>
                    </div>
                    @endif
                    
                    <div class="space-y-3">
                           <a href="{{ route('rooms.show', $homestay->slug) }}" class="block w-full text-center py-2 rounded-lg font-medium border-2 transition-all hover:shadow-md" style="border-color: #c39c78; color: #c39c78; hover:background-color: rgba(195, 156, 120, 0.05);">
                            View Details
                        </a>
                
                     
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    
        
        <!-- Pagination -->
        <div class="mt-16">
            {{ $rooms->links() }}
        </div>
        @else
        <div class="text-center py-20">
            <div class="bg-white rounded-3xl shadow-2xl p-16 max-w-lg mx-auto">
                <div class="w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-8" style="background: linear-gradient(135deg, rgba(195, 156, 120, 0.1), rgba(195, 156, 120, 0.05));">
                    <svg class="w-12 h-12" style="color: #c39c78;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <h3 class="text-3xl font-bold mb-4" style="color: #333333;">No Rooms Found</h3>
                <p class="text-lg text-gray-500 mb-8">Try adjusting your search criteria or browse all available rooms.</p>
                <a href="{{ route('rooms.index') }}" class="inline-flex items-center text-white px-8 py-4 rounded-full font-bold text-lg transition-all hover:shadow-lg hover:-translate-y-1" style="background: linear-gradient(135deg, #333333, #c39c78);">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    View All Rooms
                </a>
            </div>
        </div>
        @endif
    </div>
</section>

<script>
function quickWhatsAppBook(roomName, pricePerNight) {
    const whatsappNumber = '{{ $settings['whatsapp'] ?? '1234567890' }}';
    const currencySymbol = '{{ $settings['currency_symbol'] ?? 'Rs. ' }}';
    
    const message = `Hi! I'm interested in booking ${roomName}\n\n` +
                   `💰 Price: ${currencySymbol}${pricePerNight}/night\n\n` +
                   `Please share availability and booking details.`;
    
    const whatsappUrl = `https://wa.me/${whatsappNumber}?text=${encodeURIComponent(message)}`;
    window.open(whatsappUrl, '_blank');
}

function updatePrice(homestayId, guests) {
    fetch('{{ route('rooms.calculate-price') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            homestay_id: homestayId,
            guests: guests
        })
    })
    .then(response => response.json())
    .then(data => {
        const priceElement = document.getElementById(`price-${homestayId}`);
        const currencySymbol = '{{ $settings['currency_symbol'] ?? 'Rs. ' }}';
        priceElement.textContent = `${currencySymbol}${data.formatted_price}`;
    })
    .catch(error => console.error('Error:', error));
}
</script>
@endsection
