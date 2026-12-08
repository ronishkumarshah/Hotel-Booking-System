@extends('frontend.layout')

@section('title', 'Other Services')

@section('content')
<!-- Breadcrumb -->
<div class="bg-gray-50 py-4">
    <div class="max-w-7xl mx-auto px-4">
        <nav class="flex items-center space-x-2 text-sm">
            <a href="{{ route('home') }}" class="text-gray-600 hover:text-gray-900">Home</a>
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
            <span class="text-gray-900 font-medium">Services</span>
        </nav>
    </div>
</div>

<div class="bg-gray-50 py-16">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold mb-4" style="color: #333333;">Other Services</h1>
            <p class="text-xl text-gray-600">Enhance your stay with our additional services</p>
        </div>

        @if($services->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($services as $service)
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300 group">
                @if($service->image)
                <div class="h-48 overflow-hidden">
                    <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                </div>
                @endif
                
                <div class="p-8 text-center">
                    @if(!$service->image)
                    <div class="w-20 h-20 mx-auto mb-6 rounded-full flex items-center justify-center text-white text-3xl font-bold" style="background: linear-gradient(135deg, #333333, #c39c78);">
                        {{ substr($service->name, 0, 1) }}
                    </div>
                    @endif
                    
                    <h3 class="text-xl font-bold mb-3 group-hover:text-opacity-80 transition-colors" style="color: #333333;">
                        {{ $service->name }}
                    </h3>
                    
                    <p class="text-gray-600 mb-4 text-sm leading-relaxed">{{ Str::limit($service->description, 100) }}</p>
                    
                    <div class="mb-4">
                        <div class="text-sm text-gray-500">{{ $service->duration }}</div>
                    </div>
                    
                    @if($service->features && is_array($service->features) && count($service->features) > 0)
                    <div class="mb-6">
                        <div class="text-xs text-gray-600 space-y-1">
                            @foreach(array_slice($service->features, 0, 2) as $feature)
                            <div class="flex items-center justify-center">
                                <i class="fa fa-check text-green-500 mr-2"></i>
                                <span>{{ $feature }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                    
                    <a href="{{ route('services.show', $service->slug) }}" class="block w-full text-white text-center py-3 rounded-xl font-semibold transition-all transform hover:scale-105 shadow-md" style="background: linear-gradient(135deg, #333333, #c39c78);">
                        View Details
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-16">
            <div class="bg-white rounded-2xl shadow-lg p-12 max-w-md mx-auto">
                <i class="fa fa-concierge-bell text-6xl text-gray-300 mb-6"></i>
                <h3 class="text-2xl font-semibold text-gray-600 mb-4">No services available</h3>
                <p class="text-gray-500">Check back later for new services.</p>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection