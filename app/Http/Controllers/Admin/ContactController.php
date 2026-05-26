<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        $query = Contact::with('property')->latest();

        if (!auth()->user()->isSuperAdmin()) {
            $query->whereHas('property', function ($q) {
                $q->where('user_id', auth()->id());
            });
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $contacts = $query->paginate(15)->withQueryString();

        return view('admin.contacts.index', compact('contacts'));
    }

    public function show(Contact $contact)
    {
        if (!auth()->user()->isSuperAdmin() && $contact->property && $contact->property->user_id !== auth()->id()) {
            abort(403, 'Akses ditolak. Anda tidak memiliki izin untuk melihat pesan ini.');
        }
        $contact->update(['status' => 'read']);
        $contact->load('property');
        return view('admin.contacts.show', compact('contact'));
    }

    public function destroy(Contact $contact)
    {
        if (!auth()->user()->isSuperAdmin() && $contact->property && $contact->property->user_id !== auth()->id()) {
            abort(403, 'Akses ditolak. Anda tidak memiliki izin untuk menghapus pesan ini.');
        }
        $contact->delete();
        return back()->with('success', 'Pesan berhasil dihapus.');
    }
}
