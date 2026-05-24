<x-layouts.admin>
    <x-slot name="title">Pesan Masuk</x-slot>

    <div class="mb-5 bg-gray-900 rounded-2xl p-4 border border-gray-800">
        <form action="{{ route('admin.contacts.index') }}" method="GET" class="flex gap-3">
            <select name="status" class="px-4 py-2 bg-gray-800 border border-gray-700 rounded-xl text-white text-sm focus:outline-none focus:border-gold">
                <option value="">Semua Status</option>
                <option value="unread" {{ request('status') === 'unread' ? 'selected' : '' }}>Belum Dibaca</option>
                <option value="read" {{ request('status') === 'read' ? 'selected' : '' }}>Sudah Dibaca</option>
                <option value="replied" {{ request('status') === 'replied' ? 'selected' : '' }}>Dibalas</option>
            </select>
            <button type="submit" class="px-4 py-2 gradient-gold text-white rounded-xl text-sm">Filter</button>
        </form>
    </div>

    <div class="bg-gray-900 rounded-2xl border border-gray-800 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-800">
                        <th class="px-4 py-3.5 text-left text-xs font-semibold text-gray-400 uppercase">Pengirim</th>
                        <th class="px-4 py-3.5 text-left text-xs font-semibold text-gray-400 uppercase hidden md:table-cell">Properti</th>
                        <th class="px-4 py-3.5 text-left text-xs font-semibold text-gray-400 uppercase hidden lg:table-cell">Pesan</th>
                        <th class="px-4 py-3.5 text-center text-xs font-semibold text-gray-400 uppercase">Status</th>
                        <th class="px-4 py-3.5 text-center text-xs font-semibold text-gray-400 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    @forelse($contacts as $contact)
                    <tr class="hover:bg-gray-800/50 transition-colors {{ $contact->status === 'unread' ? 'bg-gold/5' : '' }}">
                        <td class="px-4 py-4">
                            <p class="font-medium text-white text-sm {{ $contact->status === 'unread' ? 'font-semibold' : '' }}">{{ $contact->name }}</p>
                            <p class="text-gray-400 text-xs">{{ $contact->email }}</p>
                            <p class="text-gray-400 text-xs">{{ $contact->phone }}</p>
                        </td>
                        <td class="px-4 py-4 hidden md:table-cell">
                            @if($contact->property)
                            <a href="{{ route('properties.show', $contact->property) }}" class="text-gold hover:underline text-sm" target="_blank">
                                {{ Str::limit($contact->property->title, 30) }}
                            </a>
                            @else
                            <span class="text-gray-500 text-sm">Umum</span>
                            @endif
                        </td>
                        <td class="px-4 py-4 hidden lg:table-cell">
                            <p class="text-gray-300 text-sm">{{ Str::limit($contact->message, 60) }}</p>
                            <p class="text-gray-500 text-xs mt-1">{{ $contact->created_at->diffForHumans() }}</p>
                        </td>
                        <td class="px-4 py-4 text-center">
                            @php
                                $statusColor = match($contact->status) {
                                    'unread' => 'bg-red-500/20 text-red-400',
                                    'read' => 'bg-blue-500/20 text-blue-400',
                                    'replied' => 'bg-emerald-500/20 text-emerald-400',
                                    default => 'bg-gray-500/20 text-gray-400',
                                };
                                $statusLabel = match($contact->status) {
                                    'unread' => 'Belum Dibaca',
                                    'read' => 'Dibaca',
                                    'replied' => 'Dibalas',
                                    default => $contact->status,
                                };
                            @endphp
                            <span class="text-xs px-2.5 py-1 rounded-full {{ $statusColor }}">{{ $statusLabel }}</span>
                        </td>
                        <td class="px-4 py-4">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.contacts.show', $contact) }}"
                                   class="w-8 h-8 bg-gray-700 hover:bg-blue-500/20 rounded-lg flex items-center justify-center text-gray-400 hover:text-blue-400 transition-all">
                                    <i class="fas fa-eye text-xs"></i>
                                </a>
                                <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" onsubmit="return confirm('Hapus pesan ini?')">
                                    @csrf @method('DELETE')
                                    <button class="w-8 h-8 bg-gray-700 hover:bg-red-500/20 rounded-lg flex items-center justify-center text-gray-400 hover:text-red-400 transition-all">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-12 text-gray-500">Belum ada pesan masuk</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($contacts->hasPages())
        <div class="px-4 py-4 border-t border-gray-800">{{ $contacts->links() }}</div>
        @endif
    </div>
</x-layouts.admin>
