<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::latest();

        if ($request->search) {
            $query->where('name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%");
        }

        $users = $query->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function updateRole(Request $request, User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat mengubah role Anda sendiri.');
        }

        $request->validate([
            'role' => ['required', 'string', 'in:super_admin,seller,buyer'],
        ]);

        $role = $request->role;
        $user->update([
            'role' => $role,
            'is_admin' => in_array($role, ['super_admin', 'seller']),
        ]);

        $roleNames = [
            'super_admin' => 'Super Admin',
            'seller' => 'Penjual Properti',
            'buyer' => 'Pembeli Rumah',
        ];

        return back()->with('success', "Role pengguna {$user->name} berhasil diubah menjadi {$roleNames[$role]}.");
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $user->delete();

        return back()->with('success', 'Pengguna berhasil dihapus.');
    }
}
