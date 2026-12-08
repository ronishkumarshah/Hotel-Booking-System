@extends('admin.layouts.app')

@section('title', 'Room Availability Status')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Room Availability Status</h1>
        <div class="flex space-x-3">
            <div class="flex items-center space-x-2">
                <div class="w-4 h-4 bg-green-200 border border-green-400 rounded"></div>
                <span class="text-sm">Available</span>
            </div>
            <div class="flex items-center space-x-2">
                <div class="w-4 h-4 bg-orange-200 border border-orange-400 rounded"></div>
                <span class="text-sm">Booked</span>
            </div>
            <div class="flex items-center space-x-2">
                <div class="w-4 h-4 bg-red-200 border border-red-400 rounded"></div>
                <span class="text-sm">Unavailable</span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-6">
        @foreach($homestays as $homestay)
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-bold text-lg text-gray-800">{{ $homestay->name }}</h3>
                    <span class="px-3 py-1 text-xs rounded-full {{ $homestay->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ $homestay->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </div>
                
                <p class="text-gray-600 mb-4"><i class="fa fa-map-marker mr-1"></i>{{ $homestay->location }}</p>
                
                <!-- Current Status -->
                <div class="mb-4">
                    @php
                        $today = now()->format('Y-m-d');
                        $isBookedToday = $availabilityData[$homestay->id]['bookings']->where('check_in', '<=', $today)->where('check_out', '>', $today)->first();
                        $manualToday = $availabilityData[$homestay->id]['manual']->get($today);
                    @endphp
                    
                    <div class="flex items-center justify-between p-3 rounded-lg {{ $isBookedToday ? 'bg-orange-50 border border-orange-200' : ($manualToday && !$manualToday->is_available ? 'bg-red-50 border border-red-200' : 'bg-green-50 border border-green-200') }}">
                        <span class="font-semibold">Today's Status:</span>
                        @if($isBookedToday)
                            <span class="text-orange-800 font-medium">Booked - {{ $isBookedToday->guest_name }}</span>
                        @elseif($manualToday && !$manualToday->is_available)
                            <span class="text-red-800 font-medium">Unavailable</span>
                        @else
                            <span class="text-green-800 font-medium">Available</span>
                        @endif
                    </div>
                </div>
                
                <!-- Upcoming Bookings -->
                <div class="mb-4">
                    <h4 class="font-semibold text-sm text-gray-700 mb-2">Upcoming Bookings:</h4>
                    @php
                        $upcomingBookings = $availabilityData[$homestay->id]['bookings']->where('check_in', '>', $today)->take(3);
                    @endphp
                    
                    @if($upcomingBookings->count() > 0)
                        <div class="space-y-2">
                            @foreach($upcomingBookings as $booking)
                            <div class="flex justify-between items-center p-2 bg-orange-50 rounded text-sm">
                                <span class="font-medium">{{ $booking->guest_name }}</span>
                                <span class="text-gray-600">{{ $booking->check_in->format('M d') }} - {{ $booking->check_out->format('M d') }}</span>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-sm">No upcoming bookings</p>
                    @endif
                </div>
                
                <!-- Quick Stats -->
                <div class="grid grid-cols-3 gap-3 mb-4 text-center">
                    <div class="p-2 bg-gray-50 rounded">
                        <div class="text-lg font-bold text-gray-800">{{ $homestay->max_guests }}</div>
                        <div class="text-xs text-gray-600">Max Guests</div>
                    </div>
                    <div class="p-2 bg-gray-50 rounded">
                        <div class="text-lg font-bold text-gray-800">{{ $availabilityData[$homestay->id]['bookings']->count() }}</div>
                        <div class="text-xs text-gray-600">Bookings</div>
                    </div>
                    <div class="p-2 bg-gray-50 rounded">
                        <div class="text-lg font-bold text-gray-800">{{ $availabilityData[$homestay->id]['manual']->where('is_available', false)->count() }}</div>
                        <div class="text-xs text-gray-600">Blocked Days</div>
                    </div>
                </div>
                
                <button onclick="manageAvailability({{ $homestay->id }})" 
                        class="w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white px-4 py-3 rounded-lg hover:from-blue-700 hover:to-purple-700 font-semibold transition-all duration-200">
                    <i class="fa fa-calendar-alt mr-2"></i>Manage Calendar
                </button>
            </div>
        </div>
        @endforeach
    </div>
</div>

<script>
function manageAvailability(homestayId) {
    window.location.href = `/admin/rooms?manage=${homestayId}`;
}
</script>
@endsection

    <!-- Calendar View -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow mb-6">
        <div class="p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Calendar View</h2>
                <div class="flex items-center space-x-3">
                    <button onclick="previousMonth()" class="p-2 text-gray-600 hover:text-gray-900">
                        <i class="fa fa-chevron-left"></i>
                    </button>
                    <span id="currentMonth" class="text-lg font-medium"></span>
                    <button onclick="nextMonth()" class="p-2 text-gray-600 hover:text-gray-900">
                        <i class="fa fa-chevron-right"></i>
                    </button>
                </div>
            </div>
            
            <div id="calendar" class="grid grid-cols-7 gap-1">
                <p class="col-span-7 text-center text-gray-500 py-8">Select an room to view availability</p>
            </div>
            
            <div class="flex items-center justify-center space-x-6 mt-4 text-sm">
                <div class="flex items-center">
                    <div class="w-4 h-4 bg-green-200 border border-green-400 rounded mr-2"></div>
                    <span>Available</span>
                </div>
                <div class="flex items-center">
                    <div class="w-4 h-4 bg-red-200 border border-red-400 rounded mr-2"></div>
                    <span>Unavailable</span>
                </div>
                <div class="flex items-center">
                    <div class="w-4 h-4 bg-yellow-200 border border-yellow-400 rounded mr-2"></div>
                    <span>Booked</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Bookings List -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow">
        <div class="p-6">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Current Bookings</h2>
            <div id="bookingsList">
                <p class="text-gray-500">Select an room to view bookings</p>
            </div>
        </div>
    </div>
</div>

<!-- Date Modal -->
<div id="dateModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-md w-full">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Manage Availability</h3>
                    <button onclick="closeDateModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fa fa-times"></i>
                    </button>
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Date</label>
                    <input type="date" id="selectedDate" class="w-full px-3 py-2 border border-gray-300 rounded-lg" readonly>
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status</label>
                    <select id="dateStatus" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                        <option value="1">Available</option>
                        <option value="0">Unavailable</option>
                    </select>
                </div>
                
                <div class="flex justify-end space-x-3">
                    <button onclick="closeDateModal()" class="px-4 py-2 text-gray-600 border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</button>
                    <button onclick="updateSingleDate()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Update</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let currentDate = new Date();
let selectedHomestayId = null;

$(document).ready(function() {
    updateCalendar();
    
    $('#roomSelect').change(function() {
        selectedHomestayId = $(this).val();
        if (selectedHomestayId) {
            loadAvailability();
            loadBookings();
        } else {
            $('#calendar').html('<p class="col-span-7 text-center text-gray-500 py-8">Select an room to view availability</p>');
            $('#bookingsList').html('<p class="text-gray-500">Select an room to view bookings</p>');
        }
    });
});

function updateCalendar() {
    const monthNames = ["January", "February", "March", "April", "May", "June",
        "July", "August", "September", "October", "November", "December"];
    
    $('#currentMonth').text(monthNames[currentDate.getMonth()] + ' ' + currentDate.getFullYear());
    
    const firstDay = new Date(currentDate.getFullYear(), currentDate.getMonth(), 1);
    const startDate = new Date(firstDay);
    startDate.setDate(startDate.getDate() - firstDay.getDay());
    
    let calendarHTML = '';
    
    // Day headers
    const dayHeaders = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
    dayHeaders.forEach(day => {
        calendarHTML += `<div class="p-2 text-center font-semibold text-gray-600 border-b">${day}</div>`;
    });
    
    // Calendar days
    for (let i = 0; i < 42; i++) {
        const date = new Date(startDate);
        date.setDate(startDate.getDate() + i);
        
        const isCurrentMonth = date.getMonth() === currentDate.getMonth();
        const dateStr = date.getFullYear() + '-' + String(date.getMonth() + 1).padStart(2, '0') + '-' + String(date.getDate()).padStart(2, '0');
        
        let classes = 'p-2 h-12 border border-gray-200 cursor-pointer hover:bg-gray-50 relative';
        if (!isCurrentMonth) classes += ' text-gray-400 bg-gray-50';
        
        calendarHTML += `
            <div class="${classes}" data-date="${dateStr}" onclick="openDateModal('${dateStr}')">
                <div class="text-sm">${date.getDate()}</div>
                <div id="status-${dateStr}" class="absolute bottom-1 left-1 right-1 h-1 rounded"></div>
            </div>
        `;
    }
    
    $('#calendar').html(calendarHTML);
    
    if (selectedHomestayId) {
        loadAvailability();
    }
}

function loadAvailability() {
    if (!selectedHomestayId) return;
    
    const month = currentDate.getMonth() + 1;
    const year = currentDate.getFullYear();
    
    $.get(`/availability/calendar/${selectedHomestayId}?month=${month}&year=${year}`)
        .done(function(data) {
            Object.keys(data).forEach(date => {
                const statusElement = $(`#status-${date}`);
                if (data[date]) {
                    statusElement.addClass('bg-green-400');
                } else {
                    statusElement.addClass('bg-red-400');
                }
            });
        });
}

function loadBookings() {
    if (!selectedHomestayId) return;
    
    $.get(`/admin/bookings/data?homestay_id=${selectedHomestayId}`)
        .done(function(response) {
            let bookingsHTML = '';
            
            if (response.data && response.data.length > 0) {
                response.data.forEach(booking => {
                    const statusClass = {
                        'pending': 'bg-yellow-100 text-yellow-800',
                        'confirmed': 'bg-green-100 text-green-800',
                        'cancelled': 'bg-red-100 text-red-800',
                        'completed': 'bg-blue-100 text-blue-800'
                    }[booking.status] || 'bg-gray-100 text-gray-800';
                    
                    bookingsHTML += `
                        <div class="flex justify-between items-center p-3 border border-gray-200 rounded-lg mb-2">
                            <div>
                                <div class="font-medium">${booking.guest_name || 'WhatsApp Booking'}</div>
                                <div class="text-sm text-gray-600">${booking.check_in} to ${booking.check_out}</div>
                            </div>
                            <span class="px-2 py-1 text-xs rounded-full ${statusClass}">${booking.status}</span>
                        </div>
                    `;
                });
            } else {
                bookingsHTML = '<p class="text-gray-500">No bookings found</p>';
            }
            
            $('#bookingsList').html(bookingsHTML);
        });
}

function previousMonth() {
    currentDate.setMonth(currentDate.getMonth() - 1);
    updateCalendar();
}

function nextMonth() {
    currentDate.setMonth(currentDate.getMonth() + 1);
    updateCalendar();
}

function openDateModal(date) {
    if (!selectedHomestayId) {
        toastr.error('Please select an room first');
        return;
    }
    
    $('#selectedDate').val(date);
    $('#dateModal').removeClass('hidden');
}

function closeDateModal() {
    $('#dateModal').addClass('hidden');
}

function updateSingleDate() {
    const date = $('#selectedDate').val();
    const isAvailable = $('#dateStatus').val() === '1';
    
    $.ajax({
        url: `/admin/rooms/${selectedHomestayId}/availability`,
        method: 'POST',
        data: {
            date: date,
            is_available: isAvailable,
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            if (response.success) {
                toastr.success(response.message);
                closeDateModal();
                loadAvailability();
            } else {
                toastr.error(response.message);
            }
        },
        error: function() {
            toastr.error('An error occurred');
        }
    });
}
</script>
@endsection