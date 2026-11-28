<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-semibold text-emerald-600">Panel Pengelola</p>
                <h2 class="text-2xl font-extrabold text-[#0F172A]">Dashboard Admin Apotek</h2>
            </div>
            <a href="{{ route('admin.reports.orders') }}" class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-slate-800">
                ↓ Unduh Laporan CSV
            </a>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#F8FAFC] py-10">
        <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-500 p-6 text-white shadow-lg sm:p-8">
                <p class="text-sm font-semibold text-emerald-100">Selamat Datang, Apoteker / Admin</p>
                <h1 class="mt-2 text-2xl font-extrabold sm:text-3xl">Kelola operasional apotek dengan cepat & akurat</h1>
                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-emerald-50">Pantau statistik pendapatan, pesanan masuk, verifikasi resep dokter, serta ketersediaan stok obat secara real-time.</p>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach([
                    ['Pendapatan Hari Ini', $todayRevenue, 'Rp ' . number_format($todayRevenue, 0, ',', '.'), 'bg-emerald-50 text-emerald-600'],
                    ['Pendapatan Bulan Ini', $monthlyRevenue, 'Rp ' . number_format($monthlyRevenue, 0, ',', '.'), 'bg-teal-50 text-teal-600'],
                    ['Pendapatan Total', $totalRevenue, 'Rp ' . number_format($totalRevenue, 0, ',', '.'), 'bg-blue-50 text-blue-600'],
                    ['Total Pelanggan', $totalCustomers, number_format($totalCustomers) . ' Akun', 'bg-violet-50 text-violet-600']
                ] as [$label, $val, $formatted, $style])
                    <div class="rounded-2xl border border-[#E2E8F0] bg-white p-6 shadow-sm transition hover:shadow-md">
                        <div class="flex items-center justify-between">
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">{{ $label }}</p>
                        </div>
                        <p class="mt-4 text-2xl font-extrabold text-slate-900">{{ $formatted }}</p>
                    </div>
                @endforeach
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach([
                    ['Pesanan Pending', $pendingOrders, route('admin.orders.index'), 'bg-amber-50 text-amber-600'],
                    ['Pesanan Diproses', $processingOrders, route('admin.orders.index'), 'bg-blue-50 text-blue-600'],
                    ['Pesanan Selesai', $completedOrders, route('admin.orders.index'), 'bg-emerald-50 text-emerald-600'],
                    ['Resep Menunggu', $pendingPrescriptions, route('admin.prescriptions.index'), 'bg-rose-50 text-rose-600']
                ] as [$label, $count, $url, $style])
                    <a href="{{ $url }}" class="group rounded-2xl border border-[#E2E8F0] bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:border-emerald-200 hover:shadow-md">
                        <div class="flex items-center justify-between">
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400 group-hover:text-emerald-600">{{ $label }}</p>
                        </div>
                        <p class="mt-4 text-3xl font-extrabold text-slate-900">{{ $count }}</p>
                    </a>
                @endforeach
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                <div class="rounded-2xl border border-[#E2E8F0] bg-white p-6 shadow-sm lg:col-span-2 sm:p-8">
                    <div class="mb-6 flex items-center justify-between border-b border-slate-100 pb-4">
                        <h3 class="font-extrabold text-slate-800">Pesanan Terbaru</h3>
                        <a href="{{ route('admin.orders.index') }}" class="text-sm font-bold text-emerald-600 hover:underline">Kelola Pesanan →</a>
                    </div>
                    <div class="divide-y divide-slate-100">
                        @forelse($recentOrders as $order)
                            <div class="flex items-center justify-between py-3.5 first:pt-0 last:pb-0 text-sm">
                                <div>
                                    <span class="font-bold text-slate-900">#{{ $order->id }}</span>
                                    <span class="ml-2 text-slate-500">· {{ $order->user->name }}</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="font-extrabold text-emerald-600">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                                    <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-bold uppercase text-slate-600">{{ $order->status }}</span>
                                </div>
                            </div>
                        @empty
                            <p class="py-6 text-center text-sm text-slate-400">Belum ada pesanan terbaru.</p>
                        @endforelse
                    </div>
                </div>

                <div class="rounded-2xl border border-[#E2E8F0] bg-white p-6 shadow-sm sm:p-8">
                    <h3 class="mb-4 font-extrabold text-slate-800">Stok & Aksi Cepat</h3>
                    <div class="space-y-3 rounded-xl bg-slate-50 p-4 border border-slate-100 text-sm">
                        <div class="flex justify-between"><span class="text-slate-500">Total Produk</span><span class="font-bold text-slate-800">{{ $totalMedicines }} jenis</span></div>
                        <div class="flex justify-between"><span class="text-slate-500">Stok Menipis</span><span class="font-bold text-red-600">{{ $lowStockMedicines }} produk</span></div>
                    </div>
                    <div class="mt-6 space-y-3">
                        <a href="{{ route('admin.medicines.index') }}" class="block rounded-xl bg-emerald-600 px-4 py-3 text-center text-sm font-extrabold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-700">Kelola Katalog & Stok</a>
                        <a href="{{ route('admin.prescriptions.index') }}" class="block rounded-xl bg-blue-600 px-4 py-3 text-center text-sm font-extrabold text-white shadow-sm transition hover:bg-blue-700">Verifikasi Resep Dokter</a>
                        <a href="{{ route('admin.customers.index') }}" class="block rounded-xl border border-slate-200 bg-white px-4 py-3 text-center text-sm font-bold text-slate-700 shadow-sm transition hover:bg-slate-50">Daftar Pelanggan</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
