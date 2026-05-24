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
        $stats = [
            'total_properties' => Property::count(),
            'active_properties' => Property::where('status', 'active')->count(),
            'sold_properties' => Property::where('status', 'sold')->count(),
            'total_users' => User::where('is_admin', false)->count(),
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

        $latestUsers = User::where('is_admin', false)
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'latestProperties', 'latestContacts', 'latestUsers'));
    }
}
