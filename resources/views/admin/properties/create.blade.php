<x-layouts.admin>
    <x-slot name="title">Tambah Properti</x-slot>

    <div class="mb-6">
        <a href="{{ route('admin.properties.index') }}" class="text-gray-400 hover:text-gold text-sm flex items-center gap-1.5">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar
        </a>
    </div>

    <form action="{{ route('admin.properties.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            <!-- Left Column (Main Info) -->
            <div class="xl:col-span-2 space-y-6">

                <!-- Basic Info -->
                <div class="bg-gray-900 rounded-2xl p-6 border border-gray-800">
                    <h2 class="font-semibold text-white text-lg mb-5 flex items-center gap-2">
                        <i class="fas fa-info-circle text-gold"></i> Informasi Dasar
                    </h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1.5">Judul Properti *</label>
                            <input type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: Rumah Mewah 3 Lantai di Menteng"
                                   class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-gold @error('title') border-red-500 @enderror">
                            @error('title')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-1.5">Kategori *</label>
                                <select name="category_id" required class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white focus:outline-none focus:border-gold @error('category_id') border-red-500 @enderror">
                                    <option value="">Pilih Kategori</option>
                                    @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                                @error('category_id')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-1.5">Harga (Rp) *</label>
                                <input type="number" name="price" value="{{ old('price') }}" required min="0" placeholder="500000000"
                                       class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-gold @error('price') border-red-500 @enderror">
                                @error('price')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1.5">Deskripsi *</label>
                            <textarea name="description" rows="5" required placeholder="Deskripsi lengkap properti..."
                                      class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-gold resize-none @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>
                            @error('description')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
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
                            <label class="block text-sm font-medium text-gray-300 mb-1.5">Alamat Lengkap *</label>
                            <input type="text" name="address" value="{{ old('address') }}" required placeholder="Jl. Contoh No. 123"
                                   class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-gold @error('address') border-red-500 @enderror">
                            @error('address')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-1.5">Kota *</label>
                                <input type="text" name="city" value="{{ old('city') }}" required placeholder="Jakarta"
                                       class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-gold @error('city') border-red-500 @enderror">
                                @error('city')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-1.5">Provinsi *</label>
                                <input type="text" name="province" value="{{ old('province') }}" required placeholder="DKI Jakarta"
                                       class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-gold @error('province') border-red-500 @enderror">
                                @error('province')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-1.5">Kode Pos</label>
                                <input type="text" name="postal_code" value="{{ old('postal_code') }}" placeholder="12190"
                                       class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-gold">
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-1.5">Latitude</label>
                                <input type="number" step="any" name="latitude" value="{{ old('latitude') }}" placeholder="-6.2088"
                                       class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-gold">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-1.5">Longitude</label>
                                <input type="number" step="any" name="longitude" value="{{ old('longitude') }}" placeholder="106.8456"
                                       class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-gold">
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
                            ['name' => 'land_area', 'label' => 'LT (m²)', 'type' => 'number', 'required' => true],
                            ['name' => 'building_area', 'label' => 'LB (m²)', 'type' => 'number', 'required' => true],
                            ['name' => 'bedrooms', 'label' => 'Kamar Tidur', 'type' => 'number', 'required' => true],
                            ['name' => 'bathrooms', 'label' => 'Kamar Mandi', 'type' => 'number', 'required' => true],
                            ['name' => 'floors', 'label' => 'Lantai', 'type' => 'number', 'required' => true],
                            ['name' => 'garage', 'label' => 'Garasi/Carport', 'type' => 'number', 'required' => false],
                            ['name' => 'electricity', 'label' => 'Listrik (Watt)', 'type' => 'number', 'required' => false],
                            ['name' => 'year_built', 'label' => 'Tahun Dibangun', 'type' => 'number', 'required' => false],
                        ];
                        @endphp
                        @foreach($specFields as $field)
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1.5">{{ $field['label'] }} {{ $field['required'] ? '*' : '' }}</label>
                            <input type="{{ $field['type'] }}" name="{{ $field['name'] }}" value="{{ old($field['name']) }}" 
                                   {{ $field['required'] ? 'required' : '' }} min="0"
                                   class="w-full px-3 py-2.5 bg-gray-800 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-gold text-sm @error($field['name']) border-red-500 @enderror">
                            @error($field['name'])<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        @endforeach
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1.5">Sumber Air</label>
                            <input type="text" name="water_source" value="{{ old('water_source') }}" placeholder="PDAM, Sumur, dll"
                                   class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-gold">
                        </div>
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
                            $selectedFacilities = old('nearby_facilities', []);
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
                            <label class="block text-sm font-medium text-gray-300 mb-2">Keunggulan Properti</label>
                            @php
                            $advantageOptions = ['Bebas Banjir', 'Lokasi Strategis', 'Keamanan 24 Jam', 'Dekat Tol', 'Lingkungan Asri', 'Akses Mudah', 'View Bagus', 'Bebas Macet'];
                            $selectedAdvantages = old('advantages', []);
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

                <!-- Images -->
                <div class="bg-gray-900 rounded-2xl p-6 border border-gray-800">
                    <h2 class="font-semibold text-white text-lg mb-5 flex items-center gap-2">
                        <i class="fas fa-images text-gold"></i> Foto Properti
                    </h2>
                    <div class="border-2 border-dashed border-gray-700 rounded-xl p-8 text-center" id="dropZone">
                        <i class="fas fa-cloud-upload-alt text-4xl text-gray-500 mb-3 block"></i>
                        <p class="text-gray-400 mb-2">Seret foto ke sini atau klik untuk memilih</p>
                        <p class="text-gray-500 text-sm mb-4">JPG, PNG, WebP maks. 5MB per foto</p>
                        <label class="cursor-pointer px-4 py-2 bg-gray-700 hover:bg-gray-600 text-white rounded-xl text-sm transition-colors">
                            Pilih Foto
                            <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/jpg,image/webp" class="sr-only" id="imageInput" onchange="previewImages(this)">
                        </label>
                    </div>
                    <div id="imagePreview" class="grid grid-cols-3 md:grid-cols-5 gap-3 mt-4 hidden"></div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="space-y-6">
                <!-- Status & Settings -->
                <div class="bg-gray-900 rounded-2xl p-6 border border-gray-800">
                    <h2 class="font-semibold text-white text-lg mb-5 flex items-center gap-2">
                        <i class="fas fa-cog text-gold"></i> Pengaturan
                    </h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1.5">Status *</label>
                            <select name="status" required class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white focus:outline-none focus:border-gold">
                                <option value="active" {{ old('status') === 'active' ? 'selected' : 'selected' }}>Aktif - Dijual</option>
                                <option value="pending" {{ old('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="sold" {{ old('status') === 'sold' ? 'selected' : '' }}>Terjual</option>
                                <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1.5">Kondisi Properti *</label>
                            <select name="property_condition" required class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white focus:outline-none focus:border-gold">
                                <option value="new">Baru</option>
                                <option value="good" selected>Baik</option>
                                <option value="fair">Cukup</option>
                                <option value="needs_renovation">Perlu Renovasi</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1.5">Status Furnitur *</label>
                            <select name="furnished_status" required class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white focus:outline-none focus:border-gold">
                                <option value="unfurnished">Tanpa Furnitur</option>
                                <option value="semi_furnished">Semi Furnitur</option>
                                <option value="fully_furnished">Full Furnitur</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1.5">Sertifikat *</label>
                            <select name="certificate_type" required class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white focus:outline-none focus:border-gold">
                                <option value="SHM">SHM</option>
                                <option value="HGB">HGB</option>
                                <option value="SHSRS">SHSRS</option>
                                <option value="Girik">Girik</option>
                                <option value="Other">Lainnya</option>
                            </select>
                        </div>

                        <!-- Checkboxes -->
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
                                <input type="checkbox" name="{{ $toggle['name'] }}" value="1" {{ old($toggle['name']) ? 'checked' : '' }}
                                       class="w-4 h-4 rounded text-gold focus:ring-gold border-gray-600 bg-gray-700">
                                <i class="fas {{ $toggle['icon'] }} text-gold text-sm w-4 text-center"></i>
                                <span class="text-gray-300 text-sm">{{ $toggle['label'] }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Contact Info -->
                <div class="bg-gray-900 rounded-2xl p-6 border border-gray-800">
                    <h2 class="font-semibold text-white text-lg mb-5 flex items-center gap-2">
                        <i class="fas fa-user text-gold"></i> Info Agen
                    </h2>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1.5">Nama Agen</label>
                            <input type="text" name="agent_name" value="{{ old('agent_name') }}" placeholder="Nama lengkap agen"
                                   class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-gold text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1.5">WhatsApp</label>
                            <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number') }}" placeholder="+62812..."
                                   class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-gold text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1.5">Telepon Agen</label>
                            <input type="text" name="agent_phone" value="{{ old('agent_phone') }}" placeholder="+62812..."
                                   class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-gold text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1.5">Email Agen</label>
                            <input type="email" name="agent_email" value="{{ old('agent_email') }}" placeholder="agen@email.com"
                                   class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-gold text-sm">
                        </div>
                    </div>
                </div>

                <!-- Submit -->
                <div class="flex flex-col gap-3">
                    <button type="submit" class="w-full btn-gold justify-center py-4">
                        <i class="fas fa-save"></i> Simpan Properti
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
                Array.from(input.files).forEach((file, i) => {
                    const reader = new FileReader();
                    reader.onload = e => {
                        const div = document.createElement('div');
                        div.className = 'relative';
                        div.innerHTML = `
                            <img src="${e.target.result}" class="w-full h-20 object-cover rounded-lg">
                            ${i === 0 ? '<span class="absolute bottom-1 left-1 bg-gold text-white text-xs px-1.5 py-0.5 rounded">Utama</span>' : ''}
                        `;
                        preview.appendChild(div);
                    };
                    reader.readAsDataURL(file);
                });
            }
        }
    </script>
    @endpush
</x-layouts.admin>
