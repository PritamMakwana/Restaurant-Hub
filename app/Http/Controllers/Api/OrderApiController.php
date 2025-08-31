<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use App\Http\Controllers\Frontend\CartController;
use App\Facades\Cart;
use App\Traits\CartHelperTrait;
use App\Models\CustomerAddress;
use App\Traits\CreateOrderTrait;
use App\Traits\CheckoutTrait;
use Exception;

class OrderApiController extends Controller
{

    use CreateOrderTrait, CheckoutTrait, CartHelperTrait;


    private $cartController;
    private $cartIdentifier;

    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $this->cartIdentifier = $this->getCartIdentifier();
            Cart::instance('cart')->restore($this->cartIdentifier);
            return $next($request);
        });
    }
    /**
     * This function is used to get the Restaurant Page Details
     * @method GET /api/restaurant/get-products/{restaurant}
     * @param Restaurant
     * @return JSON
     */

    public function getRestaurantProducts(Restaurant $restaurant)
    {
        try {
            $products = Product::where('restaurant_id', $restaurant['id'])->orderBy('id', 'ASC')->paginate(10);
            return response()->json(['success' => true, 'data' => $products]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    /**
     * This function is used to get the single product details
     * @method GET /api/restaurant/get-product-details/{product}
     * @param Product
     * @return JSON
     */

    public function getProductDetails(Product $product)
    {
        try {
            return response()->json(['success' => true, 'data' => $product]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    /**
     * This function is used to add the product to the Cart
     * @method POST /api/restaurant/add-to-cart/614
     * @param Request
     * @param $id
     * @return JSON
     */

    public function addProductToCart(Request $request, $id) 
    {

        try {
            $request->validate([
                'product_name' => 'required',
                'quantity' => 'required',
                'size' => 'required|in:Normal',
                'saus' => 'required',
            ]);

           
            return $this->cartController->addToCart($request, $id, $this->cartIdentifier);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    /**
     * This function is used to get the cart details
     * @method GET /api/restaurant/get-cart-details
     * @return JSON
     */

    public function getCartDetails()
    {
        try {
            Cart::instance('cart')->store($this->cartIdentifier);
            $cartDetails = [
                'carts' => Cart::content(),
                'cartQty' => Cart::count(),
                'cartsubtotal' => Cart::subtotal(),
                'cartTotal' => Cart::subtotal(),
                'cartTax' => Cart::tax(),
            ];
            return response()->json(['success' => true, 'data' => $cartDetails]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    /**
     * This function is used to get all the customer addresses
     * @method GET /api/restaurant/get-customer-addresses
     * @return JSON
     */

    public function getCustomerAddresses()
    {
        try {
            $addresses = auth()->user()->customerAddresses()->get();
            return response()->json(['success' => true, 'addresses' => $addresses]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }


    /**
     * This function is used to place the COD Order
     * @method GET /api/restaurant/get-cart-details
     * @param Request
     * @return JSON
     */

    public function placeCodOrder(Request $request)
    {
        try {
            Cart::instance('cart')->store($this->cartIdentifier);
            $request->validate([
                'customer_address' => ['required', function ($attribute, $value, $fail) {
                    $addressValidate = CustomerAddress::where([
                        'id' => $value,
                        'userable_id' => auth()->user()->id,
                    ])->first();
                    if (!$addressValidate) {
                        $fail('Something Went Wrong!');
                    }
                }],
                'opt_order' => 'required', // default is_delivery for API
                'order_date' => 'required', // now() default e.g 2023-04-10 00:00:00
                'delivery_time' => 'required', // Time e.g 4:15 PM
                'payment_method' => 'required', // cod
            ]);
            $ifOrderValid = $this->validateOrder('is_delivery', $request->customer_address);
            if ($ifOrderValid['success'] != true) {
                return $ifOrderValid;
            }
            $this->saveAllOrderDetails($request);
            Cart::destroy();
            return response()->json(['success' => true, 'message' => "COD Order Placed"]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
}
