<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DeliveryPostcode;
use App\Imports\DeliveryPostcodeImport;
use App\Exports\DeliveryPostcodeExport;
use Maatwebsite\Excel\Facades\Excel;


class DeliveryPostcodeController extends Controller
{
    public function DeliveryPostcode()
    {

        $delivery_postcodes = DeliveryPostcode::latest()->get();

        return view('backend.restaurant.delivery_postcodes_view');
    } // End Method



    public function StorePostcode(Request $request)
    {

        DeliveryPostcode::insert([

            'restaurant_id' => $request->restaurant_id,
            'restaurant_name' => $request->restaurant_name,
            'postcode' => $request->postcode,
            'city' => $request->city,
            'min_order' => $request->min_order,

        ]);

        $notification = array(

            'message' => 'Delivery Postcode is added successfully',
            'alert-type' => 'success'
        );

        return view('backend.restaurant.delivery_postcodes_view')->with($notification);
    } // End Method

    public function EditDeliveryPostcode($id)
    {
        $delivery_postcodes = DeliveryPostcode::findOrFail($id);

        return view('backend.restaurant.delivery_postcodes_edit', compact('delivery_postcodes'));
    } // End Method



    public function UpdateDeliveryPostcode($request)
    {
        $delivery_postcodes = $request->id;


        DeliveryPostcode::findOrFail($delivery_postcodes)->update([
            'restaurant_id' => $request->restaurant_id,
            'restaurant_name' => $request->restaurant_name,
            'postcode' => $request->postcode,
            'city' => $request->city,
            'min_order' => $request->min_order,


        ]);
        $notification = array(

            'message' => 'Delivery Postcodes is updated successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('view.deliverypostcode')->with($notification);
    } // End Method



    public function DeleteDeliveryPostcode($id)
    {


        $delivery_postcodes = DeliveryPostcode::findOrFail($id);
        // for Image Delete
        //  $img = $restaurant->restaurant_image;
        // unlink($img);

        DeliveryPostcode::findOrFail($id)->delete();


        $notification = array(

            'message' => 'Delivery Postcodes is deleted successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('view.deliverypostcode')->with($notification);
    } // End Method


    //////////////////////// Import Deliverpostcode Functions /////////////////////////////////////

    public function importDeliveryPostcode()
    {
        return view('/backend.deliverypostcode.import_deliverypostcode');
    } // End Function

    // Product Import Export Begins

    public function Import(Request $request)
    {
        Excel::import(new DeliveryPostcodeImport, $request->file);

        return view('/backend.deliverypostcode.import_deliverypostcode');
        // return "Categories are imported successfully!";

    }

    public function exportDeliveryPostcodeIntoExcel()
    {
        return Excel::download(new DeliveryPostcodeExport, 'deliverypostcodelist.xlsx');
    } // end function


    public function exportIntoCSV()
    {
        return Excel::download(new DeliveryPostcodeExport, 'deliverypostcodelist.csv');
    }

    //Deliverypostcode Impot Export Ends

}
