<?php

namespace App\Http\Controllers;

use App\Exports\WinnersExport;
use App\Models\Coupon;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\Request;

class WinnerController extends Controller
{
    public function index()
    {
        return view('winners.index');
    }

    public function data()
    {
        $winners = Coupon::where('status', 'won')
            ->with('prize')
            ->select('coupons.*');

        return DataTables::of($winners)
            ->addIndexColumn()
            ->addColumn('prize_name', function ($coupon) {
                return $coupon->prize ? $coupon->prize->name : '-';
            })
            ->make(true);
    }

    public function export()
    {
        return Excel::download(new WinnersExport, 'winners.xlsx');
    }

    public function updateUsername(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:coupons,id',
            'username' => 'nullable|string|max:255',
        ]);

        $coupon = Coupon::find($request->id);
        $coupon->username = $request->username;
        $coupon->save();

        return response()->json(['success' => true]);
    }
}
