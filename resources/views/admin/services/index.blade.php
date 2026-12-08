@extends('admin.layouts.app')

@section('title', 'Services Management')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Services Management</h1>
        <button onclick="openModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium">
            <i class="fa fa-plus mr-2"></i>Add Service
        </button>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow">
        <div class="p-6">
            <table id="servicesTable" class="w-full">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>

                        <th>Duration</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Service Modal -->
<div id="serviceModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-4xl w-full">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 id="modalTitle" class="text-lg font-semibold text-gray-900 dark:text-white">Add Service</h3>
                    <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fa fa-times"></i>
                    </button>
                </div>
                
                <form id="serviceForm" enctype="multipart/form-data">
                    <input type="hidden" id="serviceId">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Name *</label>
                            <input type="text" id="name" name="name" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Duration</label>
                            <input type="text" id="duration" name="duration" placeholder="e.g., Full Day, Per Hour" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Image</label>
                            <div id="currentImageContainer" class="mb-2 hidden">
                                <img id="currentImage" src="" alt="Current service image" class="w-32 h-24 object-cover rounded-lg border">
                                <p class="text-sm text-gray-500 mt-1">Current image</p>
                            </div>
                            <input type="file" id="image" name="image" accept="image/*" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status</label>
                            <select id="is_active" name="is_active" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                        
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Description *</label>
                            <textarea id="description" name="description" rows="4" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                        </div>
                        
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Features</label>
                            <div id="featuresContainer">
                                <div class="flex mb-2">
                                    <input type="text" name="features[]" placeholder="Enter feature" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 mr-2">
                                    <button type="button" onclick="removeFeature(this)" class="px-3 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600">
                                        <i class="fa fa-minus"></i>
                                    </button>
                                </div>
                            </div>
                            <button type="button" onclick="addFeature()" class="mt-2 px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600">
                                <i class="fa fa-plus mr-2"></i>Add Feature
                            </button>
                        </div>
                    </div>
                    
                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="closeModal()" class="px-4 py-2 text-gray-600 border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</button>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Save Service</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
let table;

$(document).ready(function() {
    table = $('#servicesTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route("admin.services.data") }}',
        columns: [
            { data: 'image', name: 'image', orderable: false, searchable: false },
            { data: 'name', name: 'name' },

            { data: 'duration', name: 'duration' },
            { data: 'status', name: 'status', orderable: false },
            { data: 'created_at', name: 'created_at' },
            { data: 'actions', name: 'actions', orderable: false, searchable: false }
        ]
    });
});

function openModal() {
    document.getElementById('modalTitle').textContent = 'Add Service';
    document.getElementById('serviceForm').reset();
    document.getElementById('serviceId').value = '';
    delete document.getElementById('serviceId').dataset.slug;
    resetFeatures();
    hideCurrentImage();
    document.getElementById('serviceModal').classList.remove('hidden');
}

function hideCurrentImage() {
    document.getElementById('currentImageContainer').classList.add('hidden');
    document.getElementById('currentImage').src = '';
}

function showCurrentImage(imagePath) {
    if (imagePath) {
        document.getElementById('currentImage').src = `http://127.0.0.1:8000/storage/${imagePath}`;
        document.getElementById('currentImageContainer').classList.remove('hidden');
    } else {
        hideCurrentImage();
    }
}

function closeModal() {
    document.getElementById('serviceModal').classList.add('hidden');
}

function resetFeatures() {
    const container = document.getElementById('featuresContainer');
    container.innerHTML = `
        <div class="flex mb-2">
            <input type="text" name="features[]" placeholder="Enter feature" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 mr-2">
            <button type="button" onclick="removeFeature(this)" class="px-3 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600">
                <i class="fa fa-minus"></i>
            </button>
        </div>
    `;
}

function addFeature() {
    const container = document.getElementById('featuresContainer');
    const div = document.createElement('div');
    div.className = 'flex mb-2';
    div.innerHTML = `
        <input type="text" name="features[]" placeholder="Enter feature" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 mr-2">
        <button type="button" onclick="removeFeature(this)" class="px-3 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600">
            <i class="fa fa-minus"></i>
        </button>
    `;
    container.appendChild(div);
}

function removeFeature(button) {
    const container = document.getElementById('featuresContainer');
    if (container.children.length > 1) {
        button.parentElement.remove();
    }
}

function editService(slug) {
    console.log('Editing service with slug:', slug);
    fetch(`/admin/services/${slug}`)
        .then(response => {
            console.log('Response status:', response.status);
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('Service data:', data);
            if (data.error) {
                throw new Error(data.error);
            }
            document.getElementById('modalTitle').textContent = 'Edit Service';
            document.getElementById('serviceId').value = data.id;
            document.getElementById('serviceId').dataset.slug = data.slug;
            document.getElementById('name').value = data.name;
            document.getElementById('description').value = data.description;
            document.getElementById('duration').value = data.duration || '';
            document.getElementById('is_active').value = data.is_active ? '1' : '0';
            
            // Show current image if exists
            showCurrentImage(data.image);
            
            // Load features
            const container = document.getElementById('featuresContainer');
            container.innerHTML = '';
            let features = data.features;
            if (typeof features === 'string') {
                try {
                    features = JSON.parse(features);
                } catch (e) {
                    features = [];
                }
            }
            if (features && Array.isArray(features) && features.length > 0) {
                features.forEach(feature => {
                    const div = document.createElement('div');
                    div.className = 'flex mb-2';
                    div.innerHTML = `
                        <input type="text" name="features[]" value="${feature}" placeholder="Enter feature" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 mr-2">
                        <button type="button" onclick="removeFeature(this)" class="px-3 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600">
                            <i class="fa fa-minus"></i>
                        </button>
                    `;
                    container.appendChild(div);
                });
            } else {
                resetFeatures();
            }
            
            document.getElementById('serviceModal').classList.remove('hidden');
        })
        .catch(error => {
            console.error('Error details:', error);
            toastr.error('Error loading service data: ' + error.message);
        });
}

function deleteService(slug) {
    if (confirm('Are you sure you want to delete this service?')) {
        fetch(`/admin/services/${slug}`, {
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

document.getElementById('serviceForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const serviceId = document.getElementById('serviceId').value;
    const slug = document.getElementById('serviceId').dataset.slug;
    const isUpdate = serviceId && slug;
    const url = isUpdate ? `/admin/services/${slug}` : '/admin/services';
    const method = 'POST';
    
    const formData = new FormData(this);
    if (isUpdate) {
        formData.append('_method', 'PUT');
    }
    
    fetch(url, {
        method: method,
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => {
        if (!response.ok) {
            return response.json().then(data => {
                throw { status: response.status, data: data };
            });
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            toastr.success(data.message);
            closeModal();
            table.ajax.reload();
        } else {
            toastr.error(data.message || 'An error occurred');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        if (error.status === 422 && error.data && error.data.errors) {
            Object.keys(error.data.errors).forEach(key => {
                toastr.error(key + ': ' + error.data.errors[key].join(', '));
            });
        } else {
            toastr.error('Network error occurred');
        }
    });
});
</script>
@endsection