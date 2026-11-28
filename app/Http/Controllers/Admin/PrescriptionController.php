<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use App\Models\Order;
use App\Models\Prescription;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PrescriptionController extends Controller
{
    public function index(): View
    {
        return view('admin.prescriptions.index', ['prescriptions' => Prescription::with('user')->latest()->paginate(15)]);
    }

    public function update(Request $request, Prescription $prescription): RedirectResponse
    {
        $prescription->update($request->validate(['status' => ['required', 'in:pending,approved,rejected,contacted']]));
        return back()->with('success', 'Status resep diperbarui.');
    }

    public function bill(Prescription $prescription): RedirectResponse
    {
        abort_if($prescription->status !== 'approved', 422, 'Resep harus disetujui terlebih dahulu.');
        Order::create([
            'user_id' => $prescription->user_id,
            'status' => 'pending',
            'total_price' => 0,
            'shipping_address' => 'Tagihan resep dokter #' . $prescription->id . ' menunggu rincian obat dari apoteker.',
        ]);
        return back()->with('success', 'Tagihan resep dibuat. Lengkapi rincian obat melalui pesanan pasien.');
    }
}
