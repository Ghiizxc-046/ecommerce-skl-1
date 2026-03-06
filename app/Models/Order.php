<?php

namespace App\Models;

use App\Models\Topup;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'topup_id',
        'qty',
        'total_price',
        'payment',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function topup()
    {
        return $this->belongsTo(Topup::class);
    }
}
