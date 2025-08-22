<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Order;


class OrderController extends Controller
{
   public function history()
{
    // ambil user login
    $user = auth()->user();

    // ambil order berdasarkan email billing atau relasi user_id (tergantung struktur tabelmu)
    $orders = Order::where('billing_email', $user->email)
                ->latest()
                ->with('orderProducts.productTag.product')
                ->paginate(10);

    return view('orders.history', compact('orders'));
}

}
