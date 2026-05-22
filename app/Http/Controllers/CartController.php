<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $carts = Cart::with('menu')->where('user_id', Auth::id())->get();
        $buyerName = trim((string) $request->query('buyer_name', ''));
        if ($buyerName === '') {
            $buyerName = Auth::user()->name;
        }

        return view('cart.index', compact('carts', 'buyerName'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'menu_id' => 'required|exists:menus,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $existing = Cart::where('user_id', Auth::id())
            ->where('menu_id', $request->menu_id)
            ->first();

        if ($existing) {
            $existing->increment('quantity', (int) $request->quantity);
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'menu_id' => $request->menu_id,
                'quantity' => (int) $request->quantity,
            ]);
        }

        return redirect()->back()->with('success', 'Menu berhasil ditambahkan ke keranjang!');
    }

    public function destroy($id)
    {
        $cart = Cart::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $cart->delete();
        return redirect()->back()->with('success', 'Item dihapus dari keranjang!');
    }
}
