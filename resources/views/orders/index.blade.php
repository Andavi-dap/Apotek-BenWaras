<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div><p class="text-sm font-semibold text-emerald-600">Akun Pasien</p><h2 class="text-2xl font-extrabold text-[#0F172A]">Riwayat Pesanan</h2></div>
            <a href="{{ route('medicines.index') }}" class="text-sm font-semibold text-slate-500 transition hover:text-emerald-600">← Belanja Lagi</a>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#F8FAFC] py-10">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-500 p-6 text-white shadow-lg sm:p-8">
                <p class="text-sm font-semibold text-emerald-100">Pesanan Anda</p>
                <h1 class="mt-2 text-2xl font-extrabold sm:text-3xl">Pantau semua transaksi kesehatan Anda</h1>
                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-emerald-50">Lihat detail produk, alamat pengiriman, total pembayaran, dan status pesanan dalam satu halaman.</p>
            </div>

            @forelse($orders as $order)
                <article class="overflow-hidden rounded-2xl border border-[#E2E8F0] bg-white shadow-sm transition hover:shadow-md">
                    <!-- Card Header -->
                    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 bg-slate-50/80 px-6 py-4">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-emerald-600">No. Transaksi</span>
                            <h3 class="text-base font-extrabold text-slate-900">Pesanan #{{ $order->id }}</h3>
                            <p class="text-xs text-slate-500">{{ $order->created_at->format('d M Y, H:i') }} WIB</p>
                        </div>
                        <span class="rounded-full bg-emerald-100 px-3.5 py-1.5 text-xs font-extrabold uppercase tracking-wide text-emerald-800 shadow-sm">
                            {{ $order->status }}
                        </span>
                    </div>

                    <!-- Card Body -->
                    <div class="p-6 space-y-5">
                        <!-- Items List -->
                        <div class="divide-y divide-slate-100">
                            @foreach($order->items as $item)
                                <div class="flex items-center justify-between gap-4 py-3 first:pt-0 last:pb-0">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 font-bold text-sm">
                                            Obat
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-slate-800 text-sm sm:text-base">{{ $item->medicine->name ?? 'Produk' }}</h4>
                                            <p class="text-xs text-slate-500">{{ $item->quantity }} pcs × Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                                        </div>
                                    </div>
                                    <span class="font-extrabold text-slate-900 text-sm sm:text-base">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
                                </div>
                            @endforeach
                        </div>

                        <!-- Footer Details -->
                        <div class="grid gap-6 rounded-xl bg-slate-50 p-5 sm:grid-cols-2 border border-slate-100">
                            <div>
                                <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">Alamat Pengiriman</span>
                                <p class="text-sm font-medium text-slate-700 leading-relaxed">{{ $order->shipping_address }}</p>
                            </div>
                            <div class="sm:text-right flex flex-col justify-between">
                                <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">Total Pembayaran</span>
                                <p class="text-2xl font-extrabold text-emerald-600">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    </div>
                </article>
            @empty
                <div class="rounded-2xl border border-[#E2E8F0] bg-white p-12 text-center shadow-sm">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-50 text-2xl text-emerald-600">▣</div>
                    <h3 class="mt-4 text-lg font-extrabold text-slate-800">Belum ada riwayat pesanan</h3>
                    <p class="mt-2 text-sm text-slate-500">Pesanan yang Anda buat akan tampil di halaman ini.</p>
                    <a href="{{ route('medicines.index') }}" class="mt-6 inline-flex rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 hover:bg-emerald-700">Mulai Belanja</a>
                </div>
            @endforelse

            <div class="mt-6">{{ $orders->links() }}</div>
        </div>
    </div>
</x-app-layout>
