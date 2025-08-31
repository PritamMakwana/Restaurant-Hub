<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;
use Image;
use Auth;
use Hash;


class AdminProfileController extends Controller
{
    public function AdminProfile(){
        $admins = Admin::find(6);
        return view('admin.admin_profile_view',compact('admins'));
    } // End Methods


    public function AdminProfileEdit(){
        $editData = Admin::find(6);
        return view('admin.admin_profile_edit',compact('editData'));
    }

    public function AdminProfileStore(Request $request){
        $data = Admin::find(6);
        $data->name = $request->name;
        $data->email = $request->email;
        $data->phone = $request->phone;

        if($request->file('profile_photo_path')) {
            $file = $request->file('profile_photo_path');
            $filename = date('YmdHi').$file->getClientOriginalName();
            $file->move(public_path('upload/admin_images'),$filename);
            $data['profile_photo_path'] = $filename;
            }
            $data->save();
            return redirect()->route('admin.profile');

    }

    public function AdminChangePassword(){
        return view('admin.admin_change_password');

    }

    public function AdminUpdatePassword(Request $request){
      $validationData = $request->validate([
        'current_password' => 'required',
        'password' => 'required|confirmed',
      ]);  

      $hasedPassword = Admin::find(6)->password;
      
      if(Hash::check($request->current_password,$hashedPassword)) {
          $admin = Admin::find(6);
          $admin->password = Hash::make($request->password);
          $admin->save();
          Auth::logout();
          return redirect()->route('admin.logout');

      }else{
          return redirect()->back();
      }
      }


}


