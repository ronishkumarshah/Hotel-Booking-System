@extends('frontend.layout')

@section('title', 'Contact Us')

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-gray-900 via-gray-800 to-gray-700 text-white overflow-hidden">
    <div class="absolute inset-0 bg-black opacity-30"></div>
    <div class="relative max-w-7xl mx-auto px-4 py-16">
        <div class="text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">Contact Us</h1>
            <p class="text-xl opacity-90">We'd love to hear from you</p>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-6xl mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <!-- Contact Form -->
            <div class="lg:col-span-6">
                <div class="bg-white rounded-2xl shadow-lg p-8">
                    <h2 class="text-2xl font-bold mb-6 text-gray-800">Send Message</h2>
                    
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                            {{ session('error') }}
                        </div>
                    @endif
                    
                    <div id="alert-container"></div>
                    
                    <form id="contact-form" method="POST" action="{{ route('contact.store') }}" class="space-y-4">
                        @csrf
                        <input type="hidden" name="recaptcha_token" id="recaptcha_token">
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                                <input type="text" name="name" value="{{ old('name') }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Your name" required>
                                @error('name')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                                <input type="email" name="email" value="{{ old('email') }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="your@email.com" required>
                                @error('email')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nationality</label>
                            <select name="nationality" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                                <option value="">Select your nationality</option>
                                <option value="Nepali" {{ old('nationality') == 'Nepali' ? 'selected' : '' }}>Nepali</option>
                                <option value="Indian" {{ old('nationality') == 'Indian' ? 'selected' : '' }}>Indian</option>
                                <option value="American" {{ old('nationality') == 'American' ? 'selected' : '' }}>American</option>
                                <option value="British" {{ old('nationality') == 'British' ? 'selected' : '' }}>British</option>
                                <option value="Canadian" {{ old('nationality') == 'Canadian' ? 'selected' : '' }}>Canadian</option>
                                <option value="Australian" {{ old('nationality') == 'Australian' ? 'selected' : '' }}>Australian</option>
                                <option value="German" {{ old('nationality') == 'German' ? 'selected' : '' }}>German</option>
                                <option value="French" {{ old('nationality') == 'French' ? 'selected' : '' }}>French</option>
                                <option value="Japanese" {{ old('nationality') == 'Japanese' ? 'selected' : '' }}>Japanese</option>
                                <option value="Chinese" {{ old('nationality') == 'Chinese' ? 'selected' : '' }}>Chinese</option>
                                <option value="Other" {{ old('nationality') == 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('nationality')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Subject</label>
                            <input type="text" name="subject" value="{{ old('subject') }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Subject" required>
                            @error('subject')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Message</label>
                            <textarea name="message" rows="5" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 resize-none" placeholder="Your message..." required>{{ old('message') }}</textarea>
                            @error('message')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <button type="submit" id="submit-btn" class="w-full text-white py-3 rounded-lg font-semibold hover:shadow-lg transition-all" style="background-color: #c39c78; hover:background-color: #b8926f;">
                            <svg id="send-icon" class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                            </svg>
                            <svg id="loading-icon" class="w-4 h-4 inline mr-2 animate-spin hidden" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="m4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span id="btn-text">Send Message</span>
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Contact Info -->
            <div class="lg:col-span-6">
                <div class="bg-white rounded-2xl shadow-lg p-8">
                    <h2 class="text-2xl font-bold mb-6 text-gray-800">Get in Touch</h2>
                    
                    <div class="space-y-6">
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 rounded-lg flex items-center justify-center" style="background-color: rgba(196, 151, 68, 0.1);">
                                <svg class="w-6 h-6" style="color: #c49744;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800">Address</h3>
                                <p class="text-gray-600">{{ $settings['site_address'] ?? 'Nagarjun municipality, Kathmandu, Nepal' }}</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 rounded-lg flex items-center justify-center" style="background-color: rgba(196, 151, 68, 0.1);">
                                <svg class="w-6 h-6" style="color: #c49744;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800">Phone</h3>
                                <p class="text-gray-600">{{ $settings['site_phone'] ?? '+977 984-0266633' }}</p>
                                @if(isset($settings['site_phone_2']) && $settings['site_phone_2'])
                                    <p class="text-gray-600">{{ $settings['site_phone_2'] }}</p>
                                @endif
                            </div>
                        </div>
                        
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 rounded-lg flex items-center justify-center" style="background-color: rgba(196, 151, 68, 0.1);">
                                <svg class="w-6 h-6" style="color: #c49744;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800">Email</h3>
                                <p class="text-gray-600">{{ $settings['site_email'] ?? 'info@homestay.com' }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-8 p-6 rounded-lg" style="background-color: rgba(196, 151, 68, 0.1);">
                        <div class="text-center">
                            <svg class="w-12 h-12 mx-auto mb-4" style="color: #c49744;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <h3 class="text-lg font-semibold text-gray-800 mb-2">Available 24/7</h3>
                            <p class="text-gray-600">We're here to help you anytime</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="py-16">
    <div class="max-w-6xl mx-auto px-4">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-gray-800 mb-4">Find Us</h2>
            <p class="text-gray-600">Located in the heart of Butwal, Nepal</p>
        </div>
        
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3533.1048784063028!2d83.4473239!3d27.683153200000003!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3996876c4aacfd3b%3A0x5ec22cae32c0469!2sShahi%20Land%20Hotel!5e0!3m2!1sen!2snp!4v1765575652759!5m2!1sen!2snp" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>
</section>

<script>
$(document).ready(function() {

    
    // AJAX form submission with reCAPTCHA Enterprise
    $('#contact-form').on('submit', function(e) {
        e.preventDefault();
        
        const submitBtn = $('#submit-btn');
        const btnText = $('#btn-text');
        const sendIcon = $('#send-icon');
        const loadingIcon = $('#loading-icon');
        const alertContainer = $('#alert-container');
        
        // Show loading state
        submitBtn.prop('disabled', true);
        btnText.text('Sending...');
        sendIcon.addClass('hidden');
        loadingIcon.removeClass('hidden');
        alertContainer.empty();
        
        // Execute reCAPTCHA Enterprise
        grecaptcha.enterprise.ready(async function() {
            const token = await grecaptcha.enterprise.execute('{{ env('RECAPTCHA_SITE_KEY') }}', {action: 'contact'});
            $('#recaptcha_token').val(token);
            
            // Submit form via AJAX
            $.ajax({
                url: $('#contact-form').attr('action'),
                method: 'POST',
                data: $('#contact-form').serialize(),
                success: function(response) {
                    const message = response && response.message ? response.message : 'Thank you for your message! We will get back to you soon.';
                    alertContainer.html('<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">' + message + '</div>');
                    $('#contact-form')[0].reset();

                },
                error: function(xhr) {
                    let message = 'Sorry, there was an error sending your message. Please try again.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        message = xhr.responseJSON.message;
                    } else if (xhr.responseText) {
                        try {
                            const errorData = JSON.parse(xhr.responseText);
                            message = errorData.message || message;
                        } catch (e) {
                            console.error('Error parsing response:', e);
                        }
                    }
                    alertContainer.html('<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">' + message + '</div>');
                },
                complete: function() {
                    // Reset button state
                    submitBtn.prop('disabled', false);
                    btnText.text('Send Message');
                    sendIcon.removeClass('hidden');
                    loadingIcon.addClass('hidden');
                }
            });
        }.bind(this));
    });
});
</script>
@endsection