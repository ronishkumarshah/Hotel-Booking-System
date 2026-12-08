@extends('admin.layouts.app')

@section('title', 'About Settings')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">About Page Settings</h1>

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

    @if($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
        <ul class="list-disc list-inside">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <form action="{{ route('admin.settings.about') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">About Title</label>
                    <input type="text" name="about_title" value="{{ \App\Models\Setting::get('about_title') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">About Subtitle</label>
                    <input type="text" name="about_subtitle" value="{{ \App\Models\Setting::get('about_subtitle') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">About Description</label>
                <textarea name="about_description" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">{{ \App\Models\Setting::get('about_description') }}</textarea>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">About Description 2</label>
                <textarea name="about_description_2" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">{{ \App\Models\Setting::get('about_description_2') }}</textarea>
            </div>

            <div class="mb-6">
                <h3 class="text-lg font-semibold mb-4">Images</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Building Image</label>
                        <div class="flex items-center space-x-4">
                            @if(\App\Models\Setting::get('about_building_image'))
                                <img src="{{ asset('storage/' . \App\Models\Setting::get('about_building_image')) }}" class="w-16 h-16 rounded object-cover" id="building-image-preview">
                            @else
                                <div class="w-16 h-16 rounded bg-gray-200 flex items-center justify-center" id="building-image-preview">
                                    <span class="text-gray-500 text-xs">Building</span>
                                </div>
                            @endif
                            <div>
                                <input type="file" name="about_building_image" accept="image/*" class="px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" onchange="previewImage(this, 'building-image-preview')">
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Interior Image</label>
                        <div class="flex items-center space-x-4">
                            @if(\App\Models\Setting::get('about_interior_image'))
                                <img src="{{ asset('storage/' . \App\Models\Setting::get('about_interior_image')) }}" class="w-16 h-16 rounded object-cover" id="interior-image-preview">
                            @else
                                <div class="w-16 h-16 rounded bg-gray-200 flex items-center justify-center" id="interior-image-preview">
                                    <span class="text-gray-500 text-xs">Interior</span>
                                </div>
                            @endif
                            <div>
                                <input type="file" name="about_interior_image" accept="image/*" class="px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" onchange="previewImage(this, 'interior-image-preview')">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mb-6">
                <h3 class="text-lg font-semibold mb-4">FAQ Section</h3>
                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">FAQ 1 Question</label>
                        <input type="text" name="about_faq_1_question" value="{{ \App\Models\Setting::get('about_faq_1_question') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">FAQ 1 Answer</label>
                        <textarea name="about_faq_1_answer" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">{{ \App\Models\Setting::get('about_faq_1_answer') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">FAQ 2 Question</label>
                        <input type="text" name="about_faq_2_question" value="{{ \App\Models\Setting::get('about_faq_2_question') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">FAQ 2 Answer</label>
                        <textarea name="about_faq_2_answer" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">{{ \App\Models\Setting::get('about_faq_2_answer') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="mb-6">
                <h3 class="text-lg font-semibold mb-4">Facilities</h3>
                <div id="facilities-container">
                    @php
                        $facilities = json_decode(\App\Models\Setting::get('facilities', '[]'), true);
                    @endphp
                    @foreach($facilities as $index => $facility)
                    <div class="facility-item grid grid-cols-1 md:grid-cols-3 gap-4 mb-4 p-4 border rounded-lg">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Facility Name</label>
                            <input type="text" name="facilities[{{ $index }}][name]" value="{{ $facility['name'] ?? '' }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Description</label>
                            <input type="text" name="facilities[{{ $index }}][description]" value="{{ $facility['description'] ?? '' }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div class="flex items-end">
                            <div class="flex-1 mr-2">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Icon (FontAwesome class)</label>
                                <input type="text" name="facilities[{{ $index }}][icon]" value="{{ $facility['icon'] ?? '' }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="fa-wifi">
                            </div>
                            <button type="button" onclick="removeFacility(this)" class="bg-red-600 text-white px-3 py-2 rounded-lg hover:bg-red-700 h-10">
                                <i class="fa fa-trash"></i>
                            </button>
                        </div>
                    </div>
                    @endforeach
                </div>
                <button type="button" onclick="addFacility()" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 mb-4">
                    Add Facility
                </button>
            </div>

            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                Update About Settings
            </button>
        </form>
    </div>
</div>

<script>
let facilityIndex = {{ count($facilities) }};

function previewImage(input, previewId) {
    const preview = document.getElementById(previewId);
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = `<img src="${e.target.result}" class="w-16 h-16 rounded object-cover">`;
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function addFacility() {
    const container = document.getElementById('facilities-container');
    const facilityHtml = `
        <div class="facility-item grid grid-cols-1 md:grid-cols-3 gap-4 mb-4 p-4 border rounded-lg">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Facility Name</label>
                <input type="text" name="facilities[${facilityIndex}][name]" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Description</label>
                <input type="text" name="facilities[${facilityIndex}][description]" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="flex items-end">
                <div class="flex-1 mr-2">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Icon (FontAwesome class)</label>
                    <input type="text" name="facilities[${facilityIndex}][icon]" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="fa-wifi">
                </div>
                <button type="button" onclick="removeFacility(this)" class="bg-red-600 text-white px-3 py-2 rounded-lg hover:bg-red-700 h-10">
                    <i class="fa fa-trash"></i>
                </button>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', facilityHtml);
    facilityIndex++;
}

function removeFacility(button) {
    button.closest('.facility-item').remove();
}
</script>
@endsection