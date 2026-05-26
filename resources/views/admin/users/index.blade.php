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
                            @if($user->role === 'super_admin')
                            <span class="text-xs px-2.5 py-1 rounded-full bg-red-500/20 text-red-400 font-semibold border border-red-500/30">
                                Super Admin
                            </span>
                            @elseif($user->role === 'seller')
                            <span class="text-xs px-2.5 py-1 rounded-full bg-blue-500/20 text-blue-400 font-semibold border border-blue-500/30">
                                Penjual
                            </span>
                            @else
                            <span class="text-xs px-2.5 py-1 rounded-full bg-gray-500/20 text-gray-400 font-semibold border border-gray-800">
                                Pembeli
                            </span>
                            @endif
                        </td>
                        <td class="px-4 py-4 text-center hidden lg:table-cell">
                            <span class="text-gray-400 text-sm">{{ $user->created_at->format('d M Y') }}</span>
                        </td>
                        <td class="px-4 py-4">
                            <div class="flex items-center justify-center gap-3">
                                @if($user->id !== auth()->id())
                                <form action="{{ route('admin.users.update-role', $user) }}" method="POST" class="flex items-center gap-1.5">
                                    @csrf
                                    <select name="role" onchange="this.form.submit()" 
                                            class="px-2 py-1 bg-gray-800 border border-gray-700 rounded-lg text-xs text-gray-300 focus:outline-none focus:border-gold cursor-pointer transition-colors">
                                        <option value="buyer" {{ $user->role === 'buyer' ? 'selected' : '' }}>Pembeli</option>
                                        <option value="seller" {{ $user->role === 'seller' ? 'selected' : '' }}>Penjual</option>
                                        <option value="super_admin" {{ $user->role === 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                                    </select>
                                </form>
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" data-confirm="Hapus pengguna ini?">
                                    @csrf @method('DELETE')
                                    <button class="w-8 h-8 bg-gray-750 hover:bg-red-500/20 rounded-lg flex items-center justify-center text-gray-400 hover:text-red-400 transition-all" title="Hapus Pengguna">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </form>
                                @else
                                <span class="text-gold text-xs font-semibold bg-gold/10 px-2.5 py-1 rounded-lg border border-gold/20">Anda</span>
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
