<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Retailer extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'shop_type',
        'phone',
        'address',
        'city',
        'gps_location',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }


}
