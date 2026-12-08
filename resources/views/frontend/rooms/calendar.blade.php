@extends('frontend.layout')

@section('title', 'Availability Calendar - ' . $homestay->name)

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-6xl mx-auto px-4">
        <!-- Header -->
        <div class="bg-white rounded-2xl shadow-lg p-6 mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">{{ $homestay->name }}</h1>
                    <p class="text-gray-600 mt-1">{{ $homestay->location }}</p>
                </div>
                <a href="{{ route('homestays.show', $homestay->slug) }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors">
                    Back to Property
                </a>
            </div>
        </div>

        <!-- Calendar Controls -->
        <div class="bg-white rounded-2xl shadow-lg p-6 mb-8">
            <div class="flex items-center justify-between mb-6">
                <button id="prevMonth" class="flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    Previous
                </button>
                
                <h2 id="currentMonth" class="text-2xl font-bold text-gray-900"></h2>
                
                <button id="nextMonth" class="flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors">
                    Next
                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </button>
            </div>

            <!-- Legend -->
            <div class="flex flex-wrap gap-4 mb-6 p-4 bg-gray-50 rounded-lg">
                <div class="flex items-center">
                    <div class="w-4 h-4 bg-green-500 rounded mr-2"></div>
                    <span class="text-sm">Available</span>
                </div>
                <div class="flex items-center">
                    <div class="w-4 h-4 bg-red-500 rounded mr-2"></div>
                    <span class="text-sm">Booked</span>
                </div>
                <div class="flex items-center">
                    <div class="w-4 h-4 bg-yellow-500 rounded mr-2"></div>
                    <span class="text-sm">Check-in</span>
                </div>
                <div class="flex items-center">
                    <div class="w-4 h-4 bg-orange-500 rounded mr-2"></div>
                    <span class="text-sm">Check-out</span>
                </div>
                <div class="flex items-center">
                    <div class="w-4 h-4 bg-gray-300 rounded mr-2"></div>
                    <span class="text-sm">Past Date</span>
                </div>
            </div>

            <!-- Calendar Grid -->
            <div class="calendar-container">
                <div class="grid grid-cols-7 gap-1 mb-2">
                    <div class="text-center font-semibold text-gray-700 py-2">Sun</div>
                    <div class="text-center font-semibold text-gray-700 py-2">Mon</div>
                    <div class="text-center font-semibold text-gray-700 py-2">Tue</div>
                    <div class="text-center font-semibold text-gray-700 py-2">Wed</div>
                    <div class="text-center font-semibold text-gray-700 py-2">Thu</div>
                    <div class="text-center font-semibold text-gray-700 py-2">Fri</div>
                    <div class="text-center font-semibold text-gray-700 py-2">Sat</div>
                </div>
                <div id="calendarGrid" class="grid grid-cols-7 gap-1">
                    <!-- Calendar days will be populated by JavaScript -->
                </div>
            </div>
        </div>

        <!-- Booking Details Modal -->
        <div id="bookingModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
            <div class="flex items-center justify-center min-h-screen p-4">
                <div class="bg-white rounded-2xl shadow-xl max-w-md w-full p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-xl font-bold text-gray-900">Booking Details</h3>
                        <button id="closeModal" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    <div id="modalContent">
                        <!-- Booking details will be populated by JavaScript -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let currentDate = new Date();
let homestayId = {{ $homestay->id }};
let bookingsData = {};
let availabilityData = {};

function loadCalendar() {
    const year = currentDate.getFullYear();
    const month = currentDate.getMonth() + 1;
    
    fetch(`/availability/calendar/${homestayId}?month=${month}&year=${year}`)
        .then(response => response.json())
        .then(data => {
            bookingsData = data.bookings || {};
            availabilityData = data.availability || {};
            renderCalendar(data);
        })
        .catch(error => console.error('Error:', error));
}

function renderCalendar(data) {
    const monthNames = ["January", "February", "March", "April", "May", "June",
        "July", "August", "September", "October", "November", "December"];
    
    document.getElementById('currentMonth').textContent = 
        `${monthNames[currentDate.getMonth()]} ${currentDate.getFullYear()}`;

    const firstDay = new Date(currentDate.getFullYear(), currentDate.getMonth(), 1);
    const startDate = new Date(firstDay);
    startDate.setDate(startDate.getDate() - firstDay.getDay());

    const calendarGrid = document.getElementById('calendarGrid');
    calendarGrid.innerHTML = '';

    const today = new Date();
    today.setHours(0, 0, 0, 0);

    for (let i = 0; i < 42; i++) {
        const date = new Date(startDate);
        date.setDate(startDate.getDate() + i);
        
        const dateStr = date.toISOString().split('T')[0];
        const dayElement = createDayElement(date, dateStr, today);
        
        calendarGrid.appendChild(dayElement);
    }
}

function createDayElement(date, dateStr, today) {
    const dayDiv = document.createElement('div');
    const isCurrentMonth = date.getMonth() === currentDate.getMonth();
    const isPast = date < today;
    const booking = bookingsData[dateStr];
    const availability = availabilityData[dateStr];

    let classes = 'h-12 flex items-center justify-center rounded-lg transition-opacity relative';
    
    if (isPast) {
        classes += ' bg-gray-300 text-gray-500';
    } else if (!isCurrentMonth) {
        classes += ' bg-gray-100 text-gray-400';
    } else if (booking) {
        // Booked dates - UNAVAILABLE
        if (booking.is_checkin) {
            classes += ' bg-yellow-500 text-white cursor-pointer hover:opacity-80';
        } else if (booking.is_checkout) {
            classes += ' bg-orange-500 text-white cursor-pointer hover:opacity-80';
        } else {
            classes += ' bg-red-500 text-white cursor-pointer hover:opacity-80';
        }
        dayDiv.onclick = () => showBookingDetails(booking);
        dayDiv.title = 'Unavailable - Booked';
    } else {
        // Available dates - AVAILABLE
        classes += ' bg-green-500 text-white cursor-pointer hover:opacity-90';
        dayDiv.title = 'Available for booking';
    }

    dayDiv.className = classes;
    dayDiv.textContent = date.getDate();
    
    // Add availability indicator
    if (isCurrentMonth && !isPast) {
        const indicator = document.createElement('div');
        indicator.className = 'absolute top-0 right-0 w-2 h-2 rounded-full';
        indicator.className += booking ? ' bg-red-700' : ' bg-green-700';
        dayDiv.appendChild(indicator);
    }
    
    return dayDiv;
}

function showBookingDetails(booking) {
    const content = document.getElementById('modalContent');
    
    content.innerHTML = `
        <div class="space-y-4">
            <div class="bg-blue-50 p-4 rounded-lg">
                <h4 class="font-semibold text-blue-900">Booking #${booking.id}</h4>
                <p class="text-blue-700">Status: ${booking.status}</p>
            </div>
            <div>
                <h5 class="font-semibold text-gray-900 mb-2">Guest: ${booking.guest_name}</h5>
                <p>Check-in: ${booking.check_in}</p>
                <p>Check-out: ${booking.check_out}</p>
                <p>Guests: ${booking.guests}</p>
                <p>Total: {{ $settings['currency_symbol'] ?? '$' }}${booking.total_amount}</p>
            </div>
        </div>
    `;
    document.getElementById('bookingModal').classList.remove('hidden');
}

document.getElementById('prevMonth').onclick = () => {
    currentDate.setMonth(currentDate.getMonth() - 1);
    loadCalendar();
};

document.getElementById('nextMonth').onclick = () => {
    currentDate.setMonth(currentDate.getMonth() + 1);
    loadCalendar();
};

document.getElementById('closeModal').onclick = () => {
    document.getElementById('bookingModal').classList.add('hidden');
};

loadCalendar();
</script>
@endsection