@extends('admin.layouts.app')

@section('title', 'Apartments Management')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Apartments Management</h1>
        <button onclick="openModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium">
            <i class="fa fa-plus mr-2"></i>Add Apartment
        </button>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow">
        <div class="p-6">
            <table id="homestaysTable" class="w-full">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Capacity</th>
                        <th>Availability</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Apartment Modal -->
<div id="homestayModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-4xl w-full max-h-screen overflow-y-auto">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 id="modalTitle" class="text-lg font-semibold text-gray-900 dark:text-white">Add Apartment</h3>
                    <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fa fa-times"></i>
                    </button>
                </div>
                
                <form id="homestayForm" enctype="multipart/form-data">
                    <input type="hidden" id="homestayId">
                    
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Apartment Name</label>
                            <input type="text" id="name" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Location</label>
                            <input type="text" id="location" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        </div>
                    </div>
                    

                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Description</label>
                        <textarea id="description" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" rows="4"></textarea>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Apartment Details</label>
                        <textarea id="room_details" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" rows="6"></textarea>
                    </div>
                    
                    <div class="grid grid-cols-3 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Max Guests</label>
                            <input type="number" id="max_guests" min="1" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        </div>
                        

                    </div>
                    

                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Images</label>
                        <input type="file" id="images" multiple accept="image/*" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <p class="text-sm text-gray-500 mt-1">Select multiple images for the room</p>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Amenities</label>
                            <div class="grid grid-cols-2 gap-2 max-h-32 overflow-y-auto border border-gray-300 rounded-lg p-3">
                                <label class="flex items-center"><input type="checkbox" name="amenities" value="WiFi" class="mr-2"> WiFi</label>
                                <label class="flex items-center"><input type="checkbox" name="amenities" value="Air Conditioning" class="mr-2"> Air Conditioning</label>
                                <label class="flex items-center"><input type="checkbox" name="amenities" value="Kitchen" class="mr-2"> Kitchen</label>
                                <label class="flex items-center"><input type="checkbox" name="amenities" value="Parking" class="mr-2"> Parking</label>
                                <label class="flex items-center"><input type="checkbox" name="amenities" value="Pool" class="mr-2"> Pool</label>
                                <label class="flex items-center"><input type="checkbox" name="amenities" value="TV" class="mr-2"> TV</label>
                                <label class="flex items-center"><input type="checkbox" name="amenities" value="Washing Machine" class="mr-2"> Washing Machine</label>
                                <label class="flex items-center"><input type="checkbox" name="amenities" value="Balcony" class="mr-2"> Balcony</label>
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status</label>
                            <select id="is_active" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Pricing Section -->
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold mb-4">Guest-Based Pricing <span class="text-red-500">*</span></h3>
                        <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                            <div class="mb-3">
                                <button type="button" onclick="addFormPricingRow()" class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700">
                                    <i class="fa fa-plus mr-1"></i>Add Price Tier
                                </button>
                                <p class="text-sm text-gray-600 mt-2">At least one pricing tier is required.</p>
                            </div>
                            <div id="formPricingRows" class="space-y-3">
                                <!-- Pricing rows will be added here -->
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="closeModal()" class="px-4 py-2 text-gray-600 border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</button>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Save Apartment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Pricing Modal -->
<div id="pricingModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-3xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Manage Pricing</h3>
                    <button onclick="closePricingModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fa fa-times"></i>
                    </button>
                </div>
                
                <div id="pricingContainer">
                    <div class="mb-4">
                        <button onclick="addPricingRow()" class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700">
                            <i class="fa fa-plus mr-1"></i>Add Price Tier
                        </button>
                    </div>
                    
                    <div id="pricingRows" class="space-y-3">
                        <!-- Pricing rows will be added here -->
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200 dark:border-gray-700">
                    <button onclick="closePricingModal()" class="px-4 py-2 text-gray-600 dark:text-gray-400 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700">Cancel</button>
                    <button onclick="savePricing()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Save Pricing</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Availability Modal -->
<div id="availabilityModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6 pb-4 border-b border-gray-200">
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white">Availability Calendar</h3>
                        <p id="roomName" class="text-sm text-gray-600 mt-1">Loading room details...</p>
                    </div>
                    <button onclick="closeAvailabilityModal()" class="text-gray-400 hover:text-gray-600 hover:bg-gray-100 p-2 rounded-full transition-colors">
                        <i class="fa fa-times text-lg"></i>
                    </button>
                </div>
                
                <!-- Loading State -->
                <div id="calendarLoading" class="hidden text-center py-8">
                    <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
                    <p class="mt-2 text-gray-600">Loading calendar...</p>
                </div>
                
                <div id="calendarContent">
                
                <!-- Calendar Navigation -->
                <div class="flex justify-between items-center mb-6 bg-gray-50 p-4 rounded-lg">
                    <button onclick="previousMonth()" class="flex items-center justify-center w-10 h-10 bg-white border border-gray-300 rounded-full hover:bg-gray-100 transition-colors">
                        <i class="fa fa-chevron-left text-gray-600"></i>
                    </button>
                    <h4 id="calendarMonth" class="text-xl font-bold text-gray-800"></h4>
                    <button onclick="nextMonth()" class="flex items-center justify-center w-10 h-10 bg-white border border-gray-300 rounded-full hover:bg-gray-100 transition-colors">
                        <i class="fa fa-chevron-right text-gray-600"></i>
                    </button>
                </div>
                
                <!-- Legend -->
                <div class="flex flex-wrap gap-4 mb-6 p-4 bg-gray-50 rounded-lg">
                    <div class="flex items-center space-x-2">
                        <div class="w-5 h-5 bg-orange-100 border-2 border-orange-400 rounded-md shadow-sm"></div>
                        <span class="text-sm font-medium text-gray-700">Booked</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="w-5 h-5 bg-red-100 border-2 border-red-400 rounded-md shadow-sm"></div>
                        <span class="text-sm font-medium text-gray-700">Unavailable</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="w-5 h-5 bg-white border-2 border-gray-300 rounded-md shadow-sm"></div>
                        <span class="text-sm font-medium text-gray-700">Available</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="w-5 h-5 bg-gray-200 border-2 border-gray-400 rounded-md shadow-sm"></div>
                        <span class="text-sm font-medium text-gray-700">Past Date</span>
                    </div>
                </div>
                
                <!-- Calendar Grid -->
                <div class="border border-gray-200 rounded-xl overflow-hidden shadow-sm">
                    <div class="grid grid-cols-7 bg-gradient-to-r from-blue-50 to-indigo-50">
                        <div class="p-4 text-center font-bold text-sm text-gray-700 border-r border-gray-200 last:border-r-0">Sun</div>
                        <div class="p-4 text-center font-bold text-sm text-gray-700 border-r border-gray-200 last:border-r-0">Mon</div>
                        <div class="p-4 text-center font-bold text-sm text-gray-700 border-r border-gray-200 last:border-r-0">Tue</div>
                        <div class="p-4 text-center font-bold text-sm text-gray-700 border-r border-gray-200 last:border-r-0">Wed</div>
                        <div class="p-4 text-center font-bold text-sm text-gray-700 border-r border-gray-200 last:border-r-0">Thu</div>
                        <div class="p-4 text-center font-bold text-sm text-gray-700 border-r border-gray-200 last:border-r-0">Fri</div>
                        <div class="p-4 text-center font-bold text-sm text-gray-700">Sat</div>
                    </div>
                    <div id="calendarDays" class="grid grid-cols-7 bg-white">
                        <!-- Calendar days will be generated here -->
                    </div>
                </div>
                
                <!-- Bulk Actions -->
                <div class="mt-6 p-6 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl border border-blue-200">
                    <div class="flex items-center mb-4">
                        <i class="fa fa-calendar-alt text-blue-600 mr-2"></i>
                        <h5 class="font-bold text-gray-800">Bulk Update Availability</h5>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Start Date</label>
                            <input type="date" id="bulkStartDate" min="{{ date('Y-m-d') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" onchange="updateEndDateMin()">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">End Date</label>
                            <input type="date" id="bulkEndDate" min="{{ date('Y-m-d') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
                            <select id="bulkStatus" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                <option value="1">✅ Available</option>
                                <option value="0">❌ Unavailable</option>
                            </select>
                        </div>
                    </div>
                    <button onclick="bulkUpdateAvailability()" class="mt-4 px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-lg hover:from-blue-700 hover:to-indigo-700 transition-all duration-200 font-semibold shadow-md hover:shadow-lg">
                        <i class="fa fa-sync-alt mr-2"></i>Update Date Range
                    </button>
                </div>
                
                </div>
                
                <div class="flex justify-end mt-6 pt-4 border-t border-gray-200">
                    <button onclick="closeAvailabilityModal()" class="px-6 py-2 text-gray-600 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors font-medium">
                        <i class="fa fa-times mr-2"></i>Close
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/4.9.11/tinymce.min.js"></script>

<script>
let table;

$(document).ready(function() {
    // Initialize TinyMCE editors
    tinymce.init({
        selector: '#description, #room_details',
        height: 300,
        plugins: 'advlist autolink lists link image charmap print preview hr anchor pagebreak searchreplace wordcount visualblocks visualchars code fullscreen insertdatetime media nonbreaking save table contextmenu directionality emoticons template paste textcolor colorpicker textpattern imagetools',
        toolbar1: 'insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image',
        toolbar2: 'print preview media | forecolor backcolor emoticons | codesample',
        image_advtab: true,
        images_upload_url: '/admin/rooms/upload-image',
        images_upload_handler: function (blobInfo, success, failure) {
            var xhr, formData;
            xhr = new XMLHttpRequest();
            xhr.withCredentials = false;
            xhr.open('POST', '/admin/rooms/upload-image');
            xhr.setRequestHeader('X-CSRF-TOKEN', document.querySelector('meta[name="csrf-token"]').content);
            xhr.onload = function() {
                var json;
                if (xhr.status != 200) {
                    failure('HTTP Error: ' + xhr.status);
                    return;
                }
                json = JSON.parse(xhr.responseText);
                if (!json || typeof json.location != 'string') {
                    failure('Invalid JSON: ' + xhr.responseText);
                    return;
                }
                success(json.location);
            };
            formData = new FormData();
            formData.append('file', blobInfo.blob(), blobInfo.filename());
            xhr.send(formData);
        }
    });
    table = $('#homestaysTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route("admin.rooms.data") }}',
        columns: [
            { data: 'image', name: 'image', orderable: false, searchable: false },
            { data: 'name', name: 'name' },
            { data: 'price', name: 'price', orderable: false },
            { data: 'capacity', name: 'capacity', orderable: false },
            { data: 'availability', name: 'availability', orderable: false, searchable: false },
            { data: 'status', name: 'status', orderable: false },
            { data: 'created_at', name: 'created_at' },
            { data: 'actions', name: 'actions', orderable: false, searchable: false }
        ],
        order: [[6, 'desc']]
    });
});

function openModal() {
    document.getElementById('modalTitle').textContent = 'Add Apartment';
    document.getElementById('homestayForm').reset();
    document.getElementById('homestayId').value = '';
    document.querySelectorAll('input[name="amenities"]').forEach(cb => cb.checked = false);
    document.getElementById('formPricingRows').innerHTML = '';
    const descEditor = tinymce.get('description');
    const roomEditor = tinymce.get('room_details');
    if (descEditor) descEditor.setContent('');
    if (roomEditor) roomEditor.setContent('');
    document.getElementById('description').value = '';
    document.getElementById('room_details').value = '';
    document.getElementById('homestayModal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('homestayModal').classList.add('hidden');
}

function closePricingModal() {
    document.getElementById('pricingModal').classList.add('hidden');
    currentHomestayId = null;
}

function editHomestay(id) {
    fetch(`/admin/rooms/${id}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('modalTitle').textContent = 'Edit Apartment';
            document.getElementById('homestayId').value = data.id;
            document.getElementById('name').value = data.name;
            document.getElementById('location').value = data.location;
            const descEditor = tinymce.get('description');
            const roomEditor = tinymce.get('room_details');
            if (descEditor) descEditor.setContent(data.description || '');
            if (roomEditor) roomEditor.setContent(data.room_details || '');
            document.getElementById('description').value = data.description || '';
            document.getElementById('room_details').value = data.room_details || '';


            document.getElementById('max_guests').value = data.max_guests;
            document.getElementById('bedrooms').value = data.bedrooms;
            document.getElementById('bathrooms').value = data.bathrooms;
            document.getElementById('is_active').value = data.is_active ? '1' : '0';
            
            // Set amenities
            document.querySelectorAll('input[name="amenities"]').forEach(cb => {
                cb.checked = data.amenities && data.amenities.includes(cb.value);
            });
            
            // Load pricing data
            loadFormPricing(data.id);
            
            document.getElementById('homestayModal').classList.remove('hidden');
        });
}

function deleteHomestay(id) {
    if (confirm('Are you sure you want to delete this room?')) {
        fetch(`/admin/rooms/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                toastr.success(data.message);
                table.ajax.reload();
            } else {
                toastr.error(data.message || 'An error occurred');
            }
        });
    }
}

document.getElementById('homestayForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const id = document.getElementById('homestayId').value;
    const url = id ? `/admin/rooms/${id}` : '/admin/rooms';
    const method = id ? 'PUT' : 'POST';
    
    const formData = new FormData();
    formData.append('name', document.getElementById('name').value);
    formData.append('location', document.getElementById('location').value);
    const descEditor = tinymce.get('description');
    const roomEditor = tinymce.get('room_details');
    formData.append('description', descEditor ? descEditor.getContent() : document.getElementById('description').value);
    formData.append('room_details', roomEditor ? roomEditor.getContent() : document.getElementById('room_details').value);
    formData.append('price_per_night', 0);

    formData.append('max_guests', document.getElementById('max_guests').value);
    formData.append('bedrooms', document.getElementById('bedrooms').value);
    formData.append('bathrooms', document.getElementById('bathrooms').value);
    formData.append('is_active', document.getElementById('is_active').value === '1');
    
    // Add amenities
    const amenities = [];
    document.querySelectorAll('input[name="amenities"]:checked').forEach(cb => {
        amenities.push(cb.value);
    });
    formData.append('amenities', JSON.stringify(amenities));
    
    // Add pricing data
    const pricingData = getFormPricingData();
    console.log('Pricing data:', pricingData);
    
    // Validate pricing data
    if (pricingData.length === 0) {
        toastr.error('At least one pricing tier is required.');
        return;
    }
    
    formData.append('pricing', JSON.stringify(pricingData));
    console.log('FormData pricing:', formData.get('pricing'));
    
    // Add images
    const images = document.getElementById('images').files;
    for (let i = 0; i < images.length; i++) {
        formData.append('images[]', images[i]);
    }
    
    if (method === 'PUT') {
        formData.append('_method', 'PUT');
    }
    
    fetch(url, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: formData
    })
    .then(response => {
        console.log('Response status:', response.status);
        return response.text().then(text => {
            console.log('Response text:', text);
            try {
                return JSON.parse(text);
            } catch (e) {
                console.error('JSON parse error:', e);
                throw new Error('Invalid JSON response: ' + text);
            }
        });
    })
    .then(data => {
        console.log('Parsed data:', data);
        if (data.success) {
            toastr.success(data.message);
            closeModal();
            table.ajax.reload();
        } else {
            console.error('Server error:', data);
            if (data.errors) {
                Object.keys(data.errors).forEach(key => {
                    toastr.error(key + ': ' + data.errors[key].join(', '));
                });
            } else {
                toastr.error(data.message || 'An error occurred');
            }
        }
    })
    .catch(error => {
        console.error('Fetch error:', error);
        toastr.error('Network error: ' + error.message);
    });
});

let currentHomestayId = null;
let pricingRowCount = 0;

function managePricing(id) {
    currentHomestayId = id;
    pricingRowCount = 0;
    document.getElementById('pricingRows').innerHTML = '';
    
    // Load existing pricing
    $.get(`/admin/rooms/${id}/pricing`)
        .done(function(data) {
            if (data.length > 0) {
                data.forEach(pricing => {
                    addPricingRow(pricing.guest_count, pricing.price_per_night);
                });
            } else {
                addPricingRow();
            }
        })
        .fail(function() {
            addPricingRow();
        });
    
    document.getElementById('pricingModal').classList.remove('hidden');
}

function closePricingModal() {
    document.getElementById('pricingModal').classList.add('hidden');
    currentHomestayId = null;
}

function addPricingRow(guestCount = '', price = '') {
    pricingRowCount++;
    const currencySymbol = '{{ \App\Models\Setting::get('currency_symbol') ?? 'Rs ' }}';
    const row = document.createElement('div');
    row.className = 'flex items-center space-x-3 pricing-row';
    row.innerHTML = `
        <div class="flex-1">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Guest Count</label>
            <input type="number" class="guest-count w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" min="1" value="${guestCount}" required>
        </div>
        <div class="flex-1">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Price per Night (${currencySymbol})</label>
            <input type="number" class="price-per-night w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" min="0" step="0.01" value="${price}" required>
        </div>
        <div class="pt-6">
            <button type="button" onclick="removePricingRow(this)" class="text-red-600 hover:text-red-900">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
            </button>
        </div>
    `;
    document.getElementById('pricingRows').appendChild(row);
}

function removePricingRow(button) {
    button.closest('.pricing-row').remove();
}

function savePricing() {
    const rows = document.querySelectorAll('.pricing-row');
    const pricing = [];
    
    rows.forEach(row => {
        const guestCount = row.querySelector('.guest-count').value;
        const pricePerNight = row.querySelector('.price-per-night').value;
        
        if (guestCount && pricePerNight) {
            pricing.push({
                guest_count: parseInt(guestCount),
                price_per_night: parseFloat(pricePerNight)
            });
        }
    });
    
    if (pricing.length === 0) {
        toastr.error('Please add at least one pricing tier');
        return;
    }
    
    $.ajax({
        url: `/admin/rooms/${currentHomestayId}/pricing`,
        type: 'POST',
        data: { pricing: pricing },
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    })
    .done(function(data) {
        if (data.success) {
            toastr.success(data.message);
            closePricingModal();
        } else {
            toastr.error(data.message || 'An error occurred');
        }
    })
    .fail(function() {
        toastr.error('An error occurred while saving pricing');
    });
}

let currentCalendarDate = new Date();
let availabilityData = {};
let bookingData = {};

function manageAvailability(id) {
    currentHomestayId = id;
    currentCalendarDate = new Date();
    
    // Show modal and loading state
    document.getElementById('availabilityModal').classList.remove('hidden');
    document.getElementById('calendarLoading').classList.remove('hidden');
    document.getElementById('calendarContent').classList.add('hidden');
    
    // Load room details
    fetch(`/admin/rooms/${id}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('roomName').textContent = data.name;
        })
        .catch(() => {
            document.getElementById('roomName').textContent = 'Apartment Details';
        });
    
    loadAvailabilityData();
    
    // Reset bulk form
    document.getElementById('bulkStartDate').value = '';
    document.getElementById('bulkEndDate').value = '';
    document.getElementById('bulkStatus').value = '1';
    document.getElementById('bulkEndDate').min = new Date().toISOString().split('T')[0];
}

function closeAvailabilityModal() {
    document.getElementById('availabilityModal').classList.add('hidden');
    currentHomestayId = null;
    availabilityData = {};
    bookingData = {};
}

function loadAvailabilityData() {
    $.get(`/admin/rooms/${currentHomestayId}/availability`)
        .done(function(response) {
            availabilityData = {};
            bookingData = response.bookings || {};
            
            if (response.availability && response.availability.length > 0) {
                response.availability.forEach(item => {
                    availabilityData[item.date] = item.is_available;
                });
            }
            
            renderCalendar();
            document.getElementById('calendarLoading').classList.add('hidden');
            document.getElementById('calendarContent').classList.remove('hidden');
        })
        .fail(function() {
            renderCalendar();
            document.getElementById('calendarLoading').classList.add('hidden');
            document.getElementById('calendarContent').classList.remove('hidden');
        });
}

function renderCalendar() {
    const year = currentCalendarDate.getFullYear();
    const month = currentCalendarDate.getMonth();
    
    // Update month header
    const monthNames = ['January', 'February', 'March', 'April', 'May', 'June',
        'July', 'August', 'September', 'October', 'November', 'December'];
    document.getElementById('calendarMonth').textContent = `${monthNames[month]} ${year}`;
    
    // Clear calendar days
    const calendarDays = document.getElementById('calendarDays');
    calendarDays.innerHTML = '';
    
    // Get first day of month and number of days
    const firstDay = new Date(year, month, 1).getDay();
    const daysInMonth = new Date(year, month + 1, 0).getDate();
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    
    // Add empty cells for days before month starts
    for (let i = 0; i < firstDay; i++) {
        const emptyDay = document.createElement('div');
        emptyDay.className = 'h-16 border-b border-r border-gray-200 bg-gray-50';
        calendarDays.appendChild(emptyDay);
    }
    
    // Add days of the month
    for (let day = 1; day <= daysInMonth; day++) {
        const date = new Date(year, month, day);
        const dateStr = `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}-${String(date.getDate()).padStart(2, '0')}`;
        const isPast = date < today;
        const isToday = date.toDateString() === new Date().toDateString();
        
        const dayElement = document.createElement('div');
        const booking = bookingData[dateStr];
        const availability = availabilityData[dateStr];
        
        // Set base classes
        dayElement.className = 'border-b border-r border-gray-200 flex flex-col items-center justify-center relative transition-all duration-200';
        
        if (booking) {
            dayElement.className += ' h-20 p-1 bg-orange-100 border-orange-300 text-orange-800 cursor-not-allowed';
            dayElement.title = `Booked by ${booking.guest_name} (Booking #${booking.booking_id})`;
        } else if (isPast) {
            dayElement.className += ' h-16 bg-gray-100 text-gray-400 cursor-not-allowed';
        } else if (availability === false) {
            dayElement.className += ' h-16 bg-red-100 border-red-300 text-red-800';
        } else {
            dayElement.className += ' h-16 bg-white text-gray-700';
        }
        
        // Add today indicator
        let todayIndicator = '';
        if (isToday) {
            todayIndicator = '<div class="absolute top-1 right-1 w-2 h-2 bg-blue-500 rounded-full"></div>';
        }
        
        // Build day content
        let dayContent = '';
        if (booking) {
            const customerName = booking.guest_name && booking.guest_name.length > 10 ? 
                booking.guest_name.substring(0, 10) + '...' : 
                (booking.guest_name || 'Booked');
            
            dayContent = `
                ${todayIndicator}
                <div class="text-sm font-bold">${day}</div>
                <div class="text-xs text-orange-700 font-medium text-center leading-tight">${customerName}</div>
                <div class="text-xs text-orange-600">Night ${booking.current_night}/${booking.total_nights}</div>
            `;
        } else {
            let statusIcon = '';
            if (!isPast && availability === false) {
                statusIcon = '<div class="text-xs text-red-600 mt-1">✗</div>';
            }
            
            dayContent = `
                ${todayIndicator}
                <div class="text-sm font-semibold">${day}</div>
                ${statusIcon}
            `;
        }
        
        dayElement.innerHTML = dayContent;
        calendarDays.appendChild(dayElement);
    }
}


function toggleDateAvailability(dateStr, element) {
    const currentStatus = availabilityData[dateStr];
    const newStatus = currentStatus === false ? true : (currentStatus === true ? undefined : false);
    
    updateSingleAvailability(dateStr, newStatus, element);
}

function updateSingleAvailability(date, isAvailable, element) {
    $.ajax({
        url: `/admin/rooms/${currentHomestayId}/availability`,
        method: 'POST',
        data: {
            date: date,
            is_available: isAvailable === undefined ? true : isAvailable,
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            if (response.success) {
                availabilityData[date] = isAvailable;
                
                // Update visual appearance
                element.className = element.className.replace(/bg-(green|red|white)-(100|200) border-(green|red)-300 text-(green|red)-800 hover:bg-(green|red|blue)-(50|200)/g, '');
                if (isAvailable === true) {
                    element.className += ' bg-green-100 border-green-300 text-green-800 hover:bg-green-200';
                    element.innerHTML = element.innerHTML.replace(/<div class="text-xs text-(green|red)-600 mt-1">.*<\/div>/, '<div class="text-xs text-green-600 mt-1">✓</div>');
                } else if (isAvailable === false) {
                    element.className += ' bg-red-100 border-red-300 text-red-800 hover:bg-red-200';
                    element.innerHTML = element.innerHTML.replace(/<div class="text-xs text-(green|red)-600 mt-1">.*<\/div>/, '<div class="text-xs text-red-600 mt-1">✗</div>');
                } else {
                    element.className += ' bg-white hover:bg-blue-50 text-gray-700';
                    element.innerHTML = element.innerHTML.replace(/<div class="text-xs text-(green|red)-600 mt-1">.*<\/div>/, '');
                }
                
                table.ajax.reload();
            } else {
                toastr.error(response.message || 'An error occurred');
            }
        },
        error: function() {
            toastr.error('An error occurred');
        }
    });
}

function previousMonth() {
    currentCalendarDate.setMonth(currentCalendarDate.getMonth() - 1);
    renderCalendar();
}

function nextMonth() {
    currentCalendarDate.setMonth(currentCalendarDate.getMonth() + 1);
    renderCalendar();
}

function checkForBookedDatesInRange(startDate, endDate) {
    const bookedDates = [];
    const start = new Date(startDate);
    const end = new Date(endDate);
    
    for (let date = new Date(start); date <= end; date.setDate(date.getDate() + 1)) {
        const dateStr = date.getFullYear() + '-' + String(date.getMonth() + 1).padStart(2, '0') + '-' + String(date.getDate()).padStart(2, '0');
        if (bookingData[dateStr]) {
            bookedDates.push(dateStr);
        }
    }
    
    return bookedDates;
}

function updateEndDateMin() {
    const startDate = document.getElementById('bulkStartDate').value;
    const endDateInput = document.getElementById('bulkEndDate');
    
    if (startDate) {
        endDateInput.min = startDate;
        // Clear end date if it's before the new start date
        if (endDateInput.value && new Date(endDateInput.value) < new Date(startDate)) {
            endDateInput.value = '';
        }
    }
}

function bulkUpdateAvailability() {
    const startDate = document.getElementById('bulkStartDate').value;
    const endDate = document.getElementById('bulkEndDate').value;
    const isAvailable = document.getElementById('bulkStatus').value === '1';
    
    if (!startDate || !endDate) {
        toastr.error('Please select both start and end dates');
        return;
    }
    
    if (new Date(startDate) > new Date(endDate)) {
        toastr.error('Start date must be before or equal to end date');
        return;
    }
    
    // Check if dates are in the past
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    
    if (new Date(startDate) < today) {
        toastr.error('Start date cannot be in the past');
        return;
    }
    
    // Check if any dates in the range are booked
    const hasBookedDates = checkForBookedDatesInRange(startDate, endDate);
    if (hasBookedDates.length > 0) {
        const bookedDatesStr = hasBookedDates.join(', ');
        toastr.error(`Cannot update availability for booked dates: ${bookedDatesStr}`);
        return;
    }
    
    $.ajax({
        url: '/admin/availability/bulk-update',
        method: 'POST',
        data: {
            homestay_id: currentHomestayId,
            start_date: startDate,
            end_date: endDate,
            is_available: isAvailable,
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            if (response.success) {
                toastr.success(response.message);
                loadAvailabilityData();
                table.ajax.reload();
                
                // Clear bulk form
                document.getElementById('bulkStartDate').value = '';
                document.getElementById('bulkEndDate').value = '';
            } else {
                toastr.error(response.message || 'An error occurred');
            }
        },
        error: function() {
            toastr.error('An error occurred');
        }
    });
}

// Form pricing functions
function addFormPricingRow(guestCount = '', price = '') {
    console.log('addFormPricingRow called with:', guestCount, price);
    const currencySymbol = '{{ \App\Models\Setting::get('currency_symbol') ?? 'Rs ' }}';
    const row = document.createElement('div');
    row.className = 'flex items-center space-x-3 form-pricing-row';
    row.innerHTML = `
        <div class="flex-1">
            <input type="number" class="form-guest-count w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" min="1" value="${guestCount}" placeholder="Guest count">
        </div>
        <div class="flex-1">
            <input type="number" class="form-price-per-night w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" min="0" step="0.01" value="${price}" placeholder="Price (${currencySymbol})">
        </div>
        <div>
            <button type="button" onclick="removeFormPricingRow(this)" class="text-red-600 hover:text-red-900">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
            </button>
        </div>
    `;
    document.getElementById('formPricingRows').appendChild(row);
}

function removeFormPricingRow(button) {
    button.closest('.form-pricing-row').remove();
}

function loadFormPricing(homestayId) {
    document.getElementById('formPricingRows').innerHTML = '';
    $.get(`/admin/rooms/${homestayId}/pricing`)
        .done(function(data) {
            if (data.length > 0) {
                data.forEach(pricing => {
                    addFormPricingRow(pricing.guest_count, pricing.price_per_night);
                });
            }
        });
}

function getFormPricingData() {
    const rows = document.querySelectorAll('.form-pricing-row');
    const pricing = [];
    
    rows.forEach(row => {
        const guestCount = row.querySelector('.form-guest-count').value;
        const pricePerNight = row.querySelector('.form-price-per-night').value;
        
        if (guestCount && pricePerNight) {
            pricing.push({
                guest_count: parseInt(guestCount),
                price_per_night: parseFloat(pricePerNight)
            });
        }
    });
    
    return pricing;
}
</script>
@endsection