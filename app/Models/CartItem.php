<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Carts;

class CartItem extends Model
{
    use HasFactory;
   
    protected $table = 'cart_items';
    protected $fillable = ['rowId','carts_id','product_id', 'product_size', 'product_name', 'quantity', 'restaurant_id','tax','sub_total'];

  

    //  this function used to build relationship with cart model 
    public function cart()
    {
        return $this->belongsTo(Carts::class);
    }
}
