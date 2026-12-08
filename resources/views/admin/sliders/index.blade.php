@extends('admin.layouts.app')

@section('title', 'Sliders - ' . \App\Models\Setting::get('site_name', 'Homestay Admin'))
@section('page-title', 'Sliders')

@section('content')
<div class="p-6">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow">
        <div class="p-4 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
            <h3 class="text-lg font-medium text-gray-900 dark:text-white">Manage Sliders</h3>
            <button onclick="openModal()" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors">
                Add Slider
            </button>
        </div>
        
        <div class="p-4">
            <table id="slidersTable" class="w-full">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Sort Order</th>
                        <th>Actions</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Modal -->
<div id="sliderModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg w-full max-w-md">
            <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                <h4 class="text-lg font-medium text-gray-900 dark:text-white" id="modalTitle">Add Slider</h4>
            </div>
            
            <form id="sliderForm" enctype="multipart/form-data">
                <div class="p-4 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Title</label>
                        <input type="text" name="title" id="title" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" required>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Description</label>
                        <textarea name="description" id="description" rows="3" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white"></textarea>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Image</label>
                        <input type="file" name="image" id="image" accept="image/*" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                        <div id="imagePreview" class="mt-2 hidden">
                            <img id="previewImg" src="" alt="Preview" class="h-20 object-cover rounded">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Link (Optional)</label>
                        <input type="url" name="link" id="link" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Sort Order</label>
                            <input type="number" name="sort_order" id="sort_order" value="0" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status</label>
                            <select name="is_active" id="is_active" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="p-4 border-t border-gray-200 dark:border-gray-700 flex justify-end space-x-2">
                    <button type="button" onclick="closeModal()" class="px-4 py-2 text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let table;
let editingId = null;

$(document).ready(function() {
    table = $('#slidersTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route("admin.sliders.data") }}',
        columns: [
            {data: 'image', name: 'image', orderable: false, searchable: false},
            {data: 'title', name: 'title'},
            {data: 'description', name: 'description'},
            {data: 'status', name: 'is_active'},
            {data: 'sort_order', name: 'sort_order'},
            {data: 'actions', name: 'actions', orderable: false, searchable: false}
        ]
    });
});

function openModal(id = null) {
    editingId = id;
    if (id) {
        $('#modalTitle').text('Edit Slider');
        // Load slider data
        $.get(`/admin/sliders/${id}`, function(data) {
            $('#title').val(data.title);
            $('#description').val(data.description);
            $('#link').val(data.link);
            $('#sort_order').val(data.sort_order);
            $('#is_active').val(data.is_active ? 1 : 0);
            if (data.image) {
                $('#imagePreview').removeClass('hidden');
                $('#previewImg').attr('src', `/storage/${data.image}`);
            }
        });
    } else {
        $('#modalTitle').text('Add Slider');
        $('#sliderForm')[0].reset();
        $('#imagePreview').addClass('hidden');
    }
    $('#sliderModal').removeClass('hidden');
}

function closeModal() {
    $('#sliderModal').addClass('hidden');
    editingId = null;
}

function editSlider(id) {
    openModal(id);
}

function deleteSlider(id) {
    if (confirm('Are you sure you want to delete this slider?')) {
        $.ajax({
            url: `/admin/sliders/${id}`,
            type: 'DELETE',
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            success: function(response) {
                toastr.success(response.message);
                table.ajax.reload();
            }
        });
    }
}

$('#sliderForm').on('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const url = editingId ? `/admin/sliders/${editingId}` : '/admin/sliders';
    const method = editingId ? 'PUT' : 'POST';
    
    if (editingId) {
        formData.append('_method', 'PUT');
    }
    
    $.ajax({
        url: url,
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
        success: function(response) {
            toastr.success(response.message);
            closeModal();
            table.ajax.reload();
        },
        error: function(xhr) {
            const errors = xhr.responseJSON.errors;
            Object.keys(errors).forEach(key => {
                toastr.error(errors[key][0]);
            });
        }
    });
});

// Image preview
$('#image').on('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            $('#previewImg').attr('src', e.target.result);
            $('#imagePreview').removeClass('hidden');
        };
        reader.readAsDataURL(file);
    }
});
</script>
@endsection