<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Property;
use App\Models\PropertyImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PropertyController extends Controller
{
    public function index(Request $request)
    {
        $query = Property::with(['category', 'images'])->latest();

        if (!Auth::user()->isSuperAdmin()) {
            $query->where('user_id', Auth::id());
        }

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', "%{$request->search}%")
                  ->orWhere('city', 'like', "%{$request->search}%");
            });
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->category) {
            $query->where('category_id', $request->category);
        }

        $properties = $query->paginate(15)->withQueryString();
        $categories = Category::all();

        return view('admin.properties.index', compact('properties', 'categories'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        return view('admin.properties.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'address' => ['required', 'string', 'max:500'],
            'city' => ['required', 'string', 'max:100'],
            'province' => ['required', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:10'],
            'land_area' => ['required', 'numeric', 'min:0'],
            'building_area' => ['required', 'numeric', 'min:0'],
            'bedrooms' => ['required', 'integer', 'min:0'],
            'bathrooms' => ['required', 'integer', 'min:0'],
            'floors' => ['required', 'integer', 'min:1'],
            'garage' => ['nullable', 'integer', 'min:0'],
            'electricity' => ['nullable', 'integer', 'min:0'],
            'water_source' => ['nullable', 'string', 'max:100'],
            'wifi_available' => ['boolean'],
            'furnished_status' => ['required', 'in:unfurnished,semi_furnished,fully_furnished'],
            'property_condition' => ['required', 'in:new,good,fair,needs_renovation'],
            'certificate_type' => ['required', 'in:SHM,HGB,SHSRS,Girik,Other'],
            'legal_status' => ['boolean'],
            'imb_status' => ['boolean'],
            'tax_status' => ['boolean'],
            'mortgage_available' => ['boolean'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'whatsapp_number' => ['nullable', 'string', 'max:20'],
            'agent_name' => ['nullable', 'string', 'max:100'],
            'agent_phone' => ['nullable', 'string', 'max:20'],
            'agent_email' => ['nullable', 'email', 'max:255'],
            'status' => ['required', 'in:active,sold,pending,inactive'],
            'featured' => ['boolean'],
            'year_built' => ['nullable', 'integer', 'min:1900', 'max:' . date('Y')],
            'images' => ['nullable', 'array'],
            'images.*' => ['image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'nearby_facilities' => ['nullable', 'array'],
            'advantages' => ['nullable', 'array'],
        ]);

        $validated['user_id'] = Auth::id();
        $validated['slug'] = Str::slug($validated['title']) . '-' . Str::random(6);
        $validated['wifi_available'] = $request->boolean('wifi_available');
        $validated['legal_status'] = $request->boolean('legal_status');
        $validated['imb_status'] = $request->boolean('imb_status');
        $validated['tax_status'] = $request->boolean('tax_status');
        $validated['mortgage_available'] = $request->boolean('mortgage_available');
        $validated['featured'] = $request->boolean('featured');
        $validated['nearby_facilities'] = $request->input('nearby_facilities', []);
        $validated['advantages'] = $request->input('advantages', []);

        $property = Property::create($validated);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('properties', 'public');
                PropertyImage::create([
                    'property_id' => $property->id,
                    'image_path' => $path,
                    'is_primary' => $index === 0,
                    'sort_order' => $index,
                ]);
            }
        }

        return redirect()->route('admin.properties.index')
            ->with('success', 'Properti berhasil ditambahkan.');
    }

    public function edit(Property $property)
    {
        if (!Auth::user()->isSuperAdmin() && $property->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak. Anda tidak memiliki izin untuk mengedit properti ini.');
        }
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $property->load('images');
        return view('admin.properties.edit', compact('property', 'categories'));
    }

    public function update(Request $request, Property $property)
    {
        if (!Auth::user()->isSuperAdmin() && $property->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak. Anda tidak memiliki izin untuk memperbarui properti ini.');
        }
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'address' => ['required', 'string', 'max:500'],
            'city' => ['required', 'string', 'max:100'],
            'province' => ['required', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:10'],
            'land_area' => ['required', 'numeric', 'min:0'],
            'building_area' => ['required', 'numeric', 'min:0'],
            'bedrooms' => ['required', 'integer', 'min:0'],
            'bathrooms' => ['required', 'integer', 'min:0'],
            'floors' => ['required', 'integer', 'min:1'],
            'garage' => ['nullable', 'integer', 'min:0'],
            'electricity' => ['nullable', 'integer', 'min:0'],
            'water_source' => ['nullable', 'string', 'max:100'],
            'wifi_available' => ['boolean'],
            'furnished_status' => ['required', 'in:unfurnished,semi_furnished,fully_furnished'],
            'property_condition' => ['required', 'in:new,good,fair,needs_renovation'],
            'certificate_type' => ['required', 'in:SHM,HGB,SHSRS,Girik,Other'],
            'legal_status' => ['boolean'],
            'imb_status' => ['boolean'],
            'tax_status' => ['boolean'],
            'mortgage_available' => ['boolean'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'whatsapp_number' => ['nullable', 'string', 'max:20'],
            'agent_name' => ['nullable', 'string', 'max:100'],
            'agent_phone' => ['nullable', 'string', 'max:20'],
            'agent_email' => ['nullable', 'email', 'max:255'],
            'status' => ['required', 'in:active,sold,pending,inactive'],
            'featured' => ['boolean'],
            'year_built' => ['nullable', 'integer', 'min:1900', 'max:' . date('Y')],
            'images' => ['nullable', 'array'],
            'images.*' => ['image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'nearby_facilities' => ['nullable', 'array'],
            'advantages' => ['nullable', 'array'],
        ]);

        $validated['wifi_available'] = $request->boolean('wifi_available');
        $validated['legal_status'] = $request->boolean('legal_status');
        $validated['imb_status'] = $request->boolean('imb_status');
        $validated['tax_status'] = $request->boolean('tax_status');
        $validated['mortgage_available'] = $request->boolean('mortgage_available');
        $validated['featured'] = $request->boolean('featured');
        $validated['nearby_facilities'] = $request->input('nearby_facilities', []);
        $validated['advantages'] = $request->input('advantages', []);

        $property->update($validated);

        if ($request->hasFile('images')) {
            $existingCount = $property->images()->count();
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('properties', 'public');
                PropertyImage::create([
                    'property_id' => $property->id,
                    'image_path' => $path,
                    'is_primary' => $existingCount === 0 && $index === 0,
                    'sort_order' => $existingCount + $index,
                ]);
            }
        }

        return redirect()->route('admin.properties.index')
            ->with('success', 'Properti berhasil diperbarui.');
    }

    public function destroy(Property $property)
    {
        if (!Auth::user()->isSuperAdmin() && $property->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak. Anda tidak memiliki izin untuk menghapus properti ini.');
        }
        foreach ($property->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }
        $property->delete();

        return redirect()->route('admin.properties.index')
            ->with('success', 'Properti berhasil dihapus.');
    }

    public function destroyImage(PropertyImage $image)
    {
        if (!Auth::user()->isSuperAdmin() && $image->property->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak. Anda tidak memiliki izin untuk menghapus gambar ini.');
        }
        Storage::disk('public')->delete($image->image_path);
        $image->delete();

        return back()->with('success', 'Gambar berhasil dihapus.');
    }

    public function setPrimaryImage(PropertyImage $image)
    {
        if (!Auth::user()->isSuperAdmin() && $image->property->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak. Anda tidak memiliki izin untuk mengubah gambar utama ini.');
        }
        PropertyImage::where('property_id', $image->property_id)
            ->update(['is_primary' => false]);
        $image->update(['is_primary' => true]);

        return back()->with('success', 'Gambar utama berhasil diubah.');
    }
}
