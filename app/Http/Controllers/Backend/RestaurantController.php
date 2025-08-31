<?php

namespace App\Http\Controllers\Backend;

use Exception;
use App\Models\Restaurant;
use App\Models\CityPostcode;
use Illuminate\Http\Request;
use App\Models\CustomerAddress;
use App\Http\Controllers\Controller;
use App\Imports\RestaurantImport;
use App\Exports\RestaurantExport;
use Intervention\Image\Facades\Image;

use Maatwebsite\Excel\Facades\Excel;


class RestaurantController extends Controller
{

    /**
     * Return list of restaurants
     * @method GET /restaurant/view
     * @return Renderable
     */

    public function RestaurantView()
    {
        try {
            $restaurants = Restaurant::latest()->paginate(20);
            return view('backend.restaurant.restaurant_view', compact('restaurants'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Return the form to add new restaurant
     * @method GET /restaurant/add
     * @return Renderable
     */

    public function RestaurantAdd()
    {
        return view('backend.restaurant.restaurant_add');
    }

    /**
     * Return the form to add new restaurant
     * @method POST /restaurant/store
     * @param Request $request
     * @return Renderable
     */
    public function RestaurantStore(Request $request)
    {
        try {


            $image = $request->file('res_image');
            $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            $path = public_path('upload/restaurantimage/' . $name_gen);
            Image::make($image)->resize(420, 380)->save($path);
            $save_url = 'upload/restaurantimage/' . $name_gen;

            $image1 = $request->file('res_bannerimage');
            $name_gen1 = hexdec(uniqid()) . '.' . $image1->getClientOriginalExtension();
            $path1 = public_path('upload/restaurantbanner/' . $name_gen1);
            Image::make($image1)->resize(1420, 480)->save($path1);
            $save_url1 = 'upload/restaurantbanner/' . $name_gen1;

            $restorentAddress = $request->address . ', ' .
                $request->city . ', ' .
                $request->postcode;

            list($latitude, $longitude) = getLatLong($restorentAddress);

            Restaurant::insert([
                'seller_id' => $request->seller_id,
                'ownername' => $request->ownername,
                'restaurantname' => $request->restaurantname,
                'category' => $request->category,
                'food_category_id' => $request->food_category_id,
                'phone' => $request->phone,
                'website' => $request->website,
                'email' => $request->email,
                'btw' => $request->btw,
                'facebook' => $request->facebook,
                'twitter' => $request->twitter,
                'address' => $request->address,
                'postcode_id' => $request->postcode_id,
                'postcode' => $request->postcode,
                'city_id' => $request->city_id,
                'city' => $request->city,
                'delivery_start_time' => $request->delivery_start_time,
                'delivery_gap' => $request->delivery_gap,
                'delivery_end_time' => $request->delivery_end_time,
                'preparationtime' => $request->preparationtime,
                'deliverytime' => $request->deliverytime,
                'minimumorder' => $request->minimumorder,
                'delivery_distance' => $request->delivery_distance,
                'deliverby' => $request->deliverby,
                'serves' => $request->serves,
                'ispopular' => $request->ispopular,
                // 'discount' => $request->discount ?? 0,
                'discount' => $request->discount,
                'status' => $request->status,
                'res_image' => $save_url,
                'res_bannerimage' => $save_url1,
                'delivery_discount_percentage' => $request->delivery_discount_percentage,
                'takeaway_discount_percentage' => $request->takeaway_discount_percentage,
                'latitude' => $latitude,
                'longitude' => $longitude,
            ]);
            return redirect()->route('all.restaurant')->with('success', 'Restaurant Added Successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function RestaurantEdit($id)
    {
        $restaurant = Restaurant::findOrFail($id);
        return view('backend.restaurant.restaurant_edit', compact('restaurant'));
    }

    public function RestaurantUpdate(Request $request)
    {

        $restaurant_id = $request->id;
        $old_img = $request->old_image;

        $restorentAddress = $request->address . ', ' .
            $request->city . ', ' .
            $request->postcode;

        list($latitude, $longitude) = getLatLong($restorentAddress);


        if ($request->file('res_image')) {

            $image = $request->file('res_image');
            $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            $path = public_path('upload/restaurantimage/' . $name_gen);
            Image::make($image)->resize(420, 380)->save($path);
            $save_url = 'upload/restaurantimage/' . $name_gen;

            if (file_exists($old_img)) {
                unlink($old_img);
            }

            $city_postcodes = CityPostcode::where('postcode', $request->postcode)->first();
            $city_id = CityPostcode::where('country', $request->city)->first();


            Restaurant::findOrFail($restaurant_id)->update([
                'seller_id' => $request->ownerid,
                'ownername' => $request->ownername,
                'restaurantname' => $request->restaurantname,
                'category' => $request->category,
                'food_category_id' => $request->food_category_id,
                'phone' => $request->phone,
                'website' => $request->website,
                'email' => $request->email,
                'btw' => $request->btw,
                'facebook' => $request->facebook,
                'twitter' => $request->twitter,
                'address' => $request->address,
                'postcode_id' => $request->postcode_id,
                'postcode' => $request->postcode,
                'city_id' => $request->city_id,
                'city' => $request->city,
                'delivery_start_time' => $request->delivery_start_time,
                'delivery_gap' => $request->delivery_gap,
                'delivery_end_time' => $request->delivery_end_time,
                'preparationtime' => $request->preparationtime,
                'deliverytime' => $request->deliverytime,
                'minimumorder' => $request->minimumorder,
                'delivery_distance' => $request->delivery_distance,
                'deliverby' => $request->deliverby,
                'serves' => $request->serves,
                'ispopular' => $request->ispopular,
                'discount' => $request->discount,
                'status' => $request->status,
                'delivery_discount_percentage' => $request->delivery_discount_percentage,
                'takeaway_discount_percentage' => $request->takeaway_discount_percentage,
                'res_image' => $save_url,
                'latitude' => $latitude,
                'longitude' => $longitude,

            ]);
            return redirect()->back()->with('success', 'Restaurant is updated with image');
        } else {
            Restaurant::findOrFail($restaurant_id)->update([
                'seller_id' => $request->ownerid,
                'ownername' => $request->ownername,
                'restaurantname' => $request->restaurantname,
                'category' => $request->category,
                'food_category_id' => $request->food_category_id,
                'phone' => $request->phone,
                'website' => $request->website,
                'email' => $request->email,
                'btw' => $request->btw,
                'facebook' => $request->facebook,
                'twitter' => $request->twitter,
                'address' => $request->address,
                'postcode_id' => $request->postcode_id,
                'postcode' => $request->postcode,
                'city_id' => $request->city_id,
                'city' => $request->city,
                'delivery_start_time' => $request->delivery_start_time,
                'delivery_gap' => $request->delivery_gap,
                'delivery_end_time' => $request->delivery_end_time,
                'preparationtime' => $request->preparationtime,
                'deliverytime' => $request->deliverytime,
                'minimumorder' => $request->minimumorder,
                'delivery_distance' => $request->delivery_distance,
                'deliverby' => $request->deliverby,
                'serves' => $request->serves,
                'ispopular' => $request->ispopular,
                'discount' => $request->discount,
                'status' => $request->status,
                'delivery_discount_percentage' => $request->delivery_discount_percentage,
                'takeaway_discount_percentage' => $request->takeaway_discount_percentage,
                'latitude' => $latitude,
                'longitude' => $longitude,
            ]);

            return redirect()->back()->with('success', 'Restaurant Updated without image');
        }
    }

    ///////////////// Restaurant Active or passive //////////////////////

    public function RestaurantInactive($id)
    {
        Restaurant::findOrFail($id)->update(['status' => 0]);

        $notification = array(
            'message' => 'Restaurant Inactive',
            'alert-type' => 'info',
        );

        return redirect()->route('all.restaurant')->with($notification);
    } // End method

    public function RestaurantActive($id)
    {

        Restaurant::findOrFail($id)->update(['status' => 1]);

        $notification = array(
            'message' => 'Restaurant Actived',
            'alert-type' => 'info',
        );

        return redirect()->route('all.restaurant')->with($notification);
    }

    ///////////////// Restaurant Active or passive //////////////////////

    public function RestaurantDelete($id)
    {

        $restaurant = Restaurant::findOrFail($id);
        // for Image Delete
        //  $img = $restaurant->restaurant_image;
        // unlink($img);

        Restaurant::findOrFail($id)->delete();

        return redirect()->route('all.restaurant');
    } // End Method

    public function RestaurantViewDetails($id)
    {
        $restaurant = Restaurant::findOrFail($id);

        return view('backend.restaurant.restaurant_view_details', compact('restaurant'));
    }

    /**
     * This function is used to get all the restaurant list
     * @method POST /api/restaurant/get/
     * @return JSON
     */

    public function getAllRestaurants(Request $request)
    {
        try {
            return response()->json([
                'status' => true,
                'message' => 'Successfully Fetched All Restaurants',
                'data' => Restaurant::all()
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }



    public function getRestaurants()
    {
        return Restaurant::all();
    }


    /**
     * This function is used to update the restaurant 
     * details the owner of the restaurant
     * 
     * @method POST restaurant/update
     * @return JSON
     */

    public function restaurantUpdateSellerOwn(Request $request)
    {

        $restaurant_id = $request->id;
        $old_img = $request->old_image;

        //  this code is temporary solution  for fetching id from CityPostcode
        $postcode_id = 1;
        $city_id = 1;

        $city_postcodes = CityPostcode::where('postcode', $request->postcode)->first();
        $city = CityPostcode::where('country', $request->city)->first();
        if ($city_postcodes) {
            $postcode_id = $city_postcodes->id;
        }
        if ($city) {
            $city_id = $city->id;
        }

        $discount = $request->discount ? $request->discount : 0;

        if ($request->file('res_image')) {

            $image = $request->file('res_image');
            $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            $path = public_path('upload/restaurantimage/' . $name_gen);
            Image::make($image)->resize(420, 380)->save($path);
            $save_url = 'upload/restaurantimage/' . $name_gen;

            if (file_exists($old_img)) {
                unlink($old_img);
            }

            Restaurant::findOrFail($restaurant_id)->update([
                'seller_id' => $request->ownerid,
                'ownername' => $request->ownername,
                'restaurantname' => $request->restaurantname,
                'category' => $request->category,
                'food_category_id' => $request->food_category_id,
                'phone' => $request->phone,
                'website' => $request->website,
                'email' => $request->email,
                'btw' => $request->btw,
                'facebook' => $request->facebook,
                'twitter' => $request->twitter,
                'address' => $request->address,
                'postcode_id' => $postcode_id,
                'postcode' => $request->postcode,
                'city_id' => $city_id,
                'city' => $request->city,
                'delivery_start_time' => $request->delivery_start_time,
                'delivery_gap' => $request->delivery_gap,
                'delivery_end_time' => $request->delivery_end_time,
                'preparationtime' => $request->preparationtime,
                'deliverytime' => $request->deliverytime,
                'minimumorder' => $request->minimumorder,
                'delivery_distance' => $request->delivery_distance,
                'deliverby' => $request->deliverby,
                'serves' => $request->serves,
                'ispopular' => $request->ispopular,
                'discount' => $discount,
                'status' => $request->status,
                'delivery_discount_percentage' => $request->delivery_discount_percentage,
                'takeaway_discount_percentage' => $request->takeaway_discount_percentage,
                'res_image' => $save_url,

            ]);
            return redirect()->back()->with('success', 'Restaurant is updated with image');
        } else {
            Restaurant::findOrFail($restaurant_id)->update([
                'seller_id' => $request->ownerid,
                'ownername' => $request->ownername,
                'restaurantname' => $request->restaurantname,
                'category' => $request->category,
                'food_category_id' => $request->food_category_id,
                'phone' => $request->phone,
                'website' => $request->website,
                'email' => $request->email,
                'btw' => $request->btw,
                'facebook' => $request->facebook,
                'twitter' => $request->twitter,
                'address' => $request->address,
                'postcode_id' => $postcode_id,
                'postcode' => $request->postcode,
                'city_id' => $city_id,
                'city' => $request->city,
                'delivery_start_time' => $request->delivery_start_time,
                'delivery_gap' => $request->delivery_gap,
                'delivery_end_time' => $request->delivery_end_time,
                'preparationtime' => $request->preparationtime,
                'deliverytime' => $request->deliverytime,
                'minimumorder' => $request->minimumorder,
                'delivery_distance' => $request->delivery_distance,
                'deliverby' => $request->deliverby,
                'serves' => $request->serves,
                'ispopular' => $request->ispopular,
                'discount' => $discount,
                'status' => $request->status,
                'delivery_discount_percentage' => $request->delivery_discount_percentage,
                'takeaway_discount_percentage' => $request->takeaway_discount_percentage,
            ]);

            return redirect()->back()->with('success', 'Restaurant Updated without image');
        }
    }


    /**
     * Update or insert latitude and longitude for all customer and restaurant addresses.
     *  Customer and restaurant addresses may not have latitude and longitude set initially
     *  This route is used to update or insert the missing latitude and longitude values for both customers and restaurants
     * 
     * @method GET
     * @url /restaurant/update-all-lat-long
     * @return void
     */
    public function updateAllLatitudeLongitude()
    {

        $allCustomerAddress = CustomerAddress::all();

        foreach ($allCustomerAddress as $customerAddress) {
            $fullAddress = $customerAddress->address_register . ', ' .
                $customerAddress->city_register . ', ' .
                $customerAddress->postcode_register;

            list($latitude, $longitude) = getLatLong($fullAddress);

            $customerAddress->lat = $latitude;
            $customerAddress->long = $longitude;
            $customerAddress->save();
        }

        $allRestaurantAddress = Restaurant::all();

        foreach ($allRestaurantAddress as $restaurantAddress) {
            $fullAddress = $restaurantAddress->address . ', ' .
                $restaurantAddress->city . ', ' .
                $restaurantAddress->postcode;

            list($latitude, $longitude) = getLatLong($fullAddress);

            $restaurantAddress->latitude = $latitude;
            $restaurantAddress->longitude = $longitude;
            $restaurantAddress->save();
        }

        dd('Latitude and longitude updated successfully');

    }


// RESTAURANT EXPORT / IMPORT FUNCTION BEGINS
// RESTAURANT EXPORT

public function exportRestaurantIntoExcel()
    {
        return Excel::download(new RestaurantExport, 'restaurantlist.xlsx');
    } // end function


    public function exportRestaurantIntoCSV()
    {
        return Excel::download(new RestaurantExport, 'restaurantlist.csv');
    }

    //Category Impot Export Ends


// Importing Sellers

public function importRestaurant()
{
    return view('/backend.restaurant.restaurant-importexport');
} // End Function

// Product Import Export Begins

public function ImportRestaurantList(Request $request)
{
    Excel::import(new RestaurantImport, $request->file);

    return view('/backend.restaurant.restaurant-importexport');
    // return "Categories are imported successfully!";

}

}

