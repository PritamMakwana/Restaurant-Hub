<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WebContact;

class WebContactController extends Controller
{
    public function webContactStore(Request $request)
    {
        WebContact::insert([

            'name' => $request->name,
            'email' => $request->email,
            'subject' => $request->subject,
            'message' => $request->message,

        ]);

        $notification = array(
            'message' => 'Slider Inserted Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with('success', 'Message is sent successfully');
    } // end method


    public function viewWebContact()
    {

        $webcontact_message = WebContact::orderBy('id', 'DESC')->get();

        //$restaurants = Restaurant::latest()->get() - with out paginate
        //$restaurants = DB::table('restaurants')->latest()->paginate(3);
        return view('backend.webcontact.webcontact_message', compact('webcontact_message'));
    } // End method
}



//  $orders = auth()->user()->customerOrders()->orderBy('id', 'DESC')->get();
