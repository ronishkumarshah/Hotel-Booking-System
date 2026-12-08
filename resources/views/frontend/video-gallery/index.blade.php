@extends('frontend.layout')

@section('title', 'Video Gallery')

@section('content')
<div class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Video Gallery</h1>
            <p class="text-lg text-gray-600">Explore our collection of videos</p>
        </div>

        @if($videos->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($videos as $video)
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                        <div class="aspect-video">
                            @php
                                $embedUrl = '';
                                if (strpos($video->video_url, 'youtube.com') !== false || strpos($video->video_url, 'youtu.be') !== false) {
                                    preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $video->video_url, $matches);
                                    if (isset($matches[1])) {
                                        $embedUrl = 'https://www.youtube.com/embed/' . $matches[1];
                                    }
                                } elseif (strpos($video->video_url, 'vimeo.com') !== false) {
                                    preg_match('/vimeo\.com\/(\d+)/', $video->video_url, $matches);
                                    if (isset($matches[1])) {
                                        $embedUrl = 'https://player.vimeo.com/video/' . $matches[1];
                                    }
                                } else {
                                    $embedUrl = $video->video_url;
                                }
                            @endphp
                            
                            @if($embedUrl)
                                <iframe 
                                    src="{{ $embedUrl }}" 
                                    class="w-full h-full" 
                                    frameborder="0" 
                                    allowfullscreen>
                                </iframe>
                            @else
                                <div class="w-full h-full bg-gray-200 flex items-center justify-center">
                                    <i class="fa fa-video text-4xl text-gray-400"></i>
                                </div>
                            @endif
                        </div>
                        
                        <div class="p-6">
                            <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ $video->name }}</h3>
                            <a href="{{ $video->video_url }}" target="_blank" class="text-blue-600 hover:text-blue-800 text-sm">
                                <i class="fa fa-external-link mr-1"></i>Watch on Original Platform
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-16">
                <i class="fa fa-video text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-xl font-medium text-gray-600 mb-2">No Videos Available</h3>
                <p class="text-gray-500">Check back later for new video content.</p>
            </div>
        @endif
    </div>
</div>
@endsection