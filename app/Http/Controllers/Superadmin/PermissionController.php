<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Yajra\DataTables\Facades\DataTables;
use RealRashid\SweetAlert\Facades\Alert;

class PermissionController extends Controller
{
    public function index()
    {
        return view('superadmin.permissions.index');
    }

    public function getAll()
    {
        $permissions = Permission::all(['id', 'name']);
        return response()->json($permissions);
    }

    public function getData()
    {
        $permissions = Permission::select('permissions.*');

        return DataTables::of($permissions)
            ->addIndexColumn()
            ->addColumn('actions', function ($permission) {
                $editBtn = '<button class="btn btn-sm btn-warning edit-permission me-1" data-id="' . $permission->id . '" title="Edit">
                    <i class="ri-edit-line"></i>
                </button>';

                $deleteBtn = '<button class="btn btn-sm btn-danger delete-permission" data-id="' . $permission->id . '" title="Delete">
                    <i class="ri-delete-bin-line"></i>
                </button>';

                return $editBtn . $deleteBtn;
            })
            ->rawColumns(['actions'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:permissions,name|max:255',
        ]);

        Permission::create(['name' => $request->name]);

        return response()->json(['success' => true, 'message' => 'Permission created successfully!']);
    }

    public function edit($id)
    {
        $permission = Permission::findOrFail($id);
        return response()->json($permission);
    }

    public function update(Request $request, $id)
    {
        $permission = Permission::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name,' . $id,
        ]);

        $permission->update(['name' => $request->name]);

        return response()->json(['success' => true, 'message' => 'Permission updated successfully!']);
    }

    public function destroy($id)
    {
        $permission = Permission::findOrFail($id);
        $permission->delete();

        return response()->json(['success' => true, 'message' => 'Permission deleted successfully!']);
    }
}
