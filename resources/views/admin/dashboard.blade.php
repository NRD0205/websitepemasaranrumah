<x-layouts.admin>
    <x-slot name="title">Dashboard</x-slot>

    <!-- Stats Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        @php
        $isSuperAdmin = auth()->user()->isSuperAdmin();
        $cards = [
            ['label' => 'Total Properti', 'value' => $stats['total_properties'], 'icon' => 'fa-building', 'color' => 'from-blue-500 to-blue-600'],
            ['label' => 'Properti Aktif', 'value' => $stats['active_properties'], 'icon' => 'fa-check-circle', 'color' => 'from-emerald-500 to-emerald-600'],
            ['label' => 'Terjual', 'value' => $stats['sold_properties'], 'icon' => 'fa-handshake', 'color' => 'from-purple-500 to-purple-600'],
        ];
        if ($isSuperAdmin) {
            $cards[] = ['label' => 'Total Pengguna', 'value' => $stats['total_users'], 'icon' => 'fa-users', 'color' => 'from-gold to-yellow-400'];
        } else {
            $cards[] = ['label' => 'Properti Unggulan', 'value' => $stats['featured_properties'], 'icon' => 'fa-star', 'color' => 'from-gold to-yellow-400'];
        }
        @endphp
        @foreach($cards as $card)
        <div class="bg-gray-900 rounded-2xl p-5 border border-gray-800">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br {{ $card['color'] }} flex items-center justify-center">
                    <i class="fas {{ $card['icon'] }} text-white"></i>
                </div>
            </div>
            <p class="text-2xl font-bold text-white mb-1">{{ number_format($card['value']) }}</p>
            <p class="text-gray-400 text-sm">{{ $card['label'] }}</p>
        </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- More Stats -->
        <div class="grid grid-cols-2 gap-4">
            @php
            if ($isSuperAdmin) {
                $moreCards = [
                    ['label' => 'Properti Featured', 'value' => $stats['featured_properties'], 'icon' => 'fa-star', 'color' => 'text-gold'],
                    ['label' => 'Total Kategori', 'value' => $stats['total_categories'], 'icon' => 'fa-tags', 'color' => 'text-blue-400'],
                    ['label' => 'Total Pesan', 'value' => $stats['total_contacts'], 'icon' => 'fa-envelope', 'color' => 'text-purple-400'],
                    ['label' => 'Pesan Belum Dibaca', 'value' => $stats['unread_contacts'], 'icon' => 'fa-bell', 'color' => 'text-red-400'],
                ];
            } else {
                $moreCards = [
                    ['label' => 'Total Pesan Masuk', 'value' => $stats['total_contacts'], 'icon' => 'fa-envelope', 'color' => 'text-purple-400'],
                    ['label' => 'Pesan Belum Dibaca', 'value' => $stats['unread_contacts'], 'icon' => 'fa-bell', 'color' => 'text-red-400'],
                ];
            }
            @endphp
            @foreach($moreCards as $card)
            <div class="bg-gray-900 rounded-2xl p-4 border border-gray-800">
                <i class="fas {{ $card['icon'] }} {{ $card['color'] }} text-xl mb-3 block"></i>
                <p class="text-xl font-bold text-white">{{ number_format($card['value']) }}</p>
                <p class="text-gray-400 text-xs mt-1">{{ $card['label'] }}</p>
            </div>
            @endforeach
        </div>

        <!-- Quick Actions -->
        <div class="bg-gray-900 rounded-2xl p-5 border border-gray-800">
            <h3 class="font-semibold text-white text-lg mb-4">Aksi Cepat</h3>
            <div class="space-y-2">
                <a href="{{ route('admin.properties.create') }}" class="flex items-center gap-3 p-3 bg-gray-800 hover:bg-gray-750 rounded-xl transition-colors group">
                    <div class="w-9 h-9 gradient-gold rounded-lg flex items-center justify-center text-white">
                        <i class="fas fa-plus"></i>
                    </div>
                    <span class="text-gray-300 group-hover:text-white font-medium text-sm">Tambah Properti Baru</span>
                    <i class="fas fa-chevron-right ml-auto text-gray-500 text-xs group-hover:text-gold"></i>
                </a>
                @if($isSuperAdmin)
                <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3 p-3 bg-gray-800 hover:bg-gray-750 rounded-xl transition-colors group">
                    <div class="w-9 h-9 bg-blue-500/20 rounded-lg flex items-center justify-center text-blue-400">
                        <i class="fas fa-tags"></i>
                    </div>
                    <span class="text-gray-300 group-hover:text-white font-medium text-sm">Kelola Kategori</span>
                    <i class="fas fa-chevron-right ml-auto text-gray-500 text-xs group-hover:text-gold"></i>
                </a>
                @endif
                <a href="{{ route('admin.contacts.index') }}" class="flex items-center gap-3 p-3 bg-gray-800 hover:bg-gray-750 rounded-xl transition-colors group">
                    <div class="w-9 h-9 bg-red-500/20 rounded-lg flex items-center justify-center text-red-400">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <span class="text-gray-300 group-hover:text-white font-medium text-sm">Lihat Pesan Masuk</span>
                    @if($stats['unread_contacts'] > 0)
                    <span class="ml-auto bg-red-500 text-white text-xs px-1.5 py-0.5 rounded-full">{{ $stats['unread_contacts'] }}</span>
                    @endif
                </a>
                @if($isSuperAdmin)
                <a href="{{ route('admin.testimonials.index') }}" class="flex items-center gap-3 p-3 bg-gray-800 hover:bg-gray-750 rounded-xl transition-colors group">
                    <div class="w-9 h-9 bg-yellow-500/20 rounded-lg flex items-center justify-center text-yellow-400">
                        <i class="fas fa-star"></i>
                    </div>
                    <span class="text-gray-300 group-hover:text-white font-medium text-sm">Kelola Testimoni</span>
                    <i class="fas fa-chevron-right ml-auto text-gray-500 text-xs group-hover:text-gold"></i>
                </a>
                @endif
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Latest Properties -->
        <div class="lg:col-span-2 bg-gray-900 rounded-2xl p-5 border border-gray-800">
            <div class="flex items-center justify-between mb-5">
                <h3 class="font-semibold text-white text-lg">Properti Terbaru</h3>
                <a href="{{ route('admin.properties.index') }}" class="text-gold text-sm hover:underline">Lihat semua</a>
            </div>
            <div class="space-y-3">
                @forelse($latestProperties as $property)
                <div class="flex items-center gap-3 p-3 bg-gray-800 rounded-xl">
                    @php
                    $img = $property->images->where('is_primary', true)->first() ?? $property->images->first();
                    @endphp
                    <div class="w-14 h-12 rounded-lg overflow-hidden flex-shrink-0 bg-gray-700">
                        @if($img)
                        <img src="{{ asset('storage/' . $img->image_path) }}" alt="" class="w-full h-full object-cover">
                        @else
                        <div class="w-full h-full flex items-center justify-center text-gray-500">
                            <i class="fas fa-home"></i>
                        </div>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-medium text-white text-sm truncate">{{ $property->title }}</p>
                        <p class="text-gray-400 text-xs">{{ $property->city }} · {{ $property->formatted_price }}</p>
                    </div>
                    <span class="text-xs px-2 py-1 rounded-full flex-shrink-0
                        @if($property->status === 'active') bg-emerald-500/20 text-emerald-400
                        @elseif($property->status === 'sold') bg-red-500/20 text-red-400
                        @else bg-yellow-500/20 text-yellow-400 @endif">
                        {{ ucfirst($property->status) }}
                    </span>
                    <a href="{{ route('admin.properties.edit', $property) }}" class="text-gray-400 hover:text-gold p-1 flex-shrink-0">
                        <i class="fas fa-edit text-sm"></i>
                    </a>
                </div>
                @empty
                <p class="text-gray-500 text-sm text-center py-6">Belum ada properti</p>
                @endforelse
            </div>
        </div>

        <!-- Latest Contacts -->
        <div class="bg-gray-900 rounded-2xl p-5 border border-gray-800">
            <div class="flex items-center justify-between mb-5">
                <h3 class="font-semibold text-white text-lg">Pesan Terbaru</h3>
                <a href="{{ route('admin.contacts.index') }}" class="text-gold text-sm hover:underline">Lihat semua</a>
            </div>
            <div class="space-y-3">
                @forelse($latestContacts as $contact)
                <a href="{{ route('admin.contacts.show', $contact) }}" class="block p-3 bg-gray-800 rounded-xl hover:bg-gray-750 transition-colors">
                    <div class="flex items-center gap-2 mb-1">
                        <div class="w-7 h-7 rounded-full bg-gradient-to-br from-gold to-yellow-300 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                            {{ substr($contact->name, 0, 1) }}
                        </div>
                        <p class="font-medium text-white text-sm truncate">{{ $contact->name }}</p>
                        @if($contact->status === 'unread')
                        <span class="w-2 h-2 bg-red-500 rounded-full flex-shrink-0 ml-auto"></span>
                        @endif
                    </div>
                    <p class="text-gray-400 text-xs line-clamp-2">{{ $contact->message }}</p>
                </a>
                @empty
                <p class="text-gray-500 text-sm text-center py-6">Belum ada pesan</p>
                @endforelse
            </div>
        </div>
    </div>
</x-layouts.admin>
