@extends('admin.layouts.app')

@section('title', 'Users - ' . \App\Models\Setting::get('site_name', 'Homestay Admin'))
@section('page-title', 'Users')

@section('content')
<div class="p-6">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow">
        <div class="p-4 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
            <h3 class="text-lg font-medium text-gray-900 dark:text-white">Manage Users</h3>
            @can('users.create')
            <button onclick="openModal()" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors">
                Add User
            </button>
            @endcan
        </div>
        
        <div class="p-4">
            <table id="usersTable" class="w-full">
                <thead>
                    <tr>
                        <th>Avatar</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Roles</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Modal -->
<div id="userModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg w-full max-w-md">
            <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                <h4 class="text-lg font-medium text-gray-900 dark:text-white" id="modalTitle">Add User</h4>
            </div>
            
            <form id="userForm">
                <div class="p-4 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Name</label>
                        <input type="text" name="name" id="name" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" required>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Email</label>
                        <input type="email" name="email" id="email" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" required>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Password</label>
                        <input type="password" name="password" id="password" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                        <p class="text-xs text-gray-500 mt-1" id="passwordHelp">Leave blank to keep current password</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Roles</label>
                        <div id="rolesContainer" class="space-y-2 max-h-32 overflow-y-auto border border-gray-300 dark:border-gray-600 rounded-lg p-2">
                            <!-- Roles will be loaded here -->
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
let roles = [];

$(document).ready(function() {
    loadRoles();
    
    table = $('#usersTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route("admin.users.data") }}',
        columns: [
            {data: 'avatar', name: 'avatar', orderable: false, searchable: false},
            {data: 'name', name: 'name'},
            {data: 'email', name: 'email'},
            {data: 'roles', name: 'roles', orderable: false, searchable: false},
            {data: 'status', name: 'email_verified_at'},
            {data: 'actions', name: 'actions', orderable: false, searchable: false}
        ]
    });
});

function loadRoles() {
    $.get('/admin/roles/data', function(response) {
        roles = response.data;
        updateRolesContainer();
    });
}

function updateRolesContainer() {
    const container = $('#rolesContainer');
    container.empty();
    
    roles.forEach(role => {
        container.append(`
            <label class="flex items-center">
                <input type="checkbox" name="roles[]" value="${role.name}" class="mr-2">
                <span class="text-sm">${role.name}</span>
            </label>
        `);
    });
}

function openModal(id = null) {
    editingId = id;
    if (id) {
        $('#modalTitle').text('Edit User');
        $('#passwordHelp').show();
        $('#password').removeAttr('required');
        
        $.get(`/admin/users/${id}`, function(data) {
            $('#name').val(data.name);
            $('#email').val(data.email);
            
            // Check user roles
            $('input[name="roles[]"]').prop('checked', false);
            data.roles.forEach(role => {
                $(`input[name="roles[]"][value="${role.name}"]`).prop('checked', true);
            });
        });
    } else {
        $('#modalTitle').text('Add User');
        $('#passwordHelp').hide();
        $('#password').attr('required', true);
        $('#userForm')[0].reset();
        $('input[name="roles[]"]').prop('checked', false);
    }
    $('#userModal').removeClass('hidden');
}

function closeModal() {
    $('#userModal').addClass('hidden');
    editingId = null;
}

function editUser(id) {
    openModal(id);
}

function deleteUser(id) {
    if (confirm('Are you sure you want to delete this user?')) {
        $.ajax({
            url: `/admin/users/${id}`,
            type: 'DELETE',
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            success: function(response) {
                toastr.success(response.message);
                table.ajax.reload();
            }
        });
    }
}

$('#userForm').on('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const url = editingId ? `/admin/users/${editingId}` : '/admin/users';
    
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