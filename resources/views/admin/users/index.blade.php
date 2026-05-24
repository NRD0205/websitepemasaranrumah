<x-layouts.admin>
    <x-slot name="title">Pengguna</x-slot>

    <div class="mb-5 bg-gray-900 rounded-2xl p-4 border border-gray-800">
        <form action="{{ route('admin.users.index') }}" method="GET" class="flex gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email..."
                   class="flex-1 px-4 py-2 bg-gray-800 border border-gray-700 rounded-xl text-white text-sm placeholder-gray-500 focus:outline-none focus:border-gold">
            <button type="submit" class="px-4 py-2 gradient-gold text-white rounded-xl text-sm">Cari</button>
        </form>
    </div>

    <div class="bg-gray-900 rounded-2xl border border-gray-800 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-800">
                        <th class="px-4 py-3.5 text-left text-xs font-semibold text-gray-400 uppercase">Pengguna</th>
                        <th class="px-4 py-3.5 text-left text-xs font-semibold text-gray-400 uppercase hidden md:table-cell">Email</th>
                        <th class="px-4 py-3.5 text-center text-xs font-semibold text-gray-400 uppercase">Role</th>
                        <th class="px-4 py-3.5 text-center text-xs font-semibold text-gray-400 uppercase hidden lg:table-cell">Bergabung</th>
                        <th class="px-4 py-3.5 text-center text-xs font-semibold text-gray-400 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    @forelse($users as $user)
                    <tr class="hover:bg-gray-800/50 transition-colors">
                        <td class="px-4 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-gold to-yellow-300 flex items-center justify-center text-white font-bold flex-shrink-0">
                                    {{ substr($user->name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="font-medium text-white text-sm">{{ $user->name }}</p>
                                    <p class="text-gray-400 text-xs">{{ $user->phone ?? '-' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-4 hidden md:table-cell">
                            <span class="text-gray-300 text-sm">{{ $user->email }}</span>
                        </td>
                        <td class="px-4 py-4 text-center">
                            <span class="text-xs px-2.5 py-1 rounded-full {{ $user->is_admin ? 'bg-gold/20 text-gold' : 'bg-gray-500/20 text-gray-400' }}">
                                {{ $user->is_admin ? 'Admin' : 'User' }}
                            </span>
                        </td>
                        <td class="px-4 py-4 text-center hidden lg:table-cell">
                            <span class="text-gray-400 text-sm">{{ $user->created_at->format('d M Y') }}</span>
                        </td>
                        <td class="px-4 py-4">
                            <div class="flex items-center justify-center gap-2">
                                @if($user->id !== auth()->id())
                                <form action="{{ route('admin.users.toggle-admin', $user) }}" method="POST">
                                    @csrf
                                    <button type="submit" title="{{ $user->is_admin ? 'Jadikan User' : 'Jadikan Admin' }}"
                                            class="w-8 h-8 bg-gray-700 hover:bg-gold/20 rounded-lg flex items-center justify-center text-gray-400 hover:text-gold transition-all">
                                        <i class="fas {{ $user->is_admin ? 'fa-user' : 'fa-crown' }} text-xs"></i>
                                    </button>
                                </form>
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Hapus pengguna ini?')">
                                    @csrf @method('DELETE')
                                    <button class="w-8 h-8 bg-gray-700 hover:bg-red-500/20 rounded-lg flex items-center justify-center text-gray-400 hover:text-red-400 transition-all">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </form>
                                @else
                                <span class="text-gray-600 text-xs">Anda</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-12 text-gray-500">Belum ada pengguna</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
        <div class="px-4 py-4 border-t border-gray-800">{{ $users->links() }}</div>
        @endif
    </div>
</x-layouts.admin>
