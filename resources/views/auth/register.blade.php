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
                    <span class="bg-white/20 text-emerald-100 text-xs font-semibold px-3.5 py-1.5 rounded-full uppercase tracking-wider">Bergabung Bersama Kami</span>
                    <h3 class="text-3xl sm:text-4xl font-extrabold mt-4 leading-tight">Mulai Perjalanan Sehat Anda Hari Ini</h3>
                    <p class="mt-3 text-emerald-100 text-sm leading-relaxed">Nikmati kemudahan tebus resep digital, beli obat terpercaya, dan riwayat kesehatan yang terintegrasi.</p>
                </div>
                <div class="text-xs text-emerald-200">
                    &copy; 2026 PT Apotek Ben Waras Indonesia. Resmi & Terverifikasi BPOM.
                </div>
            </div>

            <!-- Right Form Panel -->
            <div class="p-8 sm:p-12 flex flex-col justify-center bg-white">
                <div class="mb-6">
                    <h2 class="text-2xl font-extrabold text-[#0F172A]">Buat Akun Baru</h2>
                    <p class="text-sm text-[#475569] mt-1">Lengkapi data diri untuk mendaftar sebagai pasien.</p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="block text-xs font-bold uppercase tracking-wider text-[#475569] mb-1">Nama Lengkap</label>
                        <input id="name" class="w-full px-4 py-3 rounded-xl border border-[#E2E8F0] focus:border-[#0D9488] focus:ring-2 focus:ring-[#0D9488]/20 text-sm transition" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Nama Sesuai KTP" />
                        <x-input-error :messages="$errors->get('name')" class="mt-1" />
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-bold uppercase tracking-wider text-[#475569] mb-1">Email Pasien</label>
                        <input id="email" class="w-full px-4 py-3 rounded-xl border border-[#E2E8F0] focus:border-[#0D9488] focus:ring-2 focus:ring-[#0D9488]/20 text-sm transition" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="nama@email.com" />
                        <x-input-error :messages="$errors->get('email')" class="mt-1" />
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-bold uppercase tracking-wider text-[#475569] mb-1">Password</label>
                        <input id="password" class="w-full px-4 py-3 rounded-xl border border-[#E2E8F0] focus:border-[#0D9488] focus:ring-2 focus:ring-[#0D9488]/20 text-sm transition" type="password" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter" />
                        <x-input-error :messages="$errors->get('password')" class="mt-1" />
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-[#475569] mb-1">Konfirmasi Password</label>
                        <input id="password_confirmation" class="w-full px-4 py-3 rounded-xl border border-[#E2E8F0] focus:border-[#0D9488] focus:ring-2 focus:ring-[#0D9488]/20 text-sm transition" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi password" />
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full bg-[#0D9488] hover:bg-[#0F766E] text-white font-bold py-3.5 rounded-xl shadow-md transition transform hover:-translate-y-0.5 text-sm tracking-wide">
                            Daftar Akun Sekarang
                        </button>
                    </div>

                    <div class="text-center mt-5 pt-4 border-t border-[#E2E8F0]">
                        <p class="text-sm text-[#475569]">Sudah punya akun? <a href="{{ route('login') }}" class="text-[#0D9488] font-bold hover:underline">Masuk disini</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
