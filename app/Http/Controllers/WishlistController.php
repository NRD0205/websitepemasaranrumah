<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $favorites = Auth::user()->favorites()
            ->with(['images', 'category'])
            ->latest('favorites.created_at')
            ->paginate(12);

        return view('wishlist.index', compact('favorites'));
    }
}
