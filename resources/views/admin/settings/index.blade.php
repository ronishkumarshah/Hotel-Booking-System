@extends('admin.layouts.app')

@section('title', 'Settings - ' . \App\Models\Setting::get('site_name', 'Homestay Admin'))
@section('page-title', 'Settings')

@section('content')
<div class="p-6">

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow">
        <div class="p-4 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-medium text-gray-900 dark:text-white">General Settings</h3>
        </div>
        
        <form method="POST" action="{{ route('admin.settings.general') }}" class="p-4" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Site Name</label>
                    <input type="text" name="site_name" value="{{ old('site_name', \App\Models\Setting::get('site_name', 'Homestay Admin')) }}" 
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" required>
                    @error('site_name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Site Email</label>
                    <input type="email" name="site_email" value="{{ old('site_email', \App\Models\Setting::get('site_email', 'admin@homestay.com')) }}" 
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" required>
                    @error('site_email')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Site Phone</label>
                    <input type="text" name="site_phone" value="{{ old('site_phone', \App\Models\Setting::get('site_phone', '+977-1-4567890')) }}" 
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                    @error('site_phone')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Site Phone 2</label>
                    <input type="text" name="site_phone_2" value="{{ old('site_phone_2', \App\Models\Setting::get('site_phone_2', '')) }}" 
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                    @error('site_phone_2')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Site Address</label>
                    <textarea name="site_address" rows="3" 
                              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">{{ old('site_address', \App\Models\Setting::get('site_address', 'Kathmandu, Nepal')) }}</textarea>
                    @error('site_address')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Currency Symbol</label>
                    <input type="text" name="currency_symbol" value="{{ old('currency_symbol', \App\Models\Setting::get('currency_symbol', 'Rs.')) }}" 
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" placeholder="Rs.">
                    @error('currency_symbol')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Currency Code</label>
                    <input type="text" name="currency_code" value="{{ old('currency_code', \App\Models\Setting::get('currency_code', 'NPR')) }}" 
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" placeholder="NPR">
                    @error('currency_code')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Site Logo</label>
                    <input type="file" name="site_logo" id="logoInput" accept="image/*" 
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Max 2MB, JPG/PNG/GIF. Recommended: 200x50px</p>
                    <div class="mt-2" id="logoPreviewContainer">
                        <img id="logoPreview" src="{{ \App\Models\Setting::get('site_logo') ? asset('storage/' . \App\Models\Setting::get('site_logo')) : 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjUwIiB2aWV3Qm94PSIwIDAgMjAwIDUwIiBmaWxsPSJub25lIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPgo8cmVjdCB3aWR0aD0iMjAwIiBoZWlnaHQ9IjUwIiBmaWxsPSIjRjNGNEY2Ii8+CjxwYXRoIGQ9Ik04NSA5VjQxSDc5VjE1SDcxVjlIODVaTTEwMSAzMkM5OS42NjY3IDMyIDk4LjUgMzEuNjY2NyA5Ny41IDMxQzk2LjUgMzAuMzMzMyA5NS44MzMzIDI5LjMzMzMgOTUuNSAyOEM5NS4xNjY3IDI2LjY2NjcgOTUgMjUgOTUgMjNDOTUgMjEgOTUuMTY2NyAxOS4zMzMzIDk1LjUgMThDOTUuODMzMyAxNi42NjY3IDk2LjUgMTUuNjY2NyA5Ny41IDE1Qzk4LjUgMTQuMzMzMyA5OS42NjY3IDE0IDEwMSAxNEMxMDIuMzMzIDE0IDEwMy41IDE0LjMzMzMgMTA0LjUgMTVDMTA1LjUgMTUuNjY2NyAxMDYuMTY3IDE2LjY2NjcgMTA2LjUgMThDMTA2LjgzMyAxOS4zMzMzIDEwNyAyMSAxMDcgMjNDMTA3IDI1IDEwNi44MzMgMjYuNjY2NyAxMDYuNSAyOEMxMDYuMTY3IDI5LjMzMzMgMTA1LjUgMzAuMzMzMyAxMDQuNSAzMUMxMDMuNSAzMS42NjY3IDEwMi4zMzMgMzIgMTAxIDMyWk0xMDEgMjdDMTAyIDI3IDEwMi42NjcgMjYuNjY2NyAxMDMgMjZDMTAzLjMzMyAyNS4zMzMzIDEwMy41IDI0LjMzMzMgMTAzLjUgMjNDMTAzLjUgMjEuNjY2NyAxMDMuMzMzIDIwLjY2NjcgMTAzIDIwQzEwMi42NjcgMTkuMzMzMyAxMDIgMTkgMTAxIDE5QzEwMCAxOSA5OS4zMzMzIDE5LjMzMzMgOTkgMjBDOTguNjY2NyAyMC42NjY3IDk4LjUgMjEuNjY2NyA5OC41IDIzQzk4LjUgMjQuMzMzMyA5OC42NjY3IDI1LjMzMzMgOTkgMjZDOTkuMzMzMyAyNi42NjY3IDEwMCAyNyAxMDEgMjdaTTEyMSA0MUgxMTVWMzJIMTEwVjI3SDE1VjMySDEyMVY0MVpNMTI5IDQxSDEyM1YxNEgxMzVDMTM2LjY2NyAxNCAxMzggMTQuNSAxMzkgMTUuNUMxNDAgMTYuNSAxNDAuNSAxNy44MzMzIDE0MC41IDE5LjVDMTQwLjUgMjEuMTY2NyAxNDAgMjIuNSAxMzkgMjMuNUMxMzggMjQuNSAxMzYuNjY3IDI1IDEzNSAyNUgxMjlWNDFaTTEyOSAxOVYyMUgxMzRDMTM0LjY2NyAyMSAxMzUuMTY3IDIwLjgzMzMgMTM1LjUgMjAuNUMxMzUuODMzIDIwLjE2NjcgMTM2IDIwIDEzNiAxOS41QzEzNiAxOSAxMzUuODMzIDE4LjgzMzMgMTM1LjUgMTguNUMxMzUuMTY3IDE4LjE2NjcgMTM0LjY2NyAxOCAxMzQgMThIMTI5VjE5WiIgZmlsbD0iIzlDQTNBRiIvPgo8L3N2Zz4K' }}" alt="Logo" class="h-12 border rounded bg-gray-100">
                    </div>
                    @error('site_logo')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Favicon</label>
                    <input type="file" name="site_favicon" id="faviconInput" accept="image/*" 
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Max 1MB, JPG/PNG/GIF/ICO. Recommended: 32x32px</p>
                    <div class="mt-2" id="faviconPreviewContainer">
                        <img id="faviconPreview" src="{{ \App\Models\Setting::get('site_favicon') ? asset('storage/' . \App\Models\Setting::get('site_favicon')) : 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzIiIGhlaWdodD0iMzIiIHZpZXdCb3g9IjAgMCAzMiAzMiIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjMyIiBoZWlnaHQ9IjMyIiByeD0iNCIgZmlsbD0iI0YzRjRGNiIvPgo8cGF0aCBkPSJNMTYgOEMxOC4yMDkxIDggMjAgOS43OTA4NiAyMCAxMkMyMCAxNC4yMDkxIDE4LjIwOTEgMTYgMTYgMTZDMTMuNzkwOSAxNiAxMiAxNC4yMDkxIDEyIDEyQzEyIDkuNzkwODYgMTMuNzkwOSA4IDE2IDhaIiBmaWxsPSIjOUNBM0FGIi8+CjxwYXRoIGQ9Ik0xNiAyNEMxOS4zMTM3IDI0IDIyIDIxLjMxMzcgMjIgMThIMTBDMTAgMjEuMzEzNyAxMi42ODYzIDI0IDE2IDI0WiIgZmlsbD0iIzlDQTNBRiIvPgo8L3N2Zz4K' }}" alt="Favicon" class="h-8 w-8 border rounded bg-gray-100">
                    </div>
                    @error('site_favicon')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-4 flex justify-end">
                <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors">
                    Update Settings
                </button>
            </div>
        </form>
    </div>

    <!-- SEO Settings -->
    <div class="mt-6 bg-white dark:bg-gray-800 rounded-lg shadow">
        <div class="p-4 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-medium text-gray-900 dark:text-white">SEO Settings</h3>
        </div>
        
        <form method="POST" action="{{ route('admin.settings.seo') }}" class="p-4">
            @csrf
            @method('PUT')
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Meta Title</label>
                    <input type="text" name="meta_title" value="{{ old('meta_title', \App\Models\Setting::get('meta_title', 'Homestay Nepal - Authentic Cultural Experience')) }}" 
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" maxlength="60">
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Recommended: 50-60 characters</p>
                    @error('meta_title')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Meta Description</label>
                    <textarea name="meta_description" rows="3" maxlength="160"
                              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">{{ old('meta_description', \App\Models\Setting::get('meta_description', 'Experience authentic Nepali culture through our homestay program. Stay with local families and discover the real Nepal.')) }}</textarea>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Recommended: 150-160 characters</p>
                    @error('meta_description')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Meta Keywords</label>
                    <input type="text" name="meta_keywords" value="{{ old('meta_keywords', \App\Models\Setting::get('meta_keywords', 'homestay, nepal, cultural experience, local family, authentic travel')) }}" 
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Separate keywords with commas</p>
                    @error('meta_keywords')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-4 flex justify-end">
                <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors">
                    Update SEO Settings
                </button>
            </div>
        </form>
    </div>

    <!-- Analytics -->
    <div class="mt-6 bg-white dark:bg-gray-800 rounded-lg shadow">
        <div class="p-4 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-medium text-gray-900 dark:text-white">Analytics</h3>
        </div>
        
        <form method="POST" action="{{ route('admin.settings.analytics') }}" class="p-4">
            @csrf
            @method('PUT')
            
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Google Analytics ID</label>
                <input type="text" name="google_analytics" value="{{ old('google_analytics', \App\Models\Setting::get('google_analytics')) }}" 
                       class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" placeholder="G-XXXXXXXXXX or UA-XXXXXXXX-X">
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Enter your Google Analytics tracking ID</p>
                @error('google_analytics')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-4 flex justify-end">
                <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors">
                    Update Analytics
                </button>
            </div>
        </form>
    </div>

    <!-- Social Media Settings -->
    <div class="mt-6 bg-white dark:bg-gray-800 rounded-lg shadow">
        <div class="p-4 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-medium text-gray-900 dark:text-white">Social Media</h3>
        </div>
        
        <form method="POST" action="{{ route('admin.settings.social') }}" class="p-4">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Facebook URL</label>
                    <input type="url" name="facebook_url" value="{{ old('facebook_url', \App\Models\Setting::get('facebook_url')) }}" 
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" placeholder="https://facebook.com/yourpage">
                    @error('facebook_url')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Instagram URL</label>
                    <input type="url" name="instagram_url" value="{{ old('instagram_url', \App\Models\Setting::get('instagram_url')) }}" 
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" placeholder="https://instagram.com/youraccount">
                    @error('instagram_url')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">TikTok URL</label>
                    <input type="url" name="tiktok_url" value="{{ old('tiktok_url', \App\Models\Setting::get('tiktok_url')) }}" 
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" placeholder="https://tiktok.com/@youraccount">
                    @error('tiktok_url')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">TripAdvisor URL</label>
                    <input type="url" name="tripadvisor_url" value="{{ old('tripadvisor_url', \App\Models\Setting::get('tripadvisor_url')) }}" 
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" placeholder="https://tripadvisor.com/yourproperty">
                    @error('tripadvisor_url')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Booking.com URL</label>
                    <input type="url" name="booking_url" value="{{ old('booking_url', \App\Models\Setting::get('booking_url')) }}" 
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" placeholder="https://booking.com/yourproperty">
                    @error('booking_url')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-4 flex justify-end">
                <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors">
                    Update Social Media
                </button>
            </div>
        </form>
    </div>
</div>

<div class="mb-20"></div>

<script>
// Logo preview
document.getElementById('logoInput').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const preview = document.getElementById('logoPreview');
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }
});

// Favicon preview
document.getElementById('faviconInput').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const preview = document.getElementById('faviconPreview');
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }
});
</script>
@endsection
