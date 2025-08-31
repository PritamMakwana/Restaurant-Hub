<?php

namespace App\Exports;

use App\Models\Category;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class CategoryImageExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Category::select('id', 'restaurant_id', 'restaurant_name', 'category_name_en', 'category_icon')->get();
    }

    public function headings(): array
    {
        return ['id', 'restaurant_id', 'restaurant_name', 'category_name_en', 'category_icon'];
    }
}
