<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-semibold text-emerald-600">Prescription Verification</p>
                <h2 class="text-2xl font-extrabold text-[#0F172A]">Verifikasi Resep Dokter</h2>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold text-slate-500 transition hover:text-emerald-600">← Dashboard</a>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#F8FAFC] py-10">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-extrabold text-[#0F172A]">Daftar Resep Pasien</h1>
                    <p class="mt-1 text-sm text-[#64748B]">Periksa foto resep yang diunggah dan berikan status verifikasi.</p>
                </div>
            </div>

            @if(session('success'))
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-semibold text-emerald-700 shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="space-y-4">
                @forelse($prescriptions as $prescription)
                    <article class="overflow-hidden rounded-2xl border border-[#E2E8F0] bg-white shadow-sm transition hover:shadow-md">
                        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 bg-slate-50/80 px-6 py-4">
                            <div>
                                <span class="text-xs font-bold uppercase tracking-wider text-emerald-600">Pasien</span>
                                <h3 class="text-base font-extrabold text-slate-900">{{ $prescription->user->name }}</h3>
                                <p class="text-xs text-slate-500">{{ $prescription->user->email }} · {{ $prescription->created_at->format('d M Y, H:i') }} WIB</p>
                            </div>
                            <span class="rounded-full bg-emerald-100 px-3.5 py-1.5 text-xs font-extrabold uppercase tracking-wide text-emerald-800 shadow-sm">
                                {{ $prescription->status }}
                            </span>
                        </div>

                        <div class="p-6 space-y-5">
                            <div class="grid gap-6 sm:grid-cols-2 items-center">
                                <div>
                                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">Catatan Pasien</span>
                                    <p class="text-sm font-medium text-slate-700 leading-relaxed bg-slate-50 p-4 rounded-xl border border-slate-100">{{ $prescription->notes ?: 'Tidak ada catatan khusus dari pasien.' }}</p>
                                </div>
                                <div>
                                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">File Lampiran</span>
                                    <a target="_blank" href="{{ asset('storage/'.$prescription->image_path) }}" class="inline-flex items-center gap-2 rounded-xl bg-emerald-50 px-4 py-3 text-sm font-bold text-emerald-700 transition hover:bg-emerald-100">
                                        🔗 Buka File Resep / Gambar
                                    </a>
                                </div>
                            </div>

                            @if($prescription->status === 'approved')<form method="POST" action="{{ route('admin.prescriptions.bill', $prescription) }}" class="mb-3"><button class="rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-blue-700">Buat Tagihan dari Resep</button></form>@endif
                            <form method="POST" action="{{ route('admin.prescriptions.update', $prescription) }}" class="flex flex-wrap items-center justify-between gap-4 border-t border-slate-100 pt-4">
                                @csrf
                                @method('PATCH')
                                <div class="flex items-center gap-3">
                                    <label class="text-xs font-bold uppercase tracking-wider text-slate-500">Status Resep:</label>
                                    <select name="status" class="rounded-xl border-slate-200 bg-slate-50 px-4 py-2 text-sm font-bold text-slate-700 shadow-sm focus:border-emerald-500 focus:ring-emerald-500/20">
                                        @foreach(['pending', 'approved', 'rejected', 'contacted'] as $status)
                                            <option value="{{ $status }}" @selected($prescription->status === $status)>{{ ucfirst($status) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <button type="submit" class="rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-700">Simpan Status</button>
                            </form>
                        </div>
                    </article>
                @empty
                    <div class="rounded-2xl border border-[#E2E8F0] bg-white p-12 text-center shadow-sm">
                        <h3 class="text-lg font-extrabold text-slate-800">Belum ada resep diunggah</h3>
                        <p class="mt-2 text-sm text-slate-500">Resep dokter dari pasien akan muncul di sini.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-6">{{ $prescriptions->links() }}</div>
        </div>
    </div>
</x-app-layout>
