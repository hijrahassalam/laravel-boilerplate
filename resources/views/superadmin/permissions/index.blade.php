@extends('layouts.admin')

@section('title', 'Permission Management')

@section('breadcrumb')
<ol class="breadcrumb breadcrumb-custom">
    <li class="breadcrumb-item"><a href="{{ route('superadmin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Permissions</li>
</ol>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card datatable-card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <strong>Permission Management</strong>
                <button type="button" class="btn btn-primary btn-sm" data-coreui-toggle="modal" data-coreui-target="#permissionModal" onclick="resetForm()">
                    <i class="ri-lock-line me-1"></i>
                    Add Permission
                </button>
            </div>
            <div class="card-body">
                <table id="permissionsTable" class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Guard Name</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Permission Modal -->
<div class="modal fade" id="permissionModal" tabindex="-1" aria-labelledby="permissionModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="permissionModalLabel">Add Permission</h5>
                <button type="button" class="btn-close" data-coreui-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="permissionForm">
                @csrf
                <input type="hidden" id="permissionId" name="id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="name" class="form-label">Permission Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" required placeholder="e.g., create-posts">
                        <small class="text-muted">Use lowercase with dashes (e.g., create-posts, edit-users)</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-coreui-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Permission</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Initialize DataTable
    const table = $('#permissionsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route('superadmin.permissions.data') }}',
        columns: [
            { data: 'id', name: 'id' },
            { data: 'name', name: 'name' },
            { data: 'guard_name', name: 'guard_name' },
            { data: 'created_at', name: 'created_at' },
            { data: 'actions', name: 'actions', orderable: false, searchable: false }
        ],
        order: [[0, 'desc']]
    });

    // Handle form submission
    $('#permissionForm').on('submit', function(e) {
        e.preventDefault();
        
        const permissionId = $('#permissionId').val();
        const url = permissionId ? '/superadmin/permissions/' + permissionId : '{{ route('superadmin.permissions.store') }}';
        const method = permissionId ? 'PUT' : 'POST';
        
        $.ajax({
            url: url,
            method: method,
            data: $(this).serialize(),
            success: function(response) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: response.message,
                    timer: 2000,
                    showConfirmButton: false
                });
                
                $('#permissionModal').modal('hide');
                table.ajax.reload();
                resetForm();
            },
            error: function(xhr) {
                let errors = xhr.responseJSON.errors;
                let errorMessage = '';
                
                for (let key in errors) {
                    errorMessage += errors[key][0] + '<br>';
                }
                
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    html: errorMessage
                });
            }
        });
    });

    // Handle edit button click
    $(document).on('click', '.edit-permission', function() {
        const permissionId = $(this).data('id');
        
        $.ajax({
            url: '/superadmin/permissions/' + permissionId + '/edit',
            method: 'GET',
            success: function(data) {
                $('#permissionModalLabel').text('Edit Permission');
                $('#permissionId').val(data.id);
                $('#name').val(data.name);
                
                $('#permissionModal').modal('show');
            }
        });
    });

    // Handle delete button click
    $(document).on('click', '.delete-permission', function() {
        const permissionId = $(this).data('id');
        
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '/superadmin/permissions/' + permissionId,
                    method: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: response.message,
                            timer: 2000,
                            showConfirmButton: false
                        });
                        
                        table.ajax.reload();
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: xhr.responseJSON.message || 'Failed to delete permission'
                        });
                    }
                });
            }
        });
    });
});

// Reset form function
function resetForm() {
    $('#permissionModalLabel').text('Add Permission');
    $('#permissionForm')[0].reset();
    $('#permissionId').val('');
}
</script>
@endpush
