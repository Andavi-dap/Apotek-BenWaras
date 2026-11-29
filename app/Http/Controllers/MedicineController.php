<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('search')->toString();
        $medicines = Medicine::query()
            ->when($search, fn ($query) => $query->where(fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('description', 'like', "%{$search}%")->orWhere('category', 'like', "%{$search}%")))
            ->when($request->category, fn ($query, $category) => $query->where('category', $category))
            ->latest()->paginate(12)->withQueryString();

        return view('medicines.index', compact('medicines', 'search'));
    }
}
