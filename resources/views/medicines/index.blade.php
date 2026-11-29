<x-app-layout>
    <div class="py-10 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-8">
                <h1 class="text-3xl font-extrabold text-gray-900">Katalog Obat & Kesehatan</h1>
                <p class="text-gray-600 mt-1">Temukan obat, vitamin, dan alat kesehatan bersertifikat lengkap.</p>
            </div>

            @if(session('success'))
                <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl shadow-sm flex items-center justify-between">
                    <span>{{ session('success') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 font-bold">&times;</button>
                </div>
            @endif

            <div class="bg-white p-4 sm:p-6 rounded-2xl shadow-sm border border-gray-100 mb-8">
                <form method="GET" action="{{ route('medicines.index') }}" class="flex flex-col sm:flex-row gap-4 items-center">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama obat, vitamin, atau gejala..." class="w-full flex-1 px-4 py-2.5 rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 text-sm">
                    <button type="submit" class="w-full sm:w-auto bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-6 py-2.5 rounded-xl text-sm shadow transition">Cari Produk</button>
                </form>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                @forelse($medicines as $medicine)
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition p-5 flex flex-col justify-between">
                        <div>
                            <div class="bg-slate-50 h-44 rounded-xl mb-4 overflow-hidden flex items-center justify-center">
                                @if($medicine->image)
                                    <img src="{{ $medicine->image }}" alt="{{ $medicine->name }}" class="w-full h-full object-cover" loading="lazy" onerror="this.remove()">
                                @else
                                    <span class="text-slate-400 text-sm">Gambar belum tersedia</span>
                                @endif
                            </div>
                            <div class="bg-emerald-50 text-emerald-700 text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full w-max mb-3">{{ $medicine->category }}</div>
                            <h3 class="font-bold text-lg text-gray-900 line-clamp-1">{{ $medicine->name }}</h3>
                            <p class="text-sm text-gray-500 line-clamp-2 mt-1">{{ $medicine->description }}</p>
                            <p class="text-emerald-600 font-extrabold text-lg mt-3">Rp {{ number_format($medicine->price, 0, ',', '.') }}</p>
                            <p class="text-xs text-gray-400 mt-1">Stok: {{ $medicine->stock }}</p>
                        </div>
                        <div class="mt-5">
                            @auth
                                <form action="{{ route('cart.store', $medicine) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="w-full bg-emerald-600 text-white py-2.5 rounded-xl text-sm font-semibold hover:bg-emerald-700 shadow-sm transition">+ Keranjang</button>
                                </form>
                            @else
                                <a href="{{ route('login') }}" class="block text-center bg-gray-100 text-gray-700 py-2.5 rounded-xl text-sm font-semibold hover:bg-gray-200 transition">Login untuk Beli</a>
                            @endauth
                        </div>
                    </div>
                @empty
                    <div class="col-span-4 bg-white rounded-2xl p-12 text-center text-gray-500 border border-gray-100 shadow-sm">
                        <div class="max-w-md mx-auto">
                            <h3 class="text-xl font-bold text-gray-800">Obat atau Vitamin Tidak Ditemukan</h3>
                            <p class="text-sm mt-2 text-gray-600">Maaf, kami tidak menemukan hasil untuk "<span class="font-semibold text-gray-900">{{ $search ?? '' }}</span>". Coba gunakan nama generik (misal: Paracetamol) atau kategori lain.</p>
                            <div class="mt-6 flex justify-center gap-3">
                                <a href="{{ route('medicines.index') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-6 py-2.5 rounded-xl text-sm transition">Reset Pencarian</a>
                                <a href="https://wa.me/6281234567890?text=Halo%20Apotek%20Ben%20Waras,%20saya%20mencari%20obat..." target="_blank" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold px-6 py-2.5 rounded-xl text-sm transition">Tanya Apoteker via WhatsApp</a>
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>

            <div class="mt-8">{{ $medicines->links() }}</div>
        </div>
    </div>
</x-app-layout>
