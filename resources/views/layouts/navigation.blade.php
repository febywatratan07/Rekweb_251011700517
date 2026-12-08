<nav class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <!-- BAGIAN KIRI: Logo dan Menu Navigasi -->
            <div class="flex items-center">
                
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <span class="text-xl font-bold text-gray-700">
                            Laravel
                        </span>
                    </a>
                </div>

                <div class="hidden space-x-8 sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        Dashboard
                    </x-nav-link>

                    <x-nav-link :href="route('mahasiswa.index')" :active="request()->routeIs('mahasiswa.*')">
                        Mahasiswa
                    </x-nav-link>

                    <x-nav-link :href="route('products.index')" :active="request()->routeIs('products.*')">
                        Product
                    </x-nav-link>
                </div>
            </div>

            <!-- BAGIAN KANAN: Info User & Logout / Login -->
            <div class="hidden sm:flex sm:items-center sm:ms-6 space-x-4">
                
                @if(Auth::check())
                    <!-- TAMPILAN JIKA SUDAH LOGIN (Admin / User biasa) -->
                    <span class="text-gray-500 text-sm">
                        {{ ucfirst(Auth::user()->role) }} 
                        <span class="uppercase font-semibold ml-1">{{ Auth::user()->name }} </span>
                    </span>
                    
                    <!-- Tombol Logout -->
                    <form method="POST" action="{{ route('logout') }}" style="margin: 0; margin-left: 20px;">
                        @csrf
                        <button type="submit" class="text-black-500 hover:text-black-700 text-sm font-medium">
                            Logout
                        </button>
                    </form>
                @else
                    <!-- TAMPILAN JIKA BELUM LOGIN (Guest Sungguhan) -->
                    <span class="text-gray-500 text-sm">
                        Guest <span class="uppercase font-semibold ml-1">GUEST</span>
                    </span>
                    
                    <!-- Tombol Login -->
                    <a href="{{ route('login') }}" style="margin-left: 20px;" class="text-black-500 hover:text-black-700 text-sm font-medium">
                        Login
                    </a>
                @endif
                
            </div>

        </div>
    </div>
</nav>