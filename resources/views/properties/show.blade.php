<x-app-layout>
    <x-slot name="title">{{ $property->title }}</x-slot>

    <!-- Breadcrumb -->
    <div class="bg-gray-950 pt-24 pb-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-2 text-gray-400 text-sm">
                <a href="{{ route('home') }}" class="hover:text-gold transition-colors">Beranda</a>
                <i class="fas fa-chevron-right text-xs"></i>
                <a href="{{ route('properties.index') }}" class="hover:text-gold transition-colors">Properti</a>
                <i class="fas fa-chevron-right text-xs"></i>
                <span class="text-gold line-clamp-1">{{ $property->title }}</span>
            </div>
        </div>
    </div>

    <section class="py-10 bg-gray-50 dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row gap-8">

                <!-- Main Content -->
                <div class="flex-1 min-w-0">

                    <!-- Image Gallery -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl overflow-hidden shadow-sm border border-gray-100 dark:border-gray-700 mb-6" 
                         x-data="{ activeImage: 0, images: {{ json_encode($property->images->map(fn($img) => asset('storage/'.$img->image_path))->toArray()) }} }">
                        
                        @if($property->images->count())
                        <div class="relative h-80 md:h-[500px]">
                            <template x-for="(img, i) in images" :key="i">
                                <div x-show="activeImage === i" class="absolute inset-0">
                                    <img :src="img" :alt="'Foto {{ $property->title }} ' + (i+1)" class="w-full h-full object-cover">
                                </div>
                            </template>
                            
                            <!-- Navigation -->
                            <button @click="activeImage = Math.max(0, activeImage - 1)" 
                                    x-show="activeImage > 0"
                                    class="absolute left-4 top-1/2 -translate-y-1/2 w-12 h-12 bg-black/50 hover:bg-black/70 backdrop-blur-sm text-white rounded-full flex items-center justify-center transition-all">
                                <i class="fas fa-chevron-left"></i>
                            </button>
                            <button @click="activeImage = Math.min(images.length-1, activeImage + 1)" 
                                    x-show="activeImage < images.length-1"
                                    class="absolute right-4 top-1/2 -translate-y-1/2 w-12 h-12 bg-black/50 hover:bg-black/70 backdrop-blur-sm text-white rounded-full flex items-center justify-center transition-all">
                                <i class="fas fa-chevron-right"></i>
                            </button>

                            <!-- Counter -->
                            <div class="absolute bottom-4 right-4 bg-black/60 backdrop-blur-sm text-white px-3 py-1 rounded-full text-sm">
                                <span x-text="activeImage + 1"></span> / <span x-text="images.length"></span>
                            </div>

                            <!-- Status Badge -->
                            <div class="absolute top-4 left-4">
                                <span class="text-sm font-semibold px-3 py-1.5 rounded-full shadow-lg
                                    @if($property->status === 'active') bg-emerald-500 text-white
                                    @elseif($property->status === 'sold') bg-red-500 text-white
                                    @else bg-yellow-500 text-white @endif">
                                    {{ $property->status === 'active' ? 'Dijual' : ($property->status === 'sold' ? 'Terjual' : 'Pending') }}
                                </span>
                                @if($property->featured)
                                <span class="ml-2 gradient-gold text-white text-sm font-semibold px-3 py-1.5 rounded-full shadow-lg">
                                    <i class="fas fa-star mr-1"></i>Unggulan
                                </span>
                                @endif
                            </div>
                        </div>

                        <!-- Thumbnail Strip -->
                        @if($property->images->count() > 1)
                        <div class="flex gap-2 p-4 overflow-x-auto">
                            @foreach($property->images as $i => $img)
                            <button @click="activeImage = {{ $i }}" 
                                    class="flex-shrink-0 w-20 h-16 rounded-lg overflow-hidden transition-all"
                                    :class="activeImage === {{ $i }} ? 'ring-2 ring-gold opacity-100' : 'opacity-60 hover:opacity-80'">
                                <img src="{{ asset('storage/' . $img->image_path) }}" alt="" class="w-full h-full object-cover">
                            </button>
                            @endforeach
                        </div>
                        @endif
                        @else
                        <div class="h-80 md:h-96 bg-gray-200 dark:bg-gray-700 flex items-center justify-center">
                            <div class="text-center">
                                <i class="fas fa-home text-6xl text-gray-300 dark:text-gray-600 mb-2"></i>
                                <p class="text-gray-400">Tidak ada foto</p>
                            </div>
                        </div>
                        @endif
                    </div>

                    <!-- Property Info -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 md:p-8 shadow-sm border border-gray-100 dark:border-gray-700 mb-6">
                        <div class="flex flex-col md:flex-row md:items-start justify-between gap-4 mb-6">
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="bg-gold/10 text-gold text-xs font-medium px-2.5 py-1 rounded-full">
                                        {{ $property->category->name ?? 'Properti' }}
                                    </span>
                                    <span class="text-gray-400 text-xs">
                                        <i class="fas fa-eye mr-1"></i>{{ number_format($property->views) }} dilihat
                                    </span>
                                </div>
                                <h1 class="font-playfair text-2xl md:text-3xl font-bold text-gray-900 dark:text-white mb-3">{{ $property->title }}</h1>
                                <div class="flex items-center text-gray-500 dark:text-gray-400">
                                    <i class="fas fa-map-marker-alt text-gold mr-2"></i>
                                    <span>{{ $property->address }}, {{ $property->city }}, {{ $property->province }}</span>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-3xl font-bold text-gold font-playfair">{{ $property->formatted_price }}</p>
                                @if($property->mortgage_available)
                                <p class="text-emerald-600 text-sm mt-1"><i class="fas fa-check-circle mr-1"></i>Bisa KPR</p>
                                @endif
                            </div>
                        </div>

                        <!-- Key Specs -->
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 p-5 bg-gray-50 dark:bg-gray-900 rounded-2xl mb-6">
                            <div class="text-center">
                                <i class="fas fa-expand text-gold text-xl mb-2"></i>
                                <p class="font-bold text-gray-900 dark:text-white">{{ number_format($property->land_area) }} m²</p>
                                <p class="text-gray-400 text-xs">Luas Tanah</p>
                            </div>
                            <div class="text-center">
                                <i class="fas fa-home text-gold text-xl mb-2"></i>
                                <p class="font-bold text-gray-900 dark:text-white">{{ number_format($property->building_area) }} m²</p>
                                <p class="text-gray-400 text-xs">Luas Bangunan</p>
                            </div>
                            <div class="text-center">
                                <i class="fas fa-bed text-gold text-xl mb-2"></i>
                                <p class="font-bold text-gray-900 dark:text-white">{{ $property->bedrooms }}</p>
                                <p class="text-gray-400 text-xs">Kamar Tidur</p>
                            </div>
                            <div class="text-center">
                                <i class="fas fa-bath text-gold text-xl mb-2"></i>
                                <p class="font-bold text-gray-900 dark:text-white">{{ $property->bathrooms }}</p>
                                <p class="text-gray-400 text-xs">Kamar Mandi</p>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="mb-6">
                            <h2 class="font-semibold text-gray-900 dark:text-white text-xl mb-4">Deskripsi Properti</h2>
                            <div class="text-gray-600 dark:text-gray-300 leading-relaxed prose dark:prose-invert max-w-none" x-data="{ expanded: false }">
                                <div :class="expanded ? '' : 'max-h-40 overflow-hidden relative'">
                                    {!! nl2br(e($property->description)) !!}
                                    <div x-show="!expanded" class="absolute bottom-0 left-0 right-0 h-16 bg-gradient-to-t from-white dark:from-gray-800 to-transparent"></div>
                                </div>
                                <button @click="expanded = !expanded" class="text-gold hover:text-yellow-600 font-medium text-sm mt-2">
                                    <span x-text="expanded ? 'Tampilkan lebih sedikit' : 'Baca selengkapnya'"></span>
                                    <i class="fas ml-1" :class="expanded ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Detail Specs -->
                        <div class="mb-6">
                            <h2 class="font-semibold text-gray-900 dark:text-white text-xl mb-4">Detail Spesifikasi</h2>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                @php
                                $specs = [
                                    ['icon' => 'fa-layer-group', 'label' => 'Lantai', 'value' => $property->floors . ' Lantai'],
                                    ['icon' => 'fa-car', 'label' => 'Garasi/Carport', 'value' => $property->garage . ' unit'],
                                    ['icon' => 'fa-bolt', 'label' => 'Listrik', 'value' => $property->electricity ? $property->electricity . ' Watt' : '-'],
                                    ['icon' => 'fa-tint', 'label' => 'Sumber Air', 'value' => $property->water_source ?? '-'],
                                    ['icon' => 'fa-wifi', 'label' => 'WiFi/Internet', 'value' => $property->wifi_available ? 'Tersedia' : 'Tidak Tersedia'],
                                    ['icon' => 'fa-couch', 'label' => 'Furnitur', 'value' => match($property->furnished_status) { 'unfurnished' => 'Tanpa Furnitur', 'semi_furnished' => 'Semi Furnitur', 'fully_furnished' => 'Full Furnitur', default => '-' }],
                                    ['icon' => 'fa-star', 'label' => 'Kondisi', 'value' => match($property->property_condition) { 'new' => 'Baru', 'good' => 'Baik', 'fair' => 'Cukup', 'needs_renovation' => 'Perlu Renovasi', default => '-' }],
                                    ['icon' => 'fa-calendar', 'label' => 'Tahun Dibangun', 'value' => $property->year_built ?? '-'],
                                    ['icon' => 'fa-file-alt', 'label' => 'Sertifikat', 'value' => $property->certificate_type],
                                    ['icon' => 'fa-file-contract', 'label' => 'IMB/PBG', 'value' => $property->imb_status ? 'Tersedia' : 'Belum Ada'],
                                    ['icon' => 'fa-receipt', 'label' => 'Pajak', 'value' => $property->tax_status ? 'Lunas' : 'Belum Lunas'],
                                    ['icon' => 'fa-bank', 'label' => 'KPR', 'value' => $property->mortgage_available ? 'Bisa KPR' : 'Tidak Bisa KPR'],
                                ];
                                if ($property->kitchen) $specs[] = ['icon' => 'fa-utensils', 'label' => 'Dapur', 'value' => $property->kitchen];
                                if ($property->living_room) $specs[] = ['icon' => 'fa-tv', 'label' => 'Ruang Tamu', 'value' => $property->living_room];
                                if ($property->dining_room) $specs[] = ['icon' => 'fa-chair', 'label' => 'Ruang Makan', 'value' => $property->dining_room];
                                @endphp
                                @foreach($specs as $spec)
                                <div class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-900 transition-colors">
                                    <div class="w-9 h-9 bg-gold/10 rounded-lg flex items-center justify-center flex-shrink-0">
                                        <i class="fas {{ $spec['icon'] }} text-gold text-sm"></i>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-400">{{ $spec['label'] }}</p>
                                        <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $spec['value'] }}</p>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Nearby Facilities -->
                        @if($property->nearby_facilities && count($property->nearby_facilities))
                        <div class="mb-6">
                            <h2 class="font-semibold text-gray-900 dark:text-white text-xl mb-4">Fasilitas Sekitar</h2>
                            <div class="flex flex-wrap gap-2">
                                @foreach($property->nearby_facilities as $facility)
                                <span class="bg-blue-50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-300 text-sm px-3 py-1.5 rounded-full border border-blue-100 dark:border-blue-800">
                                    <i class="fas fa-map-pin mr-1 text-xs"></i>{{ $facility }}
                                </span>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <!-- Advantages -->
                        @if($property->advantages && count($property->advantages))
                        <div class="mb-6">
                            <h2 class="font-semibold text-gray-900 dark:text-white text-xl mb-4">Keunggulan Properti</h2>
                            <div class="flex flex-wrap gap-2">
                                @foreach($property->advantages as $adv)
                                <span class="bg-emerald-50 dark:bg-emerald-900/20 text-emerald-700 dark:text-emerald-300 text-sm px-3 py-1.5 rounded-full border border-emerald-100 dark:border-emerald-800">
                                    <i class="fas fa-check-circle mr-1 text-xs"></i>{{ $adv }}
                                </span>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <!-- Google Maps -->
                        @if($property->latitude && $property->longitude)
                        <div>
                            <h2 class="font-semibold text-gray-900 dark:text-white text-xl mb-4">
                                <i class="fas fa-map text-gold mr-2"></i>Lokasi
                            </h2>
                            <div class="rounded-2xl overflow-hidden h-72 border border-gray-200 dark:border-gray-700">
                                <iframe 
                                    src="https://maps.google.com/maps?q={{ $property->latitude }},{{ $property->longitude }}&z=15&output=embed"
                                    width="100%" height="100%" frameborder="0" style="border:0;" allowfullscreen="" loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade">
                                </iframe>
                            </div>
                        </div>
                        @endif
                    </div>

                    <!-- Contact Form -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 md:p-8 shadow-sm border border-gray-100 dark:border-gray-700 mb-6">
                        <h2 class="font-semibold text-gray-900 dark:text-white text-xl mb-6">
                            <i class="fas fa-envelope text-gold mr-2"></i>Hubungi Agen
                        </h2>

                        @if(session('success'))
                        <div class="bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300 px-4 py-3 rounded-xl mb-4 flex items-center gap-2">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                        </div>
                        @endif

                        <form action="{{ route('properties.contact', $property) }}" method="POST" class="space-y-4">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Nama Lengkap *</label>
                                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Nama Anda"
                                           class="input-field @error('name') border-red-400 @enderror">
                                    @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Email *</label>
                                    <input type="email" name="email" value="{{ old('email', auth()->user()?->email) }}" required placeholder="email@contoh.com"
                                           class="input-field @error('email') border-red-400 @enderror">
                                    @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Nomor HP</label>
                                <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="+62 812-3456-7890"
                                       class="input-field @error('phone') border-red-400 @enderror">
                                @error('phone')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Jenis Permintaan *</label>
                                <select name="type" class="input-field @error('type') border-red-400 @enderror">
                                    <option value="inquiry" {{ old('type') === 'inquiry' ? 'selected' : '' }}>Pertanyaan Umum</option>
                                    <option value="schedule_visit" {{ old('type') === 'schedule_visit' ? 'selected' : '' }}>Jadwalkan Kunjungan</option>
                                    <option value="general" {{ old('type') === 'general' ? 'selected' : '' }}>Informasi Lainnya</option>
                                </select>
                                @error('type')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Pesan *</label>
                                <textarea name="message" rows="4" required placeholder="Tulis pesan Anda di sini..."
                                          class="input-field resize-none @error('message') border-red-400 @enderror">{{ old('message', 'Halo, saya tertarik dengan properti "' . $property->title . '". Boleh saya mendapatkan informasi lebih lanjut?') }}</textarea>
                                @error('message')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                            <button type="submit" class="w-full btn-gold justify-center py-4">
                                <i class="fas fa-paper-plane"></i> Kirim Pesan
                            </button>
                        </form>
                    </div>

                    <!-- Related Properties -->
                    @if($relatedProperties->count())
                    <div>
                        <h2 class="font-semibold text-gray-900 dark:text-white text-xl mb-5">Properti Serupa</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            @foreach($relatedProperties as $rel)
                                <x-property-card :property="$rel" />
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Sidebar -->
                <aside class="lg:w-80 flex-shrink-0">
                    <div class="sticky top-28 space-y-5">
                        <!-- Price Card -->
                        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
                            <p class="text-3xl font-bold text-gold font-playfair mb-1">{{ $property->formatted_price }}</p>
                            <p class="text-gray-500 dark:text-gray-400 text-sm mb-4">
                                Rp {{ $property->land_area > 0 ? number_format($property->price / $property->land_area, 0, ',', '.') : '0' }}/m²
                            </p>

                            <!-- Action Buttons -->
                            <div class="space-y-3">
                                @if($property->whatsapp_number)
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $property->whatsapp_number) }}?text={{ urlencode('Halo, saya tertarik dengan properti "' . $property->title . '" yang saya lihat di Rumah Impian.') }}" 
                                   target="_blank"
                                   class="w-full flex items-center justify-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white font-semibold px-6 py-3.5 rounded-xl transition-all shadow-lg hover:shadow-xl hover:scale-105">
                                    <i class="fab fa-whatsapp text-lg"></i> Chat WhatsApp
                                </a>
                                @endif
                                <button onclick="document.querySelector('#contactForm')?.scrollIntoView({behavior:'smooth'})" 
                                        class="w-full btn-gold justify-center py-3.5">
                                    <i class="fas fa-envelope"></i> Kirim Pesan
                                </button>
                                <button onclick="toggleFavorite({{ $property->id }}, this)"
                                        data-favorited="{{ $isFavorited ? 'true' : 'false' }}"
                                        class="w-full flex items-center justify-center gap-2 border-2 {{ $isFavorited ? 'border-red-400 text-red-500' : 'border-gray-200 dark:border-gray-600 text-gray-600 dark:text-gray-300' }} font-semibold px-6 py-3.5 rounded-xl hover:border-red-400 hover:text-red-500 transition-all favorite-btn">
                                    <i class="fas fa-heart {{ $isFavorited ? 'text-red-500' : '' }}"></i>
                                    <span class="fav-text">{{ $isFavorited ? 'Hapus Favorit' : 'Simpan ke Favorit' }}</span>
                                </button>
                            </div>
                        </div>

                        <!-- Agent Card -->
                        @if($property->agent_name)
                        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
                            <h3 class="font-semibold text-gray-900 dark:text-white text-lg mb-4">Agen Properti</h3>
                            <div class="flex items-center gap-3 mb-4">
                                <div class="w-14 h-14 rounded-full bg-gradient-to-br from-gold to-yellow-300 flex items-center justify-center text-white text-xl font-bold">
                                    {{ substr($property->agent_name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-900 dark:text-white">{{ $property->agent_name }}</p>
                                    <p class="text-gray-400 text-sm">Agen Properti</p>
                                </div>
                            </div>
                            @if($property->agent_phone)
                            <a href="tel:{{ $property->agent_phone }}" class="flex items-center gap-2 text-gray-600 dark:text-gray-400 hover:text-gold transition-colors text-sm mb-2">
                                <i class="fas fa-phone text-gold"></i> {{ $property->agent_phone }}
                            </a>
                            @endif
                            @if($property->agent_email)
                            <a href="mailto:{{ $property->agent_email }}" class="flex items-center gap-2 text-gray-600 dark:text-gray-400 hover:text-gold transition-colors text-sm">
                                <i class="fas fa-envelope text-gold"></i> {{ $property->agent_email }}
                            </a>
                            @endif
                        </div>
                        @endif

                        <!-- Share -->
                        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
                            <h3 class="font-semibold text-gray-900 dark:text-white text-lg mb-4">Bagikan</h3>
                            <div class="flex gap-3">
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" target="_blank"
                                   class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-2.5 rounded-xl text-sm font-medium text-center transition-colors">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($property->title) }}" target="_blank"
                                   class="flex-1 bg-sky-500 hover:bg-sky-600 text-white py-2.5 rounded-xl text-sm font-medium text-center transition-colors">
                                    <i class="fab fa-twitter"></i>
                                </a>
                                <a href="https://wa.me/?text={{ urlencode($property->title . ' - ' . request()->url()) }}" target="_blank"
                                   class="flex-1 bg-emerald-500 hover:bg-emerald-600 text-white py-2.5 rounded-xl text-sm font-medium text-center transition-colors">
                                    <i class="fab fa-whatsapp"></i>
                                </a>
                                <button onclick="navigator.clipboard.writeText(window.location.href).then(()=>alert('Link disalin!'))"
                                        class="flex-1 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-600 dark:text-gray-300 py-2.5 rounded-xl text-sm font-medium text-center transition-colors">
                                    <i class="fas fa-link"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </aside>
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
                const text = btn.querySelector('.fav-text');
                if (data.favorited) {
                    icon.className = 'fas fa-heart text-red-500';
                    btn.classList.add('border-red-400', 'text-red-500');
                    btn.classList.remove('border-gray-200', 'dark:border-gray-600', 'text-gray-600', 'dark:text-gray-300');
                    if (text) text.textContent = 'Hapus Favorit';
                } else {
                    icon.className = 'fas fa-heart';
                    btn.classList.remove('border-red-400', 'text-red-500');
                    btn.classList.add('border-gray-200', 'dark:border-gray-600', 'text-gray-600', 'dark:text-gray-300');
                    if (text) text.textContent = 'Simpan ke Favorit';
                }
            })
            .catch(() => alert('Terjadi kesalahan'));
            @else
            window.location.href = '{{ route("login") }}';
            @endauth
        }
    </script>
    @endpush
</x-app-layout>
