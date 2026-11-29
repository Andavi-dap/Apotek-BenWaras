<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function create()
    {
        abort_if(! auth()->check(), 403, 'Login diperlukan.');
        $cart = collect(session('cart', []));
        $medicines = Medicine::whereIn('id', $cart->keys())->get()->keyBy('id');
        $total = $cart->sum(fn ($quantity, $id) => isset($medicines[$id]) ? $quantity * $medicines[$id]->price : 0);
        return view('checkout.index', compact('cart', 'medicines', 'total'));
    }

    public function index()
    {
        $orders = auth()->user()->orders()->latest()->with('items.medicine')->paginate(10);
        return view('orders.index', compact('orders'));
    }

    public function store(Request $request)
    {
        $data = $request->validate(['shipping_address' => ['required', 'string', 'max:1000']]);
        $cart = session('cart', []);
        abort_if(!$cart, 422, 'Keranjang kosong.');

        $order = DB::transaction(function () use ($cart, $data) {
            $medicines = Medicine::whereIn('id', array_keys($cart))->lockForUpdate()->get()->keyBy('id');
            $missingIds = collect(array_keys($cart))->diff($medicines->keys());
            abort_if($missingIds->isNotEmpty(), 422, 'Produk dalam keranjang sudah tidak tersedia. Silakan perbarui keranjang.');
            $total = 0;
            $order = Order::create(['user_id' => auth()->id(), 'shipping_address' => $data['shipping_address'], 'total_price' => 0]);
            foreach ($cart as $id => $quantity) {
                $medicine = $medicines[$id];
                abort_if($quantity > $medicine->stock, 422, 'Stok berubah. Silakan ulangi.');
                $order->items()->create(['medicine_id' => $id, 'quantity' => $quantity, 'price' => $medicine->price]);
                $medicine->decrement('stock', $quantity);
                $total += $quantity * $medicine->price;
            }
            $order->update(['total_price' => $total]);
            return $order;
        });

        session()->forget('cart');
        return redirect()->route('checkout.success', $order);
    }

    public function success(Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403, 'Akses ditolak.');
        return view('checkout.success', compact('order'));
    }
}
