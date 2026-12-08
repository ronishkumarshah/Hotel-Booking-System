@extends('admin.layouts.app')

@section('title', 'Bookings - ' . \App\Models\Setting::get('site_name', 'Homestay Admin'))
@section('page-title', 'Bookings')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
.select2-container--default .select2-selection--single {
    height: 48px;
    border: 1px solid #d1d5db;
    border-radius: 0.75rem;
    padding: 0 16px;
    display: flex;
    align-items: center;
}
.select2-container--default .select2-selection--single .select2-selection__rendered {
    padding: 0;
    line-height: 48px;
    color: #374151;
}
.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 46px;
    right: 16px;
}
.select2-container--default.select2-container--focus .select2-selection--single {
    border-color: #3b82f6;
    box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.5);
}
.select2-dropdown {
    border: 1px solid #d1d5db;
    border-radius: 0.75rem;
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
}
.select2-container--default .select2-results__option--highlighted[aria-selected] {
    background-color: #3b82f6;
}
.dark .select2-container--default .select2-selection--single {
    background-color: #374151;
    border-color: #4b5563;
    color: #f9fafb;
}
.dark .select2-container--default .select2-selection--single .select2-selection__rendered {
    color: #f9fafb;
}
.dark .select2-dropdown {
    background-color: #374151;
    border-color: #4b5563;
}
.dark .select2-container--default .select2-results__option {
    background-color: #374151;
    color: #f9fafb;
}
.dark .select2-container--default .select2-results__option--highlighted[aria-selected] {
    background-color: #3b82f6;
}
</style>
@endpush

@section('content')
<div class="p-6">
    <!-- Booking Analytics -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 dark:bg-blue-900">
                    <i class="fa fa-calendar text-blue-600 dark:text-blue-400"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Bookings</p>
                    <p class="text-2xl font-semibold text-gray-900 dark:text-white" id="totalBookings">-</p>
                </div>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 dark:bg-green-900">
                    <i class="fa fa-whatsapp text-green-600 dark:text-green-400"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">WhatsApp Bookings</p>
                    <p class="text-2xl font-semibold text-gray-900 dark:text-white" id="whatsappBookings">-</p>
                    <p class="text-xs text-green-600" id="whatsappPercentage">-</p>
                </div>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 dark:bg-purple-900">
                    <i class="fa fa-desktop text-purple-600 dark:text-purple-400"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Form Bookings</p>
                    <p class="text-2xl font-semibold text-gray-900 dark:text-white" id="formBookings">-</p>
                    <p class="text-xs text-purple-600" id="formPercentage">-</p>
                </div>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 dark:bg-yellow-900">
                    <i class="fa fa-line-chart text-yellow-600 dark:text-yellow-400"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Effectiveness</p>
                    <p class="text-lg font-semibold text-gray-900 dark:text-white" id="effectiveness">-</p>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow">
        <div class="p-4 border-b border-gray-200 dark:border-gray-700">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-medium text-gray-900 dark:text-white">Manage Bookings</h3>
            </div>
            
            <!-- Filters -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                <select id="statusFilter" class="px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white">
                    <option value="">All Status</option>
                    <option value="pending">Pending</option>
                    <option value="confirmed">Confirmed</option>
                    <option value="cancelled">Cancelled</option>
                    <option value="completed">Completed</option>
                </select>
                <select id="typeFilter" class="px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white">
                    <option value="">All Types</option>
                    <option value="form">Form Booking</option>
                    <option value="whatsapp">WhatsApp Booking</option>
                </select>
                <input type="date" id="dateFilter" class="px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white" placeholder="Filter by date">
                <button onclick="clearFilters()" class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg">
                    Clear Filters
                </button>
            </div>
            
            <!-- Bulk Actions -->
            <div class="flex items-center gap-4 mb-4">
                <select id="bulkAction" class="px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white">
                    <option value="">Bulk Actions</option>
                    <option value="confirm">Confirm Selected</option>
                    <option value="cancel">Cancel Selected</option>
                    <option value="complete">Complete Selected</option>
                    <option value="delete">Delete Selected</option>
                </select>
                <button onclick="applyBulkAction()" class="px-4 py-2 bg-orange-600 hover:bg-orange-700 text-white rounded-lg">
                    Apply
                </button>
            </div>
        </div>
        
        <div class="p-4">
            <table id="bookingsTable" class="w-full">
                <thead>
                    <tr>
                        <th><input type="checkbox" id="selectAll" class="rounded"></th>
                        <th>Room</th>
                        <th>Type</th>
                        <th>Guest</th>
                        <th>Dates</th>
                        <th>Guests</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Modal -->
<div id="bookingModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg w-full max-w-4xl max-h-[90vh] overflow-y-auto">
            <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                <h4 class="text-lg font-medium text-gray-900 dark:text-white" id="modalTitle">Add Booking</h4>
            </div>
            
            <form id="bookingForm">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 p-6">
                    <!-- Property Info Sidebar -->
                    <div class="lg:col-span-1">
                        <div class="bg-gray-50 dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-700 p-6 shadow-sm">
                            <div class="flex items-center mb-6">
                                <div class="w-2 h-8 bg-blue-500 rounded-full mr-3"></div>
                                <h4 class="font-semibold text-gray-900 dark:text-white text-lg">Booking Summary</h4>
                            </div>
                            
                            <!-- Apartment Info -->
                            <div class="bg-white dark:bg-gray-800 rounded-lg p-4 mb-6 border border-gray-100 dark:border-gray-700">
                                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-2 block">Selected Room</label>
                                <span id="selected_room" class="font-medium text-gray-900 dark:text-white text-sm">No room selected</span>
                            </div>
                            
                            <!-- Pricing Details -->
                            <div class="space-y-3 mb-6">
                                <div class="flex justify-between items-center py-2">
                                    <span class="text-sm text-gray-600 dark:text-gray-400">Price per night</span>
                                    <span id="admin_price_per_night" class="font-semibold text-gray-900 dark:text-white">$0</span>
                                </div>
                                
                                <div class="flex justify-between items-center py-2">
                                    <span class="text-sm text-gray-600 dark:text-gray-400">Duration</span>
                                    <span id="admin_nights_count" class="font-semibold text-gray-900 dark:text-white">0 nights</span>
                                </div>
                                
                                <div class="flex justify-between items-center py-2">
                                    <span class="text-sm text-gray-600 dark:text-gray-400">Guests</span>
                                    <span id="admin_guest_count" class="font-semibold text-gray-900 dark:text-white">0</span>
                                </div>
                            </div>
                            
                            <!-- Total Amount -->
                            <div class="bg-white dark:bg-gray-800 rounded-lg p-4 border border-gray-100 dark:border-gray-700">
                                <div class="flex justify-between items-center mb-2">
                                    <span class="font-semibold text-gray-900 dark:text-white">Total Amount</span>
                                    <span id="admin_total_amount" class="font-bold text-2xl text-blue-600 dark:text-blue-400">$0</span>
                                </div>
                                <div class="text-xs text-gray-500 dark:text-gray-400">
                                    <span id="admin_calculation_breakdown">Select room and dates</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Form Fields -->
                    <div class="lg:col-span-2 space-y-6">
                        <!-- Apartment and Booking Type Selection -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Room *</label>
                                <select name="room_id" id="room_id" class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" required>
                                    <option value="">Select Room</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Booking Type *</label>
                                <select name="booking_type" id="booking_type" class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" required>
                                    <option value="form">Form Booking</option>
                                    <option value="whatsapp">WhatsApp Booking</option>
                                </select>
                            </div>
                        </div>
                        
                        <!-- Guest Information -->
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Guest Information</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Full Name *</label>
                                    <input type="text" name="guest_name" id="guest_name" class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" required>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Email Address *</label>
                                    <input type="email" name="guest_email" id="guest_email" class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" required>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Phone Number *</label>
                                    <input type="tel" name="guest_phone" id="guest_phone" class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" required>
                                </div>
                                <div id="whatsapp_field" class="hidden">
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">WhatsApp Number *</label>
                                    <input type="tel" name="whatsapp_number" id="whatsapp_number" class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                                </div>
                            </div>
                        </div>
                        
                        <!-- Booking Details -->
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Booking Details</h3>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Check-in Date *</label>
                                    <input type="date" name="check_in" id="check_in" class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" required>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Check-out Date *</label>
                                    <input type="date" name="check_out" id="check_out" class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" required>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Number of Guests *</label>
                                    <select name="guests" id="guests" class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" required>
                                        <option value="">Select guests</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div id="availability-status" class="mb-6 hidden">
                                <div id="availability-message" class="p-4 rounded-xl"></div>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status</label>
                                <select name="status" id="status" class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" required>
                                    <option value="pending">Pending</option>
                                    <option value="confirmed">Confirmed</option>
                                    <option value="cancelled">Cancelled</option>
                                    <option value="completed">Completed</option>
                                </select>
                            </div>
                        </div>
                        
                        <!-- Special Requests -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Special Requests</label>
                            <textarea name="notes" id="notes" rows="4" class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white resize-none"></textarea>
                        </div>
                    </div>
                </div>
                
                <div class="p-4 border-t border-gray-200 dark:border-gray-700 flex justify-end space-x-2">
                    <button type="button" onclick="closeModal()" class="px-6 py-3 text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white rounded-xl">
                        Cancel
                    </button>
                    <button type="submit" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl transition-colors">
                        <span id="submitButtonText">Complete Booking</span>
                        <span id="bookingSummaryInButton" class="ml-2 text-sm opacity-75"></span>
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
let table;
let editingId = null;
let homestays = [];
let currentPricePerNight = 0;
const CURRENCY_SYMBOL = '{{ \App\Models\Setting::get('currency_symbol') ?? '$' }}';
const MIN_NIGHTS = 3;

$(document).ready(function() {
    $('.nationality-select').select2({
        placeholder: 'Search and select nationality',
        allowClear: true,
        width: '100%',
        dropdownParent: $('#bookingModal')
    });
    
    loadHomestays();
    loadAnalytics();
    
    table = $('#bookingsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route("admin.bookings.data") }}',
            data: function(d) {
                d.status = $('#statusFilter').val();
                d.booking_type = $('#typeFilter').val();
                d.date = $('#dateFilter').val();
            }
        },
        columns: [
            {data: 'checkbox', name: 'checkbox', orderable: false, searchable: false},
            {data: 'homestay_name', name: 'homestay.name'},
            {data: 'booking_type', name: 'booking_type'},
            {data: 'guest_info', name: 'guest_name'},
            {data: 'dates', name: 'check_in'},
            {data: 'guests', name: 'guests'},
            {data: 'amount', name: 'total_amount'},
            {data: 'status', name: 'status'},
            {data: 'actions', name: 'actions', orderable: false, searchable: false}
        ]
    });
    
    // Event handlers
    $(document).on('change', '#room_id', function() {
        const selectedHomestay = homestays.find(h => h.id == this.value);
        
        if (selectedHomestay) {
            $('#selected_room').text(selectedHomestay.name);
            
            const guestsSelect = $('#guests');
            guestsSelect.find('option:not(:first)').remove();
            
            if (selectedHomestay.pricing && selectedHomestay.pricing.length > 0) {
                selectedHomestay.pricing.forEach(pricing => {
                    guestsSelect.append(`<option value="${pricing.guest_count}">${pricing.guest_count} Guests</option>`);
                });
                guestsSelect.val(selectedHomestay.pricing[0].guest_count);
                currentPricePerNight = selectedHomestay.pricing[0].price_per_night;
            } else {
                for (let i = 1; i <= selectedHomestay.max_guests; i++) {
                    guestsSelect.append(`<option value="${i}">${i} Guests</option>`);
                }
                guestsSelect.val(1);
                currentPricePerNight = selectedHomestay.price_per_night || 0;
            }
            
            calculateTotal();
            checkAvailability();
        }
    });
    
    $(document).on('change', '#check_in', function() {
        const checkinDate = new Date(this.value);
        if (!isNaN(checkinDate.getTime())) {
            const checkoutDate = new Date(checkinDate);
            checkoutDate.setDate(checkoutDate.getDate() + 3);
            const minCheckoutDate = checkoutDate.toISOString().split('T')[0];
            
            $('#check_out').attr('min', minCheckoutDate);
            if (!$('#check_out').val() || new Date($('#check_out').val()) < checkoutDate) {
                $('#check_out').val(minCheckoutDate);
            }
        }
        calculateTotal();
        checkAvailability();
    });
    
    $(document).on('change', '#check_out', function() {
        calculateTotal();
        checkAvailability();
    });
    
    $(document).on('change', '#guests', function() {
        const selectedHomestay = homestays.find(h => h.id == $('#room_id').val());
        if (selectedHomestay && selectedHomestay.pricing) {
            const selectedGuests = parseInt(this.value);
            const pricing = selectedHomestay.pricing.find(p => p.guest_count == selectedGuests);
            if (pricing) {
                currentPricePerNight = pricing.price_per_night;
            }
        }
        calculateTotal();
    });
    
    $(document).on('change', '#booking_type', function() {
        const bookingType = $(this).val();
        const phoneField = $('#guest_phone').closest('div');
        const whatsappField = $('#whatsapp_field');
        const whatsappInput = $('#whatsapp_number');
        const phoneInput = $('#guest_phone');
        
        if (bookingType === 'whatsapp') {
            phoneField.addClass('hidden');
            phoneInput.removeAttr('required');
            whatsappField.removeClass('hidden');
            whatsappInput.attr('required', true);
        } else {
            phoneField.removeClass('hidden');
            phoneInput.attr('required', true);
            whatsappField.addClass('hidden');
            whatsappInput.removeAttr('required');
        }
    });
    
    $('#bookingForm').on('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const url = editingId ? `/admin/bookings/${editingId}` : '/admin/bookings';
        
        if (editingId) {
            formData.append('_method', 'PUT');
        }
        
        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            success: function(response) {
                toastr.success(response.message);
                closeModal();
                table.ajax.reload();
                loadAnalytics();
                editingId = null;
            },
            error: function(xhr) {
                if (xhr.responseJSON?.errors) {
                    Object.keys(xhr.responseJSON.errors).forEach(key => {
                        toastr.error(xhr.responseJSON.errors[key][0]);
                    });
                } else {
                    toastr.error('An error occurred while saving the booking.');
                }
            }
        });
    });
    
    $('#statusFilter, #typeFilter, #dateFilter').on('change', function() {
        table.ajax.reload();
    });
    
    $('#selectAll').on('change', function() {
        $('.booking-checkbox').prop('checked', this.checked);
    });
});

function loadHomestays() {
    $.get('/admin/bookings/rooms-with-pricing')
        .done(function(data) {
            homestays = data;
            const select = $('#room_id');
            select.find('option:not(:first)').remove();
            
            if (data && data.length > 0) {
                data.forEach(homestay => {
                    const priceDisplay = homestay.price_per_night ? `${CURRENCY_SYMBOL}${homestay.price_per_night}/night` : 'Price on request';
                    select.append(`<option value="${homestay.id}">${homestay.name} - ${priceDisplay}</option>`);
                });
            } else {
                select.append('<option value="" disabled>No rooms available</option>');
                toastr.warning('No rooms found. Please add rooms first.');
            }
        })
        .fail(function() {
            toastr.error('Failed to load rooms. Please refresh the page.');
        });
}

function loadAnalytics() {
    $.get('/admin/bookings/analytics', function(data) {
        $('#totalBookings').text(data.total_bookings);
        $('#whatsappBookings').text(data.whatsapp_bookings);
        $('#formBookings').text(data.form_bookings);
        $('#whatsappPercentage').text(data.whatsapp_percentage + '%');
        $('#formPercentage').text(data.form_percentage + '%');
        
        let effectiveness = 'Equal';
        if (data.whatsapp_percentage > data.form_percentage) {
            effectiveness = 'WhatsApp Leading';
        } else if (data.form_percentage > data.whatsapp_percentage) {
            effectiveness = 'Form Leading';
        }
        $('#effectiveness').text(effectiveness);
    });
}

function calculateTotal() {
    const checkinDate = $('#check_in').val();
    const checkoutDate = $('#check_out').val();
    const guestCount = $('#guests').val() || 0;
    
    $('#admin_price_per_night').text(CURRENCY_SYMBOL + currentPricePerNight);
    $('#admin_guest_count').text(guestCount + (guestCount == 1 ? ' guest' : ' guests'));
    
    if (checkinDate && checkoutDate) {
        const checkin = new Date(checkinDate);
        const checkout = new Date(checkoutDate);
        
        if (!isNaN(checkin.getTime()) && !isNaN(checkout.getTime()) && checkout > checkin) {
            const timeDiff = checkout.getTime() - checkin.getTime();
            const nights = Math.ceil(timeDiff / (1000 * 60 * 60 * 24));
            
            if (nights > 0) {
                $('#admin_nights_count').text(`${nights} nights`);
                
                if (currentPricePerNight > 0) {
                    const total = nights * currentPricePerNight;
                    $('#admin_total_amount').text(CURRENCY_SYMBOL + total);
                    $('#admin_calculation_breakdown').text(`${nights} nights × ${CURRENCY_SYMBOL}${currentPricePerNight} per night`);
                    $('#bookingSummaryInButton').text(`(${nights} nights × ${CURRENCY_SYMBOL}${currentPricePerNight} = ${CURRENCY_SYMBOL}${total})`);
                } else {
                    $('#admin_total_amount').text(CURRENCY_SYMBOL + '0');
                    $('#admin_calculation_breakdown').text('Select room to see pricing');
                    $('#bookingSummaryInButton').text('');
                }
            } else {
                $('#admin_nights_count').text('Invalid dates');
                $('#admin_total_amount').text(CURRENCY_SYMBOL + '0');
                $('#admin_calculation_breakdown').text('Check-out must be after check-in');
                $('#bookingSummaryInButton').text('');
            }
        } else {
            $('#admin_nights_count').text('Invalid dates');
            $('#admin_total_amount').text(CURRENCY_SYMBOL + '0');
            $('#admin_calculation_breakdown').text('Check-out must be after check-in');
            $('#bookingSummaryInButton').text('');
        }
    } else {
        $('#admin_nights_count').text('0 nights');
        $('#admin_total_amount').text(CURRENCY_SYMBOL + '0');
        $('#admin_calculation_breakdown').text('Select check-in and check-out dates');
        $('#bookingSummaryInButton').text('');
    }
}

function initializeDateFields() {
    const today = new Date();
    const todayStr = today.toISOString().split('T')[0];
    const threeDaysLater = new Date(today);
    threeDaysLater.setDate(today.getDate() + 3);
    const threeDaysLaterStr = threeDaysLater.toISOString().split('T')[0];
    
    $('#check_in').attr('min', todayStr);
    $('#check_out').attr('min', threeDaysLaterStr);
    
    if (!editingId) {
        $('#check_in').val(todayStr);
        $('#check_out').val(threeDaysLaterStr);
        calculateTotal();
    }
}

function openModal() {
    $('#modalTitle').text('Add Booking');
    $('#submitButtonText').text('Complete Booking');
    $('#bookingForm')[0].reset();
    $('#nationality').val(null).trigger('change');
    $('#status').val('pending');
    editingId = null;
    resetBookingSummary();
    initializeDateFields();
    $('#bookingModal').removeClass('hidden');
}

function resetBookingSummary() {
    $('#selected_room').text('No room selected');
    $('#admin_price_per_night').text(CURRENCY_SYMBOL + '0');
    $('#admin_nights_count').text('0 nights');
    $('#admin_guest_count').text('0');
    $('#admin_total_amount').text(CURRENCY_SYMBOL + '0');
    $('#admin_calculation_breakdown').text('Select room and dates');
    $('#bookingSummaryInButton').text('');
    $('#booking_status_indicator').addClass('hidden');
    $('#guests').find('option:not(:first)').remove();
    currentPricePerNight = 0;
}

function closeModal() {
    $('#bookingModal').addClass('hidden');
    $('#availability-status').addClass('hidden');
    $('#check_in, #check_out').removeClass('border-yellow-500 border-red-500');
    editingId = null;
}

function editBooking(id) {
    editingId = id;
    $('#modalTitle').text('Edit Booking');
    $('#submitButtonText').text('Update Booking');
    
    $.get(`/admin/bookings/${id}`, function(booking) {
        console.log('Booking data:', booking); // Debug log
        
        $('#room_id').val(booking.room_id).trigger('change');
        $('#booking_type').val(booking.booking_type).trigger('change');
        $('#guest_name').val(booking.guest_name);
        $('#guest_email').val(booking.guest_email);
        $('#guest_phone').val(booking.guest_phone);
        $('#whatsapp_number').val(booking.whatsapp_number || '');
        
        // Set dates with debug logging
        console.log('Setting check_in:', booking.check_in);
        console.log('Setting check_out:', booking.check_out);
        $('#check_in').val(booking.check_in);
        $('#check_out').val(booking.check_out);
        
        $('#guests').val(booking.guests);
        $('#status').val(booking.status);
        $('#notes').val(booking.notes);
        
        if (booking.room) {
            $('#selected_room').text(booking.room.name);
            
            // Find the homestay in our loaded data to get pricing
            const homestayData = homestays.find(h => h.id == booking.room_id);
            if (homestayData) {
                if (homestayData.pricing && homestayData.pricing.length > 0) {
                    const pricing = homestayData.pricing.find(p => p.guest_count == booking.guests);
                    currentPricePerNight = pricing ? pricing.price_per_night : homestayData.pricing[0].price_per_night;
                } else {
                    currentPricePerNight = homestayData.price_per_night || 0;
                }
            } else {
                currentPricePerNight = booking.room.price_per_night || 0;
            }
        }
        
        setTimeout(() => {
            calculateTotal();
            checkAvailability();
        }, 1000);
        $('#bookingModal').removeClass('hidden');
    }).fail(function() {
        toastr.error('Failed to load booking data.');
    });
}

function deleteBooking(id) {
    if (confirm('Are you sure you want to delete this booking?')) {
        $.ajax({
            url: `/admin/bookings/${id}`,
            type: 'DELETE',
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            success: function(response) {
                toastr.success(response.message);
                table.ajax.reload();
                loadAnalytics();
            }
        });
    }
}

function clearFilters() {
    $('#statusFilter, #typeFilter, #dateFilter').val('');
    table.ajax.reload();
}

function checkAvailability() {
    const roomId = $('#room_id').val();
    const checkIn = $('#check_in').val();
    const checkOut = $('#check_out').val();
    const statusDiv = $('#availability-status');
    const messageDiv = $('#availability-message');
    
    if (roomId && checkIn && checkOut) {
        statusDiv.removeClass('hidden');
        messageDiv.removeClass().addClass('p-4 rounded-xl bg-blue-50 border border-blue-200 text-blue-700 dark:bg-blue-900 dark:border-blue-700 dark:text-blue-300');
        messageDiv.html('<div class="flex items-center"><svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Checking availability...</div>');
        
        $.ajax({
            url: '/admin/bookings/check-availability',
            type: 'POST',
            data: {
                room_id: roomId,
                check_in: checkIn,
                check_out: checkOut,
                booking_id: editingId,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.available) {
                    messageDiv.removeClass().addClass('p-4 rounded-xl bg-green-50 border border-green-200 text-green-700 dark:bg-green-900 dark:border-green-700 dark:text-green-300');
                    messageDiv.html('<div class="flex items-center"><svg class="w-5 h-5 mr-2 text-green-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>Room is available for selected dates</div>');
                    $('#check_in, #check_out').removeClass('border-yellow-500 border-red-500');
                } else {
                    messageDiv.removeClass().addClass('p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 dark:bg-red-900 dark:border-red-700 dark:text-red-300');
                    let conflictHtml = '<div class="flex items-start"><svg class="w-5 h-5 mr-2 text-red-600 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg><div><strong>Room is already booked for overlapping dates:</strong><ul class="mt-2 space-y-1">';
                    response.conflicts.forEach(conflict => {
                        conflictHtml += `<li>• ${conflict.guest_name || 'WhatsApp Booking'} (${conflict.check_in} to ${conflict.check_out}) - ${conflict.status}</li>`;
                    });
                    conflictHtml += '</ul></div></div>';
                    messageDiv.html(conflictHtml);
                    $('#check_in, #check_out').addClass('border-red-500');
                }
            },
            error: function() {
                messageDiv.removeClass().addClass('p-4 rounded-xl bg-yellow-50 border border-yellow-200 text-yellow-700 dark:bg-yellow-900 dark:border-yellow-700 dark:text-yellow-300');
                messageDiv.html('<div class="flex items-center"><svg class="w-5 h-5 mr-2 text-yellow-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>Unable to check availability. Please try again.</div>');
            }
        });
    } else {
        statusDiv.addClass('hidden');
    }
}

function applyBulkAction() {
    const action = $('#bulkAction').val();
    const selected = $('.booking-checkbox:checked').map(function() {
        return $(this).val();
    }).get();
    
    if (!action || selected.length === 0) {
        toastr.warning('Please select an action and at least one booking.');
        return;
    }
    
    if (confirm(`Are you sure you want to ${action} ${selected.length} booking(s)?`)) {
        $.ajax({
            url: '/admin/bookings/bulk-action',
            type: 'POST',
            data: {
                action: action,
                ids: selected,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                toastr.success(response.message);
                table.ajax.reload();
                loadAnalytics();
                $('#bulkAction').val('');
                $('#selectAll').prop('checked', false);
            },
            error: function(xhr) {
                toastr.error('An error occurred while processing the request.');
            }
        });
    }
}
</script>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
@endpush

@endsection