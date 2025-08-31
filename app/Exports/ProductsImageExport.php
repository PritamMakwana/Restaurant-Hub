<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ProductsImageExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Product::select('id', 'restaurant_id', 'restaurant_name', 'product_name_en', 'product_thambnail')->get();
    }

    public function headings(): array
    {
        return ['id', 'restaurant_id', 'restaurant_name', 'product_name_en', 'product_thambnail'];
    }
}
