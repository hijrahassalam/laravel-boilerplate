<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'totalUsers' => User::count(),
            'activeUsers' => User::where('is_active', true)->count(),
            'recentUsers' => User::latest()->take(10)->get(),
        ];

        return view('admin.dashboard', $data);
    }
}
