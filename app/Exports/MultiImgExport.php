<?php

namespace App\Exports;

use App\Models\MultiImg;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class MultiImgExport implements FromCollection, WithHeadings
{
    
        public function headings():array{
            return[
                'id',
                'product_id',
                'photo_name',
            ];
    
        }
    
    
    
        /**
        * @return \Illuminate\Support\Collection
        */
        public function collection()
        {
            return MultiImg::all();
        }
    }
