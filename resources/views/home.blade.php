<x-app-layout>
    <x-slot name="title">Temukan Rumah Impian Anda</x-slot>

    {{-- HERO SECTION --}}
    <section class="relative min-h-screen flex items-center justify-center overflow-hidden">
        <div class="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1920&q=85" 
                 alt="Hero Background" 
                 class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/60 to-black/40"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-20 pb-16">
            <div class="max-w-3xl">
                <div class="inline-flex items-center bg-gold/20 backdrop-blur-sm border border-gold/30 text-gold px-4 py-2 rounded-full text-sm font-medium mb-6 animate-fadeIn">
                    <i class="fas fa-star mr-2 text-xs"></i>
                    Platform Properti #1 di Indonesia
                </div>

                <h1 class="font-playfair text-5xl md:text-6xl lg:text-7xl font-bold text-white leading-tight mb-6 animate-slideUp">
                    Temukan <span class="text-gradient-gold">Rumah Impian</span> Anda
                </h1>

                <p class="text-gray-300 text-xl md:text-2xl leading-relaxed mb-10 animate-fadeIn">
                    Ribuan properti pilihan terbaik tersedia untuk Anda. Mudah, transparan, dan terpercaya.
                </p>

                {{-- Search Bar --}}
                <div class="bg-white/95 dark:bg-gray-900/95 backdrop-blur-md rounded-2xl p-4 shadow-2xl animate-slideUp">
                    <form action="{{ route('properties.index') }}" method="GET">
                        <div class="flex flex-col md:flex-row gap-3">
                            <div class="flex-1 relative">
                                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                <input type="text" name="search" placeholder="Cari lokasi, nama properti..." 
                                       class="w-full pl-11 pr-4 py-3.5 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-gold/50 focus:border-gold text-gray-900">
                            </div>
                            <div class="flex gap-3">
                                <select name="category" class="px-4 py-3.5 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-800 dark:text-white text-gray-700 focus:outline-none focus:ring-2 focus:ring-gold/50 focus:border-gold bg-white">
                                    <option value="">Semua Tipe</option>
                                    @foreach($categories as $cat)
                                    <option value="{{ $cat->slug }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn-gold whitespace-nowrap">
                                    <i class="fas fa-search"></i>
                                    <span class="hidden sm:inline">Cari</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                {{-- Quick Stats --}}
                <div class="flex flex-wrap gap-6 mt-8">
                    <div class="text-center">
                        <p class="text-3xl font-bold text-gold font-playfair">{{ number_format($stats['total_properties']) }}+</p>
                        <p class="text-gray-400 text-sm">Properti</p>
                    </div>
                    <div class="w-px bg-white/20"></div>
                    <div class="text-center">
                        <p class="text-3xl font-bold text-gold font-playfair">{{ number_format($stats['cities']) }}+</p>
                        <p class="text-gray-400 text-sm">Kota</p>
                    </div>
                    <div class="w-px bg-white/20"></div>
                    <div class="text-center">
                        <p class="text-3xl font-bold text-gold font-playfair">{{ number_format($stats['happy_clients']) }}+</p>
                        <p class="text-gray-400 text-sm">Klien Puas</p>
                    </div>
                    <div class="w-px bg-white/20"></div>
                    <div class="text-center">
                        <p class="text-3xl font-bold text-gold font-playfair">{{ number_format($stats['total_sold']) }}+</p>
                        <p class="text-gray-400 text-sm">Terjual</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Scroll indicator -->
        <div class="absolute bottom-8 left-1/2 -translate-x-1/2 animate-float">
            <div class="w-6 h-10 border-2 border-white/50 rounded-full flex items-start justify-center pt-2">
                <div class="w-1.5 h-3 bg-white/70 rounded-full animate-bounce"></div>
            </div>
        </div>
    </section>

    {{-- CATEGORIES SECTION --}}
    <section class="py-20 bg-gray-50 dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <p class="text-gold font-medium text-sm uppercase tracking-widest mb-2">Kategori</p>
                <h2 class="section-title">Jelajahi Berdasarkan Tipe</h2>
                <p class="section-subtitle mx-auto text-center">Temukan properti yang sesuai dengan kebutuhan dan gaya hidup Anda</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                @foreach($categories as $category)
                <a href="{{ route('properties.index', ['category' => $category->slug]) }}" 
                   class="group bg-white dark:bg-gray-800 rounded-2xl p-5 text-center card-hover border border-gray-100 dark:border-gray-700 shadow-sm">
                    <div class="w-14 h-14 rounded-2xl mx-auto mb-3 flex items-center justify-center text-2xl transition-all group-hover:scale-110"
                         style="background-color: {{ $category->color }}20; color: {{ $category->color }}">
                        <i class="fas {{ $category->icon ?? 'fa-home' }}"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900 dark:text-white text-sm mb-1">{{ $category->name }}</h3>
                    <p class="text-gray-400 text-xs">{{ $category->properties_count }} Properti</p>
                </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- FEATURED PROPERTIES --}}
    @if($featuredProperties->count())
    <section class="py-20 bg-white dark:bg-gray-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12">
                <div>
                    <p class="text-gold font-medium text-sm uppercase tracking-widest mb-2">Pilihan Terbaik</p>
                    <h2 class="section-title">Properti Unggulan</h2>
                    <p class="section-subtitle">Properti premium dengan kualitas dan lokasi terbaik</p>
                </div>
                <a href="{{ route('properties.index') }}" class="btn-outline-gold mt-6 md:mt-0">
                    Lihat Semua <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($featuredProperties as $property)
                    <x-property-card :property="$property" />
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- LATEST PROPERTIES --}}
    <section class="py-20 bg-gray-50 dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12">
                <div>
                    <p class="text-gold font-medium text-sm uppercase tracking-widest mb-2">Terbaru</p>
                    <h2 class="section-title">Listing Terbaru</h2>
                    <p class="section-subtitle">Properti terbaru yang baru saja ditambahkan</p>
                </div>
                <a href="{{ route('properties.index') }}" class="btn-outline-gold mt-6 md:mt-0">
                    Lihat Semua <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($latestProperties as $property)
                    <x-property-card :property="$property" />
                @empty
                <div class="col-span-4 text-center py-16">
                    <i class="fas fa-home text-6xl text-gray-200 dark:text-gray-700 mb-4"></i>
                    <p class="text-gray-500">Belum ada properti tersedia</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- STATS SECTION --}}
    <section class="py-20 relative overflow-hidden">
        <div class="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=1920&q=70" 
                 alt="" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gray-950/85"></div>
        </div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div>
                    <p class="text-5xl font-bold font-playfair text-gradient-gold mb-2">{{ number_format($stats['total_properties']) }}+</p>
                    <p class="text-gray-300 text-lg">Total Properti</p>
                </div>
                <div>
                    <p class="text-5xl font-bold font-playfair text-gradient-gold mb-2">{{ number_format($stats['total_sold']) }}+</p>
                    <p class="text-gray-300 text-lg">Properti Terjual</p>
                </div>
                <div>
                    <p class="text-5xl font-bold font-playfair text-gradient-gold mb-2">{{ number_format($stats['cities']) }}+</p>
                    <p class="text-gray-300 text-lg">Kota Tersedia</p>
                </div>
                <div>
                    <p class="text-5xl font-bold font-playfair text-gradient-gold mb-2">{{ number_format($stats['happy_clients']) }}+</p>
                    <p class="text-gray-300 text-lg">Klien Puas</p>
                </div>
            </div>
        </div>
    </section>

    {{-- WHY US SECTION --}}
    <section class="py-20 bg-white dark:bg-gray-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <p class="text-gold font-medium text-sm uppercase tracking-widest mb-2">Keunggulan Kami</p>
                <h2 class="section-title">Mengapa Memilih Rumah Impian?</h2>
                <p class="section-subtitle mx-auto text-center">Kami berkomitmen memberikan layanan terbaik dalam proses jual beli properti</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                @php
                $features = [
                    ['icon' => 'fa-shield-alt', 'title' => 'Terpercaya & Aman', 'desc' => 'Semua properti telah diverifikasi dan memiliki dokumen legal yang lengkap'],
                    ['icon' => 'fa-search-plus', 'title' => 'Mudah Ditemukan', 'desc' => 'Filter canggih membantu Anda menemukan properti yang tepat dengan cepat'],
                    ['icon' => 'fa-handshake', 'title' => 'Agen Profesional', 'desc' => 'Tim agen berpengalaman siap membantu proses transaksi dari awal hingga selesai'],
                    ['icon' => 'fa-tags', 'title' => 'Harga Terbaik', 'desc' => 'Dapatkan properti dengan harga kompetitif dan bisa KPR di berbagai bank'],
                ];
                @endphp
                @foreach($features as $feature)
                <div class="text-center group">
                    <div class="w-16 h-16 gradient-gold rounded-2xl flex items-center justify-center text-white text-2xl mx-auto mb-5 shadow-lg group-hover:scale-110 transition-transform">
                        <i class="fas {{ $feature['icon'] }}"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900 dark:text-white text-lg mb-3">{{ $feature['title'] }}</h3>
                    <p class="text-gray-500 dark:text-gray-400 text-sm leading-relaxed">{{ $feature['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- TESTIMONIALS --}}
    @if($testimonials->count())
    <section class="py-20 bg-gray-50 dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <p class="text-gold font-medium text-sm uppercase tracking-widest mb-2">Testimoni</p>
                <h2 class="section-title">Apa Kata Mereka?</h2>
                <p class="section-subtitle mx-auto text-center">Ribuan keluarga telah mempercayakan pencarian hunian mereka kepada kami</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($testimonials as $testimonial)
                <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-md card-hover border border-gray-100 dark:border-gray-700">
                    <div class="flex items-center mb-4">
                        @for($i = 1; $i <= 5; $i++)
                        <i class="fas fa-star text-sm {{ $i <= $testimonial->rating ? 'text-gold' : 'text-gray-200 dark:text-gray-600' }}"></i>
                        @endfor
                    </div>
                    <p class="text-gray-600 dark:text-gray-300 text-sm leading-relaxed mb-6 italic">
                        "{{ $testimonial->content }}"
                    </p>
                    <div class="flex items-center">
                        <div class="w-12 h-12 rounded-full bg-gradient-to-br from-gold to-yellow-300 flex items-center justify-center text-white font-bold text-lg mr-3">
                            {{ substr($testimonial->name, 0, 1) }}
                        </div>
                        <div>
                            <p class="font-semibold text-gray-900 dark:text-white">{{ $testimonial->name }}</p>
                            <p class="text-gray-400 text-xs">{{ $testimonial->position }}{{ $testimonial->company ? ' · ' . $testimonial->company : '' }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- CTA SECTION --}}
    <section class="py-20 bg-gray-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-gradient-to-r from-gray-900 via-gray-800 to-gray-900 rounded-3xl p-12 md:p-16 text-center relative overflow-hidden border border-gold/20">
                <div class="absolute top-0 left-0 w-64 h-64 bg-gold/5 rounded-full -translate-x-1/2 -translate-y-1/2"></div>
                <div class="absolute bottom-0 right-0 w-64 h-64 bg-gold/5 rounded-full translate-x-1/2 translate-y-1/2"></div>
                
                <div class="relative z-10">
                    <p class="text-gold font-medium text-sm uppercase tracking-widest mb-3">Siap Memulai?</p>
                    <h2 class="font-playfair text-4xl md:text-5xl font-bold text-white mb-5">
                        Temukan Rumah Impian <span class="text-gradient-gold">Hari Ini</span>
                    </h2>
                    <p class="text-gray-400 text-lg max-w-2xl mx-auto mb-8">
                        Bergabunglah bersama ribuan keluarga yang telah menemukan hunian sempurna mereka bersama kami.
                    </p>
                    <div class="flex flex-wrap justify-center gap-4">
                        <a href="{{ route('properties.index') }}" class="btn-gold text-base px-8 py-4">
                            <i class="fas fa-search"></i> Jelajahi Properti
                        </a>
                        @guest
                        <a href="{{ route('register') }}" class="btn-outline-gold text-base px-8 py-4">
                            <i class="fas fa-user-plus"></i> Daftar Gratis
                        </a>
                        @endguest
                    </div>
                </div>
            </div>
        </div>
    </section>

    @push('scripts')
    <script>
        function toggleFavorite(propertyId, btn) {
            @auth
            fetch(`/properti/${propertyId}/favorit`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json',
                }
            })
            .then(r => r.json())
            .then(data => {
                const icon = btn.querySelector('i');
                icon.className = data.favorited ? 'fas fa-heart text-sm text-red-500' : 'fas fa-heart text-sm text-gray-400';
                btn.dataset.favorited = data.favorited;
            })
            .catch(() => alert('Terjadi kesalahan, silakan coba lagi.'));
            @else
            window.location.href = '{{ route("login") }}';
            @endauth
        }
    </script>
    @endpush
</x-app-layout>
