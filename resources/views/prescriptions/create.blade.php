<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tebus Resep Dokter</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                @if (session('success'))
                    <p class="mb-4 rounded bg-emerald-100 p-3 text-emerald-700">{{ session('success') }}</p>
                @endif
                <form action="{{ route('prescriptions.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    <div>
                        <label class="block font-medium text-gray-700">Foto atau PDF resep</label>
                        <input type="file" name="image" accept="image/jpeg,image/png,application/pdf" required class="mt-1 block w-full rounded border-gray-300">
                        @error('image') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block font-medium text-gray-700">Catatan</label>
                        <textarea name="notes" rows="4" class="mt-1 block w-full rounded border-gray-300">{{ old('notes') }}</textarea>
                        @error('notes') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <button class="rounded bg-emerald-600 px-5 py-2 font-semibold text-white hover:bg-emerald-700">Kirim Resep</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
