<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Openingshour;
use App\Models\OtherDetails;


class OtherdetailsController extends Controller
{
    public function OtherView(){

        // $openingshours = Openingshour::latest()->get();
        return view('backend.restaurant.other_view');

    } // End Method

    public function OtherAdd(){
        return view('backend.restaurant.other_add');
    
    }

}
