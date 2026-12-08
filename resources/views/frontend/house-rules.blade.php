@extends('frontend.layout')

@section('title', 'House Rules')

@section('content')
<!-- Hero Section -->
<div class="py-16" style="background: linear-gradient(135deg, #333333, #c39c78);">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h1 class="text-5xl font-bold text-white mb-4">House Rules</h1>
        <p class="text-xl text-gray-200">{{ $settings['site_name'] ?? 'Sahi Land Hotel Pvt. Ltd.' }} takes special requests - add in the next step!</p>
    </div>
</div>

<!-- House Rules Content -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Check-in/Check-out -->
            <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 rounded-lg flex items-center justify-center" style="background-color: #c49744;">
                        <i class="fa fa-clock text-white text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold ml-4" style="color: #333333;">Check-in & Check-out</h3>
                </div>
                <div class="space-y-3">
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="font-semibold text-gray-700">Check-in:</span>
                        <span class="text-gray-600">Available 24 hours</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="font-semibold text-gray-700">Check-out:</span>
                        <span class="text-gray-600">Available 24 hours</span>
                    </div>
                    <p class="text-sm text-gray-500 mt-3">You'll need to let the property know in advance what time you'll arrive.</p>
                </div>
            </div>
            
            <!-- Damage Deposit -->
            <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 rounded-lg flex items-center justify-center" style="background-color: #c49744;">
                        <i class="fa fa-shield-alt text-white text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold ml-4" style="color: #333333;">Damage Deposit</h3>
                </div>
                <div class="space-y-3">
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="font-semibold text-gray-700">Amount:</span>
                        <span class="text-gray-600">US$15 (NPR 2,111)</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="font-semibold text-gray-700">Payment:</span>
                        <span class="text-gray-600">Cash on arrival</span>
                    </div>
                    <p class="text-sm text-gray-500 mt-3">Refunded in full after property inspection on check-out.</p>
                </div>
            </div>
            
            <!-- Children & Beds -->
            <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 rounded-lg flex items-center justify-center" style="background-color: #c49744;">
                        <i class="fa fa-child text-white text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold ml-4" style="color: #333333;">Children & Beds</h3>
                </div>
                <div class="space-y-3">
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="font-semibold text-gray-700">Children:</span>
                        <span class="text-gray-600">7+ years welcome</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="font-semibold text-gray-700">Extra bed:</span>
                        <span class="text-gray-600">US$15/person/night</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="font-semibold text-gray-700">Cots:</span>
                        <span class="text-gray-600">Not available</span>
                    </div>
                    <p class="text-sm text-gray-500 mt-3">Extra beds subject to availability and room option selected.</p>
                </div>
            </div>
            
            <!-- Policies -->
            <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 rounded-lg flex items-center justify-center" style="background-color: #c49744;">
                        <i class="fa fa-list-check text-white text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold ml-4" style="color: #333333;">Property Policies</h3>
                </div>
                <div class="space-y-3">
                    <div class="flex items-center py-2">
                        <i class="fa fa-paw text-green-500 mr-3"></i>
                        <span class="text-gray-700">Pets allowed (charges may apply)</span>
                    </div>
                    <div class="flex items-center py-2">
                        <i class="fa fa-credit-card mr-3" style="color: #c49744;"></i>
                        <span class="text-gray-700">Cash payments only</span>
                    </div>
                    <div class="flex items-center py-2">
                        <i class="fa fa-smoking-ban text-red-500 mr-3"></i>
                        <span class="text-gray-700">No smoking allowed</span>
                    </div>
                    <div class="flex items-center py-2">
                        <i class="fa fa-users mr-3" style="color: #c49744;"></i>
                        <span class="text-gray-700">No age restriction for check-in</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Cancellation Policy -->
        <div class="mt-8 bg-white rounded-xl shadow-lg p-6">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 rounded-lg flex items-center justify-center" style="background-color: #c49744;">
                    <i class="fa fa-calendar-times text-white text-xl"></i>
                </div>
                <h3 class="text-xl font-bold ml-4" style="color: #333333;">Cancellation & Prepayment</h3>
            </div>
            <p class="text-gray-600 mb-4">Cancellation and prepayment policies vary according to accommodation type. Please enter the dates of your stay and check the conditions of your required option.</p>
            <div class="p-4 rounded-lg" style="background-color: rgba(196, 151, 68, 0.1);">
                <p class="text-sm text-gray-700"><strong>Group Bookings:</strong> When booking more than 2 rooms, different policies and additional supplements may apply.</p>
            </div>
        </div>
        
        <!-- Additional Information -->
        <div class="mt-8 bg-white rounded-xl shadow-lg p-6">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 rounded-lg flex items-center justify-center" style="background-color: #c49744;">
                    <i class="fa fa-info-circle text-white text-xl"></i>
                </div>
                <h3 class="text-xl font-bold ml-4" style="color: #333333;">Additional Information</h3>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h4 class="font-semibold text-gray-700 mb-2">Child Policies</h4>
                    <p class="text-gray-600 text-sm">To see correct prices and occupancy information, please add the number of children in your group and their ages to your search.</p>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-700 mb-2">Extra Bed Policies</h4>
                    <p class="text-gray-600 text-sm">Prices for extra beds are not included in the total price, and will have to be paid for separately during your stay.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection