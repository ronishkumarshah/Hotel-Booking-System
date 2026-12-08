@extends('frontend.layout')

@section('title', 'FAQs')

@section('content')
<!-- Breadcrumb -->
<div class="bg-gray-50 py-4">
    <div class="max-w-7xl mx-auto px-4">
        <nav class="flex items-center space-x-2 text-sm">
            <a href="{{ route('home') }}" class="text-gray-600 hover:text-gray-900">Home</a>
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
            <span class="text-gray-900 font-medium">FAQs</span>
        </nav>
    </div>
</div>

<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-gray-900 via-gray-800 to-gray-700 text-white overflow-hidden" style="background: linear-gradient(135deg, #333333 0%, #2a2a2a 100%);">
    <div class="absolute inset-0 bg-black opacity-30"></div>
    <div class="relative max-w-7xl mx-auto px-4 py-24">
        <div class="text-center">
            <div class="inline-block px-4 py-2 rounded-full text-sm font-semibold mb-6" style="background-color: rgba(195, 156, 120, 0.2); color: #c39c78;">
                Got Questions?
            </div>
            <h1 class="text-6xl font-bold mb-6 leading-tight">Frequently Asked Questions</h1>
            <p class="text-2xl mb-8 opacity-90">Everything you need to know about staying with us</p>
        </div>
    </div>
</section>

<!-- FAQs Content -->
<section class="py-20 bg-gray-50">
    <div class="max-w-4xl mx-auto px-4">
        @if($faqs->count() > 0)
        <div class="space-y-6">
            @foreach($faqs as $index => $faq)
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100 hover:shadow-xl transition-all duration-300">
                <button class="faq-toggle w-full px-8 py-6 text-left flex justify-between items-center hover:bg-gray-50 transition-colors group" data-target="faq-{{ $index }}">
                    <h3 class="text-xl font-semibold pr-4" style="color: #333333;">{{ $faq->question }}</h3>
                    <div class="w-12 h-12 rounded-full flex items-center justify-center transition-all duration-300 group-hover:scale-110" style="background: linear-gradient(135deg, #c39c78, #b8926f);">
                        <i class="fa fa-plus text-white faq-icon transition-transform duration-300"></i>
                    </div>
                </button>
                <div id="faq-{{ $index }}" class="faq-content hidden px-8 pb-8">
                    <div class="pt-4 text-lg text-gray-600 leading-relaxed border-t border-gray-100">
                        {!! nl2br(e($faq->answer)) !!}
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-20">
            <div class="bg-white rounded-3xl shadow-2xl p-16 max-w-lg mx-auto">
                <div class="w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-8" style="background: linear-gradient(135deg, rgba(195, 156, 120, 0.1), rgba(195, 156, 120, 0.05));">
                    <svg class="w-12 h-12" style="color: #c39c78;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="text-3xl font-bold mb-4" style="color: #333333;">No FAQs Available</h3>
                <p class="text-lg text-gray-500">Check back later for frequently asked questions about our homestay.</p>
            </div>
        </div>
        @endif
        
        <!-- Contact Section -->
        <div class="mt-16 bg-white rounded-3xl shadow-2xl p-12 text-center">
            <div class="w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-8" style="background: linear-gradient(135deg, #c39c78, #b8926f);">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                </svg>
            </div>
            <h3 class="text-3xl font-bold mb-6" style="color: #333333;">Still Have Questions?</h3>
            <p class="text-lg text-gray-600 mb-8 max-w-md mx-auto">Can't find what you're looking for? Get in touch with us directly and we'll be happy to help.</p>
            <a href="{{ route('contact') }}" class="inline-flex items-center text-white px-10 py-4 rounded-full font-bold text-lg transition-all hover:shadow-lg hover:-translate-y-1" style="background: linear-gradient(135deg, #333333, #c39c78);">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
                Contact Us
            </a>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggles = document.querySelectorAll('.faq-toggle');
    
    toggles.forEach(toggle => {
        toggle.addEventListener('click', function() {
            const targetId = this.getAttribute('data-target');
            const content = document.getElementById(targetId);
            const icon = this.querySelector('.faq-icon');
            const iconContainer = this.querySelector('div');
            
            // Close all other FAQs
            toggles.forEach(otherToggle => {
                if (otherToggle !== this) {
                    const otherTargetId = otherToggle.getAttribute('data-target');
                    const otherContent = document.getElementById(otherTargetId);
                    const otherIcon = otherToggle.querySelector('.faq-icon');
                    const otherIconContainer = otherToggle.querySelector('div');
                    
                    otherContent.classList.add('hidden');
                    otherIcon.classList.remove('fa-minus');
                    otherIcon.classList.add('fa-plus');
                    otherIconContainer.style.transform = 'rotate(0deg)';
                }
            });
            
            // Toggle current FAQ
            if (content.classList.contains('hidden')) {
                content.classList.remove('hidden');
                icon.classList.remove('fa-plus');
                icon.classList.add('fa-minus');
                iconContainer.style.transform = 'rotate(180deg)';
            } else {
                content.classList.add('hidden');
                icon.classList.remove('fa-minus');
                icon.classList.add('fa-plus');
                iconContainer.style.transform = 'rotate(0deg)';
            }
        });
    });
});
</script>
@endsection