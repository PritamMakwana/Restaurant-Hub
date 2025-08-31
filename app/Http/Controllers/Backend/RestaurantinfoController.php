<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Restaurantinfo;

class RestaurantinfoController extends Controller
{
    
    function RestaurantData(Request $request){

$restaurantinfo = new Restaurantinfo;

$restaurantinfo->ownername=$request->ownername;
$restaurantinfo->restaurantname=$request->restaurantname;
$restaurantinfo->maintags==$request->maintags;
$restaurantinfo->phone=$request->phone;
$restaurantinfo->website=$request->website;
$restaurantinfo->email=$request->email;
$restaurantinfo->btw=$request->btw;
$restaurantinfo->facebook=$request->facebook;
$restaurantinfo->twitter=$request->twitter;
$restaurantinfo->address=$request->address;
$restaurantinfo->postcode=$request->postcode;
$restaurantinfo->city=$request->city;
$restaurantinfo->category=implode(',', $request->category);
$restaurantinfo->save();


    }
    
    
    
    
    //
}
 // $inputValue = $request->all();
    
    // dd($request->all());
   
    // $arraryTostring = implode(',', $request->input('shift'));
    // $inputValue['shift'] = $arraryTostring;

    $usermember = new Usermember;
    $usermember->name=$request->name;
    $usermember->email=$request->email;
    $usermember->description=$request->description;
    $usermember->grade=$request->grade;
    $usermember->shift=implode(',', $request->shift);
    $usermember->gender=$request->gender;
    $usermember->save();

    return redirect('/login');
