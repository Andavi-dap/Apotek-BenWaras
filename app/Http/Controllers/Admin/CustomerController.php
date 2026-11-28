<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(): View
    {
        return view('admin.customers.index', ['customers' => User::where('is_admin', false)->withCount('orders')->latest()->paginate(20)]);
    }
}
