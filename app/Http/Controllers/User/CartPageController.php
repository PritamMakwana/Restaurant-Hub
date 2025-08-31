<?php

namespace App\Http\Controllers\User;

use Exception;
use App\Facades\Cart;
use App\Models\Carts;
use App\Traits\CartCurdTrait;
use App\Traits\CartHelperTrait;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;

class CartPageController extends Controller
{

    use CartHelperTrait, CartCurdTrait;

    private $cartIdentifier;

    public function MyCart()
    {
        return view('frontend.restaurantpage.rightside_add_cart');
    }
     
    /**
     * This function returns the carts data
     * @method GET user/get-cart-product
     */
    public function getCartProduct()
    {   
        if(Session::get('cart_token')) {
            $cartUser = Carts::where('userable_type','App\Models\Guest')->where('cart_token', Session::get('cart_token'))->first();
            if ($cartUser && auth()->user()) {
                    $cartUser->update([
                        'userable_type' => 'App\Models\User',
                        'userable_id' => auth()->user()->id,
                    ]);
                }
        }
        try {
            $cartToken = Cart::getCartToken() ?? Session::get('cart_token');
            $cart = Cart::getCart($cartToken);
            if($cart['cart'] == null) {
                Session::forget('cart_token');
            }
            return response()->json(array(
                'carts' => $cart['cart']->cartItems ?? 0,
                'cartQty' => $cart['cart']->items_quantity ?? 0,
                'totalCart' => $cart['cart']->items_count ?? 0,
                'cartSubtotal' =>  $cart['cart']->sub_total ?? 0,
                'discountApplied' => getCartDiscountValue() ?? 0,
                'orderTypeDiscount' => (session('order_type_discount')) ? session()->get('order_type_discount') : null,
                'cartTotal' => $cart['cart']->grand_total ?? 0,
                'cartTax' => $cart['cart']->cart_tax ?? 0,
            ));
           
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => errorMessageDetail($e)];
            return responseMessage($return);
        }
    }

      /**
     * This function used to remove single cart item from mini cart and cart product
     *
     * @method GET user/cart-remove
     * @param String $rowId
     * 
     */

    public function removeCartProduct($rowId)
    {
        try {
            Cart::removeCartItem($rowId);
            return response()->json(['Success => Successfully Remove from Cart']);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    } 

    /**
     * Increment the Cart Item
     * @method GET /cart-increment
     * @param String $productId
     * 
     * @return JSON
     */

    public function cartIncrement($productId)
    {
        try {
            Cart::increaseQuantity($productId);
            return response()->json('increment');
        } catch (Exception $e) {
            return response()->json($e->getMessage());
        }
    }
     
     /**
     * Decrement the Cart Item
     * @method GET cart-decrement
     * @param String $productId
     * @return JSON
     */

    public function cartDecrement($productId)
    {
        try {
            Cart::decreaseQuantity($productId);
            return response()->json('decrement');
        } catch (Exception $e) {
            return response()->json($e->getMessage());
        }
    } 

}
