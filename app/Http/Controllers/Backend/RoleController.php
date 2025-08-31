<?php

namespace App\Http\Controllers\Backend;

use Exception;
use App\Models\Role;
use App\Models\Admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class RoleController extends Controller
{
    public function index()
    {
        try {
            $roles = Role::all();
            return view('backend.roles.index', compact('roles'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function fetchRoles()
    {
        $admins = Admin::with('role')->get();
        return response()->json([
            'admins' => $admins,
        ]);
    }


    public function edit($id)
    {
        $admins = Admin::find($id);

        if ($admins) {
            return response()->json([
                'status' => 200,
                'admin' => $admins,
            ]);
        } else {
            return response()->json([
                'status' => 404,
                'message' => 'No User Found.'
            ]);
        }

    }

    public function updateRole(Request $request, $id)
    {

        $validator = Validator::make($request->all(), [
            'role_id' => 'required',
            'stauts' => 'required',
        ]);



        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->messages()
            ]);
        } else {

            $admin = Admin::where('id', $id)->first();

            if ($admin) {

                $admin->role_id = $request->input('role_id');
                $admin->stauts = $request->input('stauts');
                $admin->update();

                return response()->json([
                    'status' => 200,
                    'message' => 'User Updated Successfully.'
                ]);

            } else {

                return response()->json([
                    'status' => 404,
                    'message' => 'No User Found.'
                ]);
            }

        }
    }

    public function delete($id)
    {
        $admin = Admin::find($id);
        if ($admin) {

            $admin->delete();
            return response()->json([
                'status' => 200,
                'message' => 'User Deleted Successfully.'
            ]);
        } else {
            return response()->json([
                'status' => 404,
                'message' => 'No User Found.'
            ]);
        }
    }

}




