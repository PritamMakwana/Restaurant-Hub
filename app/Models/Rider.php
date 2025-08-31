<?php

namespace App\Models;

use Laravel\Passport\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;



class Rider extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;


    use HasFactory, HasApiTokens, Notifiable;
    protected $fillable = ['name', 'email', 'phone', 'address', 'license', 'restaurant_id', 'commission_type'];

    public function riderWalletTransactions() {
        return $this->hasMany(RiderWalletTransaction::class);
    }

    /* Get the wallet of a rider */
    public function riderWallet() {
        return $this->hasOne(RiderWallet::class);
    }
}
