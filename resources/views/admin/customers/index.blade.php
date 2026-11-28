<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-semibold text-emerald-600">Customer Management</p>
                <h2 class="text-2xl font-extrabold text-[#0F172A]">Daftar Pelanggan</h2>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold text-slate-500 transition hover:text-emerald-600">← Dashboard</a>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#F8FAFC] py-10">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div><h1 class="text-2xl font-extrabold text-[#0F172A]">Pasien Terdaftar</h1><p class="mt-1 text-sm text-[#64748B]">Lihat informasi akun dan aktivitas pemesanan pasien.</p></div>
            <div class="overflow-hidden rounded-2xl border border-[#E2E8F0] bg-white shadow-sm"><div class="overflow-x-auto"><table class="w-full text-left"><thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500"><tr><th class="px-6 py-4">Pasien</th><th class="px-6 py-4">Email</th><th class="px-6 py-4">Total Pesanan</th><th class="px-6 py-4">Bergabung</th></tr></thead><tbody class="divide-y divide-slate-100">@forelse($customers as $customer)<tr class="transition hover:bg-emerald-50/30"><td class="px-6 py-4"><div class="flex items-center gap-3"><div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 font-extrabold text-emerald-600">{{ strtoupper(substr($customer->name, 0, 1)) }}</div><span class="font-bold text-slate-800">{{ $customer->name }}</span></div></td><td class="px-6 py-4 text-sm text-slate-600">{{ $customer->email }}</td><td class="px-6 py-4"><span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-blue-600">{{ $customer->orders_count }} pesanan</span></td><td class="px-6 py-4 text-sm text-slate-500">{{ $customer->created_at->format('d M Y') }}</td></tr>@empty<tr><td colspan="4" class="p-12 text-center text-sm text-slate-500">Belum ada pelanggan terdaftar.</td></tr>@endforelse</tbody></table></div><div class="border-t border-slate-100 p-5">{{ $customers->links() }}</div></div>
        </div>
    </div>
</x-app-layout>
