<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\LotteryController;
use App\Http\Controllers\PrizeController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\WinnerController;

Route::get('/', function () {
    return redirect()->route('login');
});

Auth::routes();

Route::get('/home', function () {
    return redirect()->route('prizes.index');
});

Route::middleware('auth')->group(function () {
    Route::get('lottery', [LotteryController::class, 'index'])->name('lottery.index');
    Route::post('/lottery/spin', [LotteryController::class, 'spin'])->name('lottery.spin');
    Route::post('/lottery/claim', [LotteryController::class, 'claim'])->name('lottery.claim');
    Route::get('/lottery/current-prize', [LotteryController::class, 'getCurrentPrize'])->name('lottery.getCurrentPrize');

    Route::resource('prizes', PrizeController::class)->except('show');
    Route::get('/prizes/data', [PrizeController::class, 'data'])->name('prizes.data');
    Route::post('/prizes/import', [PrizeController::class, 'import'])->name('prizes.import');
    Route::get('/prizes/template/download', [PrizeController::class, 'template'])->name('prizes.template.download');
    Route::get('getPrizes', [PrizeController::class, 'getPrizes'])->name('getPrizes');

    Route::resource('coupons', CouponController::class)->except(['show']);
    Route::get('/coupons/data', [CouponController::class, 'data'])->name('coupons.data');
    Route::post('/coupons/import', [CouponController::class, 'import'])->name('coupons.import');
    Route::get('/coupons/template/download', [CouponController::class, 'template'])->name('coupons.template.download');

    Route::get('/winners', [WinnerController::class, 'index'])->name('winners.index');
    Route::get('/winners/data', [WinnerController::class, 'data'])->name('winners.data');
    Route::get('/winners/export', [WinnerController::class, 'export'])->name('winners.export');
    Route::post('/winners/update-username', [WinnerController::class, 'updateUsername'])->name('winners.updateUsername');


    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('settings/update', [SettingController::class, 'update'])->name('settings.update');
});
