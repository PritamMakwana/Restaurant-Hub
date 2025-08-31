<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SellerWalletTransaction extends Model
{
    use HasFactory;
    
    protected $guarded = [];

 
    public function sellerWallet() {
        return $this->belongsTo(SellerWallet::class);
    }

    public function order() {
        return $this->belongsTo(Order::class);
    }


    public function rider() {
        return $this->belongsTo(Rider::class);
    }

}
