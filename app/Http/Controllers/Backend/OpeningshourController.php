<?php

namespace App\Http\Controllers\Backend;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Restaurants;
use App\Models\Openingshour;
use App\Http\Requests\OpeningsHourRequest;
use App\Imports\OpeningshourImport;
use App\Exports\OpeningshourExport;

use Maatwebsite\Excel\Facades\Excel;


class OpeningshourController extends Controller
{
    public function OpenView()
    {

        $openingshours = Openingshour::latest()->get();
        return view('backend.restaurant.open_view');
    } // End Method



    public function OpenAdd()
    {
        return view('backend.restaurant.opening_add');
    }


    //Data Inserting to Database 
    public function OpenStore(Request $request)
    {

        //dd($request->all());
        $validateData = $request->validate(
            [

                'restaurant_id' => 'required|unique:openingshours',
            ],
            [
                'restaurant_id.unique' => 'The restaurant is already selected',

            ]
        );




        Openingshour::insert([


            'restaurant_id' => $request->restaurant_id,
            'restaurantname' => $request->restaurantname,
            'payment_type' => $request->payment_type,
            'admin_commission' => $request->admin_commission,
            'delivery_commission' => $request->delivery_commission,
            'featured_promocost' => $request->featured_promocost,
            'specialoffer_discount' => $request->specialoffer_discount,
            'btw_takeaway_delivery' => $request->btw_takeaway_delivery,
            'btw_restaurant' => $request->btw_restaurant,
            'timing1_monday' => $request->timing1_monday,
            'timing2_monday' => $request->timing2_monday,
            'timing3_monday' => $request->timing3_monday,
            'timing4_monday' => $request->timing4_monday,
            'timing1_tudesday' => $request->timing1_tudesday,
            'timing2_tudesday' => $request->timing2_tudesday,
            'timing3_tudesday' => $request->timing3_tudesday,
            'timing4_tudesday' => $request->timing4_tudesday,
            'timing1_wednesday' => $request->timing1_wednesday,
            'timing2_wednesday' => $request->timing2_wednesday,
            'timing3_wednesday' => $request->timing3_wednesday,
            'timing4_wednesday' => $request->timing4_wednesday,
            'timing1_thursday' => $request->timing1_thursday,
            'timing2_thursday' => $request->timing2_thursday,
            'timing3_thursday' => $request->timing3_thursday,
            'timing4_thursday' => $request->timing4_thursday,
            'timing1_friday' => $request->timing1_friday,
            'timing2_friday' => $request->timing2_friday,
            'timing3_friday' => $request->timing3_friday,
            'timing4_frisday' => $request->timing4_frisday,
            'timing1_saturday' => $request->timing1_saturday,
            'timing2_saturday' => $request->timing2_saturday,
            'timing3_saturday' => $request->timing3_saturday,
            'timing4_saturday' => $request->timing4_saturday,
            'timing1_sunday' => $request->timing1_sunday,
            'timing2_sunday' => $request->timing2_sunday,
            'timing3_sunday' => $request->timing3_sunday,
            'timing4_sunday' => $request->timing4_sunday,

        ]);

        $notification = array(

            'message' => 'Data inserted successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    } //End Method



    public function OpenEdit($id)
    {
        $openingshours = Openingshour::findOrFail($id);

        return view('backend.restaurant.opening_edit', compact('openingshours'));
    } // End Method




    public function OpenUpdate(Request $request)
    {
        $restaurant_id = $request->id;

        Openingshour::findOrFail($restaurant_id)->update([

            'restaurant_id' => $request->restaurant_id,
            'restaurantname' => $request->restaurantname,
            'payment_type' => $request->payment_type,
            'admin_commission' => $request->admin_commission,
            'delivery_commission' => $request->delivery_commission,
            'featured_promocost' => $request->featured_promocost,
            'specialoffer_discount' => $request->specialoffer_discount,
            'btw_takeaway_delivery' => $request->btw_takeaway_delivery,
            'btw_restaurant' => $request->btw_restaurant,
            'timing1_monday' => $request->timing1_monday,
            'timing2_monday' => $request->timing2_monday,
            'timing3_monday' => $request->timing3_monday,
            'timing4_monday' => $request->timing4_monday,
            'timing1_tudesday' => $request->timing1_tudesday,
            'timing2_tudesday' => $request->timing2_tudesday,
            'timing3_tudesday' => $request->timing3_tudesday,
            'timing4_tudesday' => $request->timing4_tudesday,
            'timing1_wednesday' => $request->timing1_wednesday,
            'timing2_wednesday' => $request->timing2_wednesday,
            'timing3_wednesday' => $request->timing3_wednesday,
            'timing4_wednesday' => $request->timing4_wednesday,
            'timing1_thursday' => $request->timing1_thursday,
            'timing2_thursday' => $request->timing2_thursday,
            'timing3_thursday' => $request->timing3_thursday,
            'timing4_thursday' => $request->timing4_thursday,
            'timing1_friday' => $request->timing1_friday,
            'timing2_friday' => $request->timing2_friday,
            'timing3_friday' => $request->timing3_friday,
            'timing4_frisday' => $request->timing4_frisday,
            'timing1_saturday' => $request->timing1_saturday,
            'timing2_saturday' => $request->timing2_saturday,
            'timing3_saturday' => $request->timing3_saturday,
            'timing4_saturday' => $request->timing4_saturday,
            'timing1_sunday' => $request->timing1_sunday,
            'timing2_sunday' => $request->timing2_sunday,
            'timing3_sunday' => $request->timing3_sunday,
            'timing4_sunday' => $request->timing4_sunday,

        ]);

        return redirect()->route('all.open');
    }




// OPENINGHOURS EXPORT / IMPORT FUNCTION BEGINS
// OPENING HOURS EXPORT EXPORT

public function exportOpeninghoursIntoExcel()
    {
        return Excel::download(new OpeningshourExport, 'openinghours.xlsx');
    } // end function


    public function exportOpeninghoursIntoCSV()
    {
        return Excel::download(new OpeningshourExport, 'openinghours.csv');
    }

    //Category Impot Export Ends


// Importing Openinghours

public function importOpeninghours()
{
    return view('/backend.restaurant.openinghours-importexport');
} // End Function

// Product Import Export Begins

public function ImportOpeninghourslist(Request $request)
{
    Excel::import(new OpeningshourImport, $request->file);

    return view('/backend.restaurant.openinghours-importexport');
    // return "Categories are imported successfully!";

}


}
