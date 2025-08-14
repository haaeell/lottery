<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Prize;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class LotteryController extends Controller
{
    public function index()
    {
        $prizes = Prize::where('quantity', '>', 0)->orderByRaw('CAST(number AS INTEGER) ASC')->get();
        $coupons = Coupon::whereNull('prize_id')
            ->where('status', 'unused')
            ->pluck('code')
            ->toArray();

        return view('lottery.index2', compact('prizes', 'coupons'));
    }

    public function getCurrentPrize()
    {
        $prize = Prize::where('quantity', '>', 0)->orderByRaw('CAST(number AS INTEGER) ASC')->first();

        if (!$prize) {
            return response()->json(['status' => 'error', 'message' => 'Tidak ada hadiah tersedia']);
        }

        return response()->json(['status' => 'success', 'prize' => $prize]);
    }

    public function spin(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['status' => 'error', 'message' => 'You must be logged in to spin.'], 401);
        }

        $request->validate([
            'prize_id' => 'required|exists:prizes,id',
        ]);

        $prize = Prize::where('id', $request->prize_id)
            ->where('quantity', '>', 0)
            ->first();

        if (!$prize) {
            return response()->json(['status' => 'error', 'message' => 'Selected prize is out of stock.']);
        }

        // =========================
        // VIP CODE LOGIC
        // =========================
        $vipCouponCode = Setting::where('key', 'vip_coupon')->value('value');
        if ($vipCouponCode) {
            $coupon = Coupon::where('code', $vipCouponCode)
                ->whereNull('prize_id')
                ->where('status', 'unused')
                ->first();
        }

        if (!isset($coupon) || !$coupon) {
            $coupon = Coupon::whereNull('prize_id')
                ->where('status', 'unused')
                ->inRandomOrder()
                ->first();
        }

        if (!$coupon) {
            return response()->json(['status' => 'error', 'message' => 'No available coupons.']);
        }

        try {
            DB::beginTransaction();
            $coupon->update([
                'status' => 'failed',
            ]);
            DB::commit();

            return response()->json([
                'status' => 'success',
                'coupon' => $coupon,
                'prize' => $prize
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Spin error: ' . $e->getMessage(), ['prize_id' => $request->prize_id]);
            return response()->json(['status' => 'error', 'message' => 'An error occurred. Please try again.'], 500);
        }
    }


    public function claim(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['status' => 'error', 'message' => 'You must be logged in to claim.'], 401);
        }

        $request->validate([
            'coupon_id' => 'required|exists:coupons,id',
            'prize_id' => 'required|exists:prizes,id',
        ]);

        $coupon = Coupon::where('id', $request->coupon_id)->first();

        if (!$coupon) {
            return response()->json(['status' => 'error', 'message' => 'Invalid or already claimed coupon.']);
        }

        try {
            DB::beginTransaction();
            $coupon->update([
                'status' => 'won',
                'prize_id' => $request->prize_id
            ]);
            $prize = Prize::find($request->prize_id);
            if ($prize) {
                $prize->decrement('quantity');
            }
            DB::commit();

            return response()->json(['status' => 'success', 'message' => 'Coupon claimed successfully.']);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Claim error: ' . $e->getMessage(), ['coupon_id' => $request->coupon_id]);
            return response()->json(['status' => 'error', 'message' => 'An error occurred while claiming.'], 500);
        }
    }
}
