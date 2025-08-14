<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = ['code', 'username', 'address', 'prize_id', 'status'];


    public function prize()
    {
        return $this->belongsTo(Prize::class);
    }
}
