@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<div class="bg-gradient-to-br from-emerald-600 via-emerald-600 to-teal-500 text-white py-16 lg:py-24 px-4 sm:px-6 lg:px-8 shadow-sm">
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
        <div>
            <span class="bg-emerald-700/60 text-emerald-100 text-xs font-semibold px-3 py-1.5 rounded-full uppercase tracking-wider border border-emerald-500/30">Clinical Trust & Modern Wellness</span>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight mt-4 leading-tight">Solusi Kesehatan Terpercaya Untuk Keluarga</h1>
            <p class="mt-4 text-lg text-emerald-50 leading-relaxed">Dapatkan obat asli bersertifikat BPOM, konsultasi apoteker berlisensi SIPA, dan layanan pengantaran cepat langsung ke rumah Anda.</p>
            <div class="mt-8 flex flex-wrap gap-4">
                <a href="{{ route('medicines.index') }}" class="bg-white text-emerald-700 hover:bg-emerald-50 font-semibold px-6 py-3.5 rounded-xl shadow-md transition-all duration-200">Cari Obat & Vitamin</a>
                <a href="{{ route('medicines.index') }}" class="bg-emerald-700/50 hover:bg-emerald-700 text-white border border-emerald-400/40 font-semibold px-6 py-3.5 rounded-xl transition-all duration-200">Tebus Resep Dokter</a>
            </div>
        </div>
        <div class="hidden md:flex justify-center">
            <div class="bg-white/10 backdrop-blur-md p-8 rounded-3xl border border-white/20 shadow-2xl w-full max-w-md text-white">
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-12 h-12 rounded-2xl bg-white/20 flex items-center justify-center text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-lg">Apotek Berizin Resmi</h3>
                        <p class="text-xs text-emerald-100">SIA & Apoteker Standar Kemenkes</p>
                    </div>
                </div>
                <div class="space-y-3 text-sm border-t border-white/10 pt-4">
                    <div class="flex items-center justify-between"><span>Konsultasi Apoteker</span> <span class="font-bold text-emerald-200">Gratis & Online</span></div>
                    <div class="flex items-center justify-between"><span>Jaminan Keaslian Obat</span> <span class="font-bold text-emerald-200">100% Original</span></div>
                    <div class="flex items-center justify-between"><span>Pengiriman Cepat</span> <span class="font-bold text-emerald-200">&lt; 1 Jam Sampai</span></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Kategori Kesehatan Populer -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 my-14">
    <h2 class="text-2xl font-bold text-[#0F172A] mb-6">Kategori Kesehatan Populer</h2>
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-4">
        @foreach(['Vitamin & Imun', 'Flu & Batuk', 'Alat Kesehatan', 'Ibu & Anak', 'P3K & Luka', 'Perawatan Kulit'] as $cat)
            <a href="{{ route('medicines.index', ['category' => $cat]) }}" class="bg-white border border-[#E2E8F0] hover:border-emerald-500 hover:bg-emerald-50/50 p-5 rounded-2xl text-center transition-all duration-200 group shadow-sm">
                <div class="w-12 h-12 mx-auto mb-3 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center group-hover:bg-emerald-600 group-hover:text-white transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                </div>
                <span class="font-semibold text-sm text-[#0F172A]">{{ $cat }}</span>
            </a>
        @endforeach
    </div>
</div>

<!-- Produk Rekomendasi & Promo -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-16">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-[#0F172A]">Rekomendasi Obat & Vitamin</h2>
            <p class="text-sm text-[#475569] mt-0.5">Pilihan terbaik untuk menjaga kesehatan tubuh setiap hari.</p>
        </div>
        <a href="{{ route('medicines.index') }}" class="text-emerald-600 font-semibold hover:underline text-sm">Lihat Semua Katalog →</a>
    </div>
    
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
        @forelse($medicines as $medicine)
            <div class="bg-white border border-[#E2E8F0]/80 rounded-2xl p-4 hover:shadow-lg hover:border-emerald-200 transition-all duration-200 flex flex-col justify-between">
                <div>
                    <div class="bg-gray-100 h-44 rounded-xl mb-4 overflow-hidden flex items-center justify-center">
                        @if($medicine->image)
                            <img src="{{ $medicine->image }}" alt="{{ $medicine->name }}" class="w-full h-full object-cover">
                        @else
                            <span class="text-gray-400 font-medium text-xs">No Image</span>
                        @endif
                    </div>
                    <div class="flex justify-between items-center mb-3">
                        <span class="text-[11px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-700 px-2.5 py-1 rounded-full">{{ $medicine->category }}</span>
                        <span class="w-3 h-3 rounded-full bg-green-600 inline-block" title="Obat Bebas"></span>
                    </div>
                    <h3 class="font-semibold text-[#0F172A] text-base line-clamp-1 mb-1">{{ $medicine->name }}</h3>
                    <p class="text-xs text-[#475569] line-clamp-2 mb-4">{{ $medicine->description }}</p>
                    <p class="font-extrabold text-[#0F172A] text-lg mb-1">Rp {{ number_format($medicine->price, 0, ',', '.') }}</p>
                    <p class="text-xs text-[#94A3B8] mb-4">Stok: {{ $medicine->stock }} tersedia</p>
                </div>
                <div>
                    @auth
                        <form action="{{ route('cart.store', $medicine->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="w-full bg-[#0D9488] hover:bg-[#0F766E] text-white font-medium px-4 py-2.5 rounded-xl shadow-sm transition-all duration-200 text-sm flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                + Keranjang
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="block text-center bg-[#F8FAFC] hover:bg-[#E2E8F0] text-[#0F172A] font-medium py-2.5 rounded-xl text-sm transition">Login untuk Beli</a>
                    @endauth
                </div>
            </div>
        @empty
            <p class="text-gray-500 col-span-4 text-center py-10">Belum ada obat tersedia.</p>
        @endforelse
    </div>
</div>

<!-- Banner Fitur Konsultasi & Resep -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-20">
    <div class="bg-gradient-to-br from-emerald-600 via-emerald-600 to-teal-500 text-white rounded-3xl p-8 sm:p-12 shadow-md flex flex-col md:flex-row items-center justify-between gap-8">
        <div>
            <span class="bg-white/20 text-white text-xs font-semibold px-3 py-1 rounded-full uppercase tracking-wider">Apoteker Siaga</span>
            <h3 class="text-2xl sm:text-3xl font-extrabold mt-3">Butuh Bantuan & Konsultasi Dosis Obat?</h3>
            <p class="mt-2 text-emerald-100 max-w-xl">Konsultasikan keluhan kesehatan Anda langsung dengan apoteker berlisensi SIPA kami secara gratis kapan pun dibutuhkan.</p>
        </div>
        <div>
            <a href="https://wa.me/6281234567890" target="_blank" class="bg-white text-emerald-700 hover:bg-emerald-50 font-bold px-8 py-4 rounded-xl shadow-lg transition-all inline-block whitespace-nowrap">Chat Apoteker Sekarang</a>
        </div>
    </div>
</div>
@endsection


