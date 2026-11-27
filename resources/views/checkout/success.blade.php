<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pesanan Berhasil</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-center">
                <h3 class="text-2xl font-bold text-green-600 mb-4">Terima Kasih! Pesanan #{{ $order->id }} Telah Dibuat</h3>
                <p class="text-gray-700 mb-2">Total Pembayaran: <strong>Rp {{ number_format($order->total_price, 0, ',', '.') }}</strong></p>
                <p class="text-gray-700 mb-6">Alamat Tujuan: {{ $order->shipping_address }}</p>
                <a href="{{ route('medicines.index') }}" class="inline-block bg-blue-600 text-white px-6 py-2 rounded font-bold hover:bg-blue-700">Kembali Belanja</a>
            </div>
        </div>
    </div>
</x-app-layout>
