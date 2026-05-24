<x-layouts.admin>
    <x-slot name="title">Kategori</x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Category List -->
        <div class="lg:col-span-2 bg-gray-900 rounded-2xl border border-gray-800 overflow-hidden">
            <div class="p-4 border-b border-gray-800 flex items-center justify-between">
                <h3 class="font-semibold text-white">Daftar Kategori</h3>
                <span class="text-gray-400 text-sm">{{ $categories->count() }} kategori</span>
            </div>
            <div class="divide-y divide-gray-800">
                @forelse($categories as $category)
                <div class="flex items-center gap-3 p-4 hover:bg-gray-800/50 transition-colors" x-data="{ editing: false }">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center text-lg flex-shrink-0"
                         style="background-color: {{ $category->color }}20; color: {{ $category->color }}">
                        <i class="fas {{ $category->icon ?? 'fa-home' }}"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-medium text-white">{{ $category->name }}</p>
                        <p class="text-gray-400 text-sm">{{ $category->properties_count }} properti</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs px-2 py-1 rounded-full {{ $category->is_active ? 'bg-emerald-500/20 text-emerald-400' : 'bg-gray-500/20 text-gray-400' }}">
                            {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                        <button @click="editing = !editing" class="w-8 h-8 bg-gray-700 hover:bg-gold/20 rounded-lg flex items-center justify-center text-gray-400 hover:text-gold transition-all">
                            <i class="fas fa-edit text-xs"></i>
                        </button>
                        @if($category->properties_count === 0)
                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                            @csrf @method('DELETE')
                            <button class="w-8 h-8 bg-gray-700 hover:bg-red-500/20 rounded-lg flex items-center justify-center text-gray-400 hover:text-red-400 transition-all">
                                <i class="fas fa-trash text-xs"></i>
                            </button>
                        </form>
                        @endif
                    </div>
                </div>

                <!-- Inline Edit Form -->
                <div x-show="editing" @click.outside="editing = false" class="px-4 pb-4 bg-gray-800/50">
                    <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="flex flex-wrap gap-3 mt-2">
                        @csrf @method('PUT')
                        <input type="text" name="name" value="{{ $category->name }}" required placeholder="Nama"
                               class="flex-1 min-w-32 px-3 py-2 bg-gray-700 border border-gray-600 rounded-xl text-white text-sm focus:outline-none focus:border-gold">
                        <input type="text" name="icon" value="{{ $category->icon }}" placeholder="fa-home"
                               class="w-32 px-3 py-2 bg-gray-700 border border-gray-600 rounded-xl text-white text-sm focus:outline-none focus:border-gold">
                        <input type="color" name="color" value="{{ $category->color }}" 
                               class="w-12 h-10 rounded-xl cursor-pointer bg-gray-700 border border-gray-600 p-1">
                        <input type="number" name="sort_order" value="{{ $category->sort_order }}" placeholder="Urutan"
                               class="w-20 px-3 py-2 bg-gray-700 border border-gray-600 rounded-xl text-white text-sm focus:outline-none focus:border-gold">
                        <label class="flex items-center gap-2 text-gray-300 text-sm">
                            <input type="checkbox" name="is_active" value="1" {{ $category->is_active ? 'checked' : '' }} class="rounded text-gold"> Aktif
                        </label>
                        <button type="submit" class="px-4 py-2 gradient-gold text-white rounded-xl text-sm font-medium">Simpan</button>
                    </form>
                </div>
                @empty
                <div class="p-8 text-center text-gray-500">Belum ada kategori</div>
                @endforelse
            </div>
        </div>

        <!-- Add Category Form -->
        <div class="bg-gray-900 rounded-2xl p-5 border border-gray-800 h-fit">
            <h3 class="font-semibold text-white text-lg mb-5 flex items-center gap-2">
                <i class="fas fa-plus text-gold"></i> Tambah Kategori
            </h3>
            <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1.5">Nama Kategori *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Rumah"
                           class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-gold">
                    @error('name')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1.5">Icon (Font Awesome)</label>
                    <input type="text" name="icon" value="{{ old('icon', 'fa-home') }}" placeholder="fa-home"
                           class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-gold">
                    <p class="text-gray-500 text-xs mt-1">Contoh: fa-home, fa-building, fa-tree</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1.5">Warna</label>
                    <div class="flex items-center gap-3">
                        <input type="color" name="color" value="{{ old('color', '#D4AF37') }}"
                               class="w-12 h-10 rounded-xl cursor-pointer bg-gray-800 border border-gray-700 p-1">
                        <input type="text" value="#D4AF37" placeholder="#D4AF37" class="flex-1 px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white focus:outline-none focus:border-gold text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1.5">Deskripsi</label>
                    <textarea name="description" rows="2" placeholder="Deskripsi singkat..."
                              class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-gold resize-none text-sm">{{ old('description') }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1.5">Urutan</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0"
                           class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white focus:outline-none focus:border-gold">
                </div>
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 rounded text-gold focus:ring-gold border-gray-600 bg-gray-700">
                    <span class="text-gray-300 text-sm">Aktifkan kategori</span>
                </label>
                <button type="submit" class="w-full btn-gold justify-center">
                    <i class="fas fa-plus"></i> Tambah Kategori
                </button>
            </form>
        </div>
    </div>
</x-layouts.admin>
