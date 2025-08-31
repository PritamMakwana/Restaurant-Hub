<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

use App\Http\Controllers\Frontend\CartController;
use App\Models\FoodCategory;
use App\Models\Product;
use App\Models\Restaurant;
use App\Models\Slider;
use App\Models\User;
use App\Models\UserRemove;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;



use App\Traits\CartHelperTrait;
use App\Traits\HomepageHelpers;
use App\Traits\CheckoutTrait;
use App\Traits\RestaurantDataTrait;
use App\Http\Requests\UserProfileUpdateRequest;
use App\Models\GiftCard;
use App\Models\Order;
use App\Models\Rider;
use App\Models\UserGiftCard;
use App\Facades\Cart;
use App\Models\CustomerAddress;
use Exception;
use Illuminate\Support\Facades\Session;

class IndexController extends Controller
{

    use CartHelperTrait, HomepageHelpers, CheckoutTrait, RestaurantDataTrait;

    private $cartIdentifier;

    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            return $next($request);
        });
    }


    public function index()
    {
        // Order::where('order_status', '')->where('transaction_id', '!=', '')->delete();
        $sliders = Slider::select('slider')->where('status', '1')->orderBy('id', 'DESC')->limit(3)->get();
        $sliderImages = [];
        foreach ($sliders as $slider) {
            $sliderImages[] = '"' . $slider['slider'] . '"';
        }
        $addressDetails = $this->getHomepageAddressValue(request()->ip());
        $nearbyRestaurants = $this->getNearbyRestaurants(request()->ip());
        $restaurants = Restaurant::where('status', '1')->get();
        $pincode = $this->getUserPincode();
        return view('frontend.index', compact('restaurants', 'sliderImages', 'nearbyRestaurants', 'addressDetails', 'pincode'));
    }

    public function UserLogout()
    {
        Auth::logout();
        return Redirect()->route('login');
    }

    /**
     * This function is used to update the user profile
     * @method GET /user/profileupdate
     * @param UserProfileUpdateRequest $request
     * @return Renderable
     */

    public function viewProfile()
    {
        try {
            $user = auth()->guard('web')->user();
            $addresses = $user->load('customerAddresses');
            return view('profile.userprofile', compact('user', 'addresses'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * This function is used to update the user profile
     * @method POST /user/profileupdate
     * @param UserProfileUpdateRequest $request
     * @return Renderable
     */

    public function updateProfile(UserProfileUpdateRequest $request)
    {
        try {
            $user = auth()->guard('web')->user();
            $user->name = $request->name;
            $user->phone = $request->phone;
            $user->save();
            if ($request->filled('old_password')) {
                $user->password = Hash::make($request->old_password);
                $user->save();
            }
            if ($request->filled('new_email')) {
                $user->update([
                    'email' => $request->new_email
                ]);
            }
            return redirect()->back()->with('success', trans('msg.user_profile_update'));
        } catch (Exception $e) {
            dd($e->getMessage());
            return redirect()->back()->with('error', $e->getMessage());
        }
    }


    public function deleteUseraccount(Request $request)
    {
        try {
            $user = auth()->guard('web')->user();
            $user->delete();
            return redirect()->route('login')->with('success', trans('msg.user_profile_update'));


            return redirect()->back()->with('status', trans('messages.user_created'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }



    public function viewRequestdeleteuser()
    {
        return view('frontend.body.request_delete_useraccount');
    }


    public function deleteUseraccountStore(Request $request)
    {
        // Validate the request
        $request->validate([
            'email' => 'required|email',
        ]);

        // Retrieve the input email
        $inputEmail = $request->input('email');

        // Fetch the user with the given email
        $user = User::where('email', $inputEmail)->first();

        // Compare and respond
        if ($user) {
            // Email exists in the database

            UserRemove::insert([
                'name' => $request->name,
                'email' => $request->email,
            ]);
            $notification = array(
                'message' => trans('msg.user_delete_msg'),
                'alert-type' => 'success'
            );

            return redirect()->back()->with('success',  trans('msg.delete_user_msg'));

            // return response()->json(['message' => 'Email matches with the user account'], 200);
        } else {
            // Email does not exist in the database
            return response()->json(['message' => trans('msg.email_notmatch')], 404);
            // return redirect()->back()->with('Request is Failed','request user is not found');
        }
    }




    public function PopularRestaurant()
    {
        $restaurants = Restaurant::where('features', '1')->get();
        return view('frontend.index', compact('restaurants'));
    }

    public function RestaurantIndex()
    {

        return view('frontend.restaurantpage.restaurant_index');
    }

    /**
     * This function is used to get the restaurants page
     * @method GET /product/restaurantpage/{id}
     * @return Renderable
     */

    public function ResPageDetails($restaurantId)
    {
        try {
            $data = $this->getRestaurantData($restaurantId);
            $cartToken = Session::get("cart_token");
            $cart = Cart::getCart($cartToken);
            return view('frontend.restaurantpage.restaurant_products', $data, $cart);
        } catch (Exception $e) {
            dd($e);
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * This function is used to get all restaurants
     * @method GET /all-restaurants
     * @param Request $request
     * @return Renderable 
     */

    public function GridRestaurantPage(Request $request)
    {
        try {
            $priceRanges = $this->getPriceRanges();
            $foodCategories = FoodCategory::select('id', 'foodcategory', 'food_category_name_fr', 'food_category_name_nl', 'food_category_name_ru')->withCount('restaurant')->get();
            $restaurants = Restaurant::where('status', '1')
                ->when(isset($request->categories), function ($query) use ($request) {
                    $categories = [];
                    foreach ($request->categories as $category) {
                        $categories[] = $category;
                    }
                    $query->whereIn('food_category_id', $categories);
                })
                ->when(isset($request->price_range), function ($query) use ($request) {
                    $range = explode('_', $request->price_range);
                    $query->whereBetween('minimumorder', [$range[0], $range[1]]);
                })
                ->paginate(200);
            return view('frontend.restaurantpage.view-all-restaurants', compact('restaurants', 'foodCategories', 'priceRanges'));
        } catch (Exception $e) {
            dd($e->getMessage());
        }
    }

    public function ProductViewAjax($id)
    {
        $product = Product::with('restaurants')->findOrFail($id);
        $product->applyDiscountIfNull();

        if (empty($product->product_size_en) && empty($product->ingredient_saus)) {
            $cartController = new CartController();

            $request = new Request();

            $request->merge([
                "product_name" => $product->product_name_en,
                'quantity' => 1,
                'size' => '',
                'saus' => ''

            ]);

            $cartController->addToCart($request, $product->id);
        }

        $size = $product->product_size_en;
        $product_size = explode(',', $size);

        $saus = $product->ingredient_saus;
        $ing_saus = explode(',', $saus);


        return response()->json(array(

            'product' => $product,
            'size' => $product_size,
            'saus' => $ing_saus,

        ));
    }

    /**
     * This function is used to show the User Orders Page
     * @method GET /user/orders
     * @return Renderable
     */

    public function showUserOrders()
    {
        try {
            $orders = auth()->user()->customerOrders()
                ->whereIn('order_status', getStatuses())
                ->orderBy('id', 'DESC')
                ->get();
            return view('profile.userOrders', compact('orders'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * This function is used to display the user addresses
     * @method GET /user/manage-addresses
     * @return Renderable
     */

    public function manageUserAddresses()
    {
        try {
            $addresses = auth()->user()->customerAddresses()->orderBy('id', 'DESC')->get();
            return view('profile.userAddresses', compact('addresses'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Save the location pincode to suggest the nearby restaurants
     * @method POST /save-location-pincode/
     * @param Request $request
     * @return Renderable
     */

    public function saveLocationPincode(Request $request)
    {
        try {
            $request->validate(['pincode' => 'required']);
            if (auth()->guard('web')->check()) {
                $user = auth()->guard('web')->user();

                $customerAddress = CustomerAddress::where('userable_id', auth()->user()->id)->first();

                $customerAddress->update([
                    'postcode_register' => $request->pincode
                ]);
            } else {
                session()->put('user_pincode', $request->pincode);
            }
            return redirect()->back()->with('success', trans('msg.loc_pin_update'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }


    /**
     * Show become rider form 
     * @method GET /become-rider
     * @return Renderable
     */

    public function becomeRider()
    {
        $restaurants = Restaurant::get();
        return view('frontend.body.become-rider', compact('restaurants'));
    }


    /**
     * Show become rider form 
     * @method POST /become-rider
     * @return Renderable
     */

    public function becomeRiderStore(Request $request)
    {

        try {
            $request->validate([
                'name' => 'required',
                'email' => 'required|unique:riders',
                'license' => 'mimes:jpeg,jpg,png,pdf|max:2048',
                'commission_type' => 'required|in:restaurant,distance',
            ]);
            $data = $request->all();

            if ($request->hasFile('license')) {
                $file = $request->file('license');
                $name_gen = hexdec(uniqid()) . '.' . $file->getClientOriginalExtension();
                $destinationPath = public_path('upload/rider/licenses/');
                $file->move($destinationPath, $name_gen);
                $data['license'] = 'upload/rider/licenses/' . $name_gen;
            }

            if (isset($request->restaurant_id)) {
                $restaurantIds = implode(',', $request->restaurant_id);
                $data['restaurant_id'] = $restaurantIds;
            }

            Rider::create($data);

            return redirect()->back()->with('success', trans('msg.rider_applied'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function userGiftCard()
    {
        try {
            $giftCards =  GiftCard::where('user_id', auth()->user()->id)->get();
            $sharedGiftCards = GiftCard::where('shared_user_id', auth()->user()->id)->get();
            return view('profile.user-gift-card', compact('giftCards', 'sharedGiftCards'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function checkEmailExist(Request $request)
    {
        $isEmailExist = User::where('email', $request->email)->first();
        if ($isEmailExist) {
            UserGiftCard::where('id', $request->gift_card_id)->update(['shared_user_id' => $isEmailExist->id]);
            return response()->json(['success' => true, 'data' => $isEmailExist]);
        } else {
            return response()->json(['success' => false, 'data' => $isEmailExist]);
        }
    }
}
