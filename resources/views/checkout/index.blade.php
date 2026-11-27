<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Checkout Pengiriman</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('checkout.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Alamat Pengiriman:</label>
                        <textarea name="shipping_address" rows="4" class="w-full border-gray-300 rounded-md shadow-sm" required>{{ old('shipping_address') }}</textarea>
                    </div>
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded font-bold hover:bg-blue-700">Buat Pesanan</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
