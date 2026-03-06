<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Topup;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function makeOrder(Request $request)
    {
        $request->validate([
            'topup_id' => 'required|exists:topups,id',
            'qty' => 'required|integer|min:1',
            'payment' => 'required|in:qris,cod,transfer'
        ]);

        $topup = Topup::findOrFail($request->topup_id);

        Order::create([
            'user_id' => auth()->id(),
            'topup_id' => $topup->id,
            'qty' => $request->qty,
            'total_price' => $topup->harga * $request->qty,
            'payment' => $request->payment,
            'status' => 'pending'
        ]);

        return redirect()->back()->with('success', 'Order placed successfully!');
    }

}
