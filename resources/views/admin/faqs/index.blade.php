@extends('admin.layouts.app')

@section('title', 'FAQs Management')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">FAQs Management</h1>
        <button onclick="openModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium">
            <i class="fa fa-plus mr-2"></i>Add FAQ
        </button>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow">
        <div class="p-6">
            <table id="faqsTable" class="w-full">
                <thead>
                    <tr>
                        <th>Question</th>
                        <th>Answer</th>
                        <th>Sort Order</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- FAQ Modal -->
<div id="faqModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-2xl w-full">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 id="modalTitle" class="text-lg font-semibold text-gray-900 dark:text-white">Add FAQ</h3>
                    <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fa fa-times"></i>
                    </button>
                </div>
                
                <form id="faqForm">
                    <input type="hidden" id="faqId">
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Question</label>
                        <input type="text" id="question" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Answer</label>
                        <textarea id="answer" rows="6" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required></textarea>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Sort Order</label>
                            <input type="number" id="sort_order" min="0" value="0" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status</label>
                            <select id="is_active" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="closeModal()" class="px-4 py-2 text-gray-600 border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</button>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Save FAQ</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
let table;

$(document).ready(function() {
    table = $('#faqsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route("admin.faqs.data") }}',
        columns: [
            { data: 'question', name: 'question' },
            { data: 'answer_preview', name: 'answer_preview', orderable: false },
            { data: 'sort_order', name: 'sort_order' },
            { data: 'status', name: 'status', orderable: false },
            { data: 'created_at', name: 'created_at' },
            { data: 'actions', name: 'actions', orderable: false, searchable: false }
        ],
        order: [[2, 'asc']]
    });
});

function openModal() {
    document.getElementById('modalTitle').textContent = 'Add FAQ';
    document.getElementById('faqForm').reset();
    document.getElementById('faqId').value = '';
    document.getElementById('faqModal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('faqModal').classList.add('hidden');
}

function editFaq(id) {
    fetch(`/admin/faqs/${id}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('modalTitle').textContent = 'Edit FAQ';
            document.getElementById('faqId').value = data.id;
            document.getElementById('question').value = data.question;
            document.getElementById('answer').value = data.answer;
            document.getElementById('sort_order').value = data.sort_order;
            document.getElementById('is_active').value = data.is_active ? '1' : '0';
            document.getElementById('faqModal').classList.remove('hidden');
        });
}

function deleteFaq(id) {
    if (confirm('Are you sure you want to delete this FAQ?')) {
        fetch(`/admin/faqs/${id}`, {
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

document.getElementById('faqForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const id = document.getElementById('faqId').value;
    const url = id ? `/admin/faqs/${id}` : '/admin/faqs';
    const method = id ? 'PUT' : 'POST';
    
    const formData = {
        question: document.getElementById('question').value,
        answer: document.getElementById('answer').value,
        sort_order: document.getElementById('sort_order').value,
        is_active: document.getElementById('is_active').value === '1'
    };
    
    fetch(url, {
        method: method,
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify(formData)
    })
    .then(response => response.json())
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
        toastr.error('An error occurred');
    });
});
</script>
@endsection