<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiderWallet extends Model
{
    use HasFactory;
    protected $guarded = [];


    /** Get a rider */
    public function rider() {
        return $this->belongsTo(Rider::class);
    }

    /** Get rider wallet transactions */
    public function riderWalletTransactions() {
        return $this->hasMany(RiderWalletTransaction::class);
    }
}
