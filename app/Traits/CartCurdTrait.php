<?php

namespace App\Traits;

use Illuminate\Http\Request;
use App\Models\Carts;
use App\Models\User;
use App\Models\CartItem;
use App\Models\Product;
use Exception;


trait CartCurdTrait
{


    /**
     * this function is used for add/update carts table
     * @param Array $response
     * @param Integer $restaurantId
     * @return String
     */
    public function addOrUpdateCarts($response, $cartToken, $restaurantId)
    {
        $user = null;
        if (auth()->guard('web')->check()) {
            $user = auth()->guard('web')->user();
        }
        if (auth()->guard('api')->check()) {
            $user = auth()->guard('api')->user();
        }


        try {
            if (!$user) {
                if (empty($cartToken)) {
                    $cart = Carts::create([
                        'items_count' => 0,
                        'items_quantity' => 0,
                        'coupon_code' => $response['coupon_code'] ?? null,
                        'cart_tax' =>  0.00,
                        'sub_total' => 0,
                        'grand_total' => 0.00,
                        'discount_amount' => getCartDiscountValueApi(null, $response['cart_items']['id'], $response['cart_items']['qty']),
                        'cart_token' => bin2hex(random_bytes(15)),
                        'userable_type' => 'App\Models\Guest',
                        'userable_id' => crc32($this->cartIdentifier)
                    ]);

                    $this->addOrUpdateCartItems($response, $cart, $restaurantId);
                    $cart->update([
                        'items_count' => $cart->cartItems->count(),
                        'items_quantity' => $cart->cartItems->sum('quantity'),
                        'cart_tax' => $cart->cartItems->sum('tax'),
                        'sub_total' => $cart->cartItems->sum('sub_total'),
                        'grand_total' => getCartGrandTotal($cart->cart_token)

                    ]);
                    return $cart->cart_token;
                } else {
                    $cart = Carts::where('cart_token', $cartToken)->first();

                    $cart->update([
                        'items_count' => 0,
                        'items_quantity' => 0,
                        'coupon_code' => $response['coupon_code'] ?? null,
                        'cart_tax' =>  0.00,
                        'sub_total' => 0,
                        'grand_total' => 0.00,
                        'discount_amount' => getCartDiscountValueApi($cartToken, null, null),
                    ]);
                    $this->addOrUpdateCartItems($response, $cart, $restaurantId);

                    $cart->update([
                        'items_count' => $cart->cartItems->count(),
                        'items_quantity' => $cart->cartItems->sum('quantity'),
                        'cart_tax' => $cart->cartItems->sum('tax'),
                        'sub_total' => $cart->cartItems->sum('sub_total'),
                        'grand_total' => getCartGrandTotal($cartToken)
                    ]);
                    return $cartToken;
                }
            } else {

                if (!empty($cartToken)) {


                    $cart = Carts::where('cart_token', $cartToken)->first();
                    $cart->update([
                        'items_count' => 0,
                        'items_quantity' => 0,
                        'coupon_code' => $response['coupon_code'] ?? null,
                        'cart_tax' =>  0.00,
                        'sub_total' => 0,
                        'grand_total' => 0.00,
                        'discount_amount' => getCartDiscountValueApi($cartToken, null, null),
                        'cart_token' => $cartToken,
                        'userable_type' => 'App\Models\User',
                        'userable_id' => $user->id
                    ]);

                    $this->addOrUpdateCartItems($response, $cart, $restaurantId);
                    $cart->update([
                        'items_count' => $cart->cartItems->count(),
                        'items_quantity' => $cart->cartItems->sum('quantity'),
                        'cart_tax' => $cart->cartItems->sum('tax'),
                        'sub_total' => $cart->cartItems->sum('sub_total'),
                        'grand_total' => getCartGrandTotal($cartToken)
                    ]);
                    return $cartToken;
                }

                $cart = $user->carts()->first();

                if ($cart) {

                    $cart->update([
                        'items_count' => 0,
                        'items_quantity' => 0,
                        'coupon_code' => $response['coupon_code'] ?? null,
                        'cart_tax' =>  0.00,
                        'sub_total' => 0,
                        'grand_total' => 0.00,
                        'discount_amount' => getCartDiscountValueApi($cart->cart_token, null, null),
                    ]);
                } else {

                    $cart = $user->carts()->create([
                        'items_count' => 0,
                        'items_quantity' => 0,
                        'coupon_code' => $response['coupon_code'] ?? null,
                        'cart_tax' =>  0.00,
                        'sub_total' => 0,
                        'grand_total' => 0.00,
                        'discount_amount' => getCartDiscountValueApi(null, $response['cart_items']['id'], $response['cart_items']['qty']),
                        'cart_token' => bin2hex(random_bytes(15)),
                    ]);
                }

                $this->addOrUpdateCartItems($response, $cart, $restaurantId);
                $cart->update([
                    'items_count' => $cart->cartItems->count(),
                    'items_quantity' => $cart->cartItems->sum('quantity'),
                    'cart_tax' => $cart->cartItems->sum('tax'),
                    'sub_total' => $cart->cartItems->sum('sub_total'),
                    'grand_total' => getCartGrandTotal($cart->cart_token)
                ]);

                return  $cart->cart_token;
            }
        } catch (Exception $e) {

            $return = ['data' => [], 'type' => 'error', 'errorMessage' => errorMessageDetail($e)];
            return responseMessage($return);
        }
    }


    /**
     * this function is used for add/update cart_items table
     * @param Carts $cart
     * @param Integer $restaurantId
     * @return String
     */
    public function addOrUpdateCartItems($response, $cart, $restaurantId)
    {
        try {
            // Update data in cart_items table

            $productId = $response['cart_items']['id'];
            $productSize = $response['cart_items']['size'];

            $cartItem = CartItem::where('product_id', $productId)
                ->where('carts_id', $cart->id)
                ->whereRaw('LOWER(product_size) = ?', [strtolower($productSize)])->first();
            if ($cartItem) {

                $cartItem->update([
                    'quantity' => $response['cart_items']['qty'],
                    'tax' => getTax($productId, $response['cart_items']['qty']),
                    'sub_total' => calculateSubtotal($productId, $response['cart_items']['qty']),
                ]);
            } else {
                // Create a new cart item
                CartItem::create([
                    'carts_id' => $cart->id,
                    'rowId' => $response['cart_items']['rowId'],
                    'product_id' => $productId,
                    'product_size' => $response['cart_items']['size'],
                    'product_name' => $response['cart_items']['name'],
                    'quantity' => $response['cart_items']['qty'],
                    'restaurant_id' => $restaurantId,
                    'tax' => getTax($productId, $response['cart_items']['qty']),
                    'sub_total' => calculateSubtotal($productId, $response['cart_items']['qty']),
                ]);
            }
        } catch (Exception $e) {

            $return = ['data' => [], 'type' => 'error', 'errorMessage' => errorMessageDetail($e)];
            return responseMessage($return);
        }
    }


    /**
     * this function is used for get all items from cart_items table
     * @param Auth $user
     * @return Array
     */

    public function getCarts($identifierOrUser)
    {

        try {

            $cart = null;

            if ($identifierOrUser instanceof User) {
                $cart = $identifierOrUser->carts()->first();
            } elseif (is_string($identifierOrUser)) {
                $cart = Carts::where('cart_token', $identifierOrUser)->first();
                $cartItemFirstData = CartItem::where('carts_id', $cart->id)->first();
            }

            if (!$cart) {
                $carts = array(
                    'carts' => [],
                    'cartQty' => 0,
                    'itemQty' => 0,
                    'cartSubtotal' => 0.00,
                    'discountApplied' => 0,
                    'orderTypeDiscount' => null,
                    'cartTotal' => 0.00,
                    'cartTax' => 0.00,
                    'returnCartToken' => ''
                );
                return $carts;
            }

            $cartItems = $cart->cartItems()->get();
            $cartItemsData = [];
            foreach ($cartItems as $cartItem) {
                $product_id = $cartItem->product_id;
                $product = Product::find($product_id);

                $cartItemData = [
                    'rowId' => $cartItem->rowId,
                    'productId' => $product->id,
                    'name' => $cartItem->product_name,
                    'qty' => $cartItem->quantity,
                    // 'price' => getProductPrice($product),
                    'price' => $cartItem->sub_total/$cartItem->quantity,
                    // 'weight' => '1',
                    'options' => [
                        'image' => $product->product_thambnail,
                        'size' => $cartItem->product_size,
                        'saus' => $product->ingredient_saus,
                    ],
                    'discount' => 0,
                    'tax' => $cartItem->tax,
                    'subtotal' => $cartItem->sub_total,
                ];

                $cartItemsData[] = $cartItemData;
            }

            $carts = array(
                'carts' => $cartItemsData,
                'cartQty' => $cart->items_count,
                'itemQty' => $cart->items_quantity,
                'cartSubtotal' => $cart->sub_total,
                'discountApplied' => $cart->discount_amount,
                'orderTypeDiscount' => (session('order_type_discount')) ? session()->get('order_type_discount') : null,
                'cartTotal' => $cart->grand_total,
                'cartTax' => $cart->cart_tax,
                'returnCartToken' => $cart->cart_token,
                'restaurant_id' => $cartItemFirstData->restaurant_id
            );


            return $carts;
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => errorMessageDetail($e)];
            return responseMessage($return);
        }
    }

    /**
     * this function is used to remove particular cartItem
     * 
     * @param String $cartToken,
     * @param String $rowId,
     * 
     * @return Renderable
     */

    public function removeCart($cartToken, $rowId)
    {

        try {

            $cart = Carts::where('cart_token', $cartToken)->first();

            $cartItem = $cart->cartItems()->where('rowId', $rowId)->first();
            $cartItem->delete();

            $cart->items_count    = $cart->cartItems->count();
            $cart->items_quantity = $cart->cartItems->sum('quantity');
            $cart->sub_total      = $cart->cartItems->sum('sub_total');
            $cart->cart_tax       = $cart->cartItems->sum('tax');
            $cart->grand_total    = $cart->cartItems->sum('sub_total');
            // $cart->grand_total    = getCartGrandTotal($cartToken);
            $cart->save();

            if ($cart->items_count === 0) {
                $cart->delete();
            }
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => errorMessageDetail($e)];
            return responseMessage($return);
        }
    }

    /**
     * this function is used to Increase particular cartItem
     * 
     * @param String $cartToken,
     * @param String $rowId,
     * 
     * @return Renderable
     */

    public function cartsIncrement($cartToken, $rowId)
    {
        try {

            $cart = Carts::where('cart_token', $cartToken)->first();

            if ($cart) {
                $cartItem = $cart->cartItems()->where('rowId', $rowId)->first();

                if ($cartItem) {
                    $cartItem->quantity += 1;
                    $cartItem->sub_total = calculateSubtotal($cartItem->product_id, $cartItem->quantity);
                    $cartItem->tax = getTax($cartItem->product_id, $cartItem->quantity);
                    $cartItem->save();
                }

                $cart->items_count    = $cart->cartItems->count();
                $cart->items_quantity = $cart->cartItems->sum('quantity');
                $cart->sub_total      = $cart->cartItems->sum('sub_total');
                $cart->cart_tax       = $cart->cartItems->sum('tax');
                $cart->grand_total    = $cart->cartItems->sum('sub_total');
                $cart->save();
            }
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => errorMessageDetail($e)];
            return responseMessage($return);
        }
    }

    /**
     * this function is used to Decrease particular cartItem
     * 
     * @param String $cartToken,
     * @param String $rowId,
     * 
     * @return Renderable
     */

    public function cartsDecrement($cartToken, $rowId)
    {

        try {

            $cart = Carts::where('cart_token', $cartToken)->first();

            if ($cart) {
                $cartItem = $cart->cartItems()->where('rowId', $rowId)->first();

                if ($cartItem) {
                    if ($cartItem->quantity > 1) {
                        $cartItem->quantity -= 1;
                        $cartItem->sub_total = calculateSubtotal($cartItem->product_id, $cartItem->quantity);
                        $cartItem->tax = getTax($cartItem->product_id, $cartItem->quantity);
                        $cartItem->save();
                    } else {
                        $cartItem->delete();
                    }
                }

                $cart->items_count    = $cart->cartItems->count();
                $cart->items_quantity = $cart->cartItems->sum('quantity');
                $cart->sub_total      = $cart->cartItems->sum('sub_total');
                $cart->cart_tax       = $cart->cartItems->sum('tax');
                $cart->grand_total    = $cart->cartItems->sum('sub_total');
                $cart->save();

                if ($cart->items_count === 0) {
                    $cart->delete();
                }
            }
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => errorMessageDetail($e)];
            return responseMessage($return);
        }
    }
}
