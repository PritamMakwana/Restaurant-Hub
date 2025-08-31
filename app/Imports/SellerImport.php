<?php

namespace App\Imports;

use App\Models\Seller;
use Maatwebsite\Excel\Concerns\ToModel;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class SellerImport implements ToModel, WithHeadingRow
{
    
        /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Seller([
            
        'id' => $row['id'],
        'name' => $row['name'],
        'email' => $row['email'],
        'representative_email' => $row['representative_email'],
        'phone' => $row['phone'],
        'minimum_orders_for_cod' => $row['minimum_orders_for_cod'],
        'cod_enabled' => $row['cod_enabled'],
        'mollie_enabled' => $row['mollie_enabled'],
        'stripe_enabled' => $row['stripe_enabled'],
        'email_verified_at' => $row['email_verified_at'],
        'password' => Hash::make($row['password']),
        'token' => $row['token'],
        'status' => $row['status'],
        'order_notification' => $row['order_notification'],
        'created_at' => $row['created_at'],
        'updated_at' => $row['updated_at'],
        'mollie_token' => $row['mollie_token'],

        ]);
    }
}


