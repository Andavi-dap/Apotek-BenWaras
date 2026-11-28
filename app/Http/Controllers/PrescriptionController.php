<?php

namespace App\Http\Controllers;

use App\Models\Prescription;
use Illuminate\Http\Request;

class PrescriptionController extends Controller
{
    public function create()
    {
        return view('prescriptions.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        Prescription::create([
            'user_id' => $request->user()->id,
            'image_path' => $request->file('image')->store('prescriptions', 'public'),
            'notes' => $data['notes'] ?? null,
        ]);

        return redirect()->route('prescriptions.create')->with('success', 'Resep berhasil dikirim.');
    }
}
