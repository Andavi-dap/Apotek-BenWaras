<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        $orders = Order::with(['user', 'items.medicine'])
            ->when(in_array($status, ['pending', 'confirmed', 'processing', 'shipped', 'completed', 'cancelled'], true), fn ($query) => $query->where('status', $status))
            ->latest()->paginate(15)->withQueryString();
        return view('admin.orders.index', compact('orders', 'status'));
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $order->update($request->validate([
            'status' => ['required', 'in:pending,confirmed,processing,shipped,completed,cancelled'],
            'shipping_receipt' => ['nullable', 'string', 'max:100'],
        ]));

        return back()->with('success', 'Status pesanan diperbarui.');
    }
}
