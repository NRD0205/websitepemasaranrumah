@props(['property'])

@php
    $primaryImage = $property->images->where('is_primary', true)->first() ?? $property->images->first();
    $imageUrl = $primaryImage ? asset('storage/' . $primaryImage->image_path) : 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=600&q=80';
    $isFavorited = auth()->check() ? auth()->user()->hasFavorited($property) : false;
@endphp

<div class="bg-white dark:bg-gray-800 rounded-2xl overflow-hidden shadow-md card-hover border border-gray-100 dark:border-gray-700 group">
    <!-- Image -->
    <div class="relative overflow-hidden h-56">
        <img src="{{ $imageUrl }}" alt="{{ $property->title }}" 
             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
             loading="lazy">
        
        <!-- Badges -->
        <div class="absolute top-3 left-3 flex flex-col gap-1.5">
            @if($property->featured)
            <span class="gradient-gold text-white text-xs font-bold px-2.5 py-1 rounded-full shadow-md">
                <i class="fas fa-star mr-1"></i>Unggulan
            </span>
            @endif
            <span class="text-xs font-semibold px-2.5 py-1 rounded-full shadow-md
                @if($property->status === 'active') bg-emerald-500 text-white
                @elseif($property->status === 'sold') bg-red-500 text-white
                @else bg-yellow-500 text-white @endif">
                {{ $property->status === 'active' ? 'Dijual' : ($property->status === 'sold' ? 'Terjual' : 'Pending') }}
            </span>
        </div>

        <!-- Favorite Button -->
        <button onclick="toggleFavorite({{ $property->id }}, this)" 
                class="absolute top-3 right-3 w-9 h-9 bg-white/90 dark:bg-gray-800/90 backdrop-blur-sm rounded-full flex items-center justify-center shadow-md hover:scale-110 transition-all favorite-btn"
                data-favorited="{{ $isFavorited ? 'true' : 'false' }}">
            <i class="fas fa-heart text-sm {{ $isFavorited ? 'text-red-500' : 'text-gray-400' }}"></i>
        </button>

        <!-- Category -->
        <div class="absolute bottom-3 left-3">
            <span class="bg-black/50 backdrop-blur-sm text-white text-xs px-2.5 py-1 rounded-full">
                {{ $property->category->name ?? 'Properti' }}
            </span>
        </div>
    </div>

    <!-- Content -->
    <div class="p-5">
        <!-- Price -->
        <p class="text-gold font-bold text-xl mb-1.5">{{ $property->formatted_price }}</p>

        <!-- Title -->
        <h3 class="font-semibold text-gray-900 dark:text-white text-lg leading-tight mb-2 line-clamp-1">
            {{ $property->title }}
        </h3>

        <!-- Location -->
        <div class="flex items-center text-gray-500 dark:text-gray-400 text-sm mb-4">
            <i class="fas fa-map-marker-alt text-gold mr-1.5 text-xs"></i>
            <span class="line-clamp-1">{{ $property->city }}, {{ $property->province }}</span>
        </div>

        <!-- Specs -->
        <div class="grid grid-cols-3 gap-2 py-4 border-t border-b border-gray-100 dark:border-gray-700 mb-4">
            <div class="flex flex-col items-center">
                <div class="flex items-center text-gray-600 dark:text-gray-400 text-sm">
                    <i class="fas fa-bed text-gold mr-1.5"></i>
                    <span class="font-medium text-gray-900 dark:text-white">{{ $property->bedrooms }}</span>
                </div>
                <span class="text-xs text-gray-400 mt-0.5">Kamar</span>
            </div>
            <div class="flex flex-col items-center">
                <div class="flex items-center text-gray-600 dark:text-gray-400 text-sm">
                    <i class="fas fa-bath text-gold mr-1.5"></i>
                    <span class="font-medium text-gray-900 dark:text-white">{{ $property->bathrooms }}</span>
                </div>
                <span class="text-xs text-gray-400 mt-0.5">Mandi</span>
            </div>
            <div class="flex flex-col items-center">
                <div class="flex items-center text-gray-600 dark:text-gray-400 text-sm">
                    <i class="fas fa-car text-gold mr-1.5"></i>
                    <span class="font-medium text-gray-900 dark:text-white">{{ $property->garage }}</span>
                </div>
                <span class="text-xs text-gray-400 mt-0.5">Garasi</span>
            </div>
        </div>

        <!-- Area & CTA -->
        <div class="flex items-center justify-between">
            <div class="text-xs text-gray-500 dark:text-gray-400 space-y-1">
                <div><span class="font-medium text-gray-700 dark:text-gray-300">LT:</span> {{ number_format($property->land_area) }} m²</div>
                <div><span class="font-medium text-gray-700 dark:text-gray-300">LB:</span> {{ number_format($property->building_area) }} m²</div>
            </div>
            <a href="{{ route('properties.show', $property) }}" 
               class="gradient-gold text-white text-sm font-semibold px-4 py-2 rounded-xl hover:opacity-90 transition-all hover:scale-105 shadow-md">
                Lihat Detail
            </a>
        </div>
    </div>
</div>
