<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div><p class="text-sm font-semibold text-emerald-600">Belanja Obat</p><h2 class="text-2xl font-extrabold text-[#0F172A]">Keranjang Belanja</h2></div>
            <a href="{{ route('medicines.index') }}" class="text-sm font-semibold text-slate-500 transition hover:text-emerald-600">← Lanjut Belanja</a>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#F8FAFC] py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-semibold text-emerald-700 shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if($cart->isEmpty())
                <div class="rounded-2xl border border-[#E2E8F0] bg-white p-12 text-center shadow-sm">
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-emerald-50 text-3xl text-emerald-600">🛒</div>
                    <h3 class="mt-4 text-xl font-extrabold text-slate-800">Keranjang belanja Anda masih kosong</h3>
                    <p class="mt-2 text-sm text-slate-500">Yuk, temukan obat dan vitamin kebutuhan kesehatan Anda di katalog kami.</p>
                    <a href="{{ route('medicines.index') }}" class="mt-6 inline-flex rounded-xl bg-emerald-600 px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-700">Mulai Belanja Sekarang</a>
                </div>
            @else
                <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
                    <div class="overflow-hidden rounded-2xl border border-[#E2E8F0] bg-white shadow-sm lg:col-span-2">
                        <div class="border-b border-slate-100 bg-slate-50/70 px-6 py-4">
                            <h3 class="font-extrabold text-slate-800">Daftar Produk Pilihan</h3>
                        </div>
                        <div class="divide-y divide-slate-100">
                            @foreach($cart as $id => $quantity)
                                @php $med = $medicines[$id] ?? null; @endphp
                                @if($med)
                                    <div class="flex flex-wrap items-center justify-between gap-4 p-4 transition hover:bg-slate-50/50">
                                        <div class="flex items-center gap-3">
                                            <div class="h-12 w-12 shrink-0 overflow-hidden rounded-xl bg-slate-100">
                                                @if($med->image)
                                                    <img src="{{ $med->image }}" alt="{{ $med->name }}" class="h-full w-full object-cover">
                                                @else
                                                    <div class="flex h-full w-full items-center justify-center text-[10px] text-slate-400 font-bold">Obat</div>
                                                @endif
                                            </div>
                                            <div>
                                                <span class="rounded-full bg-emerald-50 px-2 py-0.5 text-[9px] font-extrabold uppercase text-emerald-700">{{ $med->category }}</span>
                                                <h4 class="mt-0.5 font-bold text-slate-900 text-sm">{{ $med->name }}</h4>
                                                <p class="text-[11px] text-slate-500">Rp {{ number_format($med->price, 0, ',', '.') }}</p>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-6">
                                            <div class="text-right">
                                                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Jumlah: {{ $quantity }}</p>
                                                <p class="mt-0.5 font-extrabold text-emerald-600">Rp {{ number_format($quantity * $med->price, 0, ',', '.') }}</p>
                                            </div>
                                            <form action="{{ route('cart.destroy', $med) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-lg bg-red-50 p-2.5 text-xs font-bold text-red-600 transition hover:bg-red-100" title="Hapus produk">
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>

                    <div class="h-fit rounded-2xl border border-[#E2E8F0] bg-white p-6 shadow-sm lg:sticky lg:top-28">
                        <h3 class="mb-4 text-lg font-extrabold text-slate-800">Ringkasan Belanja</h3>
                        <div class="space-y-3 border-b border-slate-100 pb-5 text-sm">
                            <div class="flex justify-between text-slate-600"><span>Total Item</span><span class="font-bold text-slate-800">{{ $cart->count() }} produk</span></div>
                            <div class="flex justify-between text-slate-600"><span>Pengiriman</span><span class="font-bold text-emerald-600">Standar Express</span></div>
                        </div>
                        <div class="flex justify-between py-4">
                            <span class="font-bold text-slate-700">Total Pembayaran</span>
                            <span class="text-xl font-extrabold text-emerald-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        <a href="{{ route('checkout.create') }}" class="mt-2 block w-full rounded-xl bg-emerald-600 px-5 py-3.5 text-center text-sm font-extrabold text-white shadow-lg shadow-emerald-600/20 transition hover:-translate-y-0.5 hover:bg-emerald-700">Lanjut ke Pengiriman</a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
