<?php

namespace App\Models;

use Laravel\Passport\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Order;
use App\Models\Carts;


class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */

    protected $fillable = [
        'name',
        'phone',
        'email',
        'password',
        'address_register',
        'postcode_register',
        'city_register',
        'status',
        'social_id',
        'social_type',
        'google_user_id',
        'default_location_pincode',
        'referral_code',
        'device_token',
        'profile_photo_path'
    ];

    public function routeNotificationForTwilio()
    {
        return $this->phone;
    }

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

    /**
     * This function is used to get all the user orders
     */

    public function orders()
    {
        return $this->morphOne(Order::class, 'userable');
    }

    public function customerAddresses()
    {
        return $this->morphMany(CustomerAddress::class, 'userable');
    }

    public function customerOrders()
    {
        return $this->morphMany(Order::class, 'userable');
    }

    /**
     * This function is used to get all the user cats
     */

    public function carts()
    {
        return $this->morphOne(Carts::class, 'userable');
    }

    public function giftCard()
    {
        return $this->hasOne(GiftCard::class);
    }

    public function userGiftCard()
    {
        return $this->hasMany(UserGiftCard::class, 'user_id');
    }

    public function sharedUserGiftCard()
    {
        return $this->hasMany(UserGiftCard::class, 'shared_user_id');
    }
}