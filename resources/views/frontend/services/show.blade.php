@extends('frontend.layout')

@section('title', $service->name)

@section('content')
<!-- Breadcrumb -->
<div class="bg-gray-50 py-4">
    <div class="max-w-7xl mx-auto px-4">
        <nav class="flex items-center space-x-2 text-sm">
            <a href="{{ route('home') }}" class="text-gray-600 hover:text-gray-900">Home</a>
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
            <a href="{{ route('services.index') }}" class="text-gray-600 hover:text-gray-900">Services</a>
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
            <span class="text-gray-900 font-medium">{{ $service->name }}</span>
        </nav>
    </div>
</div>

<div class="bg-white">
    <!-- Hero Section -->
    <div class="relative py-20" style="background: linear-gradient(135deg, #333333, #c39c78);">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <div class="w-24 h-24 mx-auto mb-6 rounded-full flex items-center justify-center text-white text-4xl bg-white bg-opacity-20">
                <i class="fa {{ $service->icon }}"></i>
            </div>
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">{{ $service->name }}</h1>
            <p class="text-xl text-white opacity-90 mb-6">{{ $service->description }}</p>
            <div class="flex items-center justify-center space-x-8 text-white">
                <div class="text-center">
                    <div class="text-lg opacity-80">{{ $service->duration }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    @if($service->features && is_array($service->features) && count($service->features) > 0)
    <div class="py-16 bg-gray-50">
        <div class="max-w-4xl mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12" style="color: #333333;">What's Included</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($service->features as $feature)
                <div class="flex items-center p-4 bg-white rounded-xl shadow-sm">
                    <div class="w-12 h-12 rounded-full flex items-center justify-center text-white mr-4" style="background: linear-gradient(135deg, #333333, #c39c78);">
                        <i class="fa fa-check"></i>
                    </div>
                    <span class="text-gray-800 font-medium">{{ $feature }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- Contact Section -->
    <div class="py-16">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold mb-6" style="color: #333333;">Interested in This Service?</h2>
            <p class="text-xl text-gray-600 mb-8">Contact us to book or get more information about this service</p>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-gray-50 p-6 rounded-xl">
                    <div class="w-12 h-12 mx-auto mb-4 rounded-full flex items-center justify-center text-white" style="background: linear-gradient(135deg, #333333, #c39c78);">
                        <i class="fa fa-phone"></i>
                    </div>
                    <h3 class="font-semibold mb-2" style="color: #333333;">Call Us</h3>
                    <p class="text-gray-600">{{ $settings['contact_phone'] ?? '+977-984-0266633' }}</p>
                </div>
                
                <div class="bg-gray-50 p-6 rounded-xl">
                    <div class="w-12 h-12 mx-auto mb-4 rounded-full flex items-center justify-center text-white" style="background: linear-gradient(135deg, #333333, #c39c78);">
                        <i class="fa fa-envelope"></i>
                    </div>
                    <h3 class="font-semibold mb-2" style="color: #333333;">Email Us</h3>
                    <p class="text-gray-600">{{ $settings['contact_email'] ?? 'info@homestay.com' }}</p>
                </div>
                
                <div class="bg-gray-50 p-6 rounded-xl">
                    <div class="w-12 h-12 mx-auto mb-4 rounded-full flex items-center justify-center text-white" style="background: linear-gradient(135deg, #333333, #c39c78);">
                        <i class="fa fa-whatsapp"></i>
                    </div>
                    <h3 class="font-semibold mb-2" style="color: #333333;">WhatsApp</h3>
                    <p class="text-gray-600">{{ $settings['contact_phone'] ?? '+977-984-0266633' }}</p>
                </div>
            </div>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="tel:{{ $settings['contact_phone'] ?? '+977-984-0266633' }}" class="inline-flex items-center justify-center px-8 py-3 text-white rounded-xl font-semibold transition-all hover:shadow-lg" style="background: linear-gradient(135deg, #333333, #c39c78);">
                    <i class="fa fa-phone mr-2"></i>Call Now
                </a>
                <a href="{{ route('contact') }}" class="inline-flex items-center justify-center px-8 py-3 bg-white border-2 rounded-xl font-semibold transition-all hover:shadow-lg" style="color: #333333; border-color: #333333;">
                    <i class="fa fa-envelope mr-2"></i>Contact Form
                </a>
            </div>
        </div>
    </div>
</div>
@endsection