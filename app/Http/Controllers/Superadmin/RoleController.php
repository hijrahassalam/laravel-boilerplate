<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Yajra\DataTables\Facades\DataTables;
use RealRashid\SweetAlert\Facades\Alert;

class RoleController extends Controller
{
    public function index()
    {
        $permissions = Permission::all();
        return view('superadmin.roles.index', compact('permissions'));
    }

    public function getData()
    {
        $roles = Role::withCount('permissions')->get();

        return DataTables::of($roles)
            ->addIndexColumn()
            ->addColumn('permissions_count', function ($role) {
                return '<span class="badge bg-info">' . $role->permissions_count . ' permissions</span>';
            })
            ->addColumn('actions', function ($role) {
                $editBtn = '<button class="btn btn-sm btn-warning edit-role me-1" data-id="' . $role->id . '" title="Edit">
                    <i class="ri-edit-line"></i>
                </button>';

                $deleteBtn = '<button class="btn btn-sm btn-danger delete-role" data-id="' . $role->id . '" title="Delete">
                    <i class="ri-delete-bin-line"></i>
                </button>';

                return $editBtn . $deleteBtn;
            })
            ->rawColumns(['permissions_count', 'actions'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:roles,name|max:255',
            'permissions' => 'array',
        ]);

        $role = Role::create(['name' => $request->name]);

        if ($request->has('permissions')) {
            $role->givePermissionTo($request->permissions);
        }

        return response()->json(['success' => true, 'message' => 'Role created successfully!']);
    }

    public function edit($id)
    {
        $role = Role::with('permissions')->findOrFail($id);
        return response()->json([
            'id' => $role->id,
            'name' => $role->name,
            'permissions' => $role->permissions->pluck('name')->toArray(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $role = Role::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name,' . $id,
            'permissions' => 'array',
        ]);

        $role->update(['name' => $request->name]);
        $role->syncPermissions($request->permissions ?? []);

        return response()->json(['success' => true, 'message' => 'Role updated successfully!']);
    }

    public function destroy($id)
    {
        $role = Role::findOrFail($id);
        $role->delete();

        return response()->json(['success' => true, 'message' => 'Role deleted successfully!']);
    }
}
