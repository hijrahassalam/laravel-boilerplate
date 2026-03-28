@extends('layouts.admin')

@section('title', 'Role Management')

@section('breadcrumb')
<ol class="breadcrumb breadcrumb-custom">
    <li class="breadcrumb-item"><a href="{{ route('superadmin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Roles</li>
</ol>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card datatable-card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <strong>Role Management</strong>
                <button type="button" class="btn btn-primary btn-sm" data-coreui-toggle="modal" data-coreui-target="#roleModal" onclick="resetForm()">
                    <i class="ri-shield-user-line me-1"></i>
                    Add Role
                </button>
            </div>
            <div class="card-body">
                <table id="rolesTable" class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Permissions Count</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Role Modal -->
<div class="modal fade" id="roleModal" tabindex="-1" aria-labelledby="roleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="roleModalLabel">Add Role</h5>
                <button type="button" class="btn-close" data-coreui-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="roleForm">
                @csrf
                <input type="hidden" id="roleId" name="id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="name" class="form-label">Role Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Permissions <span class="text-danger">*</span></label>
                        <div class="row" id="permissionsContainer">
                            <!-- Permissions will be loaded here via AJAX -->
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-coreui-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Role</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let allPermissions = [];

$(document).ready(function() {
    // Load all permissions
    loadPermissions();
    
    // Initialize DataTable
    const table = $('#rolesTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route('superadmin.roles.data') }}',
        columns: [
            { data: 'id', name: 'id' },
            { data: 'name', name: 'name' },
            { data: 'permissions_count', name: 'permissions_count' },
            { data: 'actions', name: 'actions', orderable: false, searchable: false }
        ],
        order: [[0, 'asc']]
    });

    // Handle form submission
    $('#roleForm').on('submit', function(e) {
        e.preventDefault();
        
        const roleId = $('#roleId').val();
        const url = roleId ? '/superadmin/roles/' + roleId : '{{ route('superadmin.roles.store') }}';
        const method = roleId ? 'PUT' : 'POST';
        
        // Get selected permissions
        const permissions = [];
        $('input[name="permissions[]"]:checked').each(function() {
            permissions.push($(this).val());
        });
        
        const formData = {
            _token: '{{ csrf_token() }}',
            name: $('#name').val(),
            permissions: permissions
        };
        
        $.ajax({
            url: url,
            method: method,
            data: formData,
            success: function(response) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: response.message,
                    timer: 2000,
                    showConfirmButton: false
                });
                
                $('#roleModal').modal('hide');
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
    $(document).on('click', '.edit-role', function() {
        const roleId = $(this).data('id');
        
        $.ajax({
            url: '/superadmin/roles/' + roleId + '/edit',
            method: 'GET',
            success: function(data) {
                $('#roleModalLabel').text('Edit Role');
                $('#roleId').val(data.id);
                $('#name').val(data.name);
                
                // Uncheck all permissions first
                $('input[name="permissions[]"]').prop('checked', false);
                
                // Check the permissions assigned to this role
                data.permissions.forEach(function(permission) {
                    $('input[name="permissions[]"][value="' + permission + '"]').prop('checked', true);
                });
                
                $('#roleModal').modal('show');
            }
        });
    });

    // Handle delete button click
    $(document).on('click', '.delete-role', function() {
        const roleId = $(this).data('id');
        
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
                    url: '/superadmin/roles/' + roleId,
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
                            text: xhr.responseJSON.message || 'Failed to delete role'
                        });
                    }
                });
            }
        });
    });
});

// Load permissions
function loadPermissions() {
    $.ajax({
        url: '{{ route('superadmin.permissions.all') }}',
        method: 'GET',
        success: function(permissions) {
            allPermissions = permissions;
            renderPermissions();
        }
    });
}

// Render permissions checkboxes
function renderPermissions() {
    let html = '';
    
    allPermissions.forEach(function(permission) {
        html += '<div class="col-md-6">';
        html += '<div class="form-check">';
        html += '<input class="form-check-input" type="checkbox" name="permissions[]" value="' + permission.name + '" id="perm_' + permission.id + '">';
        html += '<label class="form-check-label" for="perm_' + permission.id + '">' + permission.name + '</label>';
        html += '</div>';
        html += '</div>';
    });
    
    $('#permissionsContainer').html(html);
}

// Reset form function
function resetForm() {
    $('#roleModalLabel').text('Add Role');
    $('#roleForm')[0].reset();
    $('#roleId').val('');
    $('input[name="permissions[]"]').prop('checked', false);
}
</script>
@endpush
