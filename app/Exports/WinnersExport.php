<?php

namespace App\Exports;

use App\Models\Coupon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class WinnersExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Coupon::where('status', 'won')
            ->with('prize')
            ->get()
            ->map(function ($coupon) {
                return [
                    'username' => $coupon->username ?? '-',
                    'code' => $coupon->code,
                    'prize' => $coupon->prize ? $coupon->prize->name : '-',
                ];
            });
    }

    public function headings(): array
    {
        return ['User', 'Kode Kupon', 'Hadiah'];
    }
}
