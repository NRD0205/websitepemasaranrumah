<nav class="fixed top-0 left-0 right-0 z-50 transition-all duration-300" 
     x-data="{ open: false, scrolled: false }"
     @scroll.window="scrolled = window.scrollY > 50"
     :class="scrolled ? 'bg-white/95 dark:bg-gray-900/95 backdrop-blur-md shadow-lg' : 'bg-transparent'">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center space-x-3 group">
                <div class="w-10 h-10 rounded-xl gradient-gold flex items-center justify-center shadow-lg group-hover:scale-105 transition-transform">
                    <i class="fas fa-home text-white text-lg"></i>
                </div>
                <span class="font-playfair text-xl font-bold" :class="scrolled ? 'text-gray-900 dark:text-white' : 'text-white'">
                    Rumah <span class="text-gold">Impian</span>
                </span>
            </a>

            <!-- Desktop Navigation -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('home') }}" 
                   class="nav-link font-medium transition-colors {{ request()->routeIs('home') ? 'text-gold active' : '' }}"
                   :class="scrolled ? 'text-gray-700 dark:text-gray-300 hover:text-gold' : 'text-white hover:text-gold'">
                    Beranda
                </a>
                <a href="{{ route('properties.index') }}" 
                   class="nav-link font-medium transition-colors {{ request()->routeIs('properties.*') ? 'text-gold active' : '' }}"
                   :class="scrolled ? 'text-gray-700 dark:text-gray-300 hover:text-gold' : 'text-white hover:text-gold'">
                    Properti
                </a>
                @auth
                <a href="{{ route('wishlist.index') }}" 
                   class="nav-link font-medium transition-colors {{ request()->routeIs('wishlist.*') ? 'text-gold active' : '' }}"
                   :class="scrolled ? 'text-gray-700 dark:text-gray-300 hover:text-gold' : 'text-white hover:text-gold'">
                    <i class="fas fa-heart mr-1"></i> Wishlist
                </a>
                @endauth
            </div>

            <!-- Right Actions -->
            <div class="hidden md:flex items-center space-x-3">
                <!-- Dark Mode Toggle -->
                <button @click="$store.darkMode.toggle()" 
                        class="p-2 rounded-lg transition-colors"
                        :class="scrolled ? 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' : 'text-white hover:bg-white/10'"
                        x-data="">
                    <i class="fas" :class="$store.darkMode.on ? 'fa-sun' : 'fa-moon'"></i>
                </button>

                @auth
                <div class="relative" x-data="{ userOpen: false }">
                    <button @click="userOpen = !userOpen" 
                            class="flex items-center space-x-2 px-4 py-2 rounded-xl font-medium transition-all"
                            :class="scrolled ? 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' : 'text-white hover:bg-white/10'">
                        <div class="w-8 h-8 rounded-full bg-gold flex items-center justify-center text-white text-sm font-bold">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <span class="hidden lg:block">{{ auth()->user()->name }}</span>
                        <i class="fas fa-chevron-down text-xs"></i>
                    </button>
                    <div x-show="userOpen" @click.outside="userOpen = false"
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         class="absolute right-0 mt-2 w-48 bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 overflow-hidden">
                        <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-3 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                            <i class="fas fa-user w-5 mr-2 text-gold"></i> Profil Saya
                        </a>
                        <a href="{{ route('wishlist.index') }}" class="flex items-center px-4 py-3 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                            <i class="fas fa-heart w-5 mr-2 text-gold"></i> Wishlist
                        </a>
                        @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                            <i class="fas fa-cog w-5 mr-2 text-gold"></i> Admin Panel
                        </a>
                        @endif
                        <div class="border-t border-gray-100 dark:border-gray-700"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full flex items-center px-4 py-3 text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                                <i class="fas fa-sign-out-alt w-5 mr-2"></i> Keluar
                            </button>
                        </form>
                    </div>
                </div>
                @else
                <a href="{{ route('login') }}" 
                   class="font-medium px-4 py-2 rounded-xl transition-all"
                   :class="scrolled ? 'text-gray-700 dark:text-gray-300 hover:text-gold' : 'text-white hover:text-white/80'">
                    Masuk
                </a>
                <a href="{{ route('register') }}" 
                   class="gradient-gold text-white font-semibold px-5 py-2 rounded-xl hover:opacity-90 transition-all shadow-md hover:shadow-lg hover:scale-105">
                    Daftar
                </a>
                @endauth
            </div>

            <!-- Mobile Menu Button -->
            <button @click="open = !open" 
                    class="md:hidden p-2 rounded-lg transition-colors"
                    :class="scrolled ? 'text-gray-700 dark:text-gray-300' : 'text-white'">
                <i class="fas text-xl" :class="open ? 'fa-times' : 'fa-bars'"></i>
            </button>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-show="open" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         class="md:hidden bg-white dark:bg-gray-900 border-t border-gray-100 dark:border-gray-800 shadow-xl">
        <div class="px-4 py-4 space-y-1">
            <a href="{{ route('home') }}" class="flex items-center px-4 py-3 rounded-xl font-medium text-gray-700 dark:text-gray-300 hover:bg-gold/10 hover:text-gold transition-colors">
                <i class="fas fa-home w-5 mr-3 text-gold"></i> Beranda
            </a>
            <a href="{{ route('properties.index') }}" class="flex items-center px-4 py-3 rounded-xl font-medium text-gray-700 dark:text-gray-300 hover:bg-gold/10 hover:text-gold transition-colors">
                <i class="fas fa-building w-5 mr-3 text-gold"></i> Properti
            </a>
            @auth
            <a href="{{ route('wishlist.index') }}" class="flex items-center px-4 py-3 rounded-xl font-medium text-gray-700 dark:text-gray-300 hover:bg-gold/10 hover:text-gold transition-colors">
                <i class="fas fa-heart w-5 mr-3 text-gold"></i> Wishlist
            </a>
            <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-3 rounded-xl font-medium text-gray-700 dark:text-gray-300 hover:bg-gold/10 hover:text-gold transition-colors">
                <i class="fas fa-user w-5 mr-3 text-gold"></i> Profil Saya
            </a>
            @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 rounded-xl font-medium text-gray-700 dark:text-gray-300 hover:bg-gold/10 hover:text-gold transition-colors">
                <i class="fas fa-cog w-5 mr-3 text-gold"></i> Admin Panel
            </a>
            @endif
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center px-4 py-3 rounded-xl font-medium text-red-600 hover:bg-red-50 transition-colors">
                    <i class="fas fa-sign-out-alt w-5 mr-3"></i> Keluar
                </button>
            </form>
            @else
            <div class="pt-2 flex flex-col space-y-2">
                <a href="{{ route('login') }}" class="px-4 py-3 rounded-xl font-medium text-center text-gray-700 dark:text-gray-300 border border-gray-200 dark:border-gray-700 hover:border-gold hover:text-gold transition-colors">Masuk</a>
                <a href="{{ route('register') }}" class="px-4 py-3 rounded-xl font-semibold text-center gradient-gold text-white hover:opacity-90 transition-all">Daftar</a>
            </div>
            @endauth
        </div>
    </div>
</nav>
