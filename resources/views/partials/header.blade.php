<header class="header header-sticky p-0">
    <div class="container-fluid border-bottom px-4">
        <button class="header-toggler" type="button" 
                onclick="coreui.Sidebar.getInstance(document.querySelector('#sidebar')).toggle()" 
                style="margin-inline-start: -14px;">
            <i class="ri-menu-line" style="font-size: 1.5rem;"></i>
        </button>
        
        <ul class="header-nav d-none d-lg-flex">
            <li class="nav-item">
                @role('superadmin')
                    <a class="nav-link" href="{{ route('superadmin.dashboard') }}">Dashboard</a>
                @elserole('admin')
                    <a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a>
                @else
                    <a class="nav-link" href="{{ route('member.dashboard') }}">Dashboard</a>
                @endrole
            </li>
        </ul>
        
        <ul class="header-nav ms-auto">
        </ul>
        
        <ul class="header-nav">
            <li class="nav-item py-1">
                <div class="vr h-100 mx-2 text-body text-opacity-75"></div>
            </li>
            <li class="nav-item dropdown">
                <button class="btn btn-link nav-link py-2 px-2 d-flex align-items-center" type="button" 
                        aria-expanded="false" data-coreui-toggle="dropdown">
                    <i class="ri-contrast-2-line" style="font-size: 1.5rem;"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end" style="--cui-dropdown-min-width: 8rem;">
                    <li>
                        <button class="dropdown-item d-flex align-items-center" type="button" data-coreui-theme-value="light">
                            <i class="ri-sun-line me-3" style="font-size: 1.25rem;"></i>Light
                        </button>
                    </li>
                    <li>
                        <button class="dropdown-item d-flex align-items-center" type="button" data-coreui-theme-value="dark">
                            <i class="ri-moon-line me-3" style="font-size: 1.25rem;"></i>Dark
                        </button>
                    </li>
                    <li>
                        <button class="dropdown-item d-flex align-items-center" type="button" data-coreui-theme-value="auto">
                            <i class="ri-contrast-2-line me-3" style="font-size: 1.25rem;"></i>Auto
                        </button>
                    </li>
                </ul>
            </li>
            <li class="nav-item py-1">
                <div class="vr h-100 mx-2 text-body text-opacity-75"></div>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link py-0 pe-0" data-coreui-toggle="dropdown" href="#" role="button" 
                   aria-haspopup="true" aria-expanded="false">
                    <div class="avatar avatar-md">
                        @if(auth()->user()->avatar)
                            <img class="avatar-img" src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}">
                        @else
                            <img class="avatar-img" src="{{ asset('coreui/assets/img/avatars/8.jpg') }}" alt="{{ auth()->user()->name }}">
                        @endif
                    </div>
                </a>
                <div class="dropdown-menu dropdown-menu-end pt-0">
                    <div class="dropdown-header bg-body-tertiary text-body-secondary fw-semibold rounded-top mb-2">
                        <div class="fw-semibold">{{ auth()->user()->name }}</div>
                        <div class="text-muted small">{{ auth()->user()->email }}</div>
                    </div>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="ri-logout-box-line me-2"></i> Logout
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </div>
            </li>
        </ul>
    </div>
</header>
