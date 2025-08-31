<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CitywithRestauranthhubController extends Controller
{
    public function CityRestauranthub($postcode_id)
    {
        $city_postcodes = CityPostcode::where('status', '1')->get();
        return view('frontend.body.cities_with_restauranthub.blade', compact('city_postcodes'));
    }
}
