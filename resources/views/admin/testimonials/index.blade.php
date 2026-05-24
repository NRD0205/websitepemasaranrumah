<x-layouts.admin>
    <x-slot name="title">Testimoni</x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- List -->
        <div class="lg:col-span-2 space-y-4">
            @forelse($testimonials as $testimonial)
            <div class="bg-gray-900 rounded-2xl p-5 border border-gray-800" x-data="{ editing: false }">
                <div class="flex items-start gap-3">
                    <div class="w-12 h-12 rounded-full bg-gradient-to-br from-gold to-yellow-300 flex items-center justify-center text-white font-bold flex-shrink-0">
                        {{ substr($testimonial->name, 0, 1) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 mb-1">
                            <p class="font-semibold text-white">{{ $testimonial->name }}</p>
                            <div class="flex">
                                @for($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star text-xs {{ $i <= $testimonial->rating ? 'text-gold' : 'text-gray-600' }}"></i>
                                @endfor
                            </div>
                            <span class="text-xs px-2 py-0.5 rounded-full ml-auto {{ $testimonial->is_active ? 'bg-emerald-500/20 text-emerald-400' : 'bg-gray-500/20 text-gray-400' }}">
                                {{ $testimonial->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>
                        <p class="text-gray-400 text-xs mb-2">{{ $testimonial->position }}{{ $testimonial->company ? ' · ' . $testimonial->company : '' }}</p>
                        <p class="text-gray-300 text-sm italic">"{{ $testimonial->content }}"</p>
                    </div>
                </div>
                <div class="flex gap-2 mt-4 justify-end">
                    <button @click="editing = !editing" class="px-3 py-1.5 bg-gray-700 hover:bg-gold/20 text-gray-400 hover:text-gold rounded-lg text-sm transition-all">
                        <i class="fas fa-edit mr-1"></i> Edit
                    </button>
                    <form action="{{ route('admin.testimonials.destroy', $testimonial) }}" method="POST" onsubmit="return confirm('Hapus testimoni ini?')">
                        @csrf @method('DELETE')
                        <button class="px-3 py-1.5 bg-gray-700 hover:bg-red-500/20 text-gray-400 hover:text-red-400 rounded-lg text-sm transition-all">
                            <i class="fas fa-trash mr-1"></i> Hapus
                        </button>
                    </form>
                </div>

                <!-- Edit Form -->
                <div x-show="editing" class="mt-4 border-t border-gray-800 pt-4">
                    <form action="{{ route('admin.testimonials.update', $testimonial) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                        @csrf @method('PUT')
                        <div class="grid grid-cols-2 gap-3">
                            <input type="text" name="name" value="{{ $testimonial->name }}" required placeholder="Nama"
                                   class="px-3 py-2 bg-gray-800 border border-gray-700 rounded-xl text-white text-sm focus:outline-none focus:border-gold">
                            <input type="number" name="rating" value="{{ $testimonial->rating }}" min="1" max="5" required
                                   class="px-3 py-2 bg-gray-800 border border-gray-700 rounded-xl text-white text-sm focus:outline-none focus:border-gold">
                            <input type="text" name="position" value="{{ $testimonial->position }}" placeholder="Jabatan"
                                   class="px-3 py-2 bg-gray-800 border border-gray-700 rounded-xl text-white text-sm focus:outline-none focus:border-gold">
                            <input type="text" name="company" value="{{ $testimonial->company }}" placeholder="Perusahaan"
                                   class="px-3 py-2 bg-gray-800 border border-gray-700 rounded-xl text-white text-sm focus:outline-none focus:border-gold">
                        </div>
                        <textarea name="content" rows="3" required class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-xl text-white text-sm resize-none focus:outline-none focus:border-gold">{{ $testimonial->content }}</textarea>
                        <div class="flex items-center gap-3">
                            <label class="flex items-center gap-2 text-gray-300 text-sm">
                                <input type="checkbox" name="is_active" value="1" {{ $testimonial->is_active ? 'checked' : '' }} class="rounded text-gold"> Aktif
                            </label>
                            <button type="submit" class="px-4 py-2 gradient-gold text-white rounded-xl text-sm">Simpan</button>
                            <button type="button" @click="editing = false" class="px-4 py-2 bg-gray-700 text-gray-300 rounded-xl text-sm">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
            @empty
            <div class="bg-gray-900 rounded-2xl p-12 border border-gray-800 text-center text-gray-500">
                <i class="fas fa-star text-5xl text-gray-700 mb-3 block"></i>
                Belum ada testimoni
            </div>
            @endforelse
        </div>

        <!-- Add Form -->
        <div class="bg-gray-900 rounded-2xl p-5 border border-gray-800 h-fit">
            <h3 class="font-semibold text-white text-lg mb-5 flex items-center gap-2">
                <i class="fas fa-plus text-gold"></i> Tambah Testimoni
            </h3>
            <form action="{{ route('admin.testimonials.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1.5">Nama *</label>
                    <input type="text" name="name" required value="{{ old('name') }}" placeholder="Nama pembeli"
                           class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-gold">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1.5">Jabatan</label>
                        <input type="text" name="position" value="{{ old('position') }}" placeholder="Manager"
                               class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-gold text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1.5">Rating</label>
                        <select name="rating" class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white focus:outline-none focus:border-gold text-sm">
                            @for($i = 5; $i >= 1; $i--)
                            <option value="{{ $i }}">{{ $i }} Bintang</option>
                            @endfor
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1.5">Perusahaan</label>
                    <input type="text" name="company" value="{{ old('company') }}" placeholder="PT. Contoh"
                           class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-gold">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1.5">Testimoni *</label>
                    <textarea name="content" rows="4" required placeholder="Isi testimoni..."
                              class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-gold resize-none">{{ old('content') }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1.5">Urutan</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0"
                           class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white focus:outline-none focus:border-gold">
                </div>
                <label class="flex items-center gap-3">
                    <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 rounded text-gold bg-gray-700 border-gray-600">
                    <span class="text-gray-300 text-sm">Tampilkan di website</span>
                </label>
                <button type="submit" class="w-full btn-gold justify-center">
                    <i class="fas fa-plus"></i> Tambah Testimoni
                </button>
            </form>
        </div>
    </div>
</x-layouts.admin>
