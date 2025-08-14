<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prize extends Model
{
    protected $fillable = ['name', 'number', 'image', 'quantity'];

    public function coupons()
    {
        return $this->hasMany(Coupon::class);
    }
}
