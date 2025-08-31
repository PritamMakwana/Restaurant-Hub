<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Seller extends Authenticatable
{
    use HasFactory;
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $guard = 'seller';

    protected $fillable = [
        'name',
        'email',
        'representative_email',
        'password',
        'token',
        'status',
        'order_notification',
        'created_at',
        'updated_at',
        'mollie_token',
        'minimum_orders_for_cod',
        'cod_enabled',
        'mollie_enabled',
        'stripe_enabled',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function restaurants()
    {
        return $this->belongsTo(Restaurant::class, 'seller_id', 'id');
    }
    public function categories()
    {
        return $this->belongsTo(Category::class, 'seller_id', 'id');
    }

    public function sellerWallet() {
        return $this->hasOne(SellerWallet::class);
    }
    
    public function sellerBank() {
        return $this->hasOne(SellerBank::class);
    }

    public function payOuts() {
        return $this->hasMany(PayOut::class);
    }

}