<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-[#0F172A] leading-tight">Dashboard Pasien</h2>
            <span class="text-xs bg-emerald-50 text-emerald-700 font-semibold px-3 py-1.5 rounded-full border border-emerald-200">Akun Terverifikasi</span>
        </div>
    </x-slot>

    <div class="py-10 bg-[#F8FAFC] min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <!-- Welcome Banner -->
            <div class="bg-gradient-to-r from-emerald-600 to-teal-600 text-white p-8 rounded-3xl shadow-sm flex flex-col md:flex-row justify-between items-center gap-6">
                <div>
                    <h3 class="text-2xl font-extrabold">Halo, {{ Auth::user()->name }}! 👋</h3>
                    <p class="text-emerald-50 mt-1">Selamat datang di pusat layanan kesehatan mandiri Apotek Ben Waras.</p>
                </div>
                <div class="flex gap-4">
                    <a href="{{ route('medicines.index') }}" class="bg-white text-emerald-700 font-semibold px-5 py-3 rounded-xl shadow hover:bg-emerald-50 transition text-sm">Beli Obat</a>
                    <a href="{{ route('orders.index') }}" class="bg-emerald-700/60 text-white font-semibold px-5 py-3 rounded-xl hover:bg-emerald-700 transition text-sm border border-emerald-400/30">Riwayat Pesanan</a>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-[#E2E8F0] flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-xl">
                        📦
                    </div>
                    <div>
                        <p class="text-sm text-[#475569]">Total Transaksi</p>
                        <h4 class="text-2xl font-extrabold text-[#0F172A] mt-1">{{ Auth::user()->orders()->count() }} Pesanan</h4>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-[#E2E8F0] flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-teal-50 text-teal-600 flex items-center justify-center font-bold text-xl">
                        💬
                    </div>
                    <div>
                        <p class="text-sm text-[#475569]">Konsultasi Apoteker</p>
                        <h4 class="text-2xl font-extrabold text-[#0F172A] mt-1">Aktif 24/7</h4>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-[#E2E8F0] flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-xl">
                        ⭐
                    </div>
                    <div>
                        <p class="text-sm text-[#475569]">Status Member</p>
                        <h4 class="text-2xl font-extrabold text-[#0F172A] mt-1">Regular Ben Waras</h4>
                    </div>
                </div>
            </div>

            <!-- Recent Orders Section -->
            <div class="bg-white rounded-2xl shadow-sm border border-[#E2E8F0] p-6">
                <h3 class="text-lg font-bold text-[#0F172A] mb-4">Pesanan Terakhir Anda</h3>
                @php $recentOrders = Auth::user()->orders()->latest()->take(5)->get(); @endphp
                @if($recentOrders->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-[#E2E8F0] text-xs uppercase text-[#475569] font-semibold">
                                    <th class="py-3 px-4">ID Pesanan</th>
                                    <th class="py-3 px-4">Tanggal</th>
                                    <th class="py-3 px-4">Total Harga</th>
                                    <th class="py-3 px-4">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#E2E8F0]">
                                @foreach($recentOrders as $order)
                                    <tr class="hover:bg-gray-50">
                                        <td class="py-3 px-4 font-bold text-emerald-600">#{{ $order->id }}</td>
                                        <td class="py-3 px-4 text-sm text-[#475569]">{{ $order->created_at->format('d M Y, H:i') }}</td>
                                        <td class="py-3 px-4 font-semibold text-[#0F172A]">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                        <td class="py-3 px-4">
                                            <span class="bg-emerald-50 text-emerald-700 text-xs font-semibold px-3 py-1 rounded-full border border-emerald-200">
                                                {{ ucfirst($order->status ?? 'Diproses') }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-[#475569] text-sm py-4">Belum ada riwayat pesanan. Yuk mulai belanja kebutuhan kesehatan Anda!</p>
                    <a href="{{ route('medicines.index') }}" class="inline-block mt-2 bg-emerald-600 text-white text-sm font-semibold px-4 py-2 rounded-xl shadow hover:bg-emerald-700 transition">Cari Obat Sekarang</a>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
