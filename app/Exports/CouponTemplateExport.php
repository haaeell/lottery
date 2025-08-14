<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class CouponTemplateExport implements FromArray, WithHeadings
{
    public function array(): array
    {
        return [
            ['COUPON123', 'Nama Penerima', 'Alamat Penerima'],
            ['COUPON456', 'Nama Penerima 2', 'Alamat Penerima 2'],
            ['COUPON789', 'Nama Penerima 3', 'Alamat Penerima 3'],
        ];
    }

    public function headings(): array
    {
        return [
            'code',
            'nama',
            'alamat',
        ];
    }
}
