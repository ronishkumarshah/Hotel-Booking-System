@extends('frontend.layout')

@section('title', $room->name)

@section('content')
<!-- Breadcrumb -->
<div class="bg-gray-50 py-4">
    <div class="max-w-7xl mx-auto px-4">
        <nav class="flex items-center space-x-2 text-sm">
            <a href="{{ route('home') }}" class="text-gray-600 hover:text-gray-900">Home</a>
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
            <a href="{{ route('rooms.index') }}" class="text-gray-600 hover:text-gray-900">Rooms</a>
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
            <span class="text-gray-900 font-medium">{{ $room->name }}</span>
        </nav>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 py-12">

    <!-- Hero Image Gallery -->
    @if($room->roomImages && $room->roomImages->count() > 0)
    <!-- Debug: Room has {{ $room->roomImages->count() }} images -->
    <div class="mb-12">
        <div class="relative overflow-hidden rounded-3xl shadow-2xl">
            @php
                $imagePath = asset('storage/' . $room->roomImages->first()->image_path);
            @endphp
            <!-- Debug: Image path: {{ $imagePath }} -->
            <img id="mainImage" src="{{ $imagePath }}" alt="{{ $room->name }}" class="w-full h-[500px] object-cover" onerror="console.log('Image failed to load: {{ $imagePath }}'); this.src='{{ asset('images/default-room.svg') }}';">
            <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent"></div>
            <div class="absolute bottom-6 left-6 text-white">
                <h1 class="text-4xl font-bold mb-2">{{ $room->name }}</h1>
                <div class="flex items-center text-lg opacity-90">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                    </svg>
                    {{ $room->location }}
                </div>
            </div>
        </div>
        @if($room->roomImages->count() > 1)
        <div class="grid grid-cols-5 gap-3 mt-4">
            @foreach($room->roomImages as $index => $roomImage)
            <div class="relative overflow-hidden rounded-xl cursor-pointer transform hover:scale-105 transition-transform duration-200 {{ $index === 0 ? 'ring-3 ring-yellow-400' : '' }}" onclick="changeMainImage('{{ asset('storage/' . $roomImage->image_path) }}', this)">
                <img src="{{ asset('storage/' . $roomImage->image_path) }}" alt="{{ $room->name }}" class="w-full h-20 object-cover" onerror="this.src='{{ asset('images/default-room.svg') }}';">
                <div class="absolute inset-0 bg-black/20 hover:bg-black/10 transition-colors"></div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
    @else
    <div class="mb-12">
        <div class="relative overflow-hidden rounded-3xl shadow-2xl">
            <img id="mainImage" src="{{ asset('images/default-room.svg') }}" alt="{{ $room->name }}" class="w-full h-[500px] object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent"></div>
            <div class="absolute bottom-6 left-6 text-white">
                <h1 class="text-4xl font-bold mb-2">{{ $room->name }}</h1>
                <div class="flex items-center text-lg opacity-90">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                    </svg>
                    {{ $room->location }}
                </div>
            </div>
        </div>
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-8">

            <!-- Room Features -->
            <div class="bg-white rounded-2xl shadow-lg p-8">
                <div class="grid grid-cols-1 gap-6 mb-8">
                    <div class="text-center p-6 rounded-2xl" style="background: linear-gradient(135deg, rgba(195, 156, 120, 0.1), rgba(195, 156, 120, 0.05));">
                        <div class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4" style="background: linear-gradient(135deg, #c39c78, #b8926f);">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                        <p class="text-2xl font-bold" style="color: #333333;">{{ $room->max_guests }}</p>
                        <p class="text-sm text-gray-600">Max Guests</p>
                    </div>

                </div>
            </div>

            @if($room->room_details)
            <!-- Room Details -->
            <div class="bg-white rounded-2xl shadow-lg p-8">
                <div class="inline-block px-4 py-2 rounded-full text-sm font-semibold mb-6" style="background-color: rgba(195, 156, 120, 0.1); color: #c39c78;">
                    Room Details
                </div>
                <h3 class="text-2xl font-bold mb-6" style="color: #333333;">Room Information</h3>
                {!! $room->room_details !!}
            </div>
            @endif

            <!-- Description -->
            <div class="bg-white rounded-2xl shadow-lg p-8">
                <div class="inline-block px-4 py-2 rounded-full text-sm font-semibold mb-6" style="background-color: rgba(195, 156, 120, 0.1); color: #c39c78;">
                    About This Place
                </div>
                <h2 class="text-3xl font-bold mb-6 leading-tight" style="color: #333333;">Experience Authentic Homestay</h2>
                <p class="text-lg text-gray-600 leading-relaxed">{{ strip_tags($room->description) }}</p>
            </div>

            @if($room->amenities && count($room->amenities) > 0)
            <!-- Amenities -->
            <div class="bg-white rounded-2xl shadow-lg p-8">
                <div class="inline-block px-4 py-2 rounded-full text-sm font-semibold mb-6" style="background-color: rgba(195, 156, 120, 0.1); color: #c39c78;">
                    What We Offer
                </div>
                <h3 class="text-2xl font-bold mb-6" style="color: #333333;">Amenities & Services</h3>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    @foreach($room->amenities as $amenity)
                    <div class="flex items-center p-3 rounded-xl" style="background: rgba(195, 156, 120, 0.05);">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center mr-3" style="background-color: #c39c78;">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <span class="font-medium" style="color: #333333;">{{ $amenity }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <!-- Booking Sidebar -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md p-6 sticky top-4">
                <div class="text-center mb-6">
                    <span id="price_display" class="text-3xl font-bold text-blue-600">
                        @if($room->getLowestPrice() > 0)
                            {{ $settings['currency_symbol'] }}{{ number_format($room->getLowestPrice(), 0) }}
                        @else
                            Price on request
                        @endif
                    </span>
                    <span class="text-gray-500">per night</span>
                </div>

                <!-- Booking Form -->
                <div class="mb-6">
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 mb-4">
                        <div class="flex items-center">
                            <i class="fa fa-info-circle text-blue-600 mr-2"></i>
                            <span class="text-sm text-blue-800 font-medium">Minimum stay: 1 night</span>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Check-in</label>
                            <input type="date" id="checkin_date" name="check_in"
                                min="{{ date('Y-m-d') }}"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md 
                                        focus:outline-none focus:ring-2 focus:ring-blue-500"
                                required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Check-out</label>
                            <input type="date" id="checkout_date" name="check_out"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md 
                                        focus:outline-none focus:ring-2 focus:ring-blue-500"
                                required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Guests</label>
                        <select id="guest_count" name="guests" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                            @if($room->pricing->count() > 0)
                                @foreach($room->pricing->sortBy('guest_count') as $pricing)
                                <option value="{{ $pricing->guest_count }}">{{ $pricing->guest_count }} {{ $pricing->guest_count === 1 ? 'Guest' : 'Guests' }}</option>
                                @endforeach
                            @else
                                @for($i = 1; $i <= $room->max_guests; $i++)
                                <option value="{{ $i }}">{{ $i }} {{ $i === 1 ? 'Guest' : 'Guests' }}</option>
                                @endfor
                            @endif
                        </select>
                    </div>

                    <!-- Total Calculation -->
                    <div class="bg-gray-50 p-3 rounded-lg mb-4">
                        <div class="flex justify-between text-sm mb-1">
                            <span>Nights:</span>
                            <span id="nights_count">-</span>
                        </div>
                        <div class="flex justify-between font-bold">
                            <span>Total:</span>
                            <span id="total_amount">$0.00</span>
                        </div>
                    </div>
                </div>

                <!-- Booking Options -->
                <div class="space-y-3">
                    <!-- Online Form Booking -->
                    <button onclick="bookOnline()" class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 font-semibold flex items-center justify-center">
                        <i class="fa fa-calendar-check mr-2"></i>
                        Book Online
                    </button>
                    
                    <!-- WhatsApp Booking -->
                    <button onclick="bookWhatsApp()" class="w-full bg-green-600 text-white py-3 rounded-lg hover:bg-green-700 font-semibold flex items-center justify-center">
                        <i class="fa fa-whatsapp mr-2"></i>
                        Book via WhatsApp
                    </button>
                    
                    <!-- Quick Contact -->
                    <div class="grid grid-cols-2 gap-2">
                        <a href="tel:{{ $settings['phone'] ?? '+1234567890' }}" class="flex items-center justify-center px-3 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 text-sm">
                            <i class="fa fa-phone mr-1"></i>
                            Call
                        </a>
                        <a href="mailto:{{ $settings['email'] ?? 'info@homestay.com' }}" class="flex items-center justify-center px-3 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 text-sm">
                            <i class="fa fa-envelope mr-1"></i>
                            Email
                        </a>
                    </div>
                </div>

                <!-- Booking Benefits -->
                <div class="mt-6 pt-6 border-t">
                    <h4 class="font-semibold mb-3 text-gray-800">Why Book With Us?</h4>
                    <div class="space-y-2 text-sm text-gray-600">
                        <div class="flex items-center">
                            <i class="fa fa-check-circle text-green-500 mr-2"></i>
                            <span>Instant confirmation</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fa fa-shield-alt text-green-500 mr-2"></i>
                            <span>Secure booking</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fa fa-headset text-green-500 mr-2"></i>
                            <span>24/7 support</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function changeMainImage(src, element) {
    document.getElementById('mainImage').src = src;
    
    // Remove ring from all thumbnails
    document.querySelectorAll('.grid div').forEach(div => {
        div.classList.remove('ring-3', 'ring-yellow-400');
    });
    
    // Add ring to clicked thumbnail
    element.classList.add('ring-3', 'ring-yellow-400');
}

function bookOnline() {
    const checkin = document.getElementById('checkin_date').value;
    const checkout = document.getElementById('checkout_date').value;
    const guests = document.getElementById('guest_count').value;
    
    if (!checkin || !checkout) {
        alert('Please select check-in and check-out dates');
        return;
    }
    
    // Validate minimum 3 nights
    const checkinDate = new Date(checkin);
    const checkoutDate = new Date(checkout);
    const nights = Math.ceil((checkoutDate - checkinDate) / (1000 * 60 * 60 * 24));
    
    if (nights < 1) {
        alert('Minimum stay is 1 night. Please adjust your dates.');
        return;
    }
    
    // Redirect to booking form
    window.location.href = `/rooms/{{ $room->slug }}/book?check_in=${checkin}&check_out=${checkout}&guests=${guests}`;
}

function bookWhatsApp() {
    const checkin = document.getElementById('checkin_date').value;
    const checkout = document.getElementById('checkout_date').value;
    const guests = document.getElementById('guest_count').value;
    
    const nights = checkin && checkout ? Math.ceil((new Date(checkout) - new Date(checkin)) / (1000 * 60 * 60 * 24)) : 0;
    const totalAmount = document.getElementById('total_amount').textContent;
    
    const message = `Hello! I would like to make a booking at Sahi Land Hotel.

Room: {{ $room->name }}
Check-in: ${checkin || 'Not selected'}
Check-out: ${checkout || 'Not selected'}
Nights: ${nights > 0 ? nights : 'Not calculated'}
Guests: ${guests || '1'}
Total Amount: ${totalAmount || 'Not calculated'}

Please confirm availability and provide booking details. Thank you!`;
    const whatsappUrl = `https://wa.me/9779748819050?text=${encodeURIComponent(message)}`;
    
    window.open(whatsappUrl, '_blank');
}

document.addEventListener('DOMContentLoaded', function () {
    const checkin = document.getElementById('checkin_date');
    const checkout = document.getElementById('checkout_date');
    const guestSelect = document.getElementById('guest_count');
    const nightsDisplay = document.getElementById('nights_count');
    const totalDisplay = document.getElementById('total_amount');
    const priceDisplay = document.getElementById('price_display');
    
    // Pricing data from server
    const pricingData = {
        @if($room->pricing->count() > 0)
            @foreach($room->pricing as $pricing)
                {{ $pricing->guest_count }}: {{ $pricing->price_per_night }},
            @endforeach
        @endif
    };
    
    let currentPricePerNight = {{ $room->getLowestPrice() > 0 ? $room->getLowestPrice() : 0 }};

    // Default check-in = today (using local timezone)
    const today = new Date();
    const todayString = today.getFullYear() + '-' + String(today.getMonth() + 1).padStart(2, '0') + '-' + String(today.getDate()).padStart(2, '0');
    checkin.min = todayString;
    checkin.value = todayString;

    // Set checkout to 1 day from today
    const tomorrow = new Date(today);
    tomorrow.setDate(today.getDate() + 1);
    const tomorrowString = tomorrow.getFullYear() + '-' + String(tomorrow.getMonth() + 1).padStart(2, '0') + '-' + String(tomorrow.getDate()).padStart(2, '0');
    checkout.min = tomorrowString;
    checkout.value = tomorrowString;

    function calculateTotal() {
        const checkinDate = new Date(checkin.value);
        const checkoutDate = new Date(checkout.value);

        if (!isNaN(checkinDate) && !isNaN(checkoutDate)) {
            const diffTime = checkoutDate - checkinDate;
            const nights = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

            if (nights >= 1) {
                const total = nights * currentPricePerNight;
                nightsDisplay.textContent = `${nights} night${nights > 1 ? 's' : ''}`;
                totalDisplay.textContent = '{{ $settings['currency_symbol'] }}' + total.toFixed(0);
                return { nights, total };
            } else {
                nightsDisplay.textContent = nights < 1 ? 'Min 1 night' : '-';
                totalDisplay.textContent = '{{ $settings['currency_symbol'] }}0';
                return null;
            }
        }

        nightsDisplay.textContent = '-';
        totalDisplay.textContent = '{{ $settings['currency_symbol'] }}0';
        return null;
    }

    checkin.addEventListener('change', function () {
        if (!checkin.value) return;

        const checkinDate = new Date(checkin.value);
        const minCheckout = new Date(checkinDate);
        minCheckout.setDate(checkinDate.getDate() + 1); // Minimum 1 night stay

        checkout.min = minCheckout.toISOString().split('T')[0];

        // Auto-set checkout to 1 night after check-in
        checkout.value = checkout.min;

        calculateTotal();
    });

    // Update price when guest count changes
    guestSelect.addEventListener('change', function() {
        const selectedGuests = parseInt(this.value);
        if (pricingData[selectedGuests]) {
            currentPricePerNight = pricingData[selectedGuests];
            priceDisplay.textContent = '{{ $settings['currency_symbol'] }}' + currentPricePerNight.toFixed(0);
        }
        calculateTotal();
    });
    
    checkout.addEventListener('change', calculateTotal);

    // Initial calculate
    calculateTotal();
});
</script>

@endsection
