
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - {{ $settings['site_name'] ?? 'Sahi Land Hotel' }}</title>
    <meta name="description" content="@yield('meta_description', $settings['site_description'] ?? 'Find your perfect home away from home')">
    <meta name="keywords" content="@yield('meta_keywords', $settings['site_keywords'] ?? 'homestay, booking, accommodation')">
    <link rel="canonical" href="{{ url()->current() }}">
    
    <!-- Open Graph -->
    <meta property="og:title" content="@yield('og_title')@if(!View::hasSection('og_title'))@yield('title') - {{ $settings['site_name'] ?? 'Homestay Booking' }}@endif">
    <meta property="og:description" content="@yield('og_description', $settings['site_description'] ?? 'Find your perfect home away from home')">
    <meta property="og:image" content="@yield('og_image', asset('storage/' . ($settings['site_logo'] ?? 'default-og.jpg')))">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="{{ $settings['site_name'] ?? 'Homestay Booking' }}">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('twitter_title')@if(!View::hasSection('twitter_title'))@yield('title')@endif">
    <meta name="twitter:description" content="@yield('twitter_description', $settings['site_description'])">
    <meta name="twitter:image" content="@yield('twitter_image', asset('storage/' . ($settings['site_logo'] ?? 'default-og.jpg')))">

    <!-- JSON-LD Structured Data -->
    @stack('structured_data')

    <link rel="icon" type="image/png" href="{{ isset($settings['site_favicon']) ? asset('storage/' . $settings['site_favicon']) : asset('favicon.ico') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="{{ asset('frontend/style.css') }}" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://www.google.com/recaptcha/enterprise.js?render={{ env('RECAPTCHA_SITE_KEY') }}"></script>
    @yield('head')
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <div class="bg-white sticky top-0 z-50 shadow-md">
        <!-- Top Bar -->
        <div class="py-2" style="background-color: #0F6D5B;">
            <div class="max-w-7xl mx-auto px-4">
                <div class="flex flex-col sm:flex-row justify-between items-center text-sm text-gray-300 gap-2 sm:gap-0">
                    <div class="flex flex-col sm:flex-row items-center space-y-2 sm:space-y-0 sm:space-x-6">
                        <div class="flex items-center space-x-2 hover:text-white transition-colors">
                            <i class="fa fa-phone" style="color: #c49744;"></i>
                            <span class="hidden sm:inline">{{ $settings['site_phone'] ?? '984-0266633' }}</span>
                            <span class="sm:hidden">{{ substr($settings['site_phone'] ?? '976-6798908', -10) }}</span>
                            @if(isset($settings['site_phone_2']) && $settings['site_phone_2'])
                                <span class="hidden sm:inline text-gray-400">|</span>
                                <span class="hidden sm:inline">{{ $settings['site_phone_2'] }}</span>
                            @endif
                        </div>
                        <div class="hidden md:flex items-center space-x-2 hover:text-white transition-colors">
                            <i class="fa fa-envelope" style="color: #c49744;"></i>
                            <span>{{ $settings['site_email'] ?? 'info@homestay.com' }}</span>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2">
                        <a href="{{ $settings['facebook_url'] ?? '#' }}" target="_blank" class="w-7 h-7 rounded flex items-center justify-center text-white hover:text-white transition-all bg-amber-500 bg-opacity-20 hover:bg-amber-500"><i class="fa fa-facebook text-xs"></i></a>
                        <a href="{{ $settings['instagram_url'] ?? '#' }}" target="_blank" class="w-7 h-7 rounded flex items-center justify-center text-white hover:text-white transition-all bg-amber-500 bg-opacity-20 hover:bg-amber-500"><i class="fa fa-instagram text-xs"></i></a>
                        <a href="{{ $settings['tiktok_url'] ?? '#' }}" target="_blank" class="w-7 h-7 rounded flex items-center justify-center text-white hover:text-white transition-all bg-amber-500 bg-opacity-20 hover:bg-amber-500">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-.88-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43V7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.43z"/>
                            </svg>
                        </a>

                    </div>
                </div>
            </div>
        </div>
        
        <style>
        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        @keyframes float1 {
            0%, 100% { transform: translateY(0px) translateX(0px); }
            33% { transform: translateY(-20px) translateX(10px); }
            66% { transform: translateY(10px) translateX(-5px); }
        }
        @keyframes float2 {
            0%, 100% { transform: translateY(0px) translateX(0px); }
            50% { transform: translateY(-15px) translateX(-10px); }
        }
        
        .nav-link {
            @apply transition-all duration-300;
        }
        .nav-link:hover {
            background-color: #0F6D5B;
            color: white;
            box-shadow: 0 4px 12px -2px rgba(15, 109, 91, 0.3);
        }
        
        .nav-link.active {
            background-color: #0F6D5B;
            color: white;
            box-shadow: 0 2px 8px -2px rgba(15, 109, 91, 0.4);
        }
        
        .mobile-nav-link {
            @apply block px-4 py-3 rounded-lg font-medium text-gray-700 hover:bg-amber-50 hover:text-amber-600 transition-all duration-200 flex items-center;
        }
        
        .mobile-nav-link.active {
            background-color: #0F6D5B !important;
            color: white !important;
        }
        </style>
        
        <!-- Main Navigation -->
        <nav class="bg-white shadow-sm border-b border-gray-100">
            <div class="max-w-7xl mx-auto px-4">
                <div class="flex justify-between items-center h-16 sm:h-20">
                    <!-- Logo -->
                    <a href="{{ route('home') }}" class="flex items-center space-x-2 sm:space-x-3 group">
                        @if(isset($settings['site_logo']) && !empty($settings['site_logo']))
                        <img src="{{ asset('storage/' . $settings['site_logo']) }}" alt="{{ $settings['site_name'] ?? 'Homestay' }}" class="h-20 w-auto transition-transform group-hover:scale-105">
                        @else
                        <div class="text-white p-2 sm:p-3 rounded-xl shadow-lg group-hover:shadow-xl transition-all" style="background: linear-gradient(to right, #598435, #c49744);">
                            <i class="fa fa-home text-lg sm:text-xl"></i>
                        </div>
                        @endif
                        <div class="hidden sm:block">
                            <h1 class="text-lg sm:text-xl font-bold text-gray-800">{{ $settings['site_name'] ?? 'Homestay' }}</h1>
                            <p class="text-xs hidden md:block" style="color: #c49744;">{{ $settings['site_tagline'] ?? 'Experience Luxury & Comfort' }}</p>
                        </div>
                    </a>
                    
                    <!-- Desktop Menu -->
                    <div class="hidden md:flex items-center">
                        <a href="{{ route('home') }}" class="nav-link px-4 py-3 rounded-xl font-normal text-gray-600 text-base {{ request()->routeIs('home') ? 'active' : '' }}">
                            Home
                        </a>
                        <a href="{{ route('about') }}" class="nav-link px-4 py-3 rounded-xl font-normal text-gray-600 text-base {{ request()->routeIs('about') ? 'active' : '' }}">
                            About
                        </a>
                        <div class="relative group">
                            <a href="{{ route('rooms.index') }}" class="nav-link px-4 py-3 rounded-xl font-normal text-gray-600 text-base {{ request()->routeIs('rooms.*') ? 'active' : '' }} flex items-center">
                                Rooms
                                <svg class="w-4 h-4 ml-1 transition-transform group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </a>
                            <div class="absolute top-full left-0 mt-2 w-64 bg-white rounded-lg shadow-lg border opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                                <div class="py-2">
                                    <a href="{{ route('rooms.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-amber-600 transition-colors">
                                        All Rooms
                                    </a>
                                    @php
                                        $navRooms = \App\Models\Room::where('is_active', true)->take(6)->get();
                                    @endphp
                                    @foreach($navRooms as $room)
                                    <a href="{{ route('rooms.show', $room->slug) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-amber-600 transition-colors">
                                        <i class="fa fa-bed mr-2 text-amber-500"></i>
                                        {{ Str::limit($room->name, 25) }}
                                    </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('dining') }}" class="nav-link px-4 py-3 rounded-xl font-normal text-gray-600 text-base {{ request()->routeIs('dining') ? 'active' : '' }}">
                            Dining
                        </a>
                        <a href="{{ route('blogs.index') }}" class="nav-link px-4 py-3 rounded-xl font-normal text-gray-600 text-base {{ request()->routeIs('blogs.*') ? 'active' : '' }}">
                            Events
                        </a>
                        <div class="relative group">
                            <a href="{{ route('services.index') }}" class="nav-link px-4 py-3 rounded-xl font-normal text-gray-600 text-base {{ request()->routeIs('services.*') ? 'active' : '' }} flex items-center">
                                Services
                                <svg class="w-4 h-4 ml-1 transition-transform group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </a>
                            <div class="absolute top-full left-0 mt-2 w-64 bg-white rounded-lg shadow-lg border opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                                <div class="py-2">
                                    <a href="{{ route('services.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-amber-600 transition-colors">
                                        All Services
                                    </a>
                                    @php
                                        $navServices = \App\Models\Service::where('is_active', true)->take(6)->get();
                                    @endphp
                                    @foreach($navServices as $service)
                                    <a href="{{ route('services.show', $service->slug) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-amber-600 transition-colors">
                                        <i class="fa {{ $service->icon }} mr-2 text-amber-500"></i>
                                        {{ $service->name }}
                                    </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div class="relative group">
                            <a href="{{ route('gallery.index') }}" class="nav-link px-4 py-3 rounded-xl font-normal text-gray-600 text-base {{ request()->routeIs('gallery.*') || request()->routeIs('video-gallery.*') ? 'active' : '' }} flex items-center">
                                Gallery
                                <svg class="w-4 h-4 ml-1 transition-transform group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </a>
                            <div class="absolute top-full left-0 mt-2 w-48 bg-white rounded-lg shadow-lg border opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                                <div class="py-2">
                                    <a href="{{ route('gallery.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-amber-600 transition-colors">
                                        <i class="fa fa-images mr-2 text-amber-500"></i>
                                        Images
                                    </a>
                                    <a href="{{ route('video-gallery.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-amber-600 transition-colors">
                                        <i class="fa fa-video mr-2 text-amber-500"></i>
                                        Videos
                                    </a>
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('faqs') }}" class="nav-link px-4 py-3 rounded-xl font-normal text-gray-600 text-base {{ request()->routeIs('faqs') ? 'active' : '' }}">
                            FAQs
                        </a>
                    </div>
                    
                    <!-- CTA Button & Mobile Menu -->
                    <div class="flex items-center space-x-3">
                        <div class="hidden lg:block">
                            <a href="{{ route('contact') }}" class="text-white px-4 lg:px-6 py-2 rounded-full font-semibold hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-200 text-sm lg:text-base" style="background-color: #0F6D5B;">
                                Contact Us
                            </a>
                        </div>
                        
                        <!-- Mobile Menu Button -->
                        <div class="md:hidden">
                            <button id="mobile-menu-btn" class="p-2 rounded-lg hover:bg-gray-100 transition-colors">
                                <i class="fa fa-bars text-lg text-gray-700"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Mobile Menu -->
            <div id="mobile-menu" class="md:hidden hidden fixed inset-0 z-50 bg-black bg-opacity-50">
                <div class="bg-white h-full w-80 max-w-sm shadow-2xl transform transition-transform duration-300 ease-in-out">
                    <!-- Mobile Menu Header -->
                    <div class="flex items-center justify-between p-4 border-b border-gray-200 bg-gray-800">
                        <div class="flex items-center space-x-3">
                            @if(isset($settings['site_logo']) && !empty($settings['site_logo']))
                            <img src="{{ asset('storage/' . $settings['site_logo']) }}" alt="{{ $settings['site_name'] ?? 'Homestay' }}" class="h-8 w-auto">
                            @else
                            <div class="bg-gradient-to-r from-gray-800 to-amber-500 text-white p-2 rounded-lg">
                                <i class="fa fa-home text-sm"></i>
                            </div>
                            @endif
                            <div>
                                <h2 class="text-white font-bold text-sm">{{ $settings['site_name'] ?? 'Homestay' }}</h2>
                                <p class="text-amber-500 text-xs">Menu</p>
                            </div>
                        </div>
                        <button id="mobile-menu-close" class="text-white hover:text-amber-500 transition-colors p-1">
                            <i class="fa fa-times text-lg"></i>
                        </button>
                    </div>
                    
                    <!-- Mobile Menu Content -->
                    <div class="p-4 space-y-2 overflow-y-auto h-full pb-20">
                        <a href="{{ route('home') }}" class="flex items-center p-3 rounded-lg hover:bg-amber-50 transition-all duration-200 group {{ request()->routeIs('home') ? 'text-white shadow-md' : 'text-gray-700' }}" {{ request()->routeIs('home') ? 'style=background-color:#0F6D5B;' : '' }}>
                            <div class="w-10 h-10 rounded-lg flex items-center justify-center mr-3 {{ request()->routeIs('home') ? 'bg-white bg-opacity-20' : 'bg-amber-100' }}">
                                <i class="fa fa-home text-sm {{ request()->routeIs('home') ? 'text-white' : 'text-amber-500' }}"></i>
                            </div>
                            <span class="font-medium text-sm">Home</span>
                        </a>
                        
                        <a href="{{ route('about') }}" class="flex items-center p-3 rounded-lg hover:bg-amber-50 transition-all duration-200 group {{ request()->routeIs('about') ? 'text-white shadow-md' : 'text-gray-700' }}" {{ request()->routeIs('about') ? 'style=background-color:#0F6D5B;' : '' }}>
                            <div class="w-10 h-10 rounded-lg flex items-center justify-center mr-3 {{ request()->routeIs('about') ? 'bg-white bg-opacity-20' : 'bg-amber-100' }}">
                                <i class="fa fa-info-circle text-sm {{ request()->routeIs('about') ? 'text-white' : 'text-amber-500' }}"></i>
                            </div>
                            <span class="font-medium text-sm">About</span>
                        </a>
                        
                        <a href="{{ route('rooms.index') }}" class="flex items-center p-3 rounded-lg hover:bg-amber-50 transition-all duration-200 group {{ request()->routeIs('rooms.*') ? 'text-white shadow-md' : 'text-gray-700' }}" {{ request()->routeIs('rooms.*') ? 'style=background-color:#0F6D5B;' : '' }}>
                            <div class="w-10 h-10 rounded-lg flex items-center justify-center mr-3 {{ request()->routeIs('rooms.*') ? 'bg-white bg-opacity-20' : 'bg-amber-100' }}">
                                <i class="fa fa-building text-sm {{ request()->routeIs('rooms.*') ? 'text-white' : 'text-amber-500' }}"></i>
                            </div>
                            <span class="font-medium text-sm">Rooms</span>
                        </a>
                        
                        <a href="{{ route('dining') }}" class="flex items-center p-3 rounded-lg hover:bg-amber-50 transition-all duration-200 group {{ request()->routeIs('dining') ? 'text-white shadow-md' : 'text-gray-700' }}" {{ request()->routeIs('dining') ? 'style=background-color:#0F6D5B;' : '' }}>
                            <div class="w-10 h-10 rounded-lg flex items-center justify-center mr-3 {{ request()->routeIs('dining') ? 'bg-white bg-opacity-20' : 'bg-amber-100' }}">
                                <i class="fa fa-cutlery text-sm {{ request()->routeIs('dining') ? 'text-white' : 'text-amber-500' }}"></i>
                            </div>
                            <span class="font-medium text-sm">Dining</span>
                        </a>
                        
                        <a href="{{ route('blogs.index') }}" class="flex items-center p-3 rounded-lg hover:bg-amber-50 transition-all duration-200 group {{ request()->routeIs('blogs.*') ? 'text-white shadow-md' : 'text-gray-700' }}" {{ request()->routeIs('blogs.*') ? 'style=background-color:#0F6D5B;' : '' }}>
                            <div class="w-10 h-10 rounded-lg flex items-center justify-center mr-3 {{ request()->routeIs('blogs.*') ? 'bg-white bg-opacity-20' : 'bg-amber-100' }}">
                                <i class="fa fa-newspaper-o text-sm {{ request()->routeIs('blogs.*') ? 'text-white' : 'text-amber-500' }}"></i>
                            </div>
                            <span class="font-medium text-sm">Events</span>
                        </a>
                        
                        <a href="{{ route('services.index') }}" class="flex items-center p-3 rounded-lg hover:bg-amber-50 transition-all duration-200 group {{ request()->routeIs('services.*') ? 'text-white shadow-md' : 'text-gray-700' }}" {{ request()->routeIs('services.*') ? 'style=background-color:#0F6D5B;' : '' }}>
                            <div class="w-10 h-10 rounded-lg flex items-center justify-center mr-3 {{ request()->routeIs('services.*') ? 'bg-white bg-opacity-20' : 'bg-amber-100' }}">
                                <i class="fa fa-cogs text-sm {{ request()->routeIs('services.*') ? 'text-white' : 'text-amber-500' }}"></i>
                            </div>
                            <span class="font-medium text-sm">Services</span>
                        </a>
                        
                        <div class="border-t border-gray-200 pt-2 mt-2">
                            <div class="px-3 py-2">
                                <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Gallery</span>
                            </div>
                            <a href="{{ route('gallery.index') }}" class="flex items-center p-3 rounded-lg hover:bg-amber-50 transition-all duration-200 group {{ request()->routeIs('gallery.*') ? 'text-white shadow-md' : 'text-gray-700' }}" {{ request()->routeIs('gallery.*') ? 'style=background-color:#0F6D5B;' : '' }}>
                                <div class="w-10 h-10 rounded-lg flex items-center justify-center mr-3 {{ request()->routeIs('gallery.*') ? 'bg-white bg-opacity-20' : 'bg-amber-100' }}">
                                    <i class="fa fa-images text-sm {{ request()->routeIs('gallery.*') ? 'text-white' : 'text-amber-500' }}"></i>
                                </div>
                                <span class="font-medium text-sm">Images</span>
                            </a>
                            
                            <a href="{{ route('video-gallery.index') }}" class="flex items-center p-3 rounded-lg hover:bg-amber-50 transition-all duration-200 group {{ request()->routeIs('video-gallery.*') ? 'text-white shadow-md' : 'text-gray-700' }}" {{ request()->routeIs('video-gallery.*') ? 'style=background-color:#0F6D5B;' : '' }}>
                                <div class="w-10 h-10 rounded-lg flex items-center justify-center mr-3 {{ request()->routeIs('video-gallery.*') ? 'bg-white bg-opacity-20' : 'bg-amber-100' }}">
                                    <i class="fa fa-video text-sm {{ request()->routeIs('video-gallery.*') ? 'text-white' : 'text-amber-500' }}"></i>
                                </div>
                                <span class="font-medium text-sm">Videos</span>
                            </a>
                        </div>
                        
                        <a href="{{ route('faqs') }}" class="flex items-center p-3 rounded-lg hover:bg-amber-50 transition-all duration-200 group {{ request()->routeIs('faqs') ? 'text-white shadow-md' : 'text-gray-700' }}" {{ request()->routeIs('faqs') ? 'style=background-color:#0F6D5B;' : '' }}>
                            <div class="w-10 h-10 rounded-lg flex items-center justify-center mr-3 {{ request()->routeIs('faqs') ? 'bg-white bg-opacity-20' : 'bg-amber-100' }}">
                                <i class="fa fa-question-circle text-sm {{ request()->routeIs('faqs') ? 'text-white' : 'text-amber-500' }}"></i>
                            </div>
                            <span class="font-medium text-sm">FAQs</span>
                        </a>
                        
                        <!-- Contact Us Button -->
                        <div class="pt-6">
                            <a href="{{ route('contact') }}" class="block w-full text-white text-center py-4 rounded-lg font-semibold hover:shadow-xl transform hover:scale-105 transition-all duration-200 text-sm" style="background-color: #0F6D5B;">
                                <i class="fa fa-envelope mr-2"></i>Contact Us
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
    </div>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- WhatsApp Floating Button -->
    @if(isset($settings['contact_phone']) && !empty($settings['contact_phone']))
    <div class="fixed bottom-20 right-6 z-50">
        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settings['contact_phone']) }}?text=Hi! I'm interested in your services." 
           target="_blank" 
           class="bg-green-500 hover:bg-green-600 text-white w-14 h-14 rounded-full flex items-center justify-center shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-110">
            <i class="fa fa-whatsapp text-2xl"></i>
        </a>
    </div>
    @endif

    <!-- Footer -->
    <footer class="relative overflow-hidden" style="background: linear-gradient(135deg, #333333 0%, #2a2a2a 50%, #333333 100%);">
        <!-- Decorative Elements -->
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-10 left-10 w-32 h-32 rounded-full" style="background: radial-gradient(circle, #c49744 0%, transparent 70%);"></div>
            <div class="absolute bottom-10 right-10 w-24 h-24 rounded-full" style="background: radial-gradient(circle, #c49744 0%, transparent 70%);"></div>
        </div>
        
        <!-- Main Footer -->
        <div class="relative z-10 py-16">
            <div class="max-w-7xl mx-auto px-4">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <!-- Company Info -->
                    <div class="lg:col-span-2">
                        <div class="flex items-center mb-6">
                            @if(isset($settings['site_logo']))
                            <div class="bg-white bg-opacity-10 backdrop-blur-sm rounded-xl p-3">
                                <img src="{{ asset('storage/' . $settings['site_logo']) }}" alt="{{ $settings['site_name'] ?? 'Homestay' }}" class="h-16 w-auto">
                            </div>
                            @else
                            <div class="text-white p-4 rounded-xl" style="background: linear-gradient(135deg, #c49744, #598435);"
                                <i class="fa fa-home text-2xl"></i>
                            </div>
                            @endif
                            <div class="ml-4">
                                <h3 class="text-2xl font-bold text-white">{{ $settings['site_name'] ?? 'Sahi Land Hotel Pvt. Ltd.' }}</h3>
                                <p class="text-sm" style="color: #c49744;">{{ $settings['site_tagline'] ?? 'Your Home Away From Home' }}</p>
                            </div>
                        </div>
                        <p class="text-gray-300 mb-8 max-w-md leading-relaxed">{{ $settings['site_description'] ?? 'Discover unique homestays around the world. Experience authentic local culture while enjoying comfortable accommodations with trusted hosts.' }}</p>
                        <h4 class="text-white font-semibold mb-4">Get in touch with us</h4>
                        <div class="flex space-x-4">
                            <a href="{{ $settings['tripadvisor_url'] ?? '#' }}" class="w-16 h-16 bg-white bg-opacity-10 backdrop-blur-sm rounded-xl flex items-center justify-center text-white hover:bg-opacity-20 hover:scale-110 transition-all duration-300 group">
                                <img src="{{ asset('images/tripadvisor.svg') }}" alt="TripAdvisor" class="w-12 h-12 group-hover:scale-110 transition-transform">
                            </a>
                            <a href="{{ $settings['booking_url'] ?? '#' }}" class="w-16 h-16 bg-white bg-opacity-10 backdrop-blur-sm rounded-xl flex items-center justify-center text-white hover:bg-opacity-20 hover:scale-110 transition-all duration-300 group">
                                <img src="{{ asset('images/booking.png') }}" alt="Booking.com" class="w-12 h-12 object-contain group-hover:scale-110 transition-transform">
                            </a>
                        </div>
                    </div>
                    
                    <!-- Quick Links -->
                    <div>
                        <h3 class="text-lg font-semibold mb-6 text-white">Quick Links</h3>
                        <ul class="space-y-3">
                            <li><a href="{{ route('home') }}" class="text-gray-300 hover:text-white transition-all duration-300 flex items-center group py-2"><i class="fa fa-chevron-right text-xs mr-3 group-hover:mr-4 transition-all" style="color: #c49744;"></i>Home</a></li>
                            <li><a href="{{ route('rooms.index') }}" class="text-gray-300 hover:text-white transition-all duration-300 flex items-center group py-2"><i class="fa fa-chevron-right text-xs mr-3 group-hover:mr-4 transition-all" style="color: #c49744;"></i>Rooms</a></li>
                            <li><a href="{{ route('about') }}" class="text-gray-300 hover:text-white transition-all duration-300 flex items-center group py-2"><i class="fa fa-chevron-right text-xs mr-3 group-hover:mr-4 transition-all" style="color: #c49744;"></i>About Us</a></li>
                            <li><a href="{{ route('faqs') }}" class="text-gray-300 hover:text-white transition-all duration-300 flex items-center group py-2"><i class="fa fa-chevron-right text-xs mr-3 group-hover:mr-4 transition-all" style="color: #c49744;"></i>FAQs</a></li>
                            <li><a href="{{ route('contact') }}" class="text-gray-300 hover:text-white transition-all duration-300 flex items-center group py-2"><i class="fa fa-chevron-right text-xs mr-3 group-hover:mr-4 transition-all" style="color: #c49744;"></i>Contact</a></li>

                        </ul>
                    </div>
                    
                    <!-- Contact Info -->
                    <div>
                        <h3 class="text-lg font-semibold mb-6 text-white">Get In Touch</h3>
                        <div class="space-y-4">
                            <div class="bg-white bg-opacity-5 backdrop-blur-sm rounded-xl p-4 hover:bg-opacity-10 transition-all duration-300 group">
                                <div class="flex items-center space-x-4">
                                    <div class="w-12 h-12 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform" style="background-color: #0F6D5B;">
                                        <i class="fa fa-map-marker text-white"></i>
                                    </div>
                                    <div class="text-gray-300">
                                        <div class="font-semibold text-white">Address</div>
                                        <div class="text-sm">{{ $settings['site_address'] ?? 'Nagarjun municipality, 1 Raniban Rd, Kathmandu 44600' }}</div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="bg-white bg-opacity-5 backdrop-blur-sm rounded-xl p-4 hover:bg-opacity-10 transition-all duration-300 group">
                                <div class="flex items-center space-x-4">
                                    <div class="w-12 h-12 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform" style="background-color: #0F6D5B;">
                                        <i class="fa fa-phone text-white"></i>
                                    </div>
                                    <div class="text-gray-300">
                                        <div class="font-semibold text-white">Phone</div>
                                        <div class="text-sm">{{ $settings['site_phone'] ?? '984-0266633' }}</div>
                                        @if(isset($settings['site_phone_2']) && $settings['site_phone_2'])
                                            <div class="text-sm">{{ $settings['site_phone_2'] }}</div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            
                            <div class="bg-white bg-opacity-5 backdrop-blur-sm rounded-xl p-4 hover:bg-opacity-10 transition-all duration-300 group">
                                <div class="flex items-center space-x-4">
                                    <div class="w-12 h-12 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform" style="background-color: #0F6D5B;">
                                        <i class="fa fa-envelope text-white"></i>
                                    </div>
                                    <div class="text-gray-300">
                                        <div class="font-semibold text-white">Email</div>
                                        <div class="text-sm">{{ $settings['site_email'] ?? 'info@homestay.com' }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Bottom Footer -->
        <div class="bg-gray-950 py-6">
            <div class="max-w-7xl mx-auto px-4">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <div class="text-gray-400 text-sm mb-4 md:mb-0">
                        &copy; {{ date('Y') }} {{ $settings['site_name'] ?? 'Sahi Land Hotel Pvt. Ltd.' }}. All rights reserved. | Developed by <a href="https://maurisys.com/" target="_blank" class="text-blue-400 hover:text-blue-300 transition-colors relative z-20">Maurisys Software Pvt. Ltd</a>
                    </div>
                    <div class="flex space-x-6 text-sm">
                        <a href="{{ route('static.page.show', 'privacy-policy') }}" class="text-gray-400 hover:text-blue-400 transition-colors cursor-pointer relative z-10">Privacy Policy</a>
                        <a href="{{ route('static.page.show', 'refund-policy') }}" class="text-gray-400 hover:text-blue-400 transition-colors cursor-pointer relative z-10">Refund Policy</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- Mobile Menu Script -->
    <script>
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const mobileMenuClose = document.getElementById('mobile-menu-close');
        
        function openMobileMenu() {
            mobileMenu.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
        
        function closeMobileMenu() {
            mobileMenu.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }
        
        mobileMenuBtn.addEventListener('click', openMobileMenu);
        mobileMenuClose.addEventListener('click', closeMobileMenu);
        
        // Close menu when clicking outside
        mobileMenu.addEventListener('click', function(e) {
            if (e.target === mobileMenu) {
                closeMobileMenu();
            }
        });
        
        // Close menu when clicking on menu links
        document.querySelectorAll('#mobile-menu a').forEach(link => {
            link.addEventListener('click', closeMobileMenu);
        });
    </script>
</body>
</html>
