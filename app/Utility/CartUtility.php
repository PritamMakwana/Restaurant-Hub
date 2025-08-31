<?php

namespace App\Utility;

use App\Models\CartItem;
use App\Models\Carts;
use App\Models\Product;
use Illuminate\Support\Str;
use App\Traits\CartHelperTrait;
use Illuminate\Support\Facades\Session;

/**
 * Class CartUtility
 *
 * This service class handles all cart-related operations, such as adding items 
 * to the cart, managing quantities, and other cart functionalities. 
 * It serves as the backend logic for the Cart facade.
 */
class CartUtility
{
    use CartHelperTrait;
    /**
     * Add an item to the cart.
     *
     * This method simulates adding an item to the cart and returns a 
     * confirmation message. In a real application, it would accept parameters 
     * to define the item and manage the cart storage.
     *
     * @return string A confirmation message indicating an item has been added.
     */
    public function addToCart($productId, $attribute, $token = '', $quantity = 1, $customerId = 0)
    {
        $product = Product::where('id', $productId)->first();
        $productAmount = (float) $product->selling_price;
        if ((float) $product->discount_price != NULL || (float) $product->discount_price != 0) {
            $productAmount = (float) $product->discount_price;;
        }
        $cartToken = Str::random(15);
        $tax = (float) $product->selling_price * (float) $product->tax / 100;
        $cartItem = 0;
        if ($token == '') {
            $cart = $this->createCart($product, $cartToken, $customerId, $quantity);
            $cartItem = $this->addItemToCartItem($product, $attribute, $cart->id, $quantity);
        } else {
            $carts = Carts::where('cart_token', $token)->first();
            $isProductExist = CartItem::where('product_id', $product->id)->where('carts_id', $carts->id)->first();
            if ($isProductExist) {
                $isProductExist->update([
                    'product_size' => $attribute['size'] == 'none' || NULL ? 'NULL' : $attribute['size'],
                    'quantity' => $isProductExist->quantity + $quantity,
                    'tax' => $tax + $isProductExist->tax,
                    'sub_total' => $productAmount * $quantity + $isProductExist->sub_total,
                ]);
            } else {
                $cartItem = $this->addItemToCartItem($product, $attribute, $carts->id, $quantity);
            }
            $cart = $this->updateCart($token, $customerId);
            $cartToken = $token;
        }
        return  [
            'cart' => $cart,
            'cart_item' => $cartItem,
            'token' => $cartToken
        ];
    }

    /**
     * Retrieves the cart and the count of cart items for a given cart token.
     *
     * @param  string $token  A unique token representing the cart session.
     * @return array          An array containing the cart object and the count of cart items.
     */
    public function getCart($token)
    {
        $cart = [];
        if (!empty($token)) {
            $cart = Carts::with('cartItems')->where('cart_token', $token)->first();
            if ($cart) {
                foreach ($cart->cartItems as $item) {
                    $item->options = [
                        'size' => $item->product_size,
                        'saus' => $item->product_saus,
                        'price' => number_format(($item->sub_total / $item->quantity), 2),
                    ];
                }
            }
        }
        return [
            'cart' => $cart,
            'cart_item' => $cart ? $cart->cartItems->count() : 0,
        ];
    }

    /**
     * Retrieves the cart token for the authenticated user.
     *
     * @return string|bool  The cart token if the user is authenticated and has a cart; otherwise, false.
     */
    public function getCartToken()
    {
        if (auth()->user()) {
            return Carts::where('userable_id', auth()->user()->id)->first()?->cart_token;
        } else {
            return Session::get('cart_token');
        }
    }

    /**
     * Removes a specific item from the cart based on the product ID and cart token.
     *
     * @param  int    $productId   The ID of the product to remove from the cart.
     * @param  string $cartToken   The unique token representing the cart session.
     * @return void
     */
    public function removeCartItem($productId)
    {
        $cart = Carts::where('cart_token', $this->getCartToken())->first();
        $cart->cartItems()->where('product_id', $productId)->delete();
        if ($cart->cartItems()->count() == 0) {
            $cart->delete();
        } else {
            $this->updateCart($this->getCartToken());
        }
    }

    /**
     * Increase the quantity of a product in the shopping cart.
     *
     * This function retrieves the shopping cart associated with the current cart token
     * and locates the product based on the given product ID. It calculates the product's
     * amount after applying any discount, and updates the quantity, tax, and sub-total
     * for the specified product in the cart. After modifying the cart item, it updates
     * the cart itself.
     *
     * @param int $productId The ID of the product whose quantity is to be increased.
     * @return void
     */
    public function increaseQuantity($productId)
    {
        $cart = Carts::where('cart_token', $this->getCartToken())->first();
        $product = Product::find($productId);
        $productAmount = (float) $product->selling_price;
        if ((float) $product->discount_price != NULL || (float) $product->discount_price != 0) {
            $productAmount = (float) $product->discount_price;;
        }
        $cartItem = $cart->cartItems()->where('product_id', $productId)->first();
        $cart->cartItems()->where('product_id', $productId)->update([
            'quantity' => $cartItem->quantity + 1,
            'tax' => $cartItem->tax + $product->tax,
            'sub_total' => $cartItem->sub_total + $productAmount,
        ]);
        $this->updateCart($this->getCartToken());
    }


    /**
     * Decrease the quantity of a product in the shopping cart.
     *
     * This function retrieves the shopping cart associated with the current cart token
     * and locates the product based on the given product ID. It calculates the product's
     * amount after applying any discount. If the quantity of the product in the cart is
     * greater than 1, it decreases the quantity, tax, and sub-total for the specified
     * product in the cart. After modifying the cart item, it updates the cart itself.
     *
     * @param int $productId The ID of the product whose quantity is to be decreased.
     * @return void
     */
    public function decreaseQuantity($productId)
    {
        $cart = Carts::where('cart_token', $this->getCartToken())->first();
        $product = Product::find($productId);
        $productAmount = (float) $product->selling_price;
        if ((float) $product->discount_price != NULL || (float) $product->discount_price != 0) {
            $productAmount = (float) $product->discount_price;;
        }
        $cartItem = $cart->cartItems()->where('product_id', $productId)->first();
        if ($cartItem->quantity > 1) {
            $cart->cartItems()->where('product_id', $productId)->update([
                'quantity' => $cartItem->quantity - 1,
                'tax' => $cartItem->tax - $product->tax,
                'sub_total' => $cartItem->sub_total - $productAmount,
            ]);
            $this->updateCart($this->getCartToken());
        }
    }

    /**
     * Get the subtotal of the shopping cart.
     *
     * This function retrieves the shopping cart associated with the current cart token
     * and returns the subtotal value of the cart.
     *
     * @return float The subtotal of the cart.
     */
    public function subtotal()
    {
        $cart = Carts::where('cart_token',  $this->getCartToken())->first();
        return $cart->sub_total;
    }

    /**
     * Get the content of the shopping cart.
     *
     * This function retrieves the shopping cart associated with the current cart token,
     * along with its related cart items, and returns the collection of cart items.
     *
     * @return \Illuminate\Database\Eloquent\Collection The collection of cart items in the cart.
     */
    public function content()
    {
        $carts = Carts::with('cartItems')->where('cart_token', $this->getCartToken())->first();
        return $carts->cartItems;
    }

    /**
     * Count the total quantity of items in the shopping cart.
     *
     * This function retrieves the shopping cart associated with the current cart token,
     * calculates the total quantity of all items across the retrieved carts, and returns
     * the total quantity.
     *
     * @return int The total quantity of items in the cart.
     */
    public function count()
    {
        $carts = Carts::with('cartItems')->where('cart_token', $this->getCartToken())->get();
        $totalQuantity = 0;
        foreach ($carts as $cart) {
            foreach ($cart->cartItems as $item) {
                $totalQuantity += $item->quantity;
            }
        }
        return $totalQuantity;
    }

    /**
     * Get the total tax for the shopping cart.
     *
     * This function retrieves the shopping cart associated with the current cart token
     * and returns the total tax value for the cart.
     *
     * @return float The total tax for the cart.
     */
    public function tax()
    {
        $carts = Carts::with('cartItems')->where('cart_token', $this->getCartToken())->first();
        return $carts->cart_tax;
    }

    /**
     * Destroy the shopping cart and clear related session data.
     *
     * This function retrieves the shopping cart associated with the current cart token,
     * deletes all items in the cart, and then deletes the cart itself. It also clears
     * specific session variables related to the cart and order.
     *
     * @return void
     */
    public function destroy()
    {
        $cart = Carts::where('cart_token', $this->getCartToken())->first();
        CartItem::where('carts_id', $cart->id)->delete();
        $cart->delete();
        if (Session::has('cart_token')) {
            Session::forget('cart_token');
        }
        if (Session::has('order_number')) {
            Session::forget('order_number');
        }
        if (Session::has('current_order_number')) {
            Session::forget('current_order_number');
        }
    }
}
