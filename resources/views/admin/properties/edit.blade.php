<x-layouts.admin>
    <x-slot name="title">Edit Properti</x-slot>

    <div class="mb-6">
        <a href="{{ route('admin.properties.index') }}" class="text-gray-400 hover:text-gold text-sm flex items-center gap-1.5">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar
        </a>
    </div>

    <form action="{{ route('admin.properties.update', $property) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf @method('PUT')

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            <div class="xl:col-span-2 space-y-6">

                <!-- Basic Info -->
                <div class="bg-gray-900 rounded-2xl p-6 border border-gray-800">
                    <h2 class="font-semibold text-white text-lg mb-5 flex items-center gap-2">
                        <i class="fas fa-info-circle text-gold"></i> Informasi Dasar
                    </h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1.5">Judul Properti *</label>
                            <input type="text" name="title" value="{{ old('title', $property->title) }}" required
                                   class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white focus:outline-none focus:border-gold @error('title') border-red-500 @enderror">
                            @error('title')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-1.5">Kategori *</label>
                                <select name="category_id" required class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white focus:outline-none focus:border-gold">
                                    @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id', $property->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-1.5">Harga (Rp) *</label>
                                <input type="number" name="price" value="{{ old('price', $property->price) }}" required min="0"
                                       class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white focus:outline-none focus:border-gold @error('price') border-red-500 @enderror">
                                @error('price')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1.5">Deskripsi *</label>
                            <textarea name="description" rows="5" required class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white focus:outline-none focus:border-gold resize-none">{{ old('description', $property->description) }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Location -->
                <div class="bg-gray-900 rounded-2xl p-6 border border-gray-800">
                    <h2 class="font-semibold text-white text-lg mb-5 flex items-center gap-2">
                        <i class="fas fa-map-marker-alt text-gold"></i> Lokasi
                    </h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1.5">Alamat *</label>
                            <input type="text" name="address" value="{{ old('address', $property->address) }}" required
                                   class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white focus:outline-none focus:border-gold">
                        </div>
                        <div class="grid grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-1.5">Kota *</label>
                                <input type="text" name="city" value="{{ old('city', $property->city) }}" required
                                       class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white focus:outline-none focus:border-gold">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-1.5">Provinsi *</label>
                                <input type="text" name="province" value="{{ old('province', $property->province) }}" required
                                       class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white focus:outline-none focus:border-gold">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-1.5">Kode Pos</label>
                                <input type="text" name="postal_code" value="{{ old('postal_code', $property->postal_code) }}"
                                       class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white focus:outline-none focus:border-gold">
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-1.5">Latitude</label>
                                <input type="number" step="any" name="latitude" value="{{ old('latitude', $property->latitude) }}"
                                       class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white focus:outline-none focus:border-gold">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-1.5">Longitude</label>
                                <input type="number" step="any" name="longitude" value="{{ old('longitude', $property->longitude) }}"
                                       class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white focus:outline-none focus:border-gold">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Specs -->
                <div class="bg-gray-900 rounded-2xl p-6 border border-gray-800">
                    <h2 class="font-semibold text-white text-lg mb-5 flex items-center gap-2">
                        <i class="fas fa-ruler-combined text-gold"></i> Spesifikasi
                    </h2>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        @php
                        $specFields = [
                            ['name' => 'land_area', 'label' => 'LT (m²)'],
                            ['name' => 'building_area', 'label' => 'LB (m²)'],
                            ['name' => 'bedrooms', 'label' => 'Kamar Tidur'],
                            ['name' => 'bathrooms', 'label' => 'Kamar Mandi'],
                            ['name' => 'floors', 'label' => 'Lantai'],
                            ['name' => 'garage', 'label' => 'Garasi'],
                            ['name' => 'electricity', 'label' => 'Listrik (W)'],
                            ['name' => 'year_built', 'label' => 'Tahun Dibangun'],
                        ];
                        @endphp
                        @foreach($specFields as $field)
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1.5">{{ $field['label'] }}</label>
                            <input type="number" name="{{ $field['name'] }}" value="{{ old($field['name'], $property->{$field['name']}) }}" min="0"
                                   class="w-full px-3 py-2.5 bg-gray-800 border border-gray-700 rounded-xl text-white focus:outline-none focus:border-gold text-sm">
                        </div>
                        @endforeach
                    </div>
                    <div class="mt-4">
                        <label class="block text-sm font-medium text-gray-300 mb-1.5">Sumber Air</label>
                        <input type="text" name="water_source" value="{{ old('water_source', $property->water_source) }}" placeholder="PDAM, Sumur, dll"
                               class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white focus:outline-none focus:border-gold">
                    </div>
                </div>

                <!-- Facilities & Advantages -->
                <div class="bg-gray-900 rounded-2xl p-6 border border-gray-800">
                    <h2 class="font-semibold text-white text-lg mb-5 flex items-center gap-2">
                        <i class="fas fa-map-pin text-gold"></i> Fasilitas & Keunggulan
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Fasilitas Terdekat</label>
                            @php
                            $facilityOptions = ['Sekolah', 'Rumah Sakit', 'Masjid', 'Mall/Supermarket', 'Transportasi Umum', 'Taman', 'Perkantoran', 'Restoran'];
                            $selectedFacilities = old('nearby_facilities', $property->nearby_facilities ?? []);
                            @endphp
                            <div class="space-y-2">
                                @foreach($facilityOptions as $fac)
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" name="nearby_facilities[]" value="{{ $fac }}"
                                           {{ in_array($fac, $selectedFacilities) ? 'checked' : '' }}
                                           class="rounded text-gold focus:ring-gold border-gray-600 bg-gray-700">
                                    <span class="text-gray-300 text-sm">{{ $fac }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Keunggulan</label>
                            @php
                            $advantageOptions = ['Bebas Banjir', 'Lokasi Strategis', 'Keamanan 24 Jam', 'Dekat Tol', 'Lingkungan Asri', 'Akses Mudah', 'View Bagus', 'Bebas Macet'];
                            $selectedAdvantages = old('advantages', $property->advantages ?? []);
                            @endphp
                            <div class="space-y-2">
                                @foreach($advantageOptions as $adv)
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" name="advantages[]" value="{{ $adv }}"
                                           {{ in_array($adv, $selectedAdvantages) ? 'checked' : '' }}
                                           class="rounded text-gold focus:ring-gold border-gray-600 bg-gray-700">
                                    <span class="text-gray-300 text-sm">{{ $adv }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Existing Images -->
                @if($property->images->count())
                <div class="bg-gray-900 rounded-2xl p-6 border border-gray-800">
                    <h2 class="font-semibold text-white text-lg mb-5 flex items-center gap-2">
                        <i class="fas fa-images text-gold"></i> Foto Saat Ini
                    </h2>
                    <div class="grid grid-cols-3 md:grid-cols-5 gap-3">
                        @foreach($property->images as $image)
                        <div class="relative group">
                            <img src="{{ asset('storage/' . $image->image_path) }}" alt="" 
                                 class="w-full h-20 object-cover rounded-lg {{ $image->is_primary ? 'ring-2 ring-gold' : '' }}">
                            @if($image->is_primary)
                            <span class="absolute bottom-1 left-1 bg-gold text-white text-xs px-1.5 py-0.5 rounded">Utama</span>
                            @else
                            <form action="{{ route('admin.properties.images.primary', $image) }}" method="POST" class="absolute bottom-1 left-1 opacity-0 group-hover:opacity-100">
                                @csrf
                                <button type="submit" class="bg-gold/80 text-white text-xs px-1.5 py-0.5 rounded">Set Utama</button>
                            </form>
                            @endif
                            <form action="{{ route('admin.properties.images.destroy', $image) }}" method="POST"
                                  onsubmit="return confirm('Hapus foto ini?')"
                                  class="absolute top-1 right-1 opacity-0 group-hover:opacity-100">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-6 h-6 bg-red-500 hover:bg-red-600 text-white rounded-full text-xs">
                                    <i class="fas fa-times"></i>
                                </button>
                            </form>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Add More Images -->
                <div class="bg-gray-900 rounded-2xl p-6 border border-gray-800">
                    <h2 class="font-semibold text-white text-lg mb-5 flex items-center gap-2">
                        <i class="fas fa-plus-circle text-gold"></i> Tambah Foto Baru
                    </h2>
                    <div class="border-2 border-dashed border-gray-700 rounded-xl p-6 text-center">
                        <label class="cursor-pointer px-4 py-2 bg-gray-700 hover:bg-gray-600 text-white rounded-xl text-sm transition-colors">
                            Pilih Foto Tambahan
                            <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/jpg,image/webp" class="sr-only" onchange="previewImages(this)">
                        </label>
                        <p class="text-gray-500 text-xs mt-2">JPG, PNG, WebP maks. 5MB</p>
                    </div>
                    <div id="imagePreview" class="grid grid-cols-3 md:grid-cols-5 gap-3 mt-4 hidden"></div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="space-y-6">
                <div class="bg-gray-900 rounded-2xl p-6 border border-gray-800">
                    <h2 class="font-semibold text-white text-lg mb-5 flex items-center gap-2">
                        <i class="fas fa-cog text-gold"></i> Pengaturan
                    </h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1.5">Status *</label>
                            <select name="status" required class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white focus:outline-none focus:border-gold">
                                <option value="active" {{ old('status', $property->status) === 'active' ? 'selected' : '' }}>Aktif</option>
                                <option value="pending" {{ old('status', $property->status) === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="sold" {{ old('status', $property->status) === 'sold' ? 'selected' : '' }}>Terjual</option>
                                <option value="inactive" {{ old('status', $property->status) === 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1.5">Kondisi *</label>
                            <select name="property_condition" required class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white focus:outline-none focus:border-gold">
                                <option value="new" {{ old('property_condition', $property->property_condition) === 'new' ? 'selected' : '' }}>Baru</option>
                                <option value="good" {{ old('property_condition', $property->property_condition) === 'good' ? 'selected' : '' }}>Baik</option>
                                <option value="fair" {{ old('property_condition', $property->property_condition) === 'fair' ? 'selected' : '' }}>Cukup</option>
                                <option value="needs_renovation" {{ old('property_condition', $property->property_condition) === 'needs_renovation' ? 'selected' : '' }}>Perlu Renovasi</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1.5">Furnitur *</label>
                            <select name="furnished_status" required class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white focus:outline-none focus:border-gold">
                                <option value="unfurnished" {{ old('furnished_status', $property->furnished_status) === 'unfurnished' ? 'selected' : '' }}>Tanpa Furnitur</option>
                                <option value="semi_furnished" {{ old('furnished_status', $property->furnished_status) === 'semi_furnished' ? 'selected' : '' }}>Semi Furnitur</option>
                                <option value="fully_furnished" {{ old('furnished_status', $property->furnished_status) === 'fully_furnished' ? 'selected' : '' }}>Full Furnitur</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1.5">Sertifikat *</label>
                            <select name="certificate_type" required class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white focus:outline-none focus:border-gold">
                                <option value="SHM" {{ old('certificate_type', $property->certificate_type) === 'SHM' ? 'selected' : '' }}>SHM</option>
                                <option value="HGB" {{ old('certificate_type', $property->certificate_type) === 'HGB' ? 'selected' : '' }}>HGB</option>
                                <option value="SHSRS" {{ old('certificate_type', $property->certificate_type) === 'SHSRS' ? 'selected' : '' }}>SHSRS</option>
                                <option value="Girik" {{ old('certificate_type', $property->certificate_type) === 'Girik' ? 'selected' : '' }}>Girik</option>
                                <option value="Other" {{ old('certificate_type', $property->certificate_type) === 'Other' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                        </div>
                        <div class="space-y-3 pt-2">
                            @php
                            $toggles = [
                                ['name' => 'featured', 'label' => 'Properti Unggulan', 'icon' => 'fa-star'],
                                ['name' => 'wifi_available', 'label' => 'WiFi Tersedia', 'icon' => 'fa-wifi'],
                                ['name' => 'mortgage_available', 'label' => 'Bisa KPR', 'icon' => 'fa-bank'],
                                ['name' => 'legal_status', 'label' => 'Dokumen Legal', 'icon' => 'fa-file-alt'],
                                ['name' => 'imb_status', 'label' => 'Ada IMB/PBG', 'icon' => 'fa-file-contract'],
                                ['name' => 'tax_status', 'label' => 'Pajak Lunas', 'icon' => 'fa-receipt'],
                            ];
                            @endphp
                            @foreach($toggles as $toggle)
                            <label class="flex items-center gap-3 cursor-pointer">
                                <input type="checkbox" name="{{ $toggle['name'] }}" value="1"
                                       {{ old($toggle['name'], $property->{$toggle['name']}) ? 'checked' : '' }}
                                       class="w-4 h-4 rounded text-gold focus:ring-gold border-gray-600 bg-gray-700">
                                <i class="fas {{ $toggle['icon'] }} text-gold text-sm w-4 text-center"></i>
                                <span class="text-gray-300 text-sm">{{ $toggle['label'] }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Agent Info -->
                <div class="bg-gray-900 rounded-2xl p-6 border border-gray-800">
                    <h2 class="font-semibold text-white text-lg mb-5 flex items-center gap-2">
                        <i class="fas fa-user text-gold"></i> Info Agen
                    </h2>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1.5">Nama Agen</label>
                            <input type="text" name="agent_name" value="{{ old('agent_name', $property->agent_name) }}"
                                   class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white focus:outline-none focus:border-gold text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1.5">WhatsApp</label>
                            <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $property->whatsapp_number) }}"
                                   class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white focus:outline-none focus:border-gold text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1.5">Telepon</label>
                            <input type="text" name="agent_phone" value="{{ old('agent_phone', $property->agent_phone) }}"
                                   class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white focus:outline-none focus:border-gold text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1.5">Email</label>
                            <input type="email" name="agent_email" value="{{ old('agent_email', $property->agent_email) }}"
                                   class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white focus:outline-none focus:border-gold text-sm">
                        </div>
                    </div>
                </div>

                <div class="flex flex-col gap-3">
                    <button type="submit" class="w-full btn-gold justify-center py-4">
                        <i class="fas fa-save"></i> Update Properti
                    </button>
                    <a href="{{ route('admin.properties.index') }}" class="w-full text-center py-3 border border-gray-700 text-gray-300 hover:border-gray-500 hover:text-white rounded-xl transition-colors text-sm">
                        Batal
                    </a>
                </div>
            </div>
        </div>
    </form>

    @push('scripts')
    <script>
        function previewImages(input) {
            const preview = document.getElementById('imagePreview');
            preview.innerHTML = '';
            if (input.files.length > 0) {
                preview.classList.remove('hidden');
                Array.from(input.files).forEach(file => {
                    const reader = new FileReader();
                    reader.onload = e => {
                        const div = document.createElement('div');
                        div.innerHTML = `<img src="${e.target.result}" class="w-full h-20 object-cover rounded-lg">`;
                        preview.appendChild(div);
                    };
                    reader.readAsDataURL(file);
                });
            }
        }
    </script>
    @endpush
</x-layouts.admin>
