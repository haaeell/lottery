<?php

namespace App\Http\Controllers;

use App\Exports\CouponTemplateExport;
use App\Imports\CouponsImport;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class CouponController extends Controller
{
    public function index()
    {
        return view('coupons.index');
    }

    public function data()
    {
        $coupons = Coupon::with(['prize']);

        return DataTables::of($coupons)->addIndexColumn()->make(true);
    }
    public function edit(Coupon $coupon)
    {
        return response()->json($coupon);
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|unique:coupons,code',
        ]);

        Coupon::create([
            'code' => strtoupper($request->code),
            'username' => $request->username,
            'address' => $request->address,
            'status' => 'unused'
        ]);

        return response()->json(['message' => 'Coupon created successfully']);
    }

    public function update(Request $request, Coupon $coupon)
    {
        $request->validate([
            'code' => 'required|string|unique:coupons,code,' . $coupon->id,
        ]);

        $coupon->update([
            'code' => strtoupper($request->code),
            'username' => $request->username,
            'address' => $request->address
        ]);

        return response()->json(['message' => 'Coupon updated successfully']);
    }

    public function destroy(Coupon $coupon)
    {
        $coupon->delete();
        return redirect()->route('coupons.index')->with('success', 'Coupon deleted.');
    }

    public function template()
    {
        return Excel::download(new CouponTemplateExport, 'coupon_template.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv',
        ]);

        Excel::import(new CouponsImport, $request->file('file'));

        return response()->json(['message' => 'Coupons imported successfully']);
    }

    public function getCoupons()
    {
        $coupons = Coupon::whereNull('user')->pluck('code')->toArray();

        return response()->json([
            'status' => 'success',
            'coupons' => $coupons
        ]);
    }
}
