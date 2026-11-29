<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta property="og:title" content="{{ $ogTitle ?? config('app.name', 'Apotek Ben Waras') }}">
        <meta property="og:description" content="{{ $ogDescription ?? 'Apotek terpercaya dengan obat asli, konsultasi apoteker, dan layanan pengiriman.' }}">
        <meta property="og:image" content="{{ $ogImage ?? asset('images/og-apotek.jpg') }}">
        <meta property="og:type" content="website">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta name="twitter:card" content="summary_large_image">

        <title>{{ $ogTitle ?? config('app.name', 'Apotek Ben Waras') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:wght@400;500;600;700;800&family=inter:wght@400;500;600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            body { font-family: 'Plus Jakarta Sans', 'Inter', sans-serif; }
            .admin-ui, .admin-ui button, .admin-ui input, .admin-ui select, .admin-ui textarea { font-family: 'Plus Jakarta Sans', 'Inter', sans-serif; }
        </style>
    </head>
    <body class="font-sans antialiased bg-[#F8FAFC] text-[#0F172A] selection:bg-[#0D9488] selection:text-white">
        @if(!Auth::user()?->is_admin)
        <!-- Top Emergency & Info Bar -->
        <div class="bg-[#0F766E] text-white text-xs py-2 px-4 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto flex justify-between items-center">
                <div class="flex items-center gap-4">
                    <span class="flex items-center gap-1.5 font-medium"><span class="w-2 h-2 rounded-full bg-[#CCFBF1] animate-pulse"></span> Layanan Konsultasi & Pesan 24 Jam</span>
                    <span class="hidden md:inline text-teal-200">|</span>
                    <span class="hidden md:inline text-teal-100">SIA: 503/123/APOTEK/2026 • 100% Obat Asli BPOM</span>
                </div>
                <div class="font-semibold text-teal-100">
                    Hotline Darurat: 0812-3456-7890
                </div>
            </div>
        </div>
        @endif

        <div class="min-h-screen flex flex-col justify-between pb-16 md:pb-0">
            <div>
                @include('layouts.navigation')

                <!-- Page Heading -->
                @isset($header)
                    <header class="bg-white border-b border-[#E2E8F0] shadow-sm">
                        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <!-- Page Content -->
                <main class="{{ Auth::user()?->is_admin ? 'admin-ui' : '' }}">
                    @isset($slot)
                        {{ $slot }}
                    @endisset
                    @yield('content')
                </main>
            </div>

            @if(!Auth::user()?->is_admin)
            <!-- Footer Informatif -->
            <footer class="bg-white border-t border-[#E2E8F0] mt-16 text-[#475569] text-sm">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                        <div>
                            <h3 class="font-extrabold text-[#0F172A] text-lg mb-3 flex items-center gap-2">
                                <div class="w-8 h-8 rounded-xl bg-[#0D9488] flex items-center justify-center text-white">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                                </div>
                                Apotek Ben Waras
                            </h3>
                            <p class="text-[#475569] leading-relaxed">Mitra kesehatan terpercaya Anda. Menyediakan obat lengkap, vitamin, alat kesehatan resmi dengan apoteker berlisensi SIPA.</p>
                        </div>
                        <div>
                            <h4 class="font-bold text-[#0F172A] mb-3">Kategori Populer</h4>
                            <ul class="space-y-2">
                                <li><a href="{{ route('medicines.index') }}" class="hover:text-[#0D9488]">Vitamin & Imun</a></li>
                                <li><a href="{{ route('medicines.index') }}" class="hover:text-[#0D9488]">Flu & Batuk</a></li>
                                <li><a href="{{ route('medicines.index') }}" class="hover:text-[#0D9488]">Alat Kesehatan</a></li>
                                <li><a href="{{ route('medicines.index') }}" class="hover:text-[#0D9488]">Ibu & Anak</a></li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="font-bold text-[#0F172A] mb-3">Layanan Pasien</h4>
                            <ul class="space-y-2">
                                <li><a href="{{ route('medicines.index') }}" class="hover:text-[#0D9488]">Tebus Resep Dokter</a></li>
                                <li><a href="https://wa.me/6281234567890" target="_blank" class="hover:text-[#0D9488]">Konsultasi Apoteker</a></li>
                                <li><a href="{{ route('orders.index') }}" class="hover:text-[#0D9488]">Lacak Pengiriman</a></li>
                                <li><a href="#" class="hover:text-[#0D9488]">Kebijakan Privasi</a></li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="font-bold text-[#0F172A] mb-3">Kontak & Lokasi</h4>
                            <p class="mb-2">Jl. Kesehatan Raya No. 128, Kota Sejahtera</p>
                            <p class="mb-2">Email: layanan@benwaras.com</p>
                            <p class="font-semibold text-[#0D9488]">WhatsApp: 0812-3456-7890</p>
                        </div>
                    </div>
                    <div class="border-t border-[#E2E8F0] pt-6 text-center text-xs text-[#94A3B8]">
                        &copy; 2026 PT Apotek Ben Waras Indonesia. Seluruh hak cipta dilindungi. Tersertifikasi BPOM & PSE Kominfo.
                    </div>
                </div>
            </footer>

            @endif

            @if(!Auth::user()?->is_admin)
            <!-- Mobile Bottom Navigation Bar (Design.md requirement) -->
            <div class="md:hidden fixed bottom-0 left-0 right-0 bg-white border-t border-[#E2E8F0] py-2 px-6 flex justify-between items-center z-50 shadow-lg">
                <a href="{{ url('/') }}" class="flex flex-col items-center text-xs font-semibold {{ request()->is('/') ? 'text-[#0D9488]' : 'text-[#475569]' }}">
                    <svg class="w-6 h-6 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    Beranda
                </a>
                <a href="{{ route('medicines.index') }}" class="flex flex-col items-center text-xs font-semibold {{ request()->routeIs('medicines.index') ? 'text-[#0D9488]' : 'text-[#475569]' }}">
                    <svg class="w-6 h-6 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    Katalog
                </a>
                <a href="{{ route('medicines.index') }}" class="relative -top-3 bg-[#0D9488] text-white p-3.5 rounded-full shadow-lg flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                </a>
                <a href="{{ route('cart.index') }}" class="flex flex-col items-center text-xs font-semibold {{ request()->routeIs('cart.index') ? 'text-[#0D9488]' : 'text-[#475569]' }}">
                    <svg class="w-6 h-6 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    Keranjang
                </a>
                <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="flex flex-col items-center text-xs font-semibold {{ request()->routeIs('dashboard') ? 'text-[#0D9488]' : 'text-[#475569]' }}">
                    <svg class="w-6 h-6 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    Akun
                </a>
            </div>
            @endif
        </div>
    </body>
</html>
