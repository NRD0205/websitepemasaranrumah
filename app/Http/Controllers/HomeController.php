<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Property;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProperties = Property::with(['images', 'category'])
            ->active()
            ->featured()
            ->latest()
            ->take(6)
            ->get();

        $latestProperties = Property::with(['images', 'category'])
            ->active()
            ->latest()
            ->take(8)
            ->get();

        $categories = Category::where('is_active', true)
            ->withCount(['properties' => fn($q) => $q->active()])
            ->orderBy('sort_order')
            ->get();

        $testimonials = Testimonial::where('is_active', true)
            ->orderBy('sort_order')
            ->take(6)
            ->get();

        $stats = [
            'total_properties' => Property::active()->count(),
            'total_sold' => Property::where('status', 'sold')->count(),
            'cities' => Property::active()->distinct('city')->count('city'),
            'happy_clients' => 500,
        ];

        return view('home', compact(
            'featuredProperties',
            'latestProperties',
            'categories',
            'testimonials',
            'stats'
        ));
    }
}
