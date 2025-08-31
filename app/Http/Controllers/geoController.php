<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
 

class geoController extends Controller
{
    public function geoLocation()
    {
        $arr_ip = geoip()->getLocation('162.158.233.18');
        dd($arr_ip);
    }




}