<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        return view('admin.users.index');
    }

    public function getData()
    {
        $users = User::with('roles')->select('users.*');

        return DataTables::of($users)
            ->addIndexColumn()
            ->addColumn('role', function ($user) {
                return $user->roles->pluck('name')->map(function ($role) {
                    $colors = [
                        'superadmin' => 'danger',
                        'admin' => 'warning',
                        'member' => 'info',
                    ];
                    $color = $colors[$role] ?? 'secondary';
                    return '<span class="badge bg-' . $color . '">' . ucfirst($role) . '</span>';
                })->implode(' ');
            })
            ->addColumn('status', function ($user) {
                return $user->is_active
                    ? '<span class="badge bg-success">Active</span>'
                    : '<span class="badge bg-danger">Inactive</span>';
            })
            ->addColumn('actions', function ($user) {
                $editBtn = '<button class="btn btn-sm btn-warning edit-user me-1" data-id="' . $user->id . '" title="Edit">
                    <i class="ri-edit-line"></i>
                </button>';

                return $editBtn;
            })
            ->rawColumns(['role', 'status', 'actions'])
            ->make(true);
    }

    public function edit($id)
    {
        $user = User::with('roles')->findOrFail($id);
        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'address' => $user->address,
            'is_active' => $user->is_active,
            'role' => $user->roles->first()->name ?? '',
        ]);
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'is_active' => $request->has('is_active'),
        ]);

        if ($request->filled('password')) {
            $user->update(['password' => Hash::make($request->password)]);
        }

        return response()->json(['success' => true, 'message' => 'User updated successfully!']);
    }
}
