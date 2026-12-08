@extends('frontend.layout')

@section('title', 'Book ' . $room->name)



@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-blue-50 py-12">
    <div class="max-w-4xl mx-auto px-4">
        <!-- Header -->
        <div class="text-center mb-12">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-100 rounded-full mb-4">
                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
            </div>
            <h1 class="text-4xl font-bold text-gray-900 mb-3">Complete Your Booking</h1>
            <p class="text-xl text-gray-600 mb-2">{{ $room->name }}</p>
            <p class="text-gray-500 flex items-center justify-center">
                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                </svg>
                {{ $room->location }}
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Property Info Sidebar -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden sticky top-8">
                    @if($room->images && count($room->images) > 0)
                    <div class="relative">
                        <img src="{{ str_contains($room->images[0], 'http') ? $room->images[0] : asset('storage/' . $room->images[0]) }}" 
                             alt="{{ $room->name }}" class="w-full h-48 object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                    </div>
                    @endif
                    
                    <div class="p-6">
                        <h3 class="font-semibold text-lg text-gray-900 mb-4">Property Details</h3>
                        <div class="space-y-3">
                            <div class="flex items-center text-gray-600">
                                <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                                <span>Up to {{ $room->max_guests }} guests</span>
                            </div>

                        </div>
                        
                        <!-- Pricing Summary -->
                        <div class="mt-6 p-4 bg-gray-50 rounded-xl">
                            <div class="flex justify-between items-center mb-3">
                                <span class="text-gray-600">Price per night:</span>
                                <span id="pricePerNight" class="font-semibold text-lg">{{ $settings['currency_symbol'] ?? '$' }}{{ number_format($room->getLowestPrice() > 0 ? $room->getLowestPrice() : 0, 0) }}</span>
                            </div>
                            <div class="flex justify-between items-center mb-3">
                                <span class="text-gray-600">Nights:</span>
                                <span id="nightsCount" class="font-medium">-</span>
                            </div>
                            <div class="border-t border-gray-200 pt-3 flex justify-between items-center">
                                <span class="font-semibold text-lg">Total:</span>
                                <span id="totalAmount" class="font-bold text-2xl text-blue-600">{{ $settings['currency_symbol'] ?? '$' }}0</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Booking Form -->
            <div class="lg:col-span-2">

                @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-6 py-4 rounded-xl mb-6">
                    <div class="flex items-center mb-2">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="font-medium">Please correct the following errors:</span>
                    </div>
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('bookings.store') }}" method="POST" class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                    @csrf
                    <input type="hidden" name="room_id" value="{{ $room->id }}">
                    <input type="hidden" name="booking_type" value="form">

                    <!-- Guest Information -->
                    <div class="p-8 border-b border-gray-100">
                        <div class="flex items-center mb-6">
                            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900">Guest Information</h3>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">Full Name *</label>
                                <input type="text" name="guest_name" value="{{ old('guest_name') }}" 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200" 
                                       placeholder="Enter your full name" required>
                            </div>
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">Email Address *</label>
                                <input type="email" name="guest_email" value="{{ old('guest_email') }}" 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200" 
                                       placeholder="your@email.com" required>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 gap-6">
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">Phone Number *</label>
                                <input type="tel" name="guest_phone" value="{{ old('guest_phone') }}" 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200" 
                                       placeholder="+1 (555) 123-4567" required>
                            </div>

                        </div>
                    </div>

                    <!-- Booking Details -->
                    <div class="p-8 border-b border-gray-100">
                        <div class="flex items-center mb-6">
                            <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center mr-3">
                                <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a4 4 0 118 0v4m-4 6v6m0 0v-3a2 2 0 00-2-2H9m3 5a2 2 0 01-2-2M9 9h6"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900">Booking Details</h3>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">Check-in Date *</label>
                                <input type="date" name="check_in" id="check_in" value="{{ old('check_in', request('check_in')) }}" 
                                       min="{{ date('Y-m-d') }}" 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200" required>
                            </div>
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">Check-out Date *</label>
                                <input type="date" name="check_out" id="check_out" value="{{ old('check_out', request('check_out')) }}" 
                                       min="{{ date('Y-m-d', strtotime('+1 day')) }}" 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200" required>
                            </div>
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">Number of Guests *</label>
                                <select name="guests" id="guest_count" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200" required>
                                    @if($room->pricing->count() > 0)
                                        @foreach($room->pricing->sortBy('guest_count') as $pricing)
                                        <option value="{{ $pricing->guest_count }}" {{ old('guests', request('guests')) == $pricing->guest_count ? 'selected' : '' }}>
                                            {{ $pricing->guest_count }} {{ $pricing->guest_count === 1 ? 'Guest' : 'Guests' }}
                                        </option>
                                        @endforeach
                                    @else
                                        @for($i = 1; $i <= $room->max_guests; $i++)
                                        <option value="{{ $i }}" {{ old('guests', request('guests')) == $i ? 'selected' : '' }}>
                                            {{ $i }} {{ $i === 1 ? 'Guest' : 'Guests' }}
                                        </option>
                                        @endfor
                                    @endif
                                </select>
                            </div>
                        </div>
                        
                        <div id="availability-status" class="mb-6 hidden">
                            <div id="availability-message" class="p-4 rounded-xl"></div>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-gray-700">Special Requests</label>
                            <textarea name="notes" rows="4" placeholder="Tell us about any special requirements, dietary restrictions, or requests..." 
                                      class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 resize-none">{{ old('notes') }}</textarea>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="p-8">
                        <button type="submit" id="submit-btn" class="w-full bg-gradient-to-r from-blue-600 to-blue-700 text-white py-4 px-6 rounded-xl font-semibold text-lg hover:from-blue-700 hover:to-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-300 transition-all duration-200 transform hover:scale-[1.02] disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none">
                            <span class="flex items-center justify-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                Complete Booking
                            </span>
                        </button>
                        
                        <p class="text-center text-sm text-gray-500 mt-4">
                            By clicking "Complete Booking", you agree to our terms and conditions.
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
const pricingData = {
    @if($room->pricing->count() > 0)
        @foreach($room->pricing as $pricing)
            {{ $pricing->guest_count }}: {{ $pricing->price_per_night }},
        @endforeach
    @endif
};

let currentPricePerNight = {{ $room->getLowestPrice() > 0 ? $room->getLowestPrice() : 0 }};

function checkAvailability() {
    const checkinDate = document.getElementById('check_in').value;
    const checkoutDate = document.getElementById('check_out').value;
    const statusDiv = document.getElementById('availability-status');
    const messageDiv = document.getElementById('availability-message');
    const submitBtn = document.getElementById('submit-btn');
    
    if (checkinDate && checkoutDate) {
        // Show loading state
        statusDiv.classList.remove('hidden');
        messageDiv.className = 'p-4 rounded-xl bg-blue-50 border border-blue-200 text-blue-700';
        messageDiv.innerHTML = '<div class="flex items-center"><svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Checking availability...</div>';
        
        fetch('{{ route('availability.check') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                room_id: {{ $room->id }},
                check_in: checkinDate,
                check_out: checkoutDate
            })
        })
        .then(response => {
            console.log('Response status:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('Response data:', data);
            if (data.available) {
                messageDiv.className = 'p-4 rounded-xl bg-green-50 border border-green-200 text-green-700';
                messageDiv.innerHTML = '<div class="flex items-center"><svg class="w-5 h-5 mr-2 text-green-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>' + data.message + '</div>';
                submitBtn.disabled = false;
            } else {
                messageDiv.className = 'p-4 rounded-xl bg-red-50 border border-red-200 text-red-700';
                messageDiv.innerHTML = '<div class="flex items-center"><svg class="w-5 h-5 mr-2 text-red-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>' + data.message + '</div>';
                submitBtn.disabled = true;
            }
        })
        .catch(error => {
            console.error('Availability check error:', error);
            messageDiv.className = 'p-4 rounded-xl bg-yellow-50 border border-yellow-200 text-yellow-700';
            messageDiv.innerHTML = '<div class="flex items-center"><svg class="w-5 h-5 mr-2 text-yellow-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>Unable to check availability. Please try again.</div>';
        });
    }
}

function calculateTotal() {
    const checkinDate = document.getElementById('check_in').value;
    const checkoutDate = document.getElementById('check_out').value;
    
    if (checkinDate && checkoutDate) {
        const checkin = new Date(checkinDate + 'T00:00:00');
        const checkout = new Date(checkoutDate + 'T00:00:00');
        
        if (isNaN(checkin.getTime()) || isNaN(checkout.getTime())) {
            document.getElementById('nightsCount').textContent = '-';
            document.getElementById('totalAmount').textContent = '{{ $settings['currency_symbol'] ?? '$' }}0';
            return;
        }
        
        const timeDiff = checkout.getTime() - checkin.getTime();
        const nights = Math.ceil(timeDiff / (1000 * 60 * 60 * 24));
        
        if (nights >= 1) {
            const total = nights * currentPricePerNight;
            document.getElementById('nightsCount').textContent = nights + (nights === 1 ? ' night' : ' nights');
            document.getElementById('totalAmount').textContent = '{{ $settings['currency_symbol'] ?? '$' }}' + total.toLocaleString();
            checkAvailability();
        } else if (nights > 0) {
            document.getElementById('nightsCount').textContent = 'Min 1 night required';
            document.getElementById('totalAmount').textContent = '{{ $settings['currency_symbol'] ?? '$' }}0';
            document.getElementById('availability-status').classList.add('hidden');
        } else {
            document.getElementById('nightsCount').textContent = 'Invalid dates';
            document.getElementById('totalAmount').textContent = '{{ $settings['currency_symbol'] ?? '$' }}0';
            document.getElementById('availability-status').classList.add('hidden');
        }
    } else {
        document.getElementById('nightsCount').textContent = '-';
        document.getElementById('totalAmount').textContent = '{{ $settings['currency_symbol'] ?? '$' }}0';
    }
}

document.getElementById('check_in').addEventListener('change', function() {
    const checkinDate = new Date(this.value);
    if (isNaN(checkinDate.getTime())) return;
    
    const checkoutDate = new Date(checkinDate);
    checkoutDate.setDate(checkoutDate.getDate() + 1);
    
    const checkoutInput = document.getElementById('check_out');
    const minCheckoutDate = checkoutDate.getFullYear() + '-' + String(checkoutDate.getMonth() + 1).padStart(2, '0') + '-' + String(checkoutDate.getDate()).padStart(2, '0');
    checkoutInput.min = minCheckoutDate;
    
    // Only auto-set checkout if it's empty or before minimum
    if (!checkoutInput.value || new Date(checkoutInput.value) < checkoutDate) {
        checkoutInput.value = minCheckoutDate;
    }
    
    calculateTotal();
});

document.getElementById('guest_count').addEventListener('change', function() {
    const selectedGuests = parseInt(this.value);
    if (pricingData[selectedGuests]) {
        currentPricePerNight = pricingData[selectedGuests];
        document.getElementById('pricePerNight').textContent = '{{ $settings['currency_symbol'] ?? '$' }}' + currentPricePerNight.toFixed(0);
    }
    calculateTotal();
});

document.getElementById('check_out').addEventListener('change', calculateTotal);

// Initialize dates and pricing
function initializeDates() {
    const checkinInput = document.getElementById('check_in');
    const checkoutInput = document.getElementById('check_out');
    
    // Set minimum dates (using local timezone)
    const today = new Date();
    const todayString = today.getFullYear() + '-' + String(today.getMonth() + 1).padStart(2, '0') + '-' + String(today.getDate()).padStart(2, '0');
    checkinInput.min = todayString;
    
    // Set default checkout minimum (1 day after today)
    const tomorrow = new Date(today);
    tomorrow.setDate(today.getDate() + 1);
    const tomorrowString = tomorrow.getFullYear() + '-' + String(tomorrow.getMonth() + 1).padStart(2, '0') + '-' + String(tomorrow.getDate()).padStart(2, '0');
    checkoutInput.min = tomorrowString;
    
    // Set default values if provided in URL
    const urlParams = new URLSearchParams(window.location.search);
    const urlCheckin = urlParams.get('check_in');
    const urlCheckout = urlParams.get('check_out');
    
    if (urlCheckin && urlCheckin !== '' && new Date(urlCheckin) >= today) {
        checkinInput.value = urlCheckin;
        
        // Update checkout minimum based on checkin
        const checkinDate = new Date(urlCheckin);
        const newMinCheckout = new Date(checkinDate);
        newMinCheckout.setDate(checkinDate.getDate() + 1);
        checkoutInput.min = newMinCheckout.toISOString().split('T')[0];
        
        if (urlCheckout && urlCheckout !== '' && new Date(urlCheckout) > newMinCheckout) {
            checkoutInput.value = urlCheckout;
        } else {
            checkoutInput.value = newMinCheckout.toISOString().split('T')[0];
        }
    } else {
        // Auto-select today for check-in if no URL param
        checkinInput.value = todayString;
        checkoutInput.value = tomorrowString;
    }
}

function initializePrice() {
    const selectedGuests = parseInt(document.getElementById('guest_count').value);
    if (pricingData[selectedGuests]) {
        currentPricePerNight = pricingData[selectedGuests];
        document.getElementById('pricePerNight').textContent = '{{ $settings['currency_symbol'] ?? '$' }}' + currentPricePerNight.toFixed(0);
    }
}

// Initialize everything
initializeDates();
initializePrice();
calculateTotal();
</script>


@endsection