@extends('admin.layouts.app')

@section('title', 'Video Gallery Management')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Video Gallery Management</h1>
        <button onclick="openModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium">
            <i class="fa fa-plus mr-2"></i>Add Video
        </button>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow">
        <div class="p-6">
            <table id="videosTable" class="w-full">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Video URL</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Video Modal -->
<div id="videoModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-2xl w-full">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 id="modalTitle" class="text-lg font-semibold text-gray-900 dark:text-white">Add Video</h3>
                    <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fa fa-times"></i>
                    </button>
                </div>
                
                <form id="videoForm">
                    <input type="hidden" id="videoId">
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Name *</label>
                        <input type="text" id="name" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Video URL *</label>
                        <input type="url" id="video_url" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="https://www.youtube.com/watch?v=...">
                        <p class="text-sm text-gray-500 mt-1">YouTube, Vimeo, or direct video URL</p>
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
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Save Video</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
let table;

$(document).ready(function() {
    table = $('#videosTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route("admin.video-galleries.data") }}',
        columns: [
            { data: 'name', name: 'name' },
            { data: 'video_url', name: 'video_url' },
            { data: 'status', name: 'status', orderable: false },
            { data: 'actions', name: 'actions', orderable: false, searchable: false }
        ]
    });
});

function openModal() {
    document.getElementById('modalTitle').textContent = 'Add Video';
    document.getElementById('videoForm').reset();
    document.getElementById('videoId').value = '';
    document.getElementById('videoModal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('videoModal').classList.add('hidden');
    document.getElementById('videoForm').reset();
    document.getElementById('videoId').value = '';
}

function editVideo(id) {
    fetch(`/admin/video-galleries/${id}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('modalTitle').textContent = 'Edit Video';
            document.getElementById('videoId').value = data.id;
            document.getElementById('name').value = data.name;
            document.getElementById('video_url').value = data.video_url;
            document.getElementById('is_active').value = data.is_active ? '1' : '0';
            document.getElementById('videoModal').classList.remove('hidden');
        });
}

function deleteVideo(id) {
    if (confirm('Are you sure you want to delete this video?')) {
        fetch(`/admin/video-galleries/${id}`, {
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
            }
        });
    }
}

document.getElementById('videoForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const id = document.getElementById('videoId').value;
    const url = id ? `/admin/video-galleries/${id}` : '/admin/video-galleries';
    const method = 'POST';
    
    const formData = new FormData();
    formData.append('name', document.getElementById('name').value);
    formData.append('video_url', document.getElementById('video_url').value);
    formData.append('is_active', document.getElementById('is_active').value);
    
    if (id) {
        formData.append('_method', 'PUT');
    }
    
    fetch(url, {
        method: method,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            toastr.success(data.message);
            closeModal();
            table.ajax.reload();
        }
    });
});
</script>
@endsection