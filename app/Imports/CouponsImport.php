<?php

namespace App\Imports;

use App\Models\Coupon;
use Maatwebsite\Excel\Concerns\ToCollection;
use Illuminate\Support\Collection;

class CouponsImport implements ToCollection
{
    public function collection(Collection $rows)
    {
        $newCoupons = [];

        foreach ($rows as $index => $row) {
            if ($index === 0 || empty($row[0])) {
                continue;
            }

            $code = strtoupper(trim($row[0]));

            if (Coupon::where('code', $code)->exists()) {
                continue;
            }

            $newCoupons[] = [
                'code'   => $code,
                'username'   => $row[1] ?? null,
                'address' => $row[2] ?? null,
                'status' => 'unused',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        if (!empty($newCoupons)) {
            Coupon::insert($newCoupons);
        }
    }
}
