<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\formBasic;
use DB;




class FormController extends Controller
{
     
    public function index()
    {
        $data = formBasic::all();
        return view('backend.restaurant.form',compact('data'));
    }
    // save record
    public function saveRecord(Request $request)
    { 
            foreach($request->postcode as $key=>$insert) {

                $saveRecord = [
                    'restaurant_name'=>$request->restaurant_name[$key],
                    'postcode'=>$request->postcode[$key],
                    'city'=>$request->city[$key],
                    'min_order'=>$request->min_order[$key],
                ];
                DB::table('form_basics')->insert($saveRecord);
            }
        return redirect()->back();
    }


}
