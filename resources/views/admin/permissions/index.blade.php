@extends('admin.layouts.app')

@section('title', 'Permissions - ' . \App\Models\Setting::get('site_name', 'Homestay Admin'))
@section('page-title', 'Permissions')

@section('content')
<div class="p-6">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow">
        <div class="p-4 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
            <h3 class="text-lg font-medium text-gray-900 dark:text-white">Manage Permissions</h3>
            <button onclick="openModal()" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors">
                Add Permission
            </button>
        </div>
        
        <div class="p-4">
            <table id="permissionsTable" class="w-full">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Roles</th>
                        <th>Actions</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Modal -->
<div id="permissionModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg w-full max-w-md">
            <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                <h4 class="text-lg font-medium text-gray-900 dark:text-white" id="modalTitle">Add Permission</h4>
            </div>
            
            <form id="permissionForm">
                <div class="p-4 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Name</label>
                        <input type="text" name="name" id="name" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" required>
                        <p class="text-xs text-gray-500 mt-1">Use format like: users.create, users.edit, users.delete</p>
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
    table = $('#permissionsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route("admin.permissions.data") }}',
        columns: [
            {data: 'name', name: 'name'},
            {data: 'roles_count', name: 'roles_count', orderable: false, searchable: false},
            {data: 'actions', name: 'actions', orderable: false, searchable: false}
        ]
    });
});

function openModal(id = null) {
    editingId = id;
    if (id) {
        $('#modalTitle').text('Edit Permission');
        
        $.get(`/admin/permissions/${id}`, function(data) {
            $('#name').val(data.name);
        });
    } else {
        $('#modalTitle').text('Add Permission');
        $('#permissionForm')[0].reset();
    }
    $('#permissionModal').removeClass('hidden');
}

function closeModal() {
    $('#permissionModal').addClass('hidden');
    editingId = null;
}

function editPermission(id) {
    openModal(id);
}

function deletePermission(id) {
    if (confirm('Are you sure you want to delete this permission?')) {
        $.ajax({
            url: `/admin/permissions/${id}`,
            type: 'DELETE',
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            success: function(response) {
                toastr.success(response.message);
                table.ajax.reload();
            }
        });
    }
}

$('#permissionForm').on('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const url = editingId ? `/admin/permissions/${editingId}` : '/admin/permissions';
    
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
</script>
@endsection