<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Topup;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        $topups = Topup::all();
        return view('landing.index', compact('topups'));
    }
}
