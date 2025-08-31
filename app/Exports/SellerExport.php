<?php

namespace App\Exports;

use App\Models\Seller;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SellerExport implements FromCollection, WithHeadings

{
    public function headings():array{
        return[
        'id',
        'name',
        'email',
        'representative_email',
        'phone',
        'minimum_orders_for_cod',
        'cod_enabled',
        'mollie_enabled',
        'stripe_enabled',
        'email_verified_at',
        'password',
        'token',
        'status',
        'order_notification',
        'created_at',
        'updated_at',
        'mollie_token',
        
        ];
        }


    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Seller::all();
    }
}
