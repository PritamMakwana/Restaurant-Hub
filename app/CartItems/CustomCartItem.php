<?php

namespace App\CartItems;

use Gloudemans\Shoppingcart\CartItem as BaseCartItem;

class CustomCartItem extends BaseCartItem
{
    public function toArray()
    {
        return [
            'rowId' => $this->rowId,
            'id' => $this->id,
            'qty' => $this->qty,
            'name' => $this->name,
            'price' => $this->price,
            'weight' => $this->weight,
            'options' => $this->options->toArray(),
        ];
    }
}
