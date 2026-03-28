@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('breadcrumb')
<ol class="breadcrumb breadcrumb-custom">
    <li class="breadcrumb-item active">Dashboard</li>
</ol>
@endsection

@section('content')
<div class="row">
    <div class="col-sm-6 col-lg-6">
        <div class="card stats-card bg-primary-gradient text-white mb-4">
            <div class="card-body">
                <div class="stats-content">
                    <div class="stats-number">{{ $totalUsers }}</div>
                    <div class="stats-label">Total Users</div>
                </div>
                <i class="ri-user-line stats-icon"></i>
            </div>
        </div>
    </div>
    
    <div class="col-sm-6 col-lg-6">
        <div class="card stats-card bg-success-gradient text-white mb-4">
            <div class="card-body">
                <div class="stats-content">
                    <div class="stats-number">{{ $activeUsers }}</div>
                    <div class="stats-label">Active Users</div>
                </div>
                <i class="ri-user-star-line stats-icon"></i>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card recent-users-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <strong class="mb-0">Recent Users</strong>
                <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-primary">
                    <i class="ri-eye-line me-1"></i> View All
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th width="30%">Name</th>
                                <th width="35%">Email</th>
                                <th width="15%">Status</th>
                                <th width="20%">Created</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentUsers as $user)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-sm me-2" style="width: 32px; height: 32px;">
                                            <div class="avatar-img rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width: 100%; height: 100%; font-size: 0.875rem; font-weight: 600;">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </div>
                                        </div>
                                        <span class="fw-semibold">{{ $user->name }}</span>
                                    </div>
                                </td>
                                <td class="text-muted">{{ $user->email }}</td>
                                <td>
                                    <span class="badge bg-{{ $user->is_active ? 'success' : 'secondary' }}">
                                        <i class="ri-checkbox-circle-line me-1"></i>{{ $user->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="text-muted small">{{ $user->created_at->diffForHumans() }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@include('sweetalert::alert')
@endpush
