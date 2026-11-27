<x-app-layout>
    <div class="py-10 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h1 class="text-3xl font-extrabold text-gray-900 mb-8">Keranjang Belanja</h1>

            @if($cart->isEmpty())
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
                    <p class="text-gray-500 text-lg">Keranjang belanja Anda masih kosong.</p>
                    <a href="{{ route('medicines.index') }}" class="mt-6 inline-block bg-emerald-600 text-white font-semibold px-6 py-3 rounded-xl hover:bg-emerald-700 transition">Mulai Belanja</a>
                </div>
            @else
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50 border-b border-gray-100 text-xs uppercase text-gray-500 font-semibold">
                                    <th class="py-4 px-6">Produk</th>
                                    <th class="py-4 px-6">Harga</th>
                                    <th class="py-4 px-6">Jumlah</th>
                                    <th class="py-4 px-6">Subtotal</th>
                                    <th class="py-4 px-6">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($cart as $id => $quantity)
                                    @php $med = $medicines[$id] ?? null; @endphp
                                    @if($med)
                                        <tr class="hover:bg-gray-50/50">
                                            <td class="py-4 px-6 font-semibold text-gray-900">{{ $med->name }}</td>
                                            <td class="py-4 px-6 text-gray-600">Rp {{ number_format($med->price, 0, ',', '.') }}</td>
                                            <td class="py-4 px-6 text-gray-600">{{ $quantity }}</td>
                                            <td class="py-4 px-6 font-bold text-emerald-600">Rp {{ number_format($quantity * $med->price, 0, ',', '.') }}</td>
                                            <td class="py-4 px-6">
                                                <form action="{{ route('cart.destroy', $med) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-500 hover:text-red-700 font-medium text-sm">Hapus</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 h-fit">
                        <h3 class="font-bold text-lg text-gray-900 mb-4">Ringkasan Belanja</h3>
                        <div class="flex justify-between mb-4 pb-4 border-b border-gray-100">
                            <span class="text-gray-600">Total Pembayaran</span>
                            <span class="font-extrabold text-xl text-emerald-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        <form action="{{ route('checkout.store') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full bg-emerald-600 text-white font-bold py-3.5 rounded-xl shadow hover:bg-emerald-700 transition">Checkout Sekarang</button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
