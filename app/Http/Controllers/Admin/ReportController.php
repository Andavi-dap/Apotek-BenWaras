<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function orders(): StreamedResponse
    {
        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'Pelanggan', 'Status', 'Total', 'Tanggal']);
            Order::with('user')->latest()->chunk(100, function ($orders) use ($handle) {
                foreach ($orders as $order) {
                    fputcsv($handle, [$order->id, $order->user->email, $order->status, $order->total_price, $order->created_at]);
                }
            });
            fclose($handle);
        }, 'laporan-pesanan.csv', ['Content-Type' => 'text/csv']);
    }
}
