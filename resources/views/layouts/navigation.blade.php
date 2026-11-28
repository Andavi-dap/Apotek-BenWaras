<nav x-data="{ open: false }" class="bg-white/90 backdrop-blur-md border-b border-[#E2E8F0] sticky top-0 z-50 shadow-sm">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">
            <div class="flex items-center gap-8">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ url('/') }}" class="font-extrabold text-2xl text-[#0F172A] flex items-center gap-2.5">
                        <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-emerald-600 to-teal-500 flex items-center justify-center text-white shadow-md">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        </div>
                        <span>Ben Waras</span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-1 sm:flex items-center">
                    @if(Auth::user()?->is_admin)
                        <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')" class="px-4 py-2 rounded-xl text-sm font-semibold transition">
                            Dashboard Admin
                        </x-nav-link>
                        <x-nav-link :href="route('admin.orders.index')" :active="request()->routeIs('admin.orders.index')" class="px-4 py-2 rounded-xl text-sm font-semibold transition">
                            Kelola Pesanan
                        </x-nav-link>
                        <x-nav-link :href="route('admin.prescriptions.index')" :active="request()->routeIs('admin.prescriptions.index')" class="px-4 py-2 rounded-xl text-sm font-semibold transition">
                            Verifikasi Resep
                        </x-nav-link>
                        <x-nav-link :href="route('admin.medicines.index')" :active="request()->routeIs('admin.medicines.index')" class="px-4 py-2 rounded-xl text-sm font-semibold transition">
                            Katalog & Stok
                        </x-nav-link>
                        <x-nav-link :href="route('admin.customers.index')" :active="request()->routeIs('admin.customers.index')" class="px-4 py-2 rounded-xl text-sm font-semibold transition">
                            Pelanggan
                        </x-nav-link>
                    @else
                        <x-nav-link :href="url('/')" :active="request()->is('/')" class="px-4 py-2 rounded-xl text-sm font-semibold transition">
                            Beranda
                        </x-nav-link>
                        <x-nav-link :href="route('medicines.index')" :active="request()->routeIs('medicines.index')" class="px-4 py-2 rounded-xl text-sm font-semibold transition">
                            Katalog Obat
                        </x-nav-link>
                        @auth
                            <x-nav-link :href="route('cart.index')" :active="request()->routeIs('cart.index')" class="px-4 py-2 rounded-xl text-sm font-semibold transition relative">
                                Keranjang
                                @php $cartCount = count(session('cart', [])); @endphp
                                @if($cartCount > 0)
                                    <span class="absolute -top-1 -right-1 bg-red-500 text-white text-[10px] font-bold w-5 h-5 rounded-full flex items-center justify-center shadow">
                                        {{ $cartCount }}
                                    </span>
                                @endif
                            </x-nav-link>
                            <x-nav-link :href="route('orders.index')" :active="request()->routeIs('orders.index')" class="px-4 py-2 rounded-xl text-sm font-semibold transition">
                                Riwayat Pesanan
                            </x-nav-link>
                        @endauth
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6 gap-3">
                @auth
                    <a href="https://wa.me/6281234567890" target="_blank" class="hidden lg:flex items-center gap-2 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 px-4 py-2 rounded-xl text-xs font-bold transition">
                        <svg class="w-4 h-4 text-emerald-600" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                        <span>Tanya Apoteker</span>
                    </a>

                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3.5 py-2 border border-[#E2E8F0] text-sm leading-4 font-semibold rounded-xl text-[#0F172A] bg-white hover:bg-gray-50 focus:outline-none transition ease-in-out duration-150 shadow-sm">
                                <div>{{ Auth::user()->name ?? 'User' }}</div>

                                <div class="ms-1.5">
                                    <svg class="fill-current h-4 w-4 text-gray-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            @if(Auth::user()?->is_admin)
                                <x-dropdown-link :href="route('admin.dashboard')">
                                    {{ __('Dashboard Admin') }}
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('admin.orders.index')">
                                    {{ __('Pesanan Pasien') }}
                                </x-dropdown-link>
                            @endif
                            @if(!Auth::user()?->is_admin)
                                <x-dropdown-link :href="route('dashboard')">
                                    {{ __('Dashboard Pasien') }}
                                </x-dropdown-link>
                            @endif
                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Profil Akun') }}
                            </x-dropdown-link>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault();
                                                    this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-semibold text-[#0F172A] hover:text-emerald-600 px-4 py-2.5">Masuk</a>
                    <a href="{{ route('register') }}" class="text-sm font-semibold text-white bg-emerald-600 hover:bg-emerald-700 px-5 py-2.5 rounded-xl shadow-sm transition">Daftar Akun</a>
                @endauth
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-white border-b border-[#E2E8F0]">
        <div class="pt-2 pb-3 space-y-1 px-4">
            @if(Auth::user()?->is_admin)
                <x-responsive-nav-link :href="route('admin.dashboard')">Dashboard Admin</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.orders.index')">Kelola Pesanan</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.prescriptions.index')">Verifikasi Resep</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.medicines.index')">Katalog & Stok</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.customers.index')">Pelanggan</x-responsive-nav-link>
            @else
                <x-responsive-nav-link :href="url('/')" :active="request()->is('/')">Beranda</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('medicines.index')" :active="request()->routeIs('medicines.index')">Katalog Obat</x-responsive-nav-link>
                @auth
                    <x-responsive-nav-link :href="route('cart.index')" :active="request()->routeIs('cart.index')">Keranjang Belanja</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('orders.index')" :active="request()->routeIs('orders.index')">Riwayat Pesanan</x-responsive-nav-link>
                @endauth
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-4 border-t border-[#E2E8F0] px-4">
            @auth
                <div class="mb-3">
                    <div class="font-bold text-base text-[#0F172A]">{{ Auth::user()->name ?? 'User' }}</div>
                    <div class="text-xs text-[#475569]">{{ Auth::user()->email ?? '' }}</div>
                </div>

                <div class="space-y-1">
                    <x-responsive-nav-link :href="route('dashboard')">
                        {{ __('Dashboard') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('profile.edit')">
                        {{ __('Profil') }}
                    </x-responsive-nav-link>

                    <!-- Authentication -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <x-responsive-nav-link :href="route('logout')"
                                onclick="event.preventDefault();
                                            this.closest('form').submit();">
                            {{ __('Log Out') }}
                        </x-responsive-nav-link>
                    </form>
                </div>
            @else
                <div class="space-y-2">
                    <a href="{{ route('login') }}" class="block w-full text-center px-4 py-2.5 border border-emerald-600 text-emerald-600 rounded-xl font-semibold text-sm">Masuk</a>
                    <a href="{{ route('register') }}" class="block w-full text-center px-4 py-2.5 bg-emerald-600 text-white rounded-xl font-semibold text-sm">Daftar</a>
                </div>
            @endauth
        </div>
    </div>
</nav>