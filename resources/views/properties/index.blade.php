<x-app-layout>
    <x-slot name="title">Daftar Properti</x-slot>

    <!-- Page Header -->
    <div class="bg-gray-950 pt-28 pb-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-2 text-gray-400 text-sm mb-4">
                <a href="{{ route('home') }}" class="hover:text-gold transition-colors">Beranda</a>
                <i class="fas fa-chevron-right text-xs"></i>
                <span class="text-gold">Properti</span>
            </div>
            <h1 class="font-playfair text-4xl font-bold text-white mb-2">Daftar Properti</h1>
            <p class="text-gray-400">Temukan properti impian Anda dari koleksi kami yang lengkap</p>
        </div>
    </div>

    <section class="py-10 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row gap-8">

                <!-- Sidebar Filter -->
                <aside class="lg:w-72 flex-shrink-0">
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700 sticky top-28">
                        <h3 class="font-semibold text-gray-900 dark:text-white text-lg mb-6 flex items-center gap-2">
                            <i class="fas fa-filter text-gold"></i> Filter Properti
                        </h3>

                        <form action="{{ route('properties.index') }}" method="GET" id="filterForm">
                            @if(request('search'))
                            <input type="hidden" name="search" value="{{ request('search') }}">
                            @endif

                            <!-- Category -->
                            <div class="mb-5">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tipe Properti</label>
                                <div class="space-y-2">
                                    <label class="flex items-center gap-2 cursor-pointer">
                                        <input type="radio" name="category" value="" {{ !request('category') ? 'checked' : '' }} class="text-gold focus:ring-gold">
                                        <span class="text-sm text-gray-600 dark:text-gray-400">Semua Tipe</span>
                                    </label>
                                    @foreach($categories as $cat)
                                    <label class="flex items-center gap-2 cursor-pointer">
                                        <input type="radio" name="category" value="{{ $cat->slug }}" {{ request('category') == $cat->slug ? 'checked' : '' }} class="text-gold focus:ring-gold">
                                        <span class="text-sm text-gray-600 dark:text-gray-400">{{ $cat->name }}</span>
                                    </label>
                                    @endforeach
                                </div>
                            </div>

                            <!-- City -->
                            <div class="mb-5">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Kota</label>
                                <select name="city" class="input-field text-sm">
                                    <option value="">Semua Kota</option>
                                    @foreach($cities as $city)
                                    <option value="{{ $city }}" {{ request('city') == $city ? 'selected' : '' }}>{{ $city }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Price Range -->
                            <div class="mb-5">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Harga</label>
                                <div class="space-y-2">
                                    <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Harga minimum" class="input-field text-sm">
                                    <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Harga maksimum" class="input-field text-sm">
                                </div>
                            </div>

                            <!-- Bedrooms -->
                            <div class="mb-5">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Kamar Tidur</label>
                                <div class="flex gap-2">
                                    @foreach([1,2,3,4,5] as $num)
                                    <label class="flex-1">
                                        <input type="radio" name="bedrooms" value="{{ $num }}" class="sr-only peer" {{ request('bedrooms') == $num ? 'checked' : '' }}>
                                        <div class="text-center py-1.5 rounded-lg border border-gray-200 dark:border-gray-600 text-sm cursor-pointer peer-checked:border-gold peer-checked:bg-gold peer-checked:text-white dark:text-gray-300 hover:border-gold transition-colors">
                                            {{ $num }}+
                                        </div>
                                    </label>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Furnished -->
                            <div class="mb-5">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Furnitur</label>
                                <select name="furnished_status" class="input-field text-sm">
                                    <option value="">Semua</option>
                                    <option value="unfurnished" {{ request('furnished_status') === 'unfurnished' ? 'selected' : '' }}>Tanpa Furnitur</option>
                                    <option value="semi_furnished" {{ request('furnished_status') === 'semi_furnished' ? 'selected' : '' }}>Semi Furnitur</option>
                                    <option value="fully_furnished" {{ request('furnished_status') === 'fully_furnished' ? 'selected' : '' }}>Full Furnitur</option>
                                </select>
                            </div>

                            <!-- Certificate -->
                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Sertifikat</label>
                                <select name="certificate_type" class="input-field text-sm">
                                    <option value="">Semua</option>
                                    <option value="SHM" {{ request('certificate_type') === 'SHM' ? 'selected' : '' }}>SHM</option>
                                    <option value="HGB" {{ request('certificate_type') === 'HGB' ? 'selected' : '' }}>HGB</option>
                                    <option value="SHSRS" {{ request('certificate_type') === 'SHSRS' ? 'selected' : '' }}>SHSRS</option>
                                </select>
                            </div>

                            <button type="submit" class="w-full btn-gold justify-center">
                                <i class="fas fa-filter"></i> Terapkan Filter
                            </button>
                            <a href="{{ route('properties.index') }}" class="w-full mt-2 text-center text-sm text-gray-500 dark:text-gray-400 hover:text-gold block py-2 transition-colors">
                                Reset Filter
                            </a>
                        </form>
                    </div>
                </aside>

                <!-- Main Content -->
                <div class="flex-1">
                    <!-- Toolbar -->
                    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-6 gap-3">
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-sm">
                                Menampilkan <span class="font-semibold text-gray-900 dark:text-white">{{ $properties->total() }}</span> properti
                                @if(request('search'))
                                untuk "<span class="text-gold">{{ request('search') }}</span>"
                                @endif
                            </p>
                        </div>
                        <div class="flex items-center gap-3">
                            <label class="text-sm text-gray-600 dark:text-gray-400">Urutkan:</label>
                            <select onchange="updateSort(this)" class="text-sm px-3 py-2 rounded-xl border border-gray-200 dark:border-gray-700 dark:bg-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-gold/50 focus:border-gold bg-white">
                                <option value="created_at-desc" {{ request('sort') === 'created_at' && request('dir') === 'desc' ? 'selected' : (!request('sort') ? 'selected' : '') }}>Terbaru</option>
                                <option value="price-asc" {{ request('sort') === 'price' && request('dir') === 'asc' ? 'selected' : '' }}>Harga Terendah</option>
                                <option value="price-desc" {{ request('sort') === 'price' && request('dir') === 'desc' ? 'selected' : '' }}>Harga Tertinggi</option>
                                <option value="land_area-desc" {{ request('sort') === 'land_area' ? 'selected' : '' }}>Luas Terbesar</option>
                                <option value="views-desc" {{ request('sort') === 'views' ? 'selected' : '' }}>Terpopuler</option>
                            </select>
                        </div>
                    </div>

                    <!-- Properties Grid -->
                    @forelse($properties as $property)
                    @if($loop->first)
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
                    @endif
                        <x-property-card :property="$property" />
                    @if($loop->last)
                    </div>
                    @endif
                    @empty
                    <div class="text-center py-20">
                        <div class="w-24 h-24 bg-gray-100 dark:bg-gray-800 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-home text-4xl text-gray-300 dark:text-gray-600"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-700 dark:text-gray-300 mb-2">Properti Tidak Ditemukan</h3>
                        <p class="text-gray-500 dark:text-gray-400 mb-6">Coba ubah filter atau kata kunci pencarian Anda</p>
                        <a href="{{ route('properties.index') }}" class="btn-gold">
                            <i class="fas fa-refresh"></i> Reset Pencarian
                        </a>
                    </div>
                    @endforelse

                    <!-- Pagination -->
                    @if($properties->hasPages())
                    <div class="mt-10 flex justify-center">
                        {{ $properties->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    @push('scripts')
    <script>
        function updateSort(select) {
            const [sort, dir] = select.value.split('-');
            const url = new URL(window.location.href);
            url.searchParams.set('sort', sort);
            url.searchParams.set('dir', dir);
            window.location.href = url.toString();
        }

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
