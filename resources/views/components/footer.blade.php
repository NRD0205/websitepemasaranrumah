<footer class="bg-gray-950 text-gray-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 mb-12">
            <!-- Brand -->
            <div class="lg:col-span-1">
                <a href="{{ route('home') }}" class="flex items-center space-x-3 mb-4">
                    <div class="w-10 h-10 rounded-xl gradient-gold flex items-center justify-center">
                        <i class="fas fa-home text-white"></i>
                    </div>
                    <span class="font-playfair text-xl font-bold text-white">Rumah <span class="text-gold">Impian</span></span>
                </a>
                <p class="text-gray-400 text-sm leading-relaxed mb-6">
                    Platform properti terpercaya untuk menemukan rumah impian Anda di seluruh Indonesia. Kami menghubungkan pembeli dan penjual dengan pengalaman yang mudah dan transparan.
                </p>
                <div class="flex space-x-3">
                    <a href="#" class="w-9 h-9 bg-gray-800 hover:bg-gold rounded-lg flex items-center justify-center text-gray-400 hover:text-white transition-all duration-300">
                        <i class="fab fa-facebook-f text-sm"></i>
                    </a>
                    <a href="#" class="w-9 h-9 bg-gray-800 hover:bg-gold rounded-lg flex items-center justify-center text-gray-400 hover:text-white transition-all duration-300">
                        <i class="fab fa-instagram text-sm"></i>
                    </a>
                    <a href="#" class="w-9 h-9 bg-gray-800 hover:bg-gold rounded-lg flex items-center justify-center text-gray-400 hover:text-white transition-all duration-300">
                        <i class="fab fa-twitter text-sm"></i>
                    </a>
                    <a href="#" class="w-9 h-9 bg-gray-800 hover:bg-gold rounded-lg flex items-center justify-center text-gray-400 hover:text-white transition-all duration-300">
                        <i class="fab fa-youtube text-sm"></i>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h3 class="text-white font-semibold text-lg mb-5 relative">
                    Tautan Cepat
                    <span class="absolute bottom-0 left-0 w-8 h-0.5 bg-gold mt-1 block" style="margin-top:4px;position:relative;display:block;width:2rem;height:2px;background:var(--gold);margin-top:6px;"></span>
                </h3>
                <ul class="space-y-3 text-sm">
                    <li><a href="{{ route('home') }}" class="hover:text-gold transition-colors flex items-center"><i class="fas fa-chevron-right text-xs text-gold mr-2"></i>Beranda</a></li>
                    <li><a href="{{ route('properties.index') }}" class="hover:text-gold transition-colors flex items-center"><i class="fas fa-chevron-right text-xs text-gold mr-2"></i>Daftar Properti</a></li>
                    <li><a href="{{ route('properties.index', ['featured' => 1]) }}" class="hover:text-gold transition-colors flex items-center"><i class="fas fa-chevron-right text-xs text-gold mr-2"></i>Properti Unggulan</a></li>
                    @auth
                    <li><a href="{{ route('wishlist.index') }}" class="hover:text-gold transition-colors flex items-center"><i class="fas fa-chevron-right text-xs text-gold mr-2"></i>Wishlist Saya</a></li>
                    @else
                    <li><a href="{{ route('login') }}" class="hover:text-gold transition-colors flex items-center"><i class="fas fa-chevron-right text-xs text-gold mr-2"></i>Masuk</a></li>
                    <li><a href="{{ route('register') }}" class="hover:text-gold transition-colors flex items-center"><i class="fas fa-chevron-right text-xs text-gold mr-2"></i>Daftar</a></li>
                    @endauth
                </ul>
            </div>

            <!-- Property Types -->
            <div>
                <h3 class="text-white font-semibold text-lg mb-5">Kategori Properti</h3>
                <ul class="space-y-3 text-sm">
                    <li><a href="{{ route('properties.index', ['category' => 'rumah']) }}" class="hover:text-gold transition-colors flex items-center"><i class="fas fa-chevron-right text-xs text-gold mr-2"></i>Rumah</a></li>
                    <li><a href="{{ route('properties.index', ['category' => 'villa']) }}" class="hover:text-gold transition-colors flex items-center"><i class="fas fa-chevron-right text-xs text-gold mr-2"></i>Villa</a></li>
                    <li><a href="{{ route('properties.index', ['category' => 'apartemen']) }}" class="hover:text-gold transition-colors flex items-center"><i class="fas fa-chevron-right text-xs text-gold mr-2"></i>Apartemen</a></li>
                    <li><a href="{{ route('properties.index', ['category' => 'ruko']) }}" class="hover:text-gold transition-colors flex items-center"><i class="fas fa-chevron-right text-xs text-gold mr-2"></i>Ruko</a></li>
                    <li><a href="{{ route('properties.index', ['category' => 'tanah']) }}" class="hover:text-gold transition-colors flex items-center"><i class="fas fa-chevron-right text-xs text-gold mr-2"></i>Tanah</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div>
                <h3 class="text-white font-semibold text-lg mb-5">Hubungi Kami</h3>
                <ul class="space-y-4 text-sm">
                    <li class="flex items-start space-x-3">
                        <div class="w-8 h-8 bg-gray-800 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                            <i class="fas fa-map-marker-alt text-gold text-xs"></i>
                        </div>
                        <span class="text-gray-400">Jl. Sudirman No. 123<br>Jakarta Selatan, 12190</span>
                    </li>
                    <li class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-gray-800 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-phone text-gold text-xs"></i>
                        </div>
                        <a href="tel:+6281234567890" class="text-gray-400 hover:text-gold transition-colors">+62 812-3456-7890</a>
                    </li>
                    <li class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-gray-800 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-envelope text-gold text-xs"></i>
                        </div>
                        <a href="mailto:info@rumahimpian.id" class="text-gray-400 hover:text-gold transition-colors">info@rumahimpian.id</a>
                    </li>
                    <li class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-gray-800 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fab fa-whatsapp text-gold text-xs"></i>
                        </div>
                        <a href="https://wa.me/6281234567890" target="_blank" class="text-gray-400 hover:text-gold transition-colors">WhatsApp</a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row items-center justify-between">
            <p class="text-gray-500 text-sm">
                &copy; {{ date('Y') }} <span class="text-gold font-medium">Rumah Impian</span>. Semua hak cipta dilindungi.
            </p>
            <p class="text-gray-500 text-sm mt-2 md:mt-0">
                Dibuat dengan <i class="fas fa-heart text-red-500 mx-1"></i> untuk Indonesia
            </p>
        </div>
    </div>
</footer>
