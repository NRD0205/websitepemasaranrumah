<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Property;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $isSuperAdmin = $user->isSuperAdmin();

        if ($isSuperAdmin) {
            $stats = [
                'total_properties' => Property::count(),
                'active_properties' => Property::where('status', 'active')->count(),
                'sold_properties' => Property::where('status', 'sold')->count(),
                'total_users' => User::where('role', 'buyer')->count(),
                'total_contacts' => Contact::count(),
                'unread_contacts' => Contact::where('status', 'unread')->count(),
                'total_categories' => Category::count(),
                'featured_properties' => Property::where('featured', true)->count(),
            ];

            $latestProperties = Property::with(['images', 'category'])
                ->latest()
                ->take(5)
                ->get();

            $latestContacts = Contact::with('property')
                ->latest()
                ->take(5)
                ->get();

            $latestUsers = User::where('role', 'buyer')
                ->latest()
                ->take(5)
                ->get();
        } else {
            // Seller stats
            $stats = [
                'total_properties' => Property::where('user_id', $user->id)->count(),
                'active_properties' => Property::where('user_id', $user->id)->where('status', 'active')->count(),
                'sold_properties' => Property::where('user_id', $user->id)->where('status', 'sold')->count(),
                'total_users' => 0, // Hide for seller
                'total_contacts' => Contact::whereHas('property', function ($q) use ($user) {
                    $q->where('user_id', $user->id);
                })->count(),
                'unread_contacts' => Contact::where('status', 'unread')->whereHas('property', function ($q) use ($user) {
                    $q->where('user_id', $user->id);
                })->count(),
                'total_categories' => 0, // Hide for seller
                'featured_properties' => Property::where('user_id', $user->id)->where('featured', true)->count(),
            ];

            $latestProperties = Property::with(['images', 'category'])
                ->where('user_id', $user->id)
                ->latest()
                ->take(5)
                ->get();

            $latestContacts = Contact::with('property')
                ->whereHas('property', function ($q) use ($user) {
                    $q->where('user_id', $user->id);
                })
                ->latest()
                ->take(5)
                ->get();

            $latestUsers = collect(); // Hide for seller
        }

        return view('admin.dashboard', compact('stats', 'latestProperties', 'latestContacts', 'latestUsers'));
    }
}
