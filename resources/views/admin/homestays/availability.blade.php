@extends('admin.layouts.app')

@section('title', 'Manage Availability - ' . $homestay->name)

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Manage Availability</h1>
            <p class="text-gray-600 dark:text-gray-400">{{ $homestay->name }}</p>
        </div>
        <a href="{{ route('admin.homestays.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg">
            <i class="fa fa-arrow-left mr-2"></i>Back to Apartments
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Calendar -->
        <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Availability Calendar</h2>
                <div class="flex items-center space-x-2">
                    <button onclick="previousMonth()" class="p-2 text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white">
                        <i class="fa fa-chevron-left"></i>
                    </button>
                    <span id="currentMonth" class="text-lg font-medium text-gray-900 dark:text-white"></span>
                    <button onclick="nextMonth()" class="p-2 text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white">
                        <i class="fa fa-chevron-right"></i>
                    </button>
                </div>
            </div>
            
            <div class="mb-4 flex items-center space-x-4 text-sm">
                <div class="flex items-center">
                    <div class="w-4 h-4 bg-green-200 border border-green-400 rounded mr-2"></div>
                    <span class="text-gray-600 dark:text-gray-400">Available</span>
                </div>
                <div class="flex items-center">
                    <div class="w-4 h-4 bg-red-200 border border-red-400 rounded mr-2"></div>
                    <span class="text-gray-600 dark:text-gray-400">Unavailable</span>
                </div>
                <div class="flex items-center">
                    <div class="w-4 h-4 bg-blue-200 border border-blue-400 rounded mr-2"></div>
                    <span class="text-gray-600 dark:text-gray-400">Booked</span>
                </div>
            </div>
            
            <div id="calendar" class="grid grid-cols-7 gap-1">
                <!-- Calendar will be generated here -->
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="space-y-6">
            <!-- Set Availability -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Set Availability</h3>
                <form id="availabilityForm">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Date</label>
                        <input type="date" id="availabilityDate" min="{{ date('Y-m-d') }}" 
                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" required>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status</label>
                        <select id="availabilityStatus" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                            <option value="1">Available</option>
                            <option value="0">Unavailable</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg">
                        Update Availability
                    </button>
                </form>
            </div>

            <!-- Bulk Actions -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Bulk Actions</h3>
                <form id="bulkForm">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Date Range</label>
                        <div class="grid grid-cols-1 gap-2">
                            <input type="date" id="bulkStartDate" min="{{ date('Y-m-d') }}" 
                                   class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" 
                                   placeholder="Start Date" required>
                            <input type="date" id="bulkEndDate" min="{{ date('Y-m-d') }}" 
                                   class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" 
                                   placeholder="End Date" required>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status</label>
                        <select id="bulkStatus" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                            <option value="1">Available</option>
                            <option value="0">Unavailable</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded-lg">
                        Apply to Range
                    </button>
                </form>
            </div>

            <!-- Current Bookings -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Current Bookings</h3>
                <div id="currentBookings" class="space-y-3">
                    <!-- Bookings will be loaded here -->
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let currentDate = new Date();
let homestayId = {{ $homestay->id }};
let availabilityData = {};
let bookingsData = {};

document.addEventListener('DOMContentLoaded', function() {
    loadCalendar();
    loadCurrentBookings();
    
    // Form submissions
    document.getElementById('availabilityForm').addEventListener('submit', function(e) {
        e.preventDefault();
        updateSingleAvailability();
    });
    
    document.getElementById('bulkForm').addEventListener('submit', function(e) {
        e.preventDefault();
        updateBulkAvailability();
    });
});

function loadCalendar() {
    const year = currentDate.getFullYear();
    const month = currentDate.getMonth();
    
    // Update month display
    document.getElementById('currentMonth').textContent = 
        currentDate.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
    
    // Load availability data
    fetch(`/admin/rooms/${homestayId}/availability?month=${month + 1}&year=${year}`)
        .then(response => response.json())
        .then(data => {
            availabilityData = data;
            renderCalendar();
        });
    
    // Load bookings data
    loadBookingsForMonth(year, month);
}

function loadBookingsForMonth(year, month) {
    const startDate = new Date(year, month, 1).toISOString().split('T')[0];
    const endDate = new Date(year, month + 1, 0).toISOString().split('T')[0];
    
    fetch(`/admin/bookings/data?homestay_id=${homestayId}&start_date=${startDate}&end_date=${endDate}`)
        .then(response => response.json())
        .then(data => {
            bookingsData = {};
            if (data.data) {
                data.data.forEach(booking => {
                    const checkIn = new Date(booking.check_in);
                    const checkOut = new Date(booking.check_out);
                    
                    for (let d = new Date(checkIn); d < checkOut; d.setDate(d.getDate() + 1)) {
                        const dateStr = d.toISOString().split('T')[0];
                        bookingsData[dateStr] = booking;
                    }
                });
            }
            renderCalendar();
        });
}

function renderCalendar() {
    const calendar = document.getElementById('calendar');
    calendar.innerHTML = '';
    
    const year = currentDate.getFullYear();
    const month = currentDate.getMonth();
    
    // Add day headers
    const dayHeaders = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
    dayHeaders.forEach(day => {
        const dayHeader = document.createElement('div');
        dayHeader.className = 'p-2 text-center text-sm font-medium text-gray-500 dark:text-gray-400';
        dayHeader.textContent = day;
        calendar.appendChild(dayHeader);
    });
    
    // Get first day of month and number of days
    const firstDay = new Date(year, month, 1).getDay();
    const daysInMonth = new Date(year, month + 1, 0).getDate();
    
    // Add empty cells for days before month starts
    for (let i = 0; i < firstDay; i++) {
        const emptyDay = document.createElement('div');
        emptyDay.className = 'p-2';
        calendar.appendChild(emptyDay);
    }
    
    // Add days of month
    for (let day = 1; day <= daysInMonth; day++) {
        const dateStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
        const dayElement = document.createElement('div');
        dayElement.className = 'p-2 text-center cursor-pointer border rounded hover:bg-gray-50 dark:hover:bg-gray-700';
        dayElement.textContent = day;
        
        // Determine status and styling
        const today = new Date().toISOString().split('T')[0];
        const isBooked = bookingsData[dateStr];
        const isAvailable = availabilityData[dateStr];
        const isPast = dateStr < today;
        
        if (isPast) {
            dayElement.className += ' text-gray-400 cursor-not-allowed';
        } else if (isBooked) {
            dayElement.className += ' bg-blue-200 border-blue-400 text-blue-800';
            dayElement.title = `Booked by ${isBooked.guest_name || 'Guest'}`;
        } else if (isAvailable === false) {
            dayElement.className += ' bg-red-200 border-red-400 text-red-800';
        } else {
            dayElement.className += ' bg-green-200 border-green-400 text-green-800';
        }
        
        if (!isPast && !isBooked) {
            dayElement.addEventListener('click', () => {
                document.getElementById('availabilityDate').value = dateStr;
                document.getElementById('availabilityStatus').value = isAvailable === false ? '0' : '1';
            });
        }
        
        calendar.appendChild(dayElement);
    }
}

function previousMonth() {
    currentDate.setMonth(currentDate.getMonth() - 1);
    loadCalendar();
}

function nextMonth() {
    currentDate.setMonth(currentDate.getMonth() + 1);
    loadCalendar();
}

function updateSingleAvailability() {
    const date = document.getElementById('availabilityDate').value;
    const isAvailable = document.getElementById('availabilityStatus').value === '1';
    
    fetch(`/admin/rooms/${homestayId}/availability`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            date: date,
            is_available: isAvailable
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            toastr.success(data.message);
            loadCalendar();
        } else {
            toastr.error(data.message || 'An error occurred');
        }
    });
}

function updateBulkAvailability() {
    const startDate = document.getElementById('bulkStartDate').value;
    const endDate = document.getElementById('bulkEndDate').value;
    const isAvailable = document.getElementById('bulkStatus').value === '1';
    
    if (startDate > endDate) {
        toastr.error('End date must be after start date');
        return;
    }
    
    const dates = [];
    const start = new Date(startDate);
    const end = new Date(endDate);
    
    for (let d = new Date(start); d <= end; d.setDate(d.getDate() + 1)) {
        dates.push(d.toISOString().split('T')[0]);
    }
    
    Promise.all(dates.map(date => 
        fetch(`/admin/rooms/${homestayId}/availability`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                date: date,
                is_available: isAvailable
            })
        })
    ))
    .then(() => {
        toastr.success(`Updated availability for ${dates.length} days`);
        loadCalendar();
        document.getElementById('bulkForm').reset();
    })
    .catch(() => {
        toastr.error('An error occurred while updating availability');
    });
}

function loadCurrentBookings() {
    const today = new Date().toISOString().split('T')[0];
    const futureDate = new Date();
    futureDate.setMonth(futureDate.getMonth() + 3);
    const endDate = futureDate.toISOString().split('T')[0];
    
    fetch(`/admin/bookings/data?homestay_id=${homestayId}&start_date=${today}&end_date=${endDate}`)
        .then(response => response.json())
        .then(data => {
            const container = document.getElementById('currentBookings');
            container.innerHTML = '';
            
            if (data.data && data.data.length > 0) {
                data.data.forEach(booking => {
                    const bookingElement = document.createElement('div');
                    bookingElement.className = 'p-3 bg-blue-50 dark:bg-blue-900/20 rounded-lg border border-blue-200 dark:border-blue-800';
                    bookingElement.innerHTML = `
                        <div class="text-sm font-medium text-blue-900 dark:text-blue-100">${booking.guest_name || 'WhatsApp Booking'}</div>
                        <div class="text-xs text-blue-700 dark:text-blue-300">${booking.check_in} to ${booking.check_out}</div>
                        <div class="text-xs text-blue-600 dark:text-blue-400">${booking.guests} guests • ${booking.status}</div>
                    `;
                    container.appendChild(bookingElement);
                });
            } else {
                container.innerHTML = '<p class="text-gray-500 dark:text-gray-400 text-sm">No upcoming bookings</p>';
            }
        });
}
</script>
@endsection