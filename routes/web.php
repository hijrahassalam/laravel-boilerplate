<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Superadmin\DashboardController as SuperadminDashboard;
use App\Http\Controllers\Superadmin\UserController as SuperadminUserController;
use App\Http\Controllers\Superadmin\RoleController;
use App\Http\Controllers\Superadmin\PermissionController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Member\DashboardController as MemberDashboard;

/*
|--------------------------------------------------------------------------
| Web Routes - Authentication & RBAC with Spatie Permission
|--------------------------------------------------------------------------
*/

// Guest Routes (Authentication)
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Redirect root to role-based dashboard
    Route::get('/', function () {
        $user = auth()->user();
        if ($user->hasRole('superadmin')) {
            return redirect()->route('superadmin.dashboard');
        } elseif ($user->hasRole('admin')) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->hasRole('member')) {
            return redirect()->route('member.dashboard');
        }
        abort(403);
    })->name('home');
});

// Superadmin Routes
Route::middleware(['auth', 'role:superadmin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    Route::get('/dashboard', [SuperadminDashboard::class, 'index'])->name('dashboard');

    // Users Management
    Route::get('/users', [SuperadminUserController::class, 'index'])->name('users.index');
    Route::get('/users/data', [SuperadminUserController::class, 'getData'])->name('users.data');
    Route::post('/users', [SuperadminUserController::class, 'store'])->name('users.store');
    Route::get('/users/{id}/edit', [SuperadminUserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}', [SuperadminUserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [SuperadminUserController::class, 'destroy'])->name('users.destroy');

    // Roles Management
    Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
    Route::get('/roles/data', [RoleController::class, 'getData'])->name('roles.data');
    Route::post('/roles', [RoleController::class, 'store'])->name('roles.store');
    Route::get('/roles/{id}/edit', [RoleController::class, 'edit'])->name('roles.edit');
    Route::put('/roles/{id}', [RoleController::class, 'update'])->name('roles.update');
    Route::delete('/roles/{id}', [RoleController::class, 'destroy'])->name('roles.destroy');

    // Permissions Management
    Route::get('/permissions', [PermissionController::class, 'index'])->name('permissions.index');
    Route::get('/permissions/all', [PermissionController::class, 'getAll'])->name('permissions.all');
    Route::get('/permissions/data', [PermissionController::class, 'getData'])->name('permissions.data');
    Route::post('/permissions', [PermissionController::class, 'store'])->name('permissions.store');
    Route::get('/permissions/{id}/edit', [PermissionController::class, 'edit'])->name('permissions.edit');
    Route::put('/permissions/{id}', [PermissionController::class, 'update'])->name('permissions.update');
    Route::delete('/permissions/{id}', [PermissionController::class, 'destroy'])->name('permissions.destroy');
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

    // Users Management (limited to view and edit only)
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/data', [AdminUserController::class, 'getData'])->name('users.data');
    Route::get('/users/{id}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}', [AdminUserController::class, 'update'])->name('users.update');
});

// Member Routes
Route::middleware(['auth', 'role:member'])->prefix('member')->name('member.')->group(function () {
    Route::get('/dashboard', [MemberDashboard::class, 'index'])->name('dashboard');
});

// Error Pages (for all authenticated users)
Route::middleware('auth')->group(function () {
    Route::get('/404', function () {
        return view('errors.404');
    })->name('404');

    Route::get('/500', function () {
        return view('errors.500');
    })->name('500');
});

// Fallback for static assets only (CSS, JS, images, fonts, SVG)
Route::get('/coreui/{path}', function (string $path) {
    $fullPath = public_path("coreui/{$path}");

    // Only serve static assets, block HTML files
    $allowedExtensions = ['css', 'js', 'map', 'svg', 'png', 'jpg', 'jpeg', 'gif', 'webp', 'woff', 'woff2', 'ttf', 'eot', 'json'];
    $extension = pathinfo($path, PATHINFO_EXTENSION);

    if (!in_array(strtolower($extension), $allowedExtensions)) {
        abort(404, "Access denied: HTML files must use Blade views");
    }

    if (!file_exists($fullPath)) {
        abort(404, "Asset not found: {$path}");
    }

    // Determine content type
    $mimeTypes = [
        'css' => 'text/css',
        'js' => 'application/javascript',
        'json' => 'application/json',
        'svg' => 'image/svg+xml',
        'png' => 'image/png',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'gif' => 'image/gif',
        'webp' => 'image/webp',
        'woff' => 'font/woff',
        'woff2' => 'font/woff2',
        'ttf' => 'font/ttf',
        'eot' => 'application/vnd.ms-fontobject',
        'map' => 'application/json',
    ];

    $contentType = $mimeTypes[$extension] ?? 'application/octet-stream';

    return response()->file($fullPath, [
        'Content-Type' => $contentType,
        'Cache-Control' => 'public, max-age=31536000',
    ]);
})->where('path', '.*')->name('coreui.assets');
