@extends('layouts.admin')

@section('title', 'Member Dashboard')

@section('breadcrumb')
<ol class="breadcrumb breadcrumb-custom">
    <li class="breadcrumb-item active">Dashboard</li>
</ol>
@endsection

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card stats-card bg-primary-gradient text-white">
            <div class="card-body">
                <div class="stats-content">
                    <h4 class="mb-2">Welcome, {{ $user->name }}! 👋</h4>
                    <p class="mb-0 opacity-75">This is your member dashboard. You have access to view your profile information.</p>
                </div>
                <i class="ri-user-smile-line stats-icon"></i>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card recent-users-card">
            <div class="card-header">
                <strong class="mb-0"><i class="ri-user-line me-2"></i>Your Profile Information</strong>
            </div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <th width="200" class="text-muted">Name:</th>
                        <td class="fw-semibold">{{ $user->name }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Email:</th>
                        <td>{{ $user->email }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Phone:</th>
                        <td>{{ $user->phone ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Address:</th>
                        <td>{{ $user->address ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Status:</th>
                        <td>
                            <span class="badge bg-{{ $user->is_active ? 'success' : 'danger' }}">
                                {{ $user->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th class="text-muted">Member Since:</th>
                        <td class="fw-semibold">{{ $user->created_at->format('d M Y') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@include('sweetalert::alert')
@endpush
