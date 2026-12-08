@extends('frontend.layout')

@section('title', 'Page Not Found')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-16 text-center">
    <div class="mb-8">
        <i class="fa fa-home text-6xl text-gray-300 mb-4"></i>
        <h1 class="text-4xl font-bold text-gray-900 mb-4">Page Not Found</h1>
        <p class="text-xl text-gray-600 mb-8">Sorry, we couldn't find the page you're looking for.</p>
    </div>
    
    <div class="space-y-4">
        <a href="{{ route('home') }}" class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 mr-4">
            Go Home
        </a>
        <a href="{{ route('rooms.index') }}" class="inline-block bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700">
            Browse Rooms
        </a>
    </div>
</div>
@endsection