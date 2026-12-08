@extends('admin.layouts.app')

@section('title', 'Restaurants Management')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Restaurants Management</h1>
        <button onclick="openModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium">
            <i class="fa fa-plus mr-2"></i>Add Restaurant
        </button>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow">
        <div class="p-6">
            <table id="restaurantsTable" class="w-full">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Capacity</th>
                        <th>Timing</th>
                        <th>Rating</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Restaurant Modal -->
<div id="restaurantModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-2xl w-full max-h-screen overflow-y-auto">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 id="modalTitle" class="text-lg font-semibold text-gray-900 dark:text-white">Add Restaurant</h3>
                    <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fa fa-times"></i>
                    </button>
                </div>
                
                <form id="restaurantForm">
                    <input type="hidden" id="restaurantId">
                    
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Restaurant Name</label>
                            <input type="text" id="name" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Type</label>
                            <input type="text" id="type" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Description</label>
                        <textarea id="description" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" rows="4" required></textarea>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Restaurant Image</label>
                        <div id="currentImageContainer" class="mb-2 hidden">
                            <img id="currentImage" src="" alt="Current restaurant image" class="w-32 h-24 object-cover rounded-lg border">
                            <p class="text-sm text-gray-500 mt-1">Current image</p>
                        </div>
                        <input type="file" id="image" accept="image/*" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <div id="imagePreview" class="mt-2 hidden">
                            <img id="previewImg" src="" alt="Preview" class="w-32 h-32 object-cover rounded-lg">
                            <p class="text-sm text-gray-500 mt-1">New image preview</p>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-3 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Capacity</label>
                            <input type="number" id="capacity" min="1" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Timing</label>
                            <input type="text" id="timing" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Rating</label>
                            <input type="number" id="rating" step="0.1" min="0" max="5" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status</label>
                        <select id="is_active" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                    
                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="closeModal()" class="px-4 py-2 text-gray-600 border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</button>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Save Restaurant</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
let table;

$(document).ready(function() {
    table = $('#restaurantsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route("admin.restaurants.data") }}',
        columns: [
            { data: 'image', name: 'image', orderable: false, searchable: false },
            { data: 'name', name: 'name' },
            { data: 'type', name: 'type' },
            { data: 'capacity', name: 'capacity' },
            { data: 'timing', name: 'timing' },
            { data: 'rating', name: 'rating' },
            { data: 'status', name: 'status', orderable: false },
            { data: 'created_at', name: 'created_at' },
            { data: 'actions', name: 'actions', orderable: false, searchable: false }
        ],
        order: [[6, 'desc']]
    });
});

function openModal() {
    document.getElementById('modalTitle').textContent = 'Add Restaurant';
    document.getElementById('restaurantForm').reset();
    document.getElementById('restaurantId').value = '';
    document.getElementById('imagePreview').classList.add('hidden');
    document.getElementById('currentImageContainer').classList.add('hidden');
    document.getElementById('restaurantModal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('restaurantModal').classList.add('hidden');
}

// Image preview functionality
document.getElementById('image').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('previewImg').src = e.target.result;
            document.getElementById('imagePreview').classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    } else {
        document.getElementById('imagePreview').classList.add('hidden');
    }
});

function editRestaurant(id) {
    fetch(`/admin/restaurants/${id}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('modalTitle').textContent = 'Edit Restaurant';
            document.getElementById('restaurantId').value = data.id;
            document.getElementById('name').value = data.name;
            document.getElementById('type').value = data.type;
            document.getElementById('description').value = data.description;
            document.getElementById('capacity').value = data.capacity;
            document.getElementById('timing').value = data.timing;
            document.getElementById('rating').value = data.rating;
            document.getElementById('is_active').value = data.is_active ? '1' : '0';
            
            // Show existing image if available
            if (data.image) {
                document.getElementById('currentImage').src = `{{ asset('storage') }}/${data.image}`;
                document.getElementById('currentImageContainer').classList.remove('hidden');
                document.getElementById('imagePreview').classList.add('hidden');
            } else {
                document.getElementById('currentImageContainer').classList.add('hidden');
                document.getElementById('imagePreview').classList.add('hidden');
            }
            
            document.getElementById('restaurantModal').classList.remove('hidden');
        });
}

function deleteRestaurant(id) {
    if (confirm('Are you sure you want to delete this restaurant?')) {
        fetch(`/admin/restaurants/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                toastr.success('Restaurant deleted successfully');
                table.ajax.reload();
            } else {
                toastr.error(data.message || 'An error occurred');
            }
        });
    }
}

document.getElementById('restaurantForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const id = document.getElementById('restaurantId').value;
    const url = id ? `/admin/restaurants/${id}` : '/admin/restaurants';
    const method = id ? 'PUT' : 'POST';
    
    const formData = new FormData();
    formData.append('name', document.getElementById('name').value);
    formData.append('type', document.getElementById('type').value);
    formData.append('description', document.getElementById('description').value);
    formData.append('capacity', document.getElementById('capacity').value);
    formData.append('timing', document.getElementById('timing').value);
    formData.append('rating', document.getElementById('rating').value);
    formData.append('is_active', document.getElementById('is_active').value);
    
    const imageFile = document.getElementById('image').files[0];
    if (imageFile) {
        formData.append('image', imageFile);
    }
    
    if (method === 'PUT') {
        formData.append('_method', 'PUT');
    }
    
    const requestData = {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: formData
    };
    
    fetch(url, requestData)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                toastr.success('Restaurant saved successfully');
                closeModal();
                table.ajax.reload();
            } else {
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
            toastr.error('Network error: ' + error.message);
        });
});
</script>
@endsection