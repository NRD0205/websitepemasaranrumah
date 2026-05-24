<x-app-layout>
    <x-slot name="title">Wishlist Saya</x-slot>

    <div class="bg-gray-950 pt-28 pb-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="font-playfair text-4xl font-bold text-white mb-2">Wishlist Saya</h1>
            <p class="text-gray-400">Properti yang Anda simpan untuk referensi nanti</p>
        </div>
    </div>

    <section class="py-10 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @forelse($favorites as $property)
            @if($loop->first)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @endif
                <x-property-card :property="$property" />
            @if($loop->last)
            </div>
            @endif
            @empty
            <div class="text-center py-24">
                <div class="w-28 h-28 bg-white dark:bg-gray-800 rounded-full flex items-center justify-center mx-auto mb-6 shadow-md">
                    <i class="fas fa-heart text-5xl text-gray-200 dark:text-gray-600"></i>
                </div>
                <h3 class="text-2xl font-semibold text-gray-700 dark:text-gray-300 mb-3">Wishlist Kosong</h3>
                <p class="text-gray-500 dark:text-gray-400 mb-8">Simpan properti favorit Anda untuk melihatnya nanti</p>
                <a href="{{ route('properties.index') }}" class="btn-gold">
                    <i class="fas fa-search"></i> Jelajahi Properti
                </a>
            </div>
            @endforelse

            @if($favorites->hasPages())
            <div class="mt-10 flex justify-center">
                {{ $favorites->links() }}
            </div>
            @endif
        </div>
    </section>

    @push('scripts')
    <script>
        function toggleFavorite(propertyId, btn) {
            fetch(`/properti/${propertyId}/favorit`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json',
                }
            })
            .then(r => r.json())
            .then(data => {
                if (!data.favorited) {
                    btn.closest('.bg-white, .dark\\:bg-gray-800').remove();
                }
            });
        }
    </script>
    @endpush
</x-app-layout>
