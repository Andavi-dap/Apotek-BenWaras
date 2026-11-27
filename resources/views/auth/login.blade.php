<x-guest-layout>
    <div class="min-h-screen w-full flex items-center justify-center p-4 sm:p-8 lg:p-12">
        <div class="w-full min-h-[calc(100vh-3rem)] lg:min-h-[calc(100vh-6rem)] bg-white shadow-xl rounded-3xl border border-[#E2E8F0] overflow-hidden grid grid-cols-1 lg:grid-cols-2">
            <!-- Left Branding & Illustration Panel -->
            <div class="bg-gradient-to-br from-emerald-600 via-emerald-700 to-teal-700 p-10 text-white flex flex-col justify-between relative overflow-hidden">
                <div class="absolute -right-12 -bottom-12 w-64 h-64 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>
                <div>
                    <a href="/" class="inline-flex items-center gap-2.5 text-white font-extrabold text-xl">
                        <div class="w-10 h-10 rounded-xl bg-white/20 backdrop-blur-md flex items-center justify-center text-white">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        </div>
                        <span>Apotek Ben Waras</span>
                    </a>
                </div>
                <div class="my-12">
                    <span class="bg-white/20 text-emerald-100 text-xs font-semibold px-3.5 py-1.5 rounded-full uppercase tracking-wider">Clinical Trust & Wellness</span>
                    <h1 class="text-3xl sm:text-4xl font-extrabold mt-4 leading-tight">Solusi Kesehatan Terpercaya Anda</h1>
                    <p class="mt-3 text-emerald-100 text-sm leading-relaxed">Kelola pesanan obat, konsultasi apoteker berlisensi SIPA, dan tebus resep dokter dengan lebih cepat dan aman.</p>
                </div>
                <div class="text-xs text-emerald-200">
                    &copy; 2026 PT Apotek Ben Waras Indonesia. Resmi & Terverifikasi BPOM.
                </div>
            </div>

            <!-- Right Form Panel -->
            <div class="p-8 sm:p-12 flex flex-col justify-center bg-white">
                <div class="mb-8">
                    <h2 class="text-2xl font-extrabold text-[#0F172A]">Selamat Datang Kembali</h2>
                    <p class="text-sm text-[#475569] mt-1">Silakan masuk menggunakan akun terdaftar Anda.</p>
                </div>

                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="block text-xs font-bold uppercase tracking-wider text-[#475569] mb-1.5">Email Pasien</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/></svg>
                            </span>
                            <input id="email" class="w-full pl-11 pr-4 py-3.5 rounded-xl border border-[#E2E8F0] focus:border-[#0D9488] focus:ring-2 focus:ring-[#0D9488]/20 text-sm transition" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="nama@email.com" />
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-1" />
                    </div>

                    <div>
                        <div class="flex justify-between items-center mb-1.5">
                            <label for="password" class="block text-xs font-bold uppercase tracking-wider text-[#475569]">Password</label>
                            @if (Route::has('password.request'))
                                <a class="text-xs text-[#0D9488] hover:underline font-semibold" href="{{ route('password.request') }}">
                                    Lupa password?
                                </a>
                            @endif
                        </div>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            </span>
                            <input id="password" class="w-full pl-11 pr-4 py-3.5 rounded-xl border border-[#E2E8F0] focus:border-[#0D9488] focus:ring-2 focus:ring-[#0D9488]/20 text-sm transition" type="password" name="password" required autocomplete="current-password" placeholder="••••••••" />
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-1" />
                    </div>

                    <div class="flex items-center">
                        <label for="remember_me" class="inline-flex items-center cursor-pointer">
                            <input id="remember_me" type="checkbox" class="rounded border-[#E2E8F0] text-[#0D9488] shadow-sm focus:ring-[#0D9488] w-4 h-4" name="remember">
                            <span class="ms-2 text-sm text-[#475569]">Ingat perangkat ini</span>
                        </label>
                    </div>

                    <div>
                        <button type="submit" class="w-full bg-[#0D9488] hover:bg-[#0F766E] text-white font-bold py-4 rounded-xl shadow-md transition transform hover:-translate-y-0.5 text-sm tracking-wide">
                            Masuk ke Akun
                        </button>
                    </div>

                    <div class="text-center mt-6 pt-4 border-t border-[#E2E8F0]">
                        <p class="text-sm text-[#475569]">Belum punya akun? <a href="{{ route('register') }}" class="text-[#0D9488] font-bold hover:underline">Daftar sekarang gratis</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
