<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'business_registration',
        'tin_number',
        'phone',
        'address',
        'city',
        'status',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
