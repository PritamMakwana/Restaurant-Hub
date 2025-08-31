<?php

namespace App\Traits;

use App\Models\CartItem;
use App\Models\Carts;
use App\Models\CustomerAddress;
use App\Models\Guest;
use App\Models\Restaurant;
use Auth;
use Exception;
use Illuminate\Support\Facades\Validator;

trait CartHelperTrait
{
    /**
     * This function is used to get the customer default Address
     */

    public function getDefaultAddress()
    {
        if (auth()->guard('guest')->check()) {
            return auth()->guard('guest')->user()->customerAddresses()->first();
        }
        if (auth()->guard('web')->check()) {
            return auth()->guard('web')->user()->customerAddresses()->first();
        }
        if (auth()->guard('api')->check()) {
            return auth()->guard('api')->user()->customerAddresses()->first();
        }
        return false;
    }

    /**
     * This function is used to get all the customer Addresses
     */

    public function getAllCustomerAddresses()
    {
        if (auth()->guard('guest')->check()) {
            return auth()->guard('guest')->user()->customerAddresses()->get();
        }
        if (auth()->guard('web')->check()) {
            return auth()->guard('web')->user()->customerAddresses()->get();
        }
        if (auth()->guard('api')->check()) {
            return auth()->guard('api')->user()->customerAddresses()->get();
        }
    }

    /**
     * This function is used to validate the COD Order Details
     * @param Request
     * @return Boolean
     */

    public function validateRequestInputs($request)
    {
        $validator = Validator::make($request->all(), [
            'customer_address' => ['required', function ($attribute, $value, $fail) {
                $addressValidate = CustomerAddress::where([
                    'id' => $value,
                    'userable_id' => auth()->user()->id ?? auth()->guard('guest')->user()->id,
                ])->first();
                if (!$addressValidate) {

                    $fail('Something Went Wrong!');
                }
            }],
            'opt_order' => 'required',
            'order_date' => 'required',
            'delivery_time' => 'required',
            'payment_method' => 'required',
        ]);

        if ($validator->fails()) {
            if ($request->is('api/*')) {
                return response()->json(['message' => 'Something Went wrong!'], 400);
            }
            abort(redirect()->back()->withErrors($validator->errors()));
        }
    }

    /**
     * This function is used to get the cart Identifier
     * It checks whether user is authenticated with web or guest guard
     * @return String
     */

    public function getCartIdentifier()
    {
        if (auth()->guard('web')->check()) {
            return "App\Models\User" . auth()->guard('web')->user()->id;
        }
        if (auth()->guard('guest')->check()) {
            return "App\Models\Guest" . auth()->guard('guest')->user()->id;
        }
        if (auth()->guard('api')->check()) {
            return "App\Models\User" . auth()->guard('api')->user()->id;
        }
        if (!isset($_SESSION)) {
            session_start();
        }
        if (isset($_SESSION['cart_identifier'])) {
            return $_SESSION['cart_identifier'];
        }
        //Return random string as identifier
        $identifier = bin2hex(random_bytes(13));
        $_SESSION["cart_identifier"] = $identifier;
        return $identifier;
    }

    /**
     * This function is used to get the price ranges
     * @return Array
     */

    public function getPriceRanges()
    {
        try {
            $priceRanges = [0];
            $minimumOrderValues = Restaurant::select('minimumorder')->get();
            foreach ($minimumOrderValues as $minimumOrderValue) {
                if (!in_array($minimumOrderValue['minimumorder'], $priceRanges)) {
                    $priceRanges[] = $minimumOrderValue['minimumorder'];
                }
            }
            sort($priceRanges);
            return $priceRanges;
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }


    /**
     * Adds an item to the cart.
     *
     * @param  object $product    The product being added to the cart.
     * @param  array  $attribute  Product attributes like size.
     * @param  int    $cartId     The ID of the cart to which the item is added.
     * @return CartItem           The newly created CartItem.
     */
    public function addItemToCartItem($product, $attribute, $cartId, $quantity)
    {
        $productAmount = (float) $product->selling_price;
        if ((float) $product->discount_price != NULL || (float) $product->discount_price != 0) {
            $productAmount = (float) $product->discount_price;;
        }
        $tax = (float) $product->selling_price * (float) $product->tax / 100;
        return CartItem::create([
            'carts_id' => $cartId,
            'rowId' => bin2hex(random_bytes(18)),
            'product_id' => $product->id,
            'product_size' => $attribute['size'] == 'none' || NULL ? 'NULL' : $attribute['size'],
            'product_name' => $product->product_name_en,
            'quantity' => $quantity,
            'restaurant_id' => $product->restaurant_id,
            'tax' => $tax,
            'sub_total' => $productAmount * $quantity,
        ]);
    }

    /**
     * Creates a new cart for the authenticated user.
     *
     * @param  object $product    The product to initialize the cart with.
     * @param  string $cartToken  A unique token representing the cart session.
     * @return Carts              The newly created Cart.
     */
    public function createCart($product, $cartToken, $customerId = '', $quantity)
    {
        $productAmount = (float) $product->selling_price;
        if ((float) $product->discount_price != NULL || (float) $product->discount_price != 0) {
            $productAmount = (float) $product->discount_price;;
        }
        $tax = (float) $product->selling_price * (float) $product->tax / 100;
        if (auth()->user() || $customerId) {
            $userableType = 'App\Models\User';
            $userableId = auth()->user()->id ?? $customerId;
        } else {
            $guest = Guest::create([
                'name' => fake()->name(),
                'email' => fake()->unique()->safeEmail(),
                'phone' => fake()->numerify('##########'),
            ]);
            $userableType = 'App\Models\Guest';
            $userableId = $guest->id;
        }
        return Carts::create([
            'userable_type' => $userableType,
            'userable_id' => $userableId,
            'items_count' => '1',
            'items_quantity' => $quantity,
            'sub_total' => $productAmount * $quantity,
            'grand_total' => $productAmount * $quantity,
            'cart_token' => $cartToken,
            'cart_tax' => $tax,
        ]);
    }

    /**
     * Updates the cart totals and item counts.
     *
     * @param  string $cartToken  A unique token representing the cart session.
     * @return Carts              The updated Cart instance.
     */
    public function updateCart($cartToken, $customerId = '')
    {

        $carts = Carts::where('cart_token', $cartToken)->first();

        if (auth()->user() || $customerId) {
            $userableType = 'App\Models\User';
            $userableId = auth()->user()->id ?? $customerId;
        } else {
            $userableType =  $carts->userable_type;
            $userableId = $carts->userable_id;
        }
        $carts->update([
            'userable_type' => $userableType,
            'userable_id' => $userableId,
            'items_count' => $carts->cartItems->count(),
            'items_quantity' => $carts->cartItems->sum('quantity'),
            'sub_total' => $carts->cartItems->sum('sub_total'),
            'grand_total' => $carts->cartItems->sum('sub_total'),
            'cart_tax' => $carts->cartItems->sum('tax'),
        ]);

        return $carts;
    }
}
