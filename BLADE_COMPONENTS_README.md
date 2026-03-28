# CoreUI Laravel Template - Blade Components

Struktur template CoreUI telah di-slicing menjadi komponen Blade yang modular dan mudah di-manage.

## Struktur Direktori

```
resources/views/
├── layouts/
│   ├── app.blade.php         # Base layout utama
│   ├── admin.blade.php        # Layout untuk halaman admin (dengan sidebar & header)
│   └── auth.blade.php         # Layout untuk halaman authentication (login/register)
│
├── partials/
│   ├── head-meta.blade.php    # Meta tags & favicons
│   ├── styles.blade.php       # CSS includes
│   ├── scripts.blade.php      # JavaScript includes
│   ├── sidebar.blade.php      # Sidebar navigation
│   ├── header.blade.php       # Header/navbar
│   └── footer.blade.php       # Footer
│
├── auth/
│   ├── login.blade.php        # Halaman login
│   └── register.blade.php     # Halaman register
│
└── dashboard.blade.php         # Halaman dashboard
```

## Cara Penggunaan

### 1. Membuat Halaman dengan Layout Admin (dengan Sidebar)

```blade
@extends('layouts.admin')

@section('title', 'Judul Halaman')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb my-0">
        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
        <li class="breadcrumb-item active"><span>Halaman Saya</span></li>
    </ol>
</nav>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Konten Halaman</h5>
            <p>Isi konten di sini...</p>
        </div>
    </div>
@endsection
```

### 2. Membuat Halaman Authentication

```blade
@extends('layouts.auth')

@section('title', 'Login')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            {{-- Form login di sini --}}
        </div>
    </div>
@endsection
```

### 3. Menambahkan Custom CSS/JS

```blade
@extends('layouts.admin')

{{-- Tambah CSS khusus --}}
@push('styles')
<link href="{{ asset('css/custom.css') }}" rel="stylesheet">
@endpush

@section('content')
    {{-- Konten halaman --}}
@endsection

{{-- Tambah JS khusus --}}
@push('scripts')
<script src="{{ asset('js/custom.js') }}"></script>
@endpush
```

### 4. Menggunakan Chart (Chart.js)

```blade
@extends('layouts.admin')

{{-- Include Chart CSS --}}
@push('chart-styles')
<link href="{{ asset('coreui/node_modules/@coreui/chartjs/dist/css/coreui-chartjs.css') }}" rel="stylesheet">
@endpush

@section('content')
    <canvas id="myChart"></canvas>
@endsection

{{-- Include Chart JS --}}
@push('chart-scripts')
<script src="{{ asset('coreui/node_modules/chart.js/dist/chart.umd.js') }}"></script>
<script src="{{ asset('coreui/node_modules/@coreui/chartjs/dist/js/coreui-chartjs.js') }}"></script>
<script>
    // Your chart initialization code
</script>
@endpush
```

## Komponen yang Tersedia

### Layout Components

- **app.blade.php**: Base layout dengan struktur HTML dasar
- **admin.blade.php**: Layout lengkap dengan sidebar, header, dan footer
- **auth.blade.php**: Layout sederhana untuk halaman authentication

### Partial Components

- **head-meta.blade.php**: Favicons dan meta tags
- **styles.blade.php**: Link ke CSS CoreUI
- **scripts.blade.php**: Script CoreUI dan dependencies
- **sidebar.blade.php**: Menu navigasi sidebar
- **header.blade.php**: Top navigation bar
- **footer.blade.php**: Footer dengan copyright

## Routing

Routes sudah dikonfigurasi di `routes/web.php`:

```php
// Blade views
Route::get('/', fn() => view('dashboard'))->name('home');
Route::get('/login', fn() => view('auth.login'))->name('login');
Route::get('/register', fn() => view('auth.register'))->name('register');
Route::get('/dashboard', fn() => view('dashboard'))->name('dashboard');

// Static HTML fallback
Route::get('/coreui/{path?}', ...)->name('coreui.pages');
```

## Customization

### Mengubah Sidebar Menu

Edit file `resources/views/partials/sidebar.blade.php`:

```blade
<li class="nav-item">
    <a class="nav-link {{ request()->is('my-page') ? 'active' : '' }}" href="{{ url('/my-page') }}">
        <svg class="nav-icon">
            <use xlink:href="{{ asset('coreui/node_modules/@coreui/icons/sprites/free.svg#cil-star') }}"></use>
        </svg> My Page
    </a>
</li>
```

### Mengubah Header

Edit file `resources/views/partials/header.blade.php` untuk menambah atau mengurangi menu di header.

### Mengubah Footer

Edit file `resources/views/partials/footer.blade.php` untuk customize footer text.

## Assets Path

Semua asset CoreUI diakses melalui helper `asset()`:

```blade
{{ asset('coreui/css/style.css') }}
{{ asset('coreui/js/main.js') }}
{{ asset('coreui/node_modules/@coreui/icons/sprites/free.svg#cil-user') }}
```

## Tips

1. **Gunakan layout yang sesuai**: 
   - `admin.blade.php` untuk halaman dengan sidebar
   - `auth.blade.php` untuk halaman login/register
   
2. **Stack untuk CSS/JS tambahan**:
   - `@push('styles')` untuk CSS
   - `@push('scripts')` untuk JS
   - `@push('chart-styles')` untuk Chart CSS
   - `@push('chart-scripts')` untuk Chart JS

3. **Active menu**: Gunakan `request()->is('pattern')` untuk highlight menu aktif

4. **Breadcrumb**: Section `@section('breadcrumb')` tersedia di layout admin

## Contoh Lengkap

Lihat file berikut sebagai contoh implementasi:
- `resources/views/dashboard.blade.php` - Contoh halaman dashboard
- `resources/views/auth/login.blade.php` - Contoh halaman login
- `resources/views/auth/register.blade.php` - Contoh halaman register
