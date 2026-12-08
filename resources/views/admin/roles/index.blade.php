@extends('admin.layouts.app')

@section('title', 'Roles - ' . \App\Models\Setting::get('site_name', 'Homestay Admin'))
@section('page-title', 'Roles')

@section('content')
<div class="p-6">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow">
        <div class="p-4 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
            <h3 class="text-lg font-medium text-gray-900 dark:text-white">Manage Roles</h3>
            <button onclick="openModal()" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors">
                Add Role
            </button>
        </div>
        
        <div class="p-4">
            <table id="rolesTable" class="w-full">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Permissions</th>
                        <th>Users</th>
                        <th>Actions</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Modal -->
<div id="roleModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg w-full max-w-md">
            <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                <h4 class="text-lg font-medium text-gray-900 dark:text-white" id="modalTitle">Add Role</h4>
            </div>
            
            <form id="roleForm">
                <div class="p-4 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Name</label>
                        <input type="text" name="name" id="name" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" required>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Permissions</label>
                        <div id="permissionsContainer" class="space-y-2 max-h-40 overflow-y-auto border border-gray-300 dark:border-gray-600 rounded-lg p-2">
                            <!-- Permissions will be loaded here -->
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
let permissions = [];

$(document).ready(function() {
    loadPermissions();
    
    table = $('#rolesTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route("admin.roles.data") }}',
        columns: [
            {data: 'name', name: 'name'},
            {data: 'permissions_count', name: 'permissions_count', orderable: false, searchable: false},
            {data: 'users_count', name: 'users_count', orderable: false, searchable: false},
            {data: 'actions', name: 'actions', orderable: false, searchable: false}
        ]
    });
});

function loadPermissions() {
    $.get('/admin/permissions/data', function(response) {
        permissions = response.data;
        updatePermissionsContainer();
    });
}

function updatePermissionsContainer() {
    const container = $('#permissionsContainer');
    container.empty();
    
    permissions.forEach(permission => {
        container.append(`
            <label class="flex items-center">
                <input type="checkbox" name="permissions[]" value="${permission.name}" class="mr-2">
                <span class="text-sm">${permission.name}</span>
            </label>
        `);
    });
}

function openModal(id = null) {
    editingId = id;
    if (id) {
        $('#modalTitle').text('Edit Role');
        
        $.get(`/admin/roles/${id}`, function(data) {
            $('#name').val(data.name);
            
            // Check role permissions
            $('input[name="permissions[]"]').prop('checked', false);
            data.permissions.forEach(permission => {
                $(`input[name="permissions[]"][value="${permission.name}"]`).prop('checked', true);
            });
        });
    } else {
        $('#modalTitle').text('Add Role');
        $('#roleForm')[0].reset();
        $('input[name="permissions[]"]').prop('checked', false);
    }
    $('#roleModal').removeClass('hidden');
}

function closeModal() {
    $('#roleModal').addClass('hidden');
    editingId = null;
}

function editRole(id) {
    openModal(id);
}

function deleteRole(id) {
    if (confirm('Are you sure you want to delete this role?')) {
        $.ajax({
            url: `/admin/roles/${id}`,
            type: 'DELETE',
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            success: function(response) {
                toastr.success(response.message);
                table.ajax.reload();
            }
        });
    }
}

$('#roleForm').on('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const url = editingId ? `/admin/roles/${editingId}` : '/admin/roles';
    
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