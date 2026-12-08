// Booking form functionality
let currentPricePerNight = 0;
let editingId = null;
const CURRENCY_SYMBOL = '$';
const MIN_NIGHTS = 3;

function getSelectedHomestay() {
    return homestays.find(h => h.id == $('#homestay_id').val());
}

function calculateNights(checkinDate, checkoutDate) {
    if (!checkinDate || !checkoutDate) return 0;
    
    const checkin = new Date(checkinDate);
    const checkout = new Date(checkoutDate);
    
    if (isNaN(checkin.getTime()) || isNaN(checkout.getTime())) return 0;
    
    const timeDiff = checkout.getTime() - checkin.getTime();
    return Math.ceil(timeDiff / (1000 * 60 * 60 * 24));
}

function updateBookingSummary(nights, total) {
    if (nights >= MIN_NIGHTS) {
        $('#admin_nights_count').text(`${nights} nights`);
        $('#admin_total_amount').text(CURRENCY_SYMBOL + total);
        $('#bookingSummaryInButton').text(`(${nights} nights × ${CURRENCY_SYMBOL}${currentPricePerNight} = ${CURRENCY_SYMBOL}${total})`);
    } else {
        $('#admin_nights_count').text(`Min ${MIN_NIGHTS} nights`);
        $('#admin_total_amount').text(CURRENCY_SYMBOL + '0');
        $('#bookingSummaryInButton').text('');
    }
}

function checkAvailability() {
    const homestayId = $('#homestay_id').val();
    const checkinDate = $('#check_in').val();
    const checkoutDate = $('#check_out').val();
    
    if (!homestayId || !checkinDate || !checkoutDate) return;
    
    $.get(`/admin/apartments/${homestayId}/availability`, function(response) {
        const unavailableDates = [];
        const checkin = new Date(checkinDate);
        const checkout = new Date(checkoutDate);
        
        // Check each date in the range
        for (let date = new Date(checkin); date < checkout; date.setDate(date.getDate() + 1)) {
            const dateStr = date.getFullYear() + '-' + String(date.getMonth() + 1).padStart(2, '0') + '-' + String(date.getDate()).padStart(2, '0');
            
            // Check if date is unavailable in availability table
            if (response.availability) {
                const availability = response.availability.find(a => a.date === dateStr);
                if (availability && availability.is_available === false) {
                    unavailableDates.push(dateStr + ' (Unavailable)');
                }
            }
            
            // Check if date is booked
            if (response.bookings && response.bookings[dateStr]) {
                unavailableDates.push(dateStr + ' (Booked)');
            }
        }
        
        const statusDiv = $('#availability-status');
        const messageDiv = $('#availability-message');
        
        if (unavailableDates.length > 0) {
            statusDiv.removeClass('hidden');
            messageDiv.removeClass().addClass('p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 dark:bg-red-900 dark:border-red-700 dark:text-red-300');
            messageDiv.html(`<div class="flex items-start"><svg class="w-5 h-5 mr-2 text-red-600 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg><div><strong>Selected dates are not available:</strong><ul class="mt-2 space-y-1">${unavailableDates.map(date => `<li>• ${date}</li>`).join('')}</ul></div></div>`);
            $('#check_in, #check_out').addClass('border-red-500');
        } else {
            statusDiv.removeClass('hidden');
            messageDiv.removeClass().addClass('p-4 rounded-xl bg-green-50 border border-green-200 text-green-700 dark:bg-green-900 dark:border-green-700 dark:text-green-300');
            messageDiv.html('<div class="flex items-center"><svg class="w-5 h-5 mr-2 text-green-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>Apartment is available for selected dates</div>');
            $('#check_in, #check_out').removeClass('border-red-500');
        }
    });
}

function calculateTotal() {
    $('#admin_price_per_night').text(CURRENCY_SYMBOL + currentPricePerNight);
    
    if (currentPricePerNight <= 0) {
        $('#admin_nights_count').text('0');
        $('#admin_total_amount').text(CURRENCY_SYMBOL + '0');
        $('#bookingSummaryInButton').text('');
        return;
    }
    
    const nights = calculateNights($('#check_in').val(), $('#check_out').val());
    const total = nights * currentPricePerNight;
    
    updateBookingSummary(nights, total);
    checkAvailability();
}

function populateGuestOptions(homestay) {
    const guestsSelect = $('#guests');
    guestsSelect.find('option:not(:first)').remove();
    
    if (homestay.pricing?.length > 0) {
        homestay.pricing.forEach(pricing => {
            guestsSelect.append(`<option value="${pricing.guest_count}">${pricing.guest_count} Guests</option>`);
        });
        guestsSelect.val(homestay.pricing[0].guest_count);
        currentPricePerNight = homestay.pricing[0].price_per_night;
    } else {
        for (let i = 1; i <= homestay.max_guests; i++) {
            guestsSelect.append(`<option value="${i}">${i} Guests</option>`);
        }
        guestsSelect.val(1);
        currentPricePerNight = homestay.price_per_night || 0;
    }
}

function updatePriceForGuests() {
    const homestay = getSelectedHomestay();
    if (!homestay?.pricing) return;
    
    const selectedGuests = parseInt($('#guests').val());
    const pricing = homestay.pricing.find(p => p.guest_count == selectedGuests);
    if (pricing) {
        currentPricePerNight = pricing.price_per_night;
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

function closeModal() {
    $('#bookingModal').addClass('hidden');
    $('#admin-availability-status').addClass('hidden');
    $('#check_in, #check_out').removeClass('border-yellow-500 border-red-500');
    editingId = null;
}

function editBooking(id) {
    editingId = id;
    $('#modalTitle').text('Edit Booking');
    $('#submitButtonText').text('Update Booking');

    $.get(`/admin/bookings/${id}`, function(booking) {
        $('#homestay_id').val(booking.homestay_id).trigger('change');
        $('#guest_name').val(booking.guest_name);
        $('#guest_email').val(booking.guest_email);
        $('#guest_phone').val(booking.guest_phone);
        $('#nationality').val(booking.nationality);
        $('#check_in').val(booking.check_in);
        $('#check_out').val(booking.check_out);
        $('#guests').val(booking.guests);
        $('#status').val(booking.status);
        $('#notes').val(booking.notes);

        if (booking.homestay) {
            $('#selected_apartment').text(booking.homestay.name);
        }

        setTimeout(() => calculateTotal(), 500);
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

// Event handlers
$(document).ready(function() {
    $(document).on('change', '#homestay_id', function() {
        const selectedHomestay = getSelectedHomestay();
        
        if (selectedHomestay) {
            $('#selected_apartment').text(selectedHomestay.name);
            populateGuestOptions(selectedHomestay);
            calculateTotal();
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
    });

    $(document).on('change', '#check_out, #guests', function() {
        if (this.id === 'guests') {
            updatePriceForGuests();
        }
        calculateTotal();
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
});