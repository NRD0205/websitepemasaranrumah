<x-layouts.admin>
    <x-slot name="title">Daftar Properti</x-slot>

    <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 mb-6">
        <div>
            <p class="text-gray-400 text-sm">Total: <span class="text-white font-semibold">{{ $properties->total() }}</span> properti</p>
        </div>
        <a href="{{ route('admin.properties.create') }}" class="btn-gold text-sm">
            <i class="fas fa-plus"></i> Tambah Properti
        </a>
    </div>

    <!-- Filters -->
    <div class="bg-gray-900 rounded-2xl p-4 border border-gray-800 mb-5">
        <form action="{{ route('admin.properties.index') }}" method="GET" class="flex flex-wrap gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari properti..." 
                   class="flex-1 min-w-48 px-3 py-2 bg-gray-800 border border-gray-700 rounded-xl text-white text-sm placeholder-gray-500 focus:outline-none focus:border-gold">
            <select name="status" class="px-3 py-2 bg-gray-800 border border-gray-700 rounded-xl text-gray-300 text-sm focus:outline-none focus:border-gold">
                <option value="">Semua Status</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                <option value="sold" {{ request('status') === 'sold' ? 'selected' : '' }}>Terjual</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
            </select>
            <select name="category" class="px-3 py-2 bg-gray-800 border border-gray-700 rounded-xl text-gray-300 text-sm focus:outline-none focus:border-gold">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 gradient-gold text-white rounded-xl text-sm font-medium hover:opacity-90 transition-opacity">
                <i class="fas fa-search mr-1"></i> Filter
            </button>
            <a href="{{ route('admin.properties.index') }}" class="px-4 py-2 bg-gray-700 text-gray-300 rounded-xl text-sm hover:bg-gray-600 transition-colors">Reset</a>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-gray-900 rounded-2xl border border-gray-800 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-800">
                        <th class="px-4 py-3.5 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Properti</th>
                        <th class="px-4 py-3.5 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider hidden md:table-cell">Harga</th>
                        <th class="px-4 py-3.5 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider hidden lg:table-cell">Kategori</th>
                        <th class="px-4 py-3.5 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider hidden xl:table-cell">Kota</th>
                        <th class="px-4 py-3.5 text-center text-xs font-semibold text-gray-400 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3.5 text-center text-xs font-semibold text-gray-400 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    @forelse($properties as $property)
                    <tr class="hover:bg-gray-800/50 transition-colors">
                        <td class="px-4 py-4">
                            <div class="flex items-center gap-3">
                                @php
                                $img = $property->images->where('is_primary', true)->first() ?? $property->images->first();
                                @endphp
                                <div class="w-14 h-11 rounded-lg overflow-hidden flex-shrink-0 bg-gray-700">
                                    @if($img)
                                    <img src="{{ asset('storage/' . $img->image_path) }}" alt="" class="w-full h-full object-cover">
                                    @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-500 text-xs">
                                        <i class="fas fa-home"></i>
                                    </div>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <p class="font-medium text-white text-sm truncate max-w-xs">{{ $property->title }}</p>
                                    <p class="text-gray-400 text-xs">{{ $property->bedrooms }}KT · {{ $property->bathrooms }}KM</p>
                                    @if($property->featured)
                                    <span class="text-xs text-gold"><i class="fas fa-star mr-0.5"></i>Unggulan</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-4 hidden md:table-cell">
                            <p class="text-gold font-semibold text-sm">{{ $property->formatted_price }}</p>
                        </td>
                        <td class="px-4 py-4 hidden lg:table-cell">
                            <span class="text-gray-300 text-sm">{{ $property->category->name ?? '-' }}</span>
                        </td>
                        <td class="px-4 py-4 hidden xl:table-cell">
                            <span class="text-gray-300 text-sm">{{ $property->city }}</span>
                        </td>
                        <td class="px-4 py-4 text-center">
                            <span class="text-xs px-2.5 py-1 rounded-full font-medium
                                @if($property->status === 'active') bg-emerald-500/20 text-emerald-400
                                @elseif($property->status === 'sold') bg-red-500/20 text-red-400
                                @elseif($property->status === 'pending') bg-yellow-500/20 text-yellow-400
                                @else bg-gray-500/20 text-gray-400 @endif">
                                {{ ucfirst($property->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-4">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('properties.show', $property) }}" target="_blank" title="Lihat"
                                   class="w-8 h-8 bg-gray-700 hover:bg-blue-500/20 rounded-lg flex items-center justify-center text-gray-400 hover:text-blue-400 transition-all">
                                    <i class="fas fa-eye text-xs"></i>
                                </a>
                                <a href="{{ route('admin.properties.edit', $property) }}" title="Edit"
                                   class="w-8 h-8 bg-gray-700 hover:bg-gold/20 rounded-lg flex items-center justify-center text-gray-400 hover:text-gold transition-all">
                                    <i class="fas fa-edit text-xs"></i>
                                </a>
                                <form action="{{ route('admin.properties.destroy', $property) }}" method="POST" 
                                      onsubmit="return confirm('Hapus properti ini? Tindakan tidak dapat dibatalkan.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" title="Hapus"
                                            class="w-8 h-8 bg-gray-700 hover:bg-red-500/20 rounded-lg flex items-center justify-center text-gray-400 hover:text-red-400 transition-all">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-16 text-gray-500">
                            <i class="fas fa-building text-5xl mb-3 block text-gray-700"></i>
                            Belum ada properti
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($properties->hasPages())
        <div class="px-4 py-4 border-t border-gray-800">
            {{ $properties->links() }}
        </div>
        @endif
    </div>
</x-layouts.admin>
