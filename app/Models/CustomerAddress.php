<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerAddress extends Model
{
    use HasFactory;

    protected $table = 'customer_addresses';

    protected $fillable = [
        'name',
        'phone_number',
        'customer_id',
        'address_register',
        'postcode_register',
        'city_register',
        'lat',
        'long',
    ];

    /**
     * Get records related to users table
     */

    public function user()
    {
        return $this->hasOne('App\Models\User');
    }

    public function userable()
    {
        return $this->morphTo();
    }

}
