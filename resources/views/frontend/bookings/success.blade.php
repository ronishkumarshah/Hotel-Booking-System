@extends('frontend.layout')

@section('title', 'Booking Confirmed')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-green-50 to-blue-50 py-12">
    <div class="max-w-4xl mx-auto px-4">
        <!-- Success Header -->
        <div class="text-center mb-12">
            <div class="inline-flex items-center justify-center w-24 h-24 bg-gradient-to-r from-green-400 to-green-600 rounded-full mb-6 shadow-lg">
                <i class="fa fa-check text-3xl text-white"></i>
            </div>
            <h1 class="text-4xl font-bold text-gray-800 mb-4">Booking Confirmed!</h1>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">Thank you for choosing us! Your booking has been successfully submitted and we'll be in touch soon.</p>
        </div>

        <!-- Print Button -->
        <div class="text-center mb-8 no-print">
            <button onclick="window.print()" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 font-semibold flex items-center justify-center mx-auto">
                <i class="fa fa-print mr-2"></i>
                Print Booking Confirmation
            </button>
        </div>

        <!-- Printable Booking Details Card -->
        <div class="bg-white rounded-2xl shadow-xl p-8 mb-8 border border-gray-100 printable-content">
            <!-- Header with Logo and Company Info (Print Only) -->
            <div class="print-header print-only mb-8 text-center border-b pb-6">
                <div class="flex items-center justify-center mb-4">
                    @if($settings['site_logo'])
                        <img src="{{ asset('storage/' . $settings['site_logo']) }}" alt="{{ $settings['site_name'] }}" class="h-16 mr-4">
                    @endif
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">{{ $settings['site_name'] }}</h1>
                        <p class="text-gray-600">Booking Confirmation</p>
                    </div>
                </div>
                <div class="text-sm text-gray-600">
                    <p>{{ $settings['site_address'] }}</p>
                    <p>Phone: {{ $settings['site_phone'] }} | Email: {{ $settings['site_email'] }}</p>
                </div>
            </div>

            <div class="flex items-center mb-6 no-print">
                <div class="w-12 h-12 bg-gradient-to-r from-amber-400 to-orange-500 rounded-xl flex items-center justify-center mr-4">
                    <i class="fa fa-file-text text-white text-xl"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-800">Booking Details</h2>
            </div>
            
            <div class="print-only mb-6">
                <h2 class="text-xl font-bold text-gray-800 text-center">Booking Confirmation</h2>
                <p class="text-center text-gray-600">Booking ID: #{{ $booking->id }}</p>
            </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h3 class="font-semibold text-gray-700 mb-3">Guest Information</h3>
                <div class="space-y-2">
                    <p><span class="font-medium">Name:</span> {{ $booking->guest_name }}</p>
                    @if($booking->guest_email)
                    <p><span class="font-medium">Email:</span> {{ $booking->guest_email }}</p>
                    @endif
                    @if($booking->guest_phone)
                    <p><span class="font-medium">Phone:</span> {{ $booking->guest_phone }}</p>
                    @endif
                    @if($booking->whatsapp_number)
                    <p><span class="font-medium">WhatsApp:</span> {{ $booking->whatsapp_number }}</p>
                    @endif
                </div>
            </div>
            
            <div>
                <h3 class="font-semibold text-gray-700 mb-3">Stay Details</h3>
                <div class="space-y-2">
                    <p><span class="font-medium">Property:</span> {{ $booking->homestay->name }}</p>
                    <p><span class="font-medium">Check-in:</span> {{ $booking->check_in->format('M d, Y') }}</p>
                    <p><span class="font-medium">Check-out:</span> {{ $booking->check_out->format('M d, Y') }}</p>
                    <p><span class="font-medium">Guests:</span> {{ $booking->guests }}</p>
                    <p><span class="font-medium">Nights:</span> {{ $booking->check_in->diffInDays($booking->check_out) }}</p>
                </div>
            </div>
        </div>

            <div class="bg-gradient-to-r from-green-50 to-blue-50 rounded-xl p-6 mt-6 print-total">
                <div class="flex justify-between items-center">
                    <span class="text-xl font-semibold text-gray-700">Total Amount:</span>
                    <span class="text-3xl font-bold text-gray-800">{{ $settings['currency_symbol'] ?? '$' }}{{ number_format($booking->total_amount, 0) }}</span>
                </div>
            </div>

        @if($booking->notes)
        <div class="border-t mt-6 pt-6">
            <h3 class="font-semibold text-gray-700 mb-2">Special Requests</h3>
            <p class="text-gray-600">{{ $booking->notes }}</p>
        </div>
        @endif
    </div>

        <!-- Print Footer -->
        <div class="print-only mt-8 pt-6 border-t text-center text-sm text-gray-600">
            <p class="mb-2">Thank you for choosing {{ $settings['site_name'] }}!</p>
            <p>For any inquiries, please contact us at {{ $settings['site_phone'] }} or {{ $settings['site_email'] }}</p>
            <p class="mt-2 text-xs">This is a computer-generated confirmation. No signature required.</p>
        </div>
    </div>
</div>

<style>
@media print {
    body * {
        visibility: hidden;
    }
    
    .printable-content, .printable-content * {
        visibility: visible;
    }
    
    .printable-content {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        background: white !important;
        box-shadow: none !important;
        border: none !important;
        border-radius: 0 !important;
        padding: 20px !important;
    }
    
    .no-print {
        display: none !important;
    }
    
    .print-only {
        display: block !important;
    }
    
    .print-total {
        background: #f8f9fa !important;
        border: 1px solid #dee2e6 !important;
    }
    
    .print-header {
        margin-bottom: 30px !important;
    }
    
    @page {
        margin: 1in;
        size: A4;
    }
}

.print-only {
    display: none;
}
</style>
@endsection