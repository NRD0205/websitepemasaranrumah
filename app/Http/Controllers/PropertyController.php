<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Favorite;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PropertyController extends Controller
{
    public function index(Request $request)
    {
        $query = Property::with(['images', 'category'])->active();

        if ($request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->category) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }

        if ($request->city) {
            $query->where('city', $request->city);
        }

        if ($request->min_price) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->max_price) {
            $query->where('price', '<=', $request->max_price);
        }

        if ($request->bedrooms) {
            $query->where('bedrooms', '>=', $request->bedrooms);
        }

        if ($request->bathrooms) {
            $query->where('bathrooms', '>=', $request->bathrooms);
        }

        if ($request->furnished_status) {
            $query->where('furnished_status', $request->furnished_status);
        }

        if ($request->certificate_type) {
            $query->where('certificate_type', $request->certificate_type);
        }

        $sortField = $request->get('sort', 'created_at');
        $sortDir = $request->get('dir', 'desc');
        $allowedSorts = ['price', 'created_at', 'land_area', 'building_area', 'views'];
        if (in_array($sortField, $allowedSorts)) {
            $query->orderBy($sortField, $sortDir === 'asc' ? 'asc' : 'desc');
        } else {
            $query->latest();
        }

        $properties = $query->paginate(12)->withQueryString();
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
        $cities = Property::active()->distinct('city')->pluck('city')->sort()->values();

        return view('properties.index', compact('properties', 'categories', 'cities'));
    }

    public function show(Property $property)
    {
        if ($property->status !== 'active') {
            abort(404);
        }

        $property->increment('views');
        $property->load(['images', 'category', 'user']);

        $relatedProperties = Property::with(['images', 'category'])
            ->active()
            ->where('category_id', $property->category_id)
            ->where('id', '!=', $property->id)
            ->take(4)
            ->get();

        $isFavorited = Auth::check()
            ? Auth::user()->hasFavorited($property)
            : false;

        return view('properties.show', compact('property', 'relatedProperties', 'isFavorited'));
    }

    public function toggleFavorite(Property $property)
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $user = Auth::user();
        if ($user->hasFavorited($property)) {
            $user->favorites()->detach($property->id);
            $favorited = false;
        } else {
            $user->favorites()->attach($property->id);
            $favorited = true;
        }

        return response()->json(['favorited' => $favorited]);
    }

    public function contact(Request $request, Property $property)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
            'type' => ['required', 'in:inquiry,schedule_visit,general'],
        ]);

        Contact::create(array_merge($validated, ['property_id' => $property->id]));

        return back()->with('success', 'Pesan Anda telah berhasil dikirim. Kami akan segera menghubungi Anda.');
    }
}
