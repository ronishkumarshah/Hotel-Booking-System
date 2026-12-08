@extends('frontend.layout')

@section('title', $page->meta_title ?: $page->title)

@section('content')
<div class="max-w-4xl mx-auto py-12 px-4">
    <div class="bg-white rounded-lg shadow-sm p-8">
        <h1 class="text-4xl font-bold text-gray-900 mb-8">{{ $page->title }}</h1>
        
        <div class="prose prose-lg max-w-none">
            {!! $page->content !!}
        </div>
    </div>
</div>
@endsection