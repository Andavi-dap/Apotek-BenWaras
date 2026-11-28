<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-semibold text-emerald-600">Order Management</p>
                <h2 class="text-2xl font-extrabold text-[#0F172A]">Kelola Pesanan Pasien</h2>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold text-slate-500 transition hover:text-emerald-600">← Dashboard</a>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#F8FAFC] py-10">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-extrabold text-[#0F172A]">Daftar Pesanan Masuk</h1>
                    <p class="mt-1 text-sm text-[#64748B]">Perbarui status pesanan dan konfirmasi pengiriman obat.</p>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('admin.medicines.index') }}" class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-600 shadow-sm transition hover:border-emerald-200 hover:text-emerald-600">Katalog Obat</a>
                    <a href="{{ route('admin.orders.index') }}" class="rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-700">Semua Pesanan</a>
                </div>
            </div>

            <form method="GET" class="flex flex-wrap items-end gap-3 rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-sm"><div><label class="mb-1 block text-xs font-bold uppercase tracking-wider text-slate-500">Filter Status</label><select name="status" class="rounded-xl border-slate-200 bg-slate-50 px-4 py-2 text-sm font-semibold"><option value="">Semua Status</option>@foreach(['pending','confirmed','processing','shipped','completed','cancelled'] as $filter)<option value="{{ $filter }}" @selected($status === $filter)>{{ ucfirst($filter) }}</option>@endforeach</select></div><button class="rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-bold text-white hover:bg-slate-800">Terapkan Filter</button>@if($status)<a href="{{ route('admin.orders.index') }}" class="rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-bold text-slate-600">Reset</a>@endif</form>

            @if(session('success'))
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-semibold text-emerald-700 shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="space-y-4">
                @forelse($orders as $order)
                    <article class="overflow-hidden rounded-2xl border border-[#E2E8F0] bg-white shadow-sm transition hover:shadow-md">
                        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 bg-slate-50/80 px-6 py-4">
                            <div>
                                <span class="text-xs font-bold uppercase tracking-wider text-emerald-600">Pesanan</span>
                                <h3 class="text-base font-extrabold text-slate-900">#{{ $order->id }}</h3>
                                <p class="text-xs text-slate-500">{{ $order->user->name }} · {{ $order->user->email }} · {{ $order->created_at->format('d M Y, H:i') }} WIB</p>
                            </div>
                            <span class="rounded-full bg-emerald-100 px-3.5 py-1.5 text-xs font-extrabold uppercase tracking-wide text-emerald-800 shadow-sm">
                                {{ $order->status }}
                            </span>
                        </div>

                        <div class="p-6 space-y-5">
                            <div class="divide-y divide-slate-100">
                                @foreach($order->items as $item)
                                    <div class="flex items-center justify-between gap-4 py-3 first:pt-0 last:pb-0 text-sm">
                                        <div>
                                            <h4 class="font-bold text-slate-800">{{ $item->medicine->name ?? 'Produk dihapus' }}</h4>
                                            <p class="text-xs text-slate-500">{{ $item->quantity }} pcs × Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                                        </div>
                                        <span class="font-extrabold text-slate-900">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
                                    </div>
                                @endforeach
                            </div>

                            <div class="grid gap-6 rounded-xl bg-slate-50 p-5 sm:grid-cols-2 border border-slate-100">
                                <div>
                                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">Alamat Tujuan</span>
                                    <p class="text-sm font-medium text-slate-700 leading-relaxed">{{ $order->shipping_address }}</p>
                                </div>
                                <div class="sm:text-right flex flex-col justify-between">
                                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">Total Tagihan</span>
                                    <p class="text-2xl font-extrabold text-emerald-600">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                                </div>
                            </div>

                            <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="flex flex-wrap items-center justify-between gap-4 border-t border-slate-100 pt-4">
                                @csrf
                                @method('PATCH')
                                <div class="flex items-center gap-3">
                                    <label class="text-xs font-bold uppercase tracking-wider text-slate-500">Ubah Status:</label>
                                    <select name="status" class="rounded-xl border-slate-200 bg-slate-50 px-4 py-2 text-sm font-bold text-slate-700 shadow-sm focus:border-emerald-500 focus:ring-emerald-500/20">
                                        @foreach(['pending', 'confirmed', 'processing', 'shipped', 'completed', 'cancelled'] as $status)
                                            <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <input name="shipping_receipt" value="{{ $order->shipping_receipt }}" placeholder="Nomor resi (opsional)" class="w-48 rounded-xl border-slate-200 bg-slate-50 px-3 py-2 text-sm focus:border-emerald-500 focus:ring-emerald-500/20">
                                <button type="submit" class="rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-700">Simpan Status</button>
                            </form>
                        </div>
                    </article>
                @empty
                    <div class="rounded-2xl border border-[#E2E8F0] bg-white p-12 text-center shadow-sm">
                        <h3 class="text-lg font-extrabold text-slate-800">Belum ada pesanan masuk</h3>
                        <p class="mt-2 text-sm text-slate-500">Pesanan dari pasien akan muncul di halaman ini secara otomatis.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-6">{{ $orders->links() }}</div>
        </div>
    </div>
</x-app-layout>
