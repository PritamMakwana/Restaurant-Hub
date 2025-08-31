<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiderWalletTransaction extends Model
{
    use HasFactory;

    protected $guarded = [];

   
    /**this function get a rider */ 
    public function rider() {
        return $this->belongsTo(Rider::class);
    }
   
    /**this function get a rider wallet */ 
    public function riderWallet() {
        return $this->belongsTo(RiderWallet::class);
    }



}
