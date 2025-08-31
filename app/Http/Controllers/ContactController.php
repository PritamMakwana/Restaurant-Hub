<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FooterDetails; // Import the FooterDetails class
use App\Models\Contact; // Import the Contact class
use App\Models\Category; // Import the Category class

class ContactController extends Controller
{
    public function  Index()
    {

        $contacts = Contact::all();

        return view('contact', compact('contacts'));
    }



    public function contactDetails()
    {
        $contactdetails = FooterDetails::get();


        return view('frontend.body.contact-details', compact('contactdetails'));
    } //


    public function ContactStore(Request $request)
    {
        if (is_null($request->category)) {
            return redirect()->route('index');
        }
        $category = new Category();
        $category->category = implode(",", $request->category);
        $category->save();
        return redirect()->route('index');
    }
}
