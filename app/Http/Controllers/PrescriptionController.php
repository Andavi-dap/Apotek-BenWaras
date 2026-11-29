<?php

namespace App\Http\Controllers;

use App\Models\Prescription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PrescriptionController extends Controller
{
    public function create()
    {
        return view('prescriptions.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'image' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $path = $request->file('image')->store('prescriptions', 'local');

        Prescription::create([
            'user_id' => $request->user()->id,
            'image_path' => $path,
            'notes' => $data['notes'] ?? null,
        ]);

        return redirect()->route('prescriptions.create')->with('success', 'Resep berhasil dikirim.');
    }

    public function show(Prescription $prescription)
    {
        $user = auth()->user();
        abort_unless($user->is_admin || $prescription->user_id === $user->id, 403, 'Akses ditolak.');
        abort_unless(Storage::disk('local')->exists($prescription->image_path), 404, 'File tidak ditemukan.');

        return Storage::disk('local')->response($prescription->image_path);
    }
}
