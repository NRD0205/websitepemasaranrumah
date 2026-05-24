<x-layouts.admin>
    <x-slot name="title">Detail Pesan</x-slot>

    <div class="max-w-3xl">
        <div class="bg-gray-900 rounded-2xl border border-gray-800 overflow-hidden">
            <div class="p-5 border-b border-gray-800 flex items-center justify-between">
                <h3 class="font-semibold text-white">Detail Pesan</h3>
                <a href="{{ route('admin.contacts.index') }}" class="text-gray-400 hover:text-white text-sm transition-colors">
                    <i class="fas fa-arrow-left mr-1"></i> Kembali
                </a>
            </div>
            <div class="p-5 space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-gray-500 text-xs uppercase font-semibold mb-1">Nama</p>
                        <p class="text-white">{{ $contact->name }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-xs uppercase font-semibold mb-1">Status</p>
                        @php
                            $statusColor = match($contact->status) {
                                'unread' => 'bg-red-500/20 text-red-400',
                                'read' => 'bg-blue-500/20 text-blue-400',
                                'replied' => 'bg-emerald-500/20 text-emerald-400',
                                default => 'bg-gray-500/20 text-gray-400',
                            };
                        @endphp
                        <span class="text-xs px-2.5 py-1 rounded-full {{ $statusColor }}">{{ ucfirst($contact->status) }}</span>
                    </div>
                    <div>
                        <p class="text-gray-500 text-xs uppercase font-semibold mb-1">Email</p>
                        <a href="mailto:{{ $contact->email }}" class="text-gold hover:underline">{{ $contact->email }}</a>
                    </div>
                    <div>
                        <p class="text-gray-500 text-xs uppercase font-semibold mb-1">No. Telepon</p>
                        <a href="tel:{{ $contact->phone }}" class="text-gold hover:underline">{{ $contact->phone }}</a>
                    </div>
                    @if($contact->property)
                    <div class="col-span-2">
                        <p class="text-gray-500 text-xs uppercase font-semibold mb-1">Properti Ditanyakan</p>
                        <a href="{{ route('properties.show', $contact->property) }}" target="_blank" class="text-gold hover:underline">
                            {{ $contact->property->title }}
                        </a>
                    </div>
                    @endif
                    <div>
                        <p class="text-gray-500 text-xs uppercase font-semibold mb-1">Tanggal</p>
                        <p class="text-white">{{ $contact->created_at->format('d M Y H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-xs uppercase font-semibold mb-1">Tipe</p>
                        <p class="text-white">{{ ucfirst($contact->type ?? 'general') }}</p>
                    </div>
                </div>

                <div>
                    <p class="text-gray-500 text-xs uppercase font-semibold mb-2">Pesan</p>
                    <div class="bg-gray-800 rounded-xl p-4 text-gray-200 leading-relaxed">{{ $contact->message }}</div>
                </div>

                <div class="flex gap-3 pt-2">
                    <a href="mailto:{{ $contact->email }}?subject=Re: Pertanyaan Properti"
                       class="btn-gold">
                        <i class="fas fa-reply"></i> Balas via Email
                    </a>
                    @if($contact->phone)
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $contact->phone) }}"
                       target="_blank"
                       class="flex items-center gap-2 px-5 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white rounded-xl font-medium transition-colors">
                        <i class="fab fa-whatsapp"></i> WhatsApp
                    </a>
                    @endif
                    <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" onsubmit="return confirm('Hapus pesan ini?')" class="ml-auto">
                        @csrf @method('DELETE')
                        <button class="px-4 py-2.5 bg-gray-700 hover:bg-red-500/20 text-gray-400 hover:text-red-400 rounded-xl transition-all">
                            <i class="fas fa-trash mr-1"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-layouts.admin>
