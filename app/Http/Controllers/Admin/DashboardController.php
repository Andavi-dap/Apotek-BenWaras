<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use App\Models\Order;
use App\Models\Prescription;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalRevenue = Order::where('status', '!=', 'cancelled')->sum('total_price');
        $monthlyRevenue = Order::where('status', '!=', 'cancelled')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total_price');
        $todayRevenue = Order::where('status', '!=', 'cancelled')
            ->whereDate('created_at', today())
            ->sum('total_price');

        $pendingOrders = Order::where('status', 'pending')->count();
        $processingOrders = Order::whereIn('status', ['confirmed', 'processing', 'shipped'])->count();
        $completedOrders = Order::where('status', 'completed')->count();

        $totalMedicines = Medicine::count();
        $lowStockMedicines = Medicine::where('stock', '<', 10)->count();
        $pendingPrescriptions = Prescription::where('status', 'pending')->count();
        $totalCustomers = User::where('is_admin', false)->count();

        $recentOrders = Order::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalRevenue', 'monthlyRevenue', 'todayRevenue',
            'pendingOrders', 'processingOrders', 'completedOrders',
            'totalMedicines', 'lowStockMedicines', 'pendingPrescriptions',
            'totalCustomers', 'recentOrders'
        ));
    }
}
