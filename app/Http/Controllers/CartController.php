<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = collect(session('cart', []));
        $ids = $cart->keys();
        $medicines = Medicine::whereIn('id', $ids)->get()->keyBy('id');
        $total = $cart->sum(fn ($quantity, $id) => isset($medicines[$id]) ? $quantity * $medicines[$id]->price : 0);
        return view('cart.index', compact('cart', 'medicines', 'total'));
    }

    public function store(Request $request, Medicine $medicine): RedirectResponse
    {
        $quantity = $request->integer('quantity', 1);
        abort_if($quantity < 1 || $quantity > $medicine->stock, 422, 'Stok tidak mencukupi.');
        $cart = session('cart', []);
        $cart[$medicine->id] = min(($cart[$medicine->id] ?? 0) + $quantity, $medicine->stock);
        session(['cart' => $cart]);
        return back()->with('success', 'Produk masuk keranjang.');
    }

    public function destroy(Medicine $medicine): RedirectResponse
    {
        $cart = session('cart', []);
        unset($cart[$medicine->id]);
        session(['cart' => $cart]);
        return back();
    }
}
