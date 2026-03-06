<?php

namespace App\Models;

use App\Models\Game;
use App\Models\Order;
use Illuminate\Database\Eloquent\Model;

class Topup extends Model
{
    protected $fillable = [
        'nama_game',
        'id_game',
        'server',
        'nominal',
        'harga',
    ];

    public function game()
    {
        return $this->belongsTo(Game::class);
    }   

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
