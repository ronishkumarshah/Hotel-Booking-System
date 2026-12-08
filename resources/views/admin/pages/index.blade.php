@extends('admin.layouts.app')

@section('title', 'Pages - ' . \App\Models\Setting::get('site_name', 'Homestay Admin'))
@section('page-title', 'Pages')

@section('content')
<div class="p-6">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow">
        <div class="p-4 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
            <h3 class="text-lg font-medium text-gray-900 dark:text-white">Manage Pages</h3>
            <button onclick="openModal()" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors">
                Add Page
            </button>
        </div>
        
        <div class="p-4">
            <table id="pagesTable" class="w-full">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Slug</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Modal -->
<div id="pageModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg w-full max-w-4xl max-h-[90vh] overflow-y-auto">
            <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                <h4 class="text-lg font-medium text-gray-900 dark:text-white" id="modalTitle">Add Page</h4>
            </div>
            
            <form id="pageForm">
                <div class="p-4 space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Title</label>
                            <input type="text" name="title" id="title" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" required>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Slug</label>
                            <input type="text" name="slug" id="slug" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                            <p class="text-xs text-gray-500 mt-1">Leave blank to auto-generate from title</p>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Content</label>
                        <div id="editor" style="height: 300px;"></div>
                        <textarea name="content" id="content" class="hidden" required></textarea>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Meta Title</label>
                            <input type="text" name="meta_title" id="meta_title" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                        </div>
                        
                        <div>
                            <label class="flex items-center mt-6">
                                <input type="checkbox" name="is_active" id="is_active" value="1" checked class="mr-2">
                                <span class="text-sm text-gray-700 dark:text-gray-300">Active</span>
                            </label>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Meta Description</label>
                        <textarea name="meta_description" id="meta_description" rows="3" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white"></textarea>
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

<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>


<script>
let table;
let editingId = null;
let editor;

$(document).ready(function() {
    initEditor();
    
    table = $('#pagesTable').DataTable({
        ajax: {
            url: '{{ route("admin.pages.data") }}',
            dataSrc: 'data'
        },
        columns: [
            {data: 'title'},
            {data: 'slug'},
            {data: 'status', orderable: false, searchable: false},
            {data: 'created_at'},
            {data: 'actions', orderable: false, searchable: false}
        ],
        columnDefs: [
            {targets: [2, 4], className: 'text-center'},
            {targets: [2, 4], createdCell: function(td, cellData) {
                $(td).html(cellData);
            }}
        ],
        order: [[3, 'desc']]
    });
});

function openModal(id = null) {
    editingId = id;
    if (id) {
        $('#modalTitle').text('Edit Page');
        
        $.get(`/admin/pages/${id}`, function(data) {
            $('#title').val(data.title);
            $('#slug').val(data.slug);
            if (editor) {
                editor.root.innerHTML = data.content;
            }
            $('#content').val(data.content);
            $('#meta_title').val(data.meta_title);
            $('#meta_description').val(data.meta_description);
            $('#is_active').prop('checked', data.is_active);
        });
    } else {
        $('#modalTitle').text('Add Page');
        $('#pageForm')[0].reset();
        $('#is_active').prop('checked', true);
    }
    $('#pageModal').removeClass('hidden');
}

function closeModal() {
    $('#pageModal').addClass('hidden');
    editingId = null;
}

function editPage(id) {
    openModal(id);
}

function deletePage(id) {
    if (confirm('Are you sure you want to delete this page?')) {
        $.ajax({
            url: `/admin/pages/${id}`,
            type: 'DELETE',
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            success: function(response) {
                toastr.success(response.message);
                table.ajax.reload();
            }
        });
    }
}

$('#pageForm').on('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const url = editingId ? `/admin/pages/${editingId}` : '/admin/pages';
    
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

function initEditor() {
    // Check if Quill is loaded
    if (typeof Quill === 'undefined') {
        setTimeout(initEditor, 100);
        return;
    }
    
    var toolbarOptions = [
        ['bold', 'italic', 'underline', 'strike'],
        ['blockquote', 'code-block'],
        [{ 'header': 1 }, { 'header': 2 }],
        [{ 'list': 'ordered'}, { 'list': 'bullet' }],
        [{ 'script': 'sub'}, { 'script': 'super' }],
        [{ 'indent': '-1'}, { 'indent': '+1' }],
        [{ 'direction': 'rtl' }],
        [{ 'size': ['small', false, 'large', 'huge'] }],
        [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
        [{ 'color': [] }, { 'background': [] }],
        [{ 'font': [] }],
        [{ 'align': [] }],
        ['clean'],
        ['link', 'image']
    ];

    editor = new Quill('#editor', {
        modules: {
            toolbar: toolbarOptions
        },
        theme: 'snow'
    });

    // Handle image uploads
    editor.getModule('toolbar').addHandler('image', function() {
        const input = document.createElement('input');
        input.setAttribute('type', 'file');
        input.setAttribute('accept', 'image/*');
        input.click();

        input.onchange = function() {
            const file = input.files[0];
            if (file) {
                const formData = new FormData();
                formData.append('image', file);
                formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

                $.ajax({
                    url: '{{ route("admin.pages.upload-image") }}',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        const range = editor.getSelection();
                        editor.insertEmbed(range.index, 'image', response.url);
                    },
                    error: function() {
                        toastr.error('Image upload failed');
                    }
                });
            }
        };
    });

    // Sync content with hidden textarea
    editor.on('text-change', function() {
        $('#content').val(editor.root.innerHTML);
    });
}
</script>
@endsection