<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SellerRegister extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'res_name', 'email', 'phone', 'address', 'postcode', 'city', 'company_name', 'vat'];
}
