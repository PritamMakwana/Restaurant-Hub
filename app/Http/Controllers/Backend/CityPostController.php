<?php

namespace App\Http\Controllers\Backend;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Restaurant;
use App\Models\CityPostcode;
use Image;

class CityPostController extends Controller
{
public function CityPostcodeView(){

    $city_postcodes = CityPostcode::latest()->paginate(20);
        //$restaurants = Restaurant::latest()->get() - with out paginate
        //$restaurants = DB::table('restaurants')->latest()->paginate(3);
        return view('backend.city-postcode.city_postcode_add_view', compact('city_postcodes'));

    } // End methods
    
    public function CityPostcodeStore(Request $request){
        
                $validateData = $request->validate([

                    'postcode'=> 'required|unique:city_postcodes',
                ],
                [
                    'postcode.unique' => 'The entered postcode is already taken. Please enter unique postcode.',
            
                ]);
            CityPostcode::insert([
                'country' => $request->country,
                'city' => $request->city,
                'postcode' => $request->postcode,
                'status' => $request->status,
                
            ]);
                      
            return redirect()->route('view-citypostcode')->with('success','City & postcode is added successfully');

            } // End Method



            public function CityPostcodeEdit($id){
                $city_postcodes = CityPostcode::findOrFail($id);
            
                return view('backend.city-postcode.citypostcode_edit',compact('city_postcodes'));
            } // End Method
    

    
    
            public function CityPostcodeUpdate(Request $request){
                $city_postcodes = $request->id;
                // $old_img = $request->old_image;
                
                CityPostcode::findOrFail($city_postcodes)->update([
                
                    
                    'country' => $request->country,
                    'city' => $request->city,
                    'postcode' => $request->postcode,
                    'status' => $request->status,
                ]);
                
                return redirect()->route('view-citypostcode')->with('success', 'City & Postcode is updated');
           
            }


            public function CityPostcodeDelete($id){

                $city_postcodes = CityPostcode::findOrFail($id);
                
            
                CityPostcode::findOrFail($id)->delete();
            
                $notification = array(
                    'message' => 'City & Postcode is deleted successfully',
                    'alert-type' => 'info'
                );
            
                return redirect()->route('view-citypostcode')->with($notification);
            
            
            }
            

            public function CityPostcodeInActive($id){
                CityPostcode::findOrFail($id)->update(['status' => 0]);
        
        
                $notification = array(
                    'message' => 'City & Code Inactive',
                    'alert-type' => 'info'
                );
        
                return redirect()->route('view-citypostcode')->with($notification);
        
            }// End method
        
        
        public function CityPostcodeActive($id){
        
            CityPostcode::findOrFail($id)->update(['status' => 1]);
        
        
            $notification = array(
                'message' => 'City & Code Actived',
                'alert-type' => 'info'
            );
        
            return redirect()->route('view-citypostcode')->with($notification);
        
        }// End method
        





}
