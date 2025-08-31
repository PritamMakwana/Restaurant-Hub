<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usermember;
use App\Models\User;


class UsersController extends Controller
{

  function getData(Request $request)
  {
    // $inputValue = $request->all();

    // dd($request->all());

    // $arraryTostring = implode(',', $request->input('shift'));
    // $inputValue['shift'] = $arraryTostring;

    $usermember = new Usermember;
    $usermember->name = $request->name;
    $usermember->email = $request->email;
    $usermember->description = $request->description;
    $usermember->grade = $request->grade;
    $usermember->shift = implode(',', $request->shift);
    $usermember->gender = $request->gender;
    $usermember->save();

    return redirect('/testlogin');
  }


  function add(Request $req)
  {
    $user = new User;
    $user->name = $req->name;
    $user->email = $req->email;
    $user->password = $req->password;
    $user->phone = $req->phone;
    $user->address_register = $req->address_register;
    $user->postcode_register = $req->postcode_register;
    $user->city_register = $req->city_register;
    $result = $user->save();
    if ($result) {
      return ["Result" => "Data has been saved"];
    } else {
      return ["Result" => "Error"];
    }
  }
}
