<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'total',
        'status',
        'user_id',
    ];

    public function items()
    {
        return $this->hasMany(OrderItme::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
