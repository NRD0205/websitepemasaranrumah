<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Property extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id', 'user_id', 'title', 'slug', 'description', 'price',
        'address', 'city', 'province', 'postal_code',
        'land_area', 'building_area', 'bedrooms', 'bathrooms', 'floors', 'garage',
        'electricity', 'water_source', 'wifi_available', 'furnished_status',
        'property_condition', 'certificate_type', 'legal_status', 'imb_status',
        'tax_status', 'mortgage_available', 'nearby_facilities', 'advantages',
        'latitude', 'longitude', 'google_maps_embed', 'whatsapp_number',
        'agent_name', 'agent_phone', 'agent_email',
        'status', 'featured', 'views', 'year_built',
        'kitchen', 'living_room', 'dining_room', 'carport',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'land_area' => 'decimal:2',
        'building_area' => 'decimal:2',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'wifi_available' => 'boolean',
        'legal_status' => 'boolean',
        'imb_status' => 'boolean',
        'tax_status' => 'boolean',
        'mortgage_available' => 'boolean',
        'featured' => 'boolean',
        'nearby_facilities' => 'array',
        'advantages' => 'array',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(PropertyImage::class)->orderBy('sort_order');
    }

    public function primaryImage(): HasMany
    {
        return $this->hasMany(PropertyImage::class)->where('is_primary', true);
    }

    public function favoritedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
    }

    public function contacts(): HasMany
    {
        return $this->hasMany(Contact::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public function getPrimaryImageUrlAttribute(): string
    {
        $primary = $this->images->where('is_primary', true)->first()
            ?? $this->images->first();
        return $primary
            ? asset('storage/' . $primary->image_path)
            : asset('images/property-placeholder.jpg');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeFeatured($query)
    {
        return $query->where('featured', true);
    }
}
