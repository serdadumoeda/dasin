<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Auth;

class UserManagementController extends Controller
{
    public function index()
    {
        // Mulai query dengan menyembunyikan user yang sedang login
        $query = User::with('roles')->where('id', '!=', Auth::id());

        // LOGIKA BARU: Jika yang login BUKAN Superadmin...
        if (!Auth::user()->hasRole('Superadmin')) {
            // ...maka filter daftar untuk menyembunyikan semua user yang punya role Superadmin.
            $query->whereDoesntHave('roles', function ($q) {
                $q->where('name', 'Superadmin');
            });
        }

        $users = $query->latest()->paginate(20);

        return view('admin.users.index', ['users' => $users]);
    }

    public function create()
    {
        // === LOGIKA BARU DIMULAI DI SINI ===
        $user = Auth::user();
        $roles = [];
        if ($user->hasRole('Superadmin')) {
            // Superadmin bisa melihat semua role
            $roles = Role::pluck('name', 'name');
        } else {
            // Role lain (Pimpinan) tidak bisa melihat Superadmin
            $roles = Role::where('name', '!=', 'Superadmin')->pluck('name', 'name');
        }
        // === LOGIKA BARU SELESAI ===
        
        return view('admin.users.create', ['roles' => $roles]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'roles' => 'required|array'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $user->syncRoles($request->roles);

        return redirect()->route('admin.users.index')->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
  
        $loggedInUser = Auth::user();
        $roles = [];
        if ($loggedInUser->hasRole('Superadmin')) {
            // Superadmin bisa melihat semua role
            $roles = Role::pluck('name', 'name');
        } else {
            // Role lain (Pimpinan) tidak bisa melihat Superadmin
            $roles = Role::where('name', '!=', 'Superadmin')->pluck('name', 'name');
        }
        // === LOGIKA BARU SELESAI ===

        return view('admin.users.edit', [
            'user' => $user,
            'roles' => $roles,
        ]);
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'roles' => 'required|array'
        ]);
        $user->syncRoles($request->roles);
        return redirect()->route('admin.users.index')->with('success', 'Peran pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }
        if ($user->hasRole('Superadmin')) {
            return back()->with('error', 'Role Superadmin tidak dapat dihapus.');
        }
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'Pengguna berhasil dihapus.');
    }
}