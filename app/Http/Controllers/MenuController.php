<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use Illuminate\Support\Facades\Auth;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::all();
        $cartItems = [];
        $adminOrders = collect();
        $pendingOrdersCount = 0;

        if (Auth::check()) {
            $cartItems = \App\Models\Cart::with('menu')->where('user_id', Auth::id())->get();

            if (Auth::user()->role === 'admin') {
                $adminOrders = \App\Models\Order::with('user')
                    ->latest()
                    ->get();
                $pendingOrdersCount = \App\Models\Order::where('status', 'pending')->count();
            }
        }

        return view('menu.index', compact('menus', 'cartItems', 'adminOrders', 'pendingOrdersCount'));
    }

    public function create()
    {
        return view('menu.create');
    }

    public function store(Request $request)
    {
        // Validasi data agar database tidak error jika input kosong
        $request->validate([
            'nama_menu' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'kategori' => 'required|string',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->all();

        // Handle image upload
        if ($request->hasFile('gambar')) {
            $image = $request->file('gambar');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/menus'), $imageName);
            $data['gambar'] = 'images/menus/' . $imageName;
        }

        Menu::create($data);

        return redirect('/menu')->with('success', 'Menu berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $menu = Menu::findOrFail($id);
        return view('menu.edit', compact('menu'));
    }

    public function update(Request $request, $id)
    {
        $menu = Menu::findOrFail($id);

        // Validasi data saat update
        $request->validate([
            'nama_menu' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'kategori' => 'required|string',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->all();

        // Handle image upload
        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($menu->gambar && file_exists(public_path($menu->gambar))) {
                unlink(public_path($menu->gambar));
            }
            
            $image = $request->file('gambar');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/menus'), $imageName);
            $data['gambar'] = 'images/menus/' . $imageName;
        }

        $menu->update($data);

        return redirect('/menu')->with('success', 'Menu berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $menu = Menu::findOrFail($id);
        
        // Hapus gambar jika ada
        if ($menu->gambar && file_exists(public_path($menu->gambar))) {
            unlink(public_path($menu->gambar));
        }
        
        $menu->delete();

        return redirect('/menu')->with('success', 'Menu berhasil dihapus!');
    }
}