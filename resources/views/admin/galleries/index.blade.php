@extends('admin.layouts.app')

@section('title', 'Gallery Management')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Gallery Management</h1>
        <button onclick="openModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium">
            <i class="fa fa-plus mr-2"></i>Add Gallery
        </button>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow">
        <div class="p-6">
            <table id="galleriesTable" class="w-full">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Images</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Gallery Modal -->
<div id="galleryModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-2xl w-full">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 id="modalTitle" class="text-lg font-semibold text-gray-900 dark:text-white">Add Gallery</h3>
                    <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fa fa-times"></i>
                    </button>
                </div>
                
                <form id="galleryForm" enctype="multipart/form-data">
                    <input type="hidden" id="galleryId">
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Name *</label>
                        <input type="text" id="name" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Type</label>
                        <select id="type" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="image">Image Gallery</option>
                            <option value="video">Video Gallery</option>
                        </select>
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
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Save Gallery</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Images Modal -->
<div id="imagesModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 id="imagesModalTitle" class="text-lg font-semibold text-gray-900 dark:text-white">Manage Images</h3>
                    <button onclick="closeImagesModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fa fa-times"></i>
                    </button>
                </div>
                
                <div class="mb-6 p-6 bg-gradient-to-br from-blue-50 to-indigo-50 border-2 border-dashed border-blue-300 rounded-xl">
                    <div class="text-center">
                        <div class="mb-4">
                            <i class="fa fa-cloud-upload text-4xl text-blue-500 mb-3"></i>
                            <h4 class="text-lg font-semibold text-blue-800 mb-2">Upload Gallery Images</h4>
                            <p class="text-sm text-blue-600">Drag and drop images here or click to browse</p>
                        </div>
                        
                        <div class="space-y-4">
                            <div id="dropZone" class="relative border-2 border-dashed border-blue-300 rounded-lg p-8 hover:border-blue-400 hover:bg-blue-50 transition-all cursor-pointer" onclick="document.getElementById('galleryImages').click()">
                                <input type="file" id="galleryImages" multiple accept="image/*,video/*" class="hidden" onchange="updateFileList()">
                                <div class="text-center">
                                    <i class="fa fa-images text-3xl text-blue-400 mb-3"></i>
                                    <p class="text-blue-600 font-medium">Click to select images/videos</p>
                                    <p class="text-sm text-blue-500 mt-1">or drag and drop files here</p>
                                    <p class="text-xs text-gray-500 mt-2">Supports: JPG, PNG, GIF, MP4, AVI, MOV (Max: 10MB each)</p>
                                </div>
                            </div>
                            
                            <div id="filePreview" class="hidden">
                                <div class="bg-white rounded-lg p-4 border border-blue-200">
                                    <div class="flex items-center justify-between mb-3">
                                        <h5 class="font-medium text-gray-800">Selected Images</h5>
                                        <button type="button" onclick="clearFiles()" class="text-red-500 hover:text-red-700 text-sm">
                                            <i class="fa fa-times mr-1"></i>Clear All
                                        </button>
                                    </div>
                                    <div id="selectedFiles" class="space-y-2 max-h-32 overflow-y-auto"></div>
                                </div>
                            </div>
                            
                            <button type="button" onclick="uploadImages()" class="w-full px-6 py-3 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-lg hover:from-green-600 hover:to-green-700 transition-all font-medium shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                                <i class="fa fa-upload mr-2"></i>Upload Selected Images
                            </button>
                        </div>
                    </div>
                </div>
                
                <div id="imagesGrid" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                    <!-- Images will be loaded here -->
                </div>
                
                <div id="emptyState" class="hidden text-center py-12">
                    <div class="bg-gray-50 rounded-lg p-8">
                        <i class="fa fa-images text-4xl text-gray-300 mb-4"></i>
                        <h4 class="text-lg font-medium text-gray-600 mb-2">No Images Yet</h4>
                        <p class="text-gray-500">Upload some images to get started</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let table;
let currentGalleryId = null;

$(document).ready(function() {
    table = $('#galleriesTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route("admin.galleries.data") }}',
        columns: [
            { data: 'name', name: 'name' },
            { data: 'images_count', name: 'images_count', orderable: false },
            { data: 'status', name: 'status', orderable: false },
            { data: 'actions', name: 'actions', orderable: false, searchable: false }
        ]
    });
});

function openModal() {
    document.getElementById('modalTitle').textContent = 'Add Gallery';
    document.getElementById('galleryForm').reset();
    document.getElementById('galleryId').value = '';
    document.getElementById('galleryModal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('galleryModal').classList.add('hidden');
    document.getElementById('galleryForm').reset();
    document.getElementById('galleryId').value = '';
}

function editGallery(id) {
    fetch(`/admin/galleries/${id}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('modalTitle').textContent = 'Edit Gallery';
            document.getElementById('galleryId').value = data.id;
            document.getElementById('name').value = data.name;
            document.getElementById('type').value = data.type || 'image';
            document.getElementById('is_active').value = data.is_active ? '1' : '0';
            document.getElementById('galleryModal').classList.remove('hidden');
        });
}

function deleteGallery(id) {
    if (confirm('Are you sure you want to delete this gallery?')) {
        fetch(`/admin/galleries/${id}`, {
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

function addGalleryImages(id) {
    currentGalleryId = id;
    fetch(`/admin/galleries/${id}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('imagesModalTitle').textContent = `Add Images - ${data.name}`;
            document.getElementById('imagesModal').classList.remove('hidden');
            loadImages();
        })
        .catch(error => {
            console.error('Error:', error);
            toastr.error('Error loading gallery');
        });
}

function closeImagesModal() {
    document.getElementById('imagesModal').classList.add('hidden');
    document.getElementById('galleryImages').value = '';
    document.getElementById('filePreview').classList.add('hidden');
    currentGalleryId = null;
}

function updateFileList() {
    const files = document.getElementById('galleryImages').files;
    const filePreview = document.getElementById('filePreview');
    const selectedFiles = document.getElementById('selectedFiles');
    
    if (files.length > 0) {
        filePreview.classList.remove('hidden');
        selectedFiles.innerHTML = Array.from(files).map((file, index) => {
            const isVideo = file.type.startsWith('video/');
            const icon = isVideo ? 'fa-video' : 'fa-image';
            const iconColor = isVideo ? 'text-purple-500' : 'text-blue-500';
            const bgColor = isVideo ? 'bg-purple-100' : 'bg-blue-100';
            
            return `<div class="flex items-center justify-between p-2 bg-gray-50 rounded border">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 ${bgColor} rounded flex items-center justify-center">
                        <i class="fa ${icon} ${iconColor} text-xs"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-800">${file.name}</p>
                        <p class="text-xs text-gray-500">${(file.size / 1024 / 1024).toFixed(2)} MB</p>
                    </div>
                </div>
                <button type="button" onclick="removeFile(${index})" class="text-red-500 hover:text-red-700">
                    <i class="fa fa-times text-xs"></i>
                </button>
            </div>`;
        }).join('');
    } else {
        filePreview.classList.add('hidden');
    }
}

function clearFiles() {
    document.getElementById('galleryImages').value = '';
    updateFileList();
}

function removeFile(index) {
    const input = document.getElementById('galleryImages');
    const dt = new DataTransfer();
    const files = input.files;
    
    for (let i = 0; i < files.length; i++) {
        if (i !== index) {
            dt.items.add(files[i]);
        }
    }
    
    input.files = dt.files;
    updateFileList();
}

// Drag and drop functionality
document.addEventListener('DOMContentLoaded', function() {
    const dropZone = document.getElementById('dropZone');
    
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, preventDefaults, false);
    });
    
    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }
    
    ['dragenter', 'dragover'].forEach(eventName => {
        dropZone.addEventListener(eventName, highlight, false);
    });
    
    ['dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, unhighlight, false);
    });
    
    function highlight() {
        dropZone.classList.add('border-blue-500', 'bg-blue-100');
    }
    
    function unhighlight() {
        dropZone.classList.remove('border-blue-500', 'bg-blue-100');
    }
    
    dropZone.addEventListener('drop', handleDrop, false);
    
    function handleDrop(e) {
        const dt = e.dataTransfer;
        const files = dt.files;
        document.getElementById('galleryImages').files = files;
        updateFileList();
    }
});

function loadImages() {
    if (!currentGalleryId) {
        console.error('No gallery ID set');
        return;
    }
    
    fetch(`/admin/galleries/${currentGalleryId}/images`)
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(images => {
            const grid = document.getElementById('imagesGrid');
            grid.innerHTML = '';
            
            if (images.length === 0) {
                grid.innerHTML = '';
                document.getElementById('emptyState').classList.remove('hidden');
                return;
            }
            
            document.getElementById('emptyState').classList.add('hidden');
            
            images.forEach(image => {
                const div = document.createElement('div');
                div.className = 'relative group bg-white rounded-lg shadow-sm overflow-hidden hover:shadow-md transition-shadow';
                
                const isVideo = image.image_path.match(/\.(mp4|avi|mov|wmv|flv|webm)$/i);
                
                if (isVideo) {
                    div.innerHTML = `
                        <video src="${window.location.origin}/storage/${image.image_path}" class="w-full h-32 object-cover" muted></video>
                        <div class="absolute top-2 left-2 bg-black bg-opacity-50 text-white px-2 py-1 rounded text-xs">
                            <i class="fa fa-play mr-1"></i>Video
                        </div>
                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-30 transition-all flex items-center justify-center">
                            <button onclick="deleteImage(${image.id})" class="bg-red-600 text-white rounded-full w-8 h-8 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity hover:bg-red-700 transform hover:scale-110">
                                <i class="fa fa-trash text-xs"></i>
                            </button>
                        </div>
                    `;
                } else {
                    div.innerHTML = `
                        <img src="${window.location.origin}/storage/${image.image_path}" class="w-full h-32 object-cover" alt="Gallery image">
                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-30 transition-all flex items-center justify-center">
                            <button onclick="deleteImage(${image.id})" class="bg-red-600 text-white rounded-full w-8 h-8 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity hover:bg-red-700 transform hover:scale-110">
                                <i class="fa fa-trash text-xs"></i>
                            </button>
                        </div>
                    `;
                }
                
                grid.appendChild(div);
            });
        })
        .catch(error => {
            console.error('Error loading images:', error);
            toastr.error('Error loading images');
        });
}

function uploadImages() {
    const files = document.getElementById('galleryImages').files;
    if (files.length === 0) {
        toastr.error('Please select images to upload');
        return;
    }
    
    if (!currentGalleryId) {
        toastr.error('No gallery selected');
        return;
    }

    const formData = new FormData();
    for (let i = 0; i < files.length; i++) {
        formData.append('images[]', files[i]);
    }

    // Show loading state
    const uploadBtn = document.querySelector('button[onclick="uploadImages()"]');
    const originalText = uploadBtn.innerHTML;
    uploadBtn.innerHTML = '<i class="fa fa-spinner fa-spin mr-2"></i>Uploading...';
    uploadBtn.disabled = true;

    fetch(`/admin/galleries/${currentGalleryId}/images`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: formData
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Upload failed');
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            toastr.success(data.message);
            document.getElementById('galleryImages').value = '';
            document.getElementById('filePreview').classList.add('hidden');
            loadImages();
        } else {
            toastr.error(data.message || 'Upload failed');
        }
    })
    .catch(error => {
        console.error('Upload error:', error);
        toastr.error('Error uploading images');
    })
    .finally(() => {
        // Restore button state
        uploadBtn.innerHTML = originalText;
        uploadBtn.disabled = false;
    });
}

function deleteImage(id) {
    if (confirm('Are you sure you want to delete this image?')) {
        fetch(`/admin/gallery-images/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                toastr.success(data.message);
                loadImages();
            }
        });
    }
}

document.getElementById('galleryForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const id = document.getElementById('galleryId').value;
    const url = id ? `/admin/galleries/${id}` : '/admin/galleries';
    const method = 'POST';
    
    const formData = new FormData();
    formData.append('name', document.getElementById('name').value);
    formData.append('type', document.getElementById('type').value);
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