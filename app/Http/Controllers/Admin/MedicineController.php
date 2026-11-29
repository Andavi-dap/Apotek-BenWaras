<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MedicineController extends Controller
{
    public function index(): View
    {
        return view('admin.medicines.index', ['medicines' => Medicine::latest()->paginate(15)]);
    }

    public function create(): View
    {
        return view('admin.medicines.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'medicine_type' => ['required', 'in:Bebas,Bebas Terbatas,Keras,Vitamin'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = uniqid() . '.webp';
            
            if (extension_loaded('gd')) {
                $imageInfo = getimagesize($file->getRealPath());
                $mime = $imageInfo['mime'] ?? '';
                $img = match ($mime) {
                    'image/jpeg' => @imagecreatefromjpeg($file->getRealPath()),
                    'image/png' => @imagecreatefrompng($file->getRealPath()),
                    'image/webp' => @imagecreatefromwebp($file->getRealPath()),
                    default => null,
                };
                if ($img) {
                    imagewebp($img, storage_path('app/public/medicines/' . $filename), 80);
                    imagedestroy($img);
                    $data['image'] = asset('storage/medicines/' . $filename);
                } else {
                    $path = $file->store('medicines', 'public');
                    $data['image'] = asset('storage/' . $path);
                }
            } else {
                $path = $file->store('medicines', 'public');
                $data['image'] = asset('storage/' . $path);
            }
        }

        Medicine::create($data);
        return redirect()->route('admin.medicines.index')->with('success', 'Obat ditambahkan.');
    }

    public function edit(Medicine $medicine): View
    {
        return view('admin.medicines.edit', compact('medicine'));
    }

    public function update(Request $request, Medicine $medicine): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'medicine_type' => ['required', 'in:Bebas,Bebas Terbatas,Keras,Vitamin'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = uniqid() . '.webp';
            
            if (extension_loaded('gd')) {
                $imageInfo = getimagesize($file->getRealPath());
                $mime = $imageInfo['mime'] ?? '';
                $img = match ($mime) {
                    'image/jpeg' => @imagecreatefromjpeg($file->getRealPath()),
                    'image/png' => @imagecreatefrompng($file->getRealPath()),
                    'image/webp' => @imagecreatefromwebp($file->getRealPath()),
                    default => null,
                };
                if ($img) {
                    imagewebp($img, storage_path('app/public/medicines/' . $filename), 80);
                    imagedestroy($img);
                    $data['image'] = asset('storage/medicines/' . $filename);
                } else {
                    $path = $file->store('medicines', 'public');
                    $data['image'] = asset('storage/' . $path);
                }
            } else {
                $path = $file->store('medicines', 'public');
                $data['image'] = asset('storage/' . $path);
            }
        }

        $medicine->update($data);
        return redirect()->route('admin.medicines.index')->with('success', 'Obat diperbarui.');
    }

    public function stock(Request $request, Medicine $medicine): RedirectResponse
    {
        $medicine->update(['stock' => $request->validate(['stock' => ['required', 'integer', 'min:0']])['stock']]);
        return back()->with('success', 'Stok diperbarui.');
    }

    public function destroy(Medicine $medicine): RedirectResponse
    {
        $medicine->delete();
        return back()->with('success', 'Obat dihapus.');
    }
}
