<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div><p class="text-sm font-semibold text-emerald-600">Pesanan Anda</p><h2 class="text-2xl font-extrabold text-[#0F172A]">Checkout Pengiriman</h2></div>
            <a href="{{ route('cart.index') }}" class="text-sm font-semibold text-slate-500 transition hover:text-emerald-600">← Kembali ke keranjang</a>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#F8FAFC] py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <form action="{{ route('checkout.store') }}" method="POST" class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                @csrf
                <div class="space-y-6 lg:col-span-2">
                    <section class="rounded-2xl border border-[#E2E8F0] bg-white p-6 shadow-sm sm:p-8">
                        <div class="mb-6 flex items-start gap-4 border-b border-slate-100 pb-5"><div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-xl text-emerald-600">⌖</div><div><h3 class="text-lg font-extrabold text-slate-800">Alamat Pengiriman</h3><p class="mt-1 text-sm text-slate-500">Pastikan alamat tujuan sudah benar.</p></div></div>
                        <label class="mb-2 block text-sm font-bold text-slate-700" for="shipping_address">Alamat lengkap</label>
                        <textarea id="shipping_address" name="shipping_address" rows="5" placeholder="Nama jalan, nomor rumah, kecamatan, kota, provinsi, kode pos" class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm shadow-sm transition focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10" required>{{ old('shipping_address') }}</textarea>
                        @error('shipping_address')<p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>@enderror
                        <div class="mt-4 flex gap-3 rounded-xl bg-blue-50 p-4 text-sm text-blue-700"><span>ⓘ</span><p>Pesanan akan diproses setelah alamat berhasil diverifikasi oleh tim kami.</p></div>
                    </section>
                    <section class="rounded-2xl border border-[#E2E8F0] bg-white p-6 shadow-sm sm:p-8"><h3 class="mb-4 text-lg font-extrabold text-slate-800">Metode Pembayaran</h3><div class="flex items-center justify-between rounded-xl border-2 border-emerald-500 bg-emerald-50/50 p-4"><div class="flex items-center gap-3"><span class="flex h-10 w-10 items-center justify-center rounded-lg bg-white text-emerald-600 shadow-sm">✓</span><div><p class="font-bold text-slate-800">Konfirmasi Pembayaran</p><p class="text-xs text-slate-500">Instruksi pembayaran dikirim setelah pesanan dibuat.</p></div></div><span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-700">Aktif</span></div></section>
                </div>
                <aside class="h-fit rounded-2xl border border-[#E2E8F0] bg-white p-6 shadow-sm lg:sticky lg:top-28"><h3 class="mb-5 text-lg font-extrabold text-slate-800">Ringkasan Pesanan</h3><div class="mb-5 max-h-64 space-y-4 overflow-y-auto border-b border-slate-100 pb-5">@foreach($cart as $id => $quantity) @if(isset($medicines[$id]))<div class="flex justify-between gap-3 text-sm"><div><p class="font-bold text-slate-700">{{ $medicines[$id]->name }}</p><p class="text-xs text-slate-500">{{ $quantity }} × Rp {{ number_format($medicines[$id]->price, 0, ',', '.') }}</p></div><span class="font-bold text-slate-800">Rp {{ number_format($quantity * $medicines[$id]->price, 0, ',', '.') }}</span></div>@endif @endforeach</div><div class="space-y-3 text-sm"><div class="flex justify-between text-slate-500"><span>Subtotal</span><span>Rp {{ number_format($total, 0, ',', '.') }}</span></div><div class="flex justify-between text-slate-500"><span>Pengiriman</span><span class="font-bold text-emerald-600">Gratis</span></div><div class="flex justify-between border-t border-slate-100 pt-4 text-lg font-extrabold text-slate-900"><span>Total</span><span class="text-emerald-600">Rp {{ number_format($total, 0, ',', '.') }}</span></div></div><button type="submit" class="mt-6 w-full rounded-xl bg-emerald-600 px-5 py-3.5 text-sm font-extrabold text-white shadow-lg shadow-emerald-600/20 transition hover:-translate-y-0.5 hover:bg-emerald-700">Buat Pesanan Sekarang</button><p class="mt-3 text-center text-xs text-slate-400">Dengan melanjutkan, Anda menyetujui syarat layanan kami.</p></aside>
            </form>
        </div>
    </div>
</x-app-layout>
