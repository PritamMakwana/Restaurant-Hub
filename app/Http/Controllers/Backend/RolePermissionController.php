<?php

namespace App\Http\Controllers\Backend;

use Exception;
use App\Models\Role;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\RolePermission;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class RolePermissionController extends Controller
{
    /**
     * pages show.
     * @return Renderable
     * @method GET
     * @url /role-permission/view
     */

    public function view()
    {
        return view('backend.role-permission.view');
    }

    /**
     * Display a listing of the resource.
     * @return Renderable
     * @method GET
     * @url /role-permission/fetch-data
     */
    public function fetchData()
    {
        $roles = Role::whereNotIn('slug', ['super-admin', 'superadmin'])->get();
        return response()->json([
            'roles' => $roles,
        ]);
    }

    /**
     * Display a listing of the resource.
     * @return Renderable
     * @method GET
     * @url /role-permission/create
     */
    public function create()
    {
        return view('backend.role-permission.create');
    }

    /**
     * Display a listing of the resource.
     * @return Renderable
     * @method POST
     * @url /role-permission/store
     */
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'role_name' => 'required',
                'permission' => 'array|required',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }


            $roles = Role::create([
                'name' => $request->role_name,
                'slug' => Str::slug($request->role_name),
            ]);
            foreach ($request->permission as $allPermissions) {
                $data = [
                    'role_id' => $roles->id,
                    'route_name' => $allPermissions,
                ];
                RolePermission::create($data);
            }
            return redirect()->route('role.permission.view')->with('success', 'Role Details Added');
        } catch (Exception $e) {
            return back()->withInputs($request->all())->with('error', $e->getMessage());
        }
    }

    /**
     * Display a listing of the resource.
     * @return Renderable
     * @method GET
     * @url /role-permission/edit/{id}
     */
    public function edit($id)
    {
        try {
            $role = Role::where('id', $id)->firstOrFail();
            $permissions = RolePermission::where('role_id', $id)->get();
            $role_permissions = [];
            foreach ($permissions as $items) {
                $role_permissions[] = $items['route_name'];
            }
            return view('backend.role-permission.edit', compact('role', 'role_permissions'));
        } catch (Exception $e) {
            return redirect()->route('role.permission.view')->with('error', $e->getMessage());
        }
    }

    /**
     * Update the Role Permissions Data.
     * @param Request $request
     * @return Renderable
     * @method POST
     * @url /role-permission/update
     */
    public function update(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'role_name' => 'required',
                'permission' => 'array|required',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            DB::transaction(function () use ($request) {
                Role::where('id', $request->id)->firstOrFail()->update([
                    'name' => $request->role_name,
                    'slug' => Str::slug($request->role_name),
                ]);
                RolePermission::where('role_id', $request->id)->delete();
                foreach ($request->permission as $item) {
                    RolePermission::create([
                        'role_id' => $request->id,
                        'route_name' => $item,
                    ]);
                }
            });
            return redirect()->route('role.permission.view')->with('success', "Role Permissions Updated");
        } catch (Exception $e) {
            return redirect()->route('role.permission.view')->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     * @method GET
     * @url /role-permission/delete/{id}
     */
    public function destroy($id)
    {
        try {
            $role = Role::findOrFail($id);
            $role->delete();
            return response()->json(['success' => false, 'message' => 'Role Deleted']);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }


}
