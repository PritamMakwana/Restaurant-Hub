<?php

namespace App\Http\Controllers;

use App\Models\Category;
// Remove the duplicate import statement for 'Auth'
use App\Models\Configuration;
use App\Models\MultiImg;
use App\Models\Order;
use App\Models\Product;
use App\Models\Restaurant;
use App\Models\RestaurantRepresentative;
use App\Models\RestaurantRepresentativesCommission;
use App\Models\Seller;
use App\Models\SubCategory;
use App\Models\User;
use App\Traits\CategoryTrait;
use App\Traits\ProductTrait;
use Carbon\Carbon;

use App\Exports\SellerExport;
use App\Imports\SellerImport;

use Maatwebsite\Excel\Facades\Excel;




use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Image;



class SellerController extends Controller
{

    use CategoryTrait, ProductTrait;
    public function SellerIndex()
    {
        return view('seller.seller_login');
    }
    // End Method



    public function SellerDashboard()
    {
        $seller = Auth::guard('seller')->user();


        $totalSellers = Restaurant::where("seller_id", $seller->id)->count();

        $todayDate = Carbon::now()->format('Y-m-d');
        $thisMonth = Carbon::now()->format('m');
        $thisYear = Carbon::now()->format('Y');

        $sellerRestaurantIds = Restaurant::where('seller_id', $seller->id)->pluck('id');

        $orders = Order::where('order_status', '!=', '')->where('transaction_id', '!=', '')->whereIn('restaurant_id', $sellerRestaurantIds)->get();

        $totalOrders = $orders->count();


        // $todayOrders = $orders->filter(function ($order) use ($todayDate) {
        //     return $order->order_date == $todayDate;
        // })->count();

        $todayOrders = Order::whereIn('restaurant_id', $sellerRestaurantIds)->where('order_status', '!=', '')->where('transaction_id', '!=', '')->whereDate('order_date', $todayDate)->count();


        $thisMonthOrders = $orders->filter(function ($order) use ($thisMonth) {
            return Carbon::parse($order->order_date)->format('m') == $thisMonth;
        })->count();

        $thisYearOrders = $orders->filter(function ($order) use ($thisYear) {
            return Carbon::parse($order->order_date)->format('Y') == $thisYear;
        })->count();
        $totalNewOrders = $orders->where('order_status', 'order_placed')->count();
        $totalCancelOrder = $orders->where('order_status', 'order_cancelled_by_seller')->count();

        $totalEarning  = $orders->sum('amount');

        return view('seller.index', compact('totalOrders', 'totalSellers', 'totalEarning', 'todayOrders', 'thisMonthOrders', 'thisYearOrders', 'totalNewOrders', 'totalCancelOrder'));
    } // End Method

    public function SellerLogin(Request $request)
    {
        //   dd($request->all());


        $check = $request->all();
        if (Auth::guard('seller')->attempt(['email' => $check['email'], 'password' => $check['password']])) {
            $seller = Auth::guard('seller')->user();
            $sellerWallet = $seller->sellerWallet;
            if (!$sellerWallet) {
                $walletNumber = mt_rand(1000000000, 9999999999);
                $sellerWallet = $seller->sellerWallet()->create([
                    'wallet_number' => $walletNumber,
                ]);
            }
            return redirect()->route('seller.dashboard')->with('success', 'Seller login successfully');
        } else {
            return back()->with('error', 'Invalid Email or Password');
        } //end method
    }

    public function SellerLogout()
    {

        Auth::guard('seller')->logout();
        return redirect()->route('seller_login_from')->with('error', 'Seller logout successfully');
    }     // end method

    public function SellerRegister()
    {

        return view('seller.seller_register');
    }     // end method

    public function SellerRegisterCreate(Request $request)
    {
        $seller = Seller::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'representative_email' =>  $request->representative_email,
        ]);

        $walletNumber = mt_rand(1000000000, 9999999999);
        $seller->sellerWallet()->create([
            'wallet_number' => $walletNumber,
        ]);

        if ($request->representative_email) {
            $restaurantRepresentative = RestaurantRepresentative::where('email', $request->representative_email)->first();
            if ($restaurantRepresentative) {
                $commissionExists = RestaurantRepresentativesCommission::where('restaurant_representatives_id', $restaurantRepresentative->id)
                    ->where('seller_id', $seller->id)
                    ->exists();
                if (!$commissionExists) {
                    RestaurantRepresentativesCommission::create([
                        'restaurant_representatives_id' => $restaurantRepresentative->id,
                        'seller_id' => $seller->id,
                        'commission_amount' => getConfig('resturant_represent_commission'),
                    ]);
                }
            }
        }

        return redirect()->route('seller_login_from')->with('success', 'Seller created successfully');
    } // end method


    public function SellerView()
    {
        $appliedSellers = Seller::latest()->where('status', '!=1')->paginate(10);
        $sellers = Seller::latest()->where('status', '1')->paginate(10);
        return view('seller.seller_view', compact('appliedSellers', 'sellers'));
    } // End method


    public function SellerInActive($id)
    {
        Seller::findOrFail($id)->update(['status' => 0]);


        $notification = array(
            'message' => 'Merchant(Seller) Status is Inactive',
            'alert-type' => 'info'
        );

        return redirect()->route('sellerlist')->with($notification);
    } // End method


    public function SellerActive($id)
    {

        Seller::findOrFail($id)->update(['status' => 1]);


        $notification = array(
            'message' => 'Merchant(Seller) Status is Actived',
            'alert-type' => 'info'
        );

        return redirect()->route('sellerlist')->with($notification);
    } // End method


    public function SellerDelete($id)
    {

        //$categories = Category::findOrFail($id);
        // for Image Delete
        //  $img = $restaurant->restaurant_image;
        // unlink($img);


        Seller::findOrFail($id)->delete();

        return redirect()->route('sellerlist')->with('success', 'Seller (Merchant) is deleted');
    } // End Method




    ///////////////////// SELLER / MERCHANT DASHBOARD DETAILS ////////////////////////////////////////////////////////////

    public function SellerDashboardRestaurantView()
    {
        $data = DB::table('sellers')
            ->join('restaurants', 'restaurants.seller_id', '=', 'sellers.id')->get();

        $sellerID = Auth::guard('seller')->user()->id;
        $restaurants = Restaurant::where('seller_id', $sellerID)->first();
        //$products = Product::where('resutarant_id',$restaurant->id)->get();
        // dd($restaurants);

        return view('seller.sellerdashboard.seller_restaurant_view', compact('data', 'sellerID', 'restaurants'));
    } // End Method


    public function SellerDashboardRestaurantEdit()
    {
        // $data = DB::table('sellers')
        // ->join('restaurants', 'restaurants.seller_id', '=', 'sellers.id')->get();

        $sellerID = Auth::guard('seller')->user()->id;
        $restaurants = Restaurant::where('seller_id', $sellerID)->first();


        // $restaurant = Restaurant::findOrFail($id);
        return view('seller.sellerdashboard.seller_restaurant_edit', compact('sellerID', 'restaurants'));
    }

    /**
     * This function is used to view the Seller category
     * @method GET /seller/sellerdashboard/category
     * @return Array
     */

    public function SellerDashboardCategoryView()
    {
        $sellerID = Auth::guard('seller')->user()->id;
        $restaurant = Restaurant::where('seller_id', $sellerID)->first();
        $categories = Category::where('restaurant_id', $restaurant->id)->get();

        return view('seller.sellerdashboard.seller_category_view', compact('restaurant', 'sellerID', 'categories'));
    }


    /**
     * This function is used to view the Seller category
     * @method GET /seller/product/sellerdashboard/product
     * @return Array
     */

    public function SellerDashboardProductView()
    {
        $sellerID = Auth::guard('seller')->user()->id;
        $restaurant = Restaurant::where('seller_id', $sellerID)->first();
        $products = Product::where('restaurant_id', $restaurant->id)->orderBy('id', 'desc')->paginate(20);

        foreach ($products as $product) {
            if ($product->discount_price === null) {
                $product->setAttribute('discount_price', optional($restaurant)->discount);
            }
        }

        return view('seller.sellerdashboard.seller_product_view', compact('restaurant', 'products', 'sellerID'));
    }

    /**
     * This function is used to crate the Seller category
     * @method GET /seller/product/sellerdashboard/create
     * @return Array
     *  @return Renderable
     */

    public function SellerDashboardProductCreate()
    {
        $sellerID = Auth::guard('seller')->user()->id;
        $restaurant = Restaurant::where('seller_id', $sellerID)->first();
        $categories = Category::where('restaurant_id', $restaurant->id)->get();


        return view('seller.sellerdashboard.seller_product_create', compact('restaurant', 'categories', 'sellerID'));
    }


    /**
     * This function is used to store product details
     * 
     * @method POST /seller/product/sellerdashboard/store
     * @param Request $request
     * @return Render 
     */
    public function SellerDashboardProductStore(Request $request)
    {

        $this->storeProduct($request);
        return redirect()->route('seller.dashboard.product')->with('success', 'Product is added');
    } // End Method



    /**
     * This function is used to get data to edit the Seller category
     * @method GET /seller/product/sellerdashboard/edit
     * @return Array
     *  @return Renderable
     */

    public function SellerDashboardProductEdit($id)
    {
        $sellerID = Auth::guard('seller')->user()->id;
        $restaurant = Restaurant::where('seller_id', $sellerID)->first();
        $categories = Category::where('restaurant_id', $restaurant->id)->get();
        $products = Product::find($id);
        $products->applyDiscountIfNull();
        $multiImgs = MultiImg::where('product_id', $id)->get();

        return view('seller.sellerdashboard.seller_product_edit', compact('restaurant', 'products', 'categories', 'sellerID', 'multiImgs'));
    }


    /**
     * This function is used to update product details
     * @method POST /seller/product/sellerdashboard/update
     * @param Request $request
     * @return Render 
     */

    public function SellerDashboardProductUpdate(Request $request)
    {
        $this->updateProduct($request);
        return redirect()->route('seller.dashboard.product')->with('success', 'Product is updated');
    }


    /**
     * This function is used to delete product details
     * 
     * @method GET seller/product/sellerdashboard/delete
     * @param String $id
     * @return Render 
     */

    public function SellerDashboardProductDelete($id)
    {

        $this->deleteProduct($id);
        return redirect()->route('seller.dashboard.product')->with('success', 'Product is deleted');
    }


    /**
     * This function is used to change status product details
     * 
     * @method GET seller/product/sellerdashboard/inactive
     * @param String $id
     * @return Array 
     */
    public function SellerDashboardProductInactive($id)
    {

        $notification = $this->inactiveProduct($id);
        return redirect()->route('seller.dashboard.product')->with($notification);
    } // End method


    /**
     * This function is used to change status product details
     * 
     * @method GET seller/product/sellerdashboard/active
     * @param String $id
     * @return Array 
     */
    public function SellerDashboardProductActive($id)
    {

        $notification = $this->activeProduct($id);
        return redirect()->route('seller.dashboard.product')->with($notification);
    }


    /**
     * This function is used to update multiple images to product details
     * 
     * @method POST seller/product/sellerdashboard/image/update
     * @param Request $request
     * @return Array 
     */

    public function SellerDashboardMultiImageUpdate(Request $request)
    {

        dd($request);
        $notification = $this->updateMultiImage($request);

        return redirect()->route('seller.dashboard.product')->with($notification);
    } // end mehtod 


    /**
     * This function is used to update the Seller Profile
     * @method GET /seller/update-profile
     * @return Renderable
     */

    public function profileIndex()
    {
        $seller = auth()->guard('seller')->user();
        return view('seller.sellerdashboard.sellerprofile', compact('seller'));
    }


    /**
     * This function is used to update the Seller Profile
     * @method GET /seller/update-profile
     * @return Renderable
     */

    public function profileUpdate(Request $request)
    {
        try {
            $request->validate([
                'customer_minimum_orders_for_cod' => 'required|integer'
            ]);
            $seller = auth()->guard('seller')->user();
            $seller->update([
                'minimum_orders_for_cod' => $request->customer_minimum_orders_for_cod
            ]);
            return redirect()->back()->with('success', 'Profile Details Updated Successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * This function is used to return seller edit page
     * @method GET /seller/edit/{seller}
     * @param Seller
     * @return Renderable
     */

    public function edit(Seller $seller)
    {
        // $seller->load('restaurants');
        // dd($seller->id);
        // $restaurantDetail = Restaurant::where('seller_id',$seller->id)->first();
        // dd($restaurantDetail);

        // minimumorder
        // stripe_connection
        // mollie_connection
        //          mollie_connect', 'single_payment', 'no'
        // dd($seller);
        return view('seller.edit', compact('seller'));
    }

    /**
     * This function is used to update seller
     * @method GET /seller/update/{seller}
     * @param Seller
     * @return Renderable
     */

    public function update(Request $request, Seller $seller)
    {
        try {
            $request->validate([
                'minimum_orders_for_cod' => 'required|integer',
            ]);

            $data = [
                'name' => $request->name,
                'email' => $request->email,
                'minimum_orders_for_cod' => $request->minimum_orders_for_cod,
                'cod_enabled' => ($request->cod_enabled == 'on') ? '1' : '0',
                'mollie_enabled' => ($request->mollie_enabled == 'on') ? '1' : '0',
                'stripe_enabled' => ($request->stripe_enabled == 'on') ? '1' : '0',
            ];

            // Check if password is provided and matches the confirmation
            if ($request->filled('password')) {
                $request->validate([
                    'password' => 'required|min:6|confirmed',
                ]);

                // If password is provided and matches, update the password
                $data['password'] = Hash::make($request->password);
            }

            $seller->update($data);

            return redirect()->back()->with('success', "Updated Succesfully");
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }


    /**
     * This function is used to store category details
     * @method POST /seller/store 
     * @param Request $request
     * @return Render 
     */

    public function CategoryStore(Request $request)
    {

        if ($request->category_id) {

            $categories_id = $request->category_id;
            $old_img = $request->old_image;

            if ($request->file('category_icon')) {

                $image = $request->file('category_icon');
                $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
                $path = public_path('upload/category/' . $name_gen);
                Image::make($image)->resize(920, 320)->save($path);
                $save_url = 'upload/category/' . $name_gen;

                if (file_exists($old_img)) {
                    unlink($old_img);
                }

                Category::findOrFail($categories_id)->update([
                    'restaurant_id' => $request->restaurant_id,
                    'restaurant_name' => $request->restaurant_name,
                    'category_name_en' => $request->category_name_en,
                    'category_name_nl' => $request->category_name_nl,
                    'category_icon' => $save_url,
                ]);
            } else {

                Category::findOrFail($categories_id)->update([

                    'restaurant_id' => $request->restaurant_id,
                    'restaurant_name' => $request->restaurant_name,
                    'category_name_en' => $request->category_name_en,
                    'category_name_nl' => $request->category_name_nl,
                ]);
            }


            return redirect()->back()->with('success', 'Category is Updated successfully');
        } else {

            $validateData = $request->validate([

                'category_name_en' => 'required',
            ]);

            $image = $request->file('category_icon');


            $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            $path = public_path('upload/category/' . $name_gen);
            Image::make($image)->resize(920, 320)->save($path);
            $save_url = 'upload/category/' . $name_gen;


            Category::insert([
                'restaurant_id' => $request->restaurant_id,
                'restaurant_name' => $request->restaurant_name,
                'category_name_en' => $request->category_name_en,
                'category_name_nl' => $request->category_name_nl,
                'category_icon' => $save_url,

            ]);

            return redirect()->back()->with('success', 'Category is added successfully');
        }



        // $this->storeCategory($request);

    }


    /**
     * This function is used to get data for editing category details
     * @method GET /seller/edit  
     * @param Request $req
     * @return Render 
     */

    public function CategoryEdit(Request $req)
    {
        try {

            $id = $req->categoryId;

            $categories = Category::findOrFail($id);
            return response()->json(['editCategory' => $categories]);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => errorMessageDetail($e)];
            return responseMessage($return);
        }
    }



    /**
     * This function is used to update category details
     * @param Request $request
     * @return Render 
     */
    public function CategoryUpdate(Request $request)
    {

        $this->updateCategory($request);
        return redirect()->back()->with('success', 'Category is updated');
    }


    /**
     * This function is used to delete category details
     * @param Request $request
     * @return Render 
     */
    public function deleteCategory($id)
    {

        $category = Category::findOrFail($id);

        $filePath = public_path('upload/category/' . $category->category_icon);

        if (file_exists($filePath)) {
            unlink($filePath);
        }
        $category->delete();
        return redirect()->back()->with('success', 'Category is deleted');
    }



    /**
     * This function is show sellerdashboard configuration
     * @method GET seller/sellerdashboard/configuration
     * @return Render 
     */
    public function configuration()
    {
        $sellerId = Auth::guard('seller')->user()->id;
        return view('seller.sellerdashboard.configuration', compact('sellerId'));
    }

    /**
     * This function is used to set configuration of receipt printer in DB
     * @method POST seller/sellerdashboard/generate-receipt
     * @param Request
     * @return Renderable
     */

    public function setSellerConfigReceipt(Request $request)
    {
        try {
            $sellerId = Auth::guard('seller')->user()->id;
            $request->validate([
                'connector_type_' . $sellerId => 'required',
                'connector_descriptor_' . $sellerId => 'required',
                'connector_port_' . $sellerId => 'required',

            ]);
            $data = $request->only('connector_type_' . $sellerId, 'connector_descriptor_' . $sellerId, 'connector_port_' . $sellerId);
            $receiptPrinted = $request->has('receipt_printed_' . $sellerId) ? 'yes' : 'no';
            foreach ($data as $key => $value) {
                Configuration::updateOrCreate(['key' => $key], [
                    'key' => $key,
                    'value' => $value,
                ]);
                Configuration::updateOrCreate(['key' => 'receipt_printed_' . $sellerId], [
                    'key' => 'receipt_printed_' . $sellerId,
                    'value' => $receiptPrinted,
                ]);
            }
            return redirect()->back()->with('success', 'Receipt Configuration Set Successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }


// SELLER EXPORT / IMPORT FUNCTION BEGINS
// SELLER EXPORT

public function exportSellerIntoExcel()
    {
        return Excel::download(new SellerExport, 'sellerlist.xlsx');
    } // end function


    public function exportSellerIntoCSV()
    {
        return Excel::download(new SellerExport, 'sellerlist.csv');
    }

    //Category Impot Export Ends


// Importing Sellers

public function importSeller()
{
    return view('/seller.seller-importexport');
} // End Function

// Product Import Export Begins

public function ImportSellerList(Request $request)
{
    Excel::import(new SellerImport, $request->file);

    return view('/seller.seller-importexport');
    // return "Categories are imported successfully!";

}





}
