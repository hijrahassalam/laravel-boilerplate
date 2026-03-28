<div class="sidebar sidebar-dark sidebar-fixed border-end" id="sidebar">
    <div class="sidebar-header border-bottom">
        <div class="sidebar-brand">
            <svg class="sidebar-brand-full" width="88" height="32" alt="CoreUI Logo">
                <use xlink:href="{{ asset('coreui/assets/brand/coreui.svg#full') }}"></use>
            </svg>
            <svg class="sidebar-brand-narrow" width="32" height="32" alt="CoreUI Logo">
                <use xlink:href="{{ asset('coreui/assets/brand/coreui.svg#signet') }}"></use>
            </svg>
        </div>
        <button class="btn-close d-lg-none" type="button" data-coreui-theme="dark" aria-label="Close" 
                onclick="coreui.Sidebar.getInstance(document.querySelector('#sidebar')).toggle()"></button>
    </div>
    
    <ul class="sidebar-nav" data-coreui="navigation" data-simplebar>
        {{-- Dashboard - Visible to all roles --}}
        <li class="nav-item">
            @role('superadmin')
                <a class="nav-link {{ request()->is('superadmin/dashboard') ? 'active' : '' }}" href="{{ route('superadmin.dashboard') }}">
                    <i class="nav-icon ri-dashboard-line"></i> Dashboard
                </a>
            @endrole
            
            @role('admin')
                <a class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <i class="nav-icon ri-dashboard-line"></i> Dashboard
                </a>
            @endrole
            
            @role('member')
                <a class="nav-link {{ request()->is('member/dashboard') ? 'active' : '' }}" href="{{ route('member.dashboard') }}">
                    <i class="nav-icon ri-dashboard-line"></i> Dashboard
                </a>
            @endrole
        </li>
        
        {{-- Superadmin Menu --}}
        @role('superadmin')
        <li class="nav-title">Management</li>
        
        <li class="nav-item">
            <a class="nav-link {{ request()->is('superadmin/users*') ? 'active' : '' }}" href="{{ route('superadmin.users.index') }}">
                <i class="nav-icon ri-user-line"></i> Users
            </a>
        </li>
        
        <li class="nav-item">
            <a class="nav-link {{ request()->is('superadmin/roles*') ? 'active' : '' }}" href="{{ route('superadmin.roles.index') }}">
                <i class="nav-icon ri-shield-user-line"></i> Roles
            </a>
        </li>
        
        <li class="nav-item">
            <a class="nav-link {{ request()->is('superadmin/permissions*') ? 'active' : '' }}" href="{{ route('superadmin.permissions.index') }}">
                <i class="nav-icon ri-lock-line"></i> Permissions
            </a>
        </li>
        @endrole
        
        {{-- Admin Menu --}}
        @role('admin')
        <li class="nav-title">Management</li>
        
        <li class="nav-item">
            <a class="nav-link {{ request()->is('admin/users*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                <i class="nav-icon ri-user-line"></i> Users
            </a>
        </li>
        @endrole
    </ul>
    
    <div class="sidebar-footer border-top d-none d-md-flex">
        <button class="sidebar-toggler" type="button" data-coreui-toggle="unfoldable"></button>
    </div>
</div>
