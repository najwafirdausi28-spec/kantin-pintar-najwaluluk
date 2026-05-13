<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $user = Auth::user();
        $carts = Cart::with('menu')->where('user_id', $user->id)->get();
        if ($carts->isEmpty()) {
            return redirect()->back()->with('error', 'Keranjang kosong!');
        }
        $total = $carts->sum(function($item) {
            return $item->menu->harga * $item->quantity;
        });
        $order = Order::create([
            'user_id' => $user->id,
            'total' => $total,
            'status' => 'pending',
        ]);
        foreach ($carts as $cart) {
            OrderItem::create([
                'order_id' => $order->id,
                'menu_id' => $cart->menu_id,
                'quantity' => $cart->quantity,
                'price' => $cart->menu->harga,
            ]);
        }
        Cart::where('user_id', $user->id)->delete();
        return redirect()->route('order.pay', $order->id);
    }

    public function pay($id)
    {
        $order = Order::with('items.menu')->where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        return view('order.pay', compact('order'));
    }
}
