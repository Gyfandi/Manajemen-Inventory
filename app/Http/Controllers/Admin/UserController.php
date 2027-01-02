<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
   public function index(Request $request)
{
    $search = $request->get('search');
    
    $users = User::when($search, function ($query, $search) {
        return $query->where('name', 'like', "%{$search}%")
                     ->orWhere('email', 'like', "%{$search}%");
    })->get();
    
    return view('admin.users.index', compact('users', 'search'));
}

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'username' => 'required|string|unique:users|max:50',
            'email' => 'required|email|unique:users|max:100',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,sekretaris,owner',
        ]);

        DB::transaction(fn () => User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ])->sinkronProfil());

        return redirect()->route('admin.users.index')->with('success', 'User berhasil ditambahkan!');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:users,username,' . $user->id,
            'email' => 'required|email|max:100|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,sekretaris,owner',
            'password' => 'nullable|string|min:8',
        ]);

        if ($user->is($request->user()) && $request->role !== $user->role) {
            return back()->withErrors(['role' => 'Anda tidak bisa mengubah role akun sendiri.']);
        }

        if ($request->role !== 'owner' && $user->isOwnerAktifTerakhir()) {
            return back()->withErrors(['role' => 'Minimal harus ada satu owner aktif.']);
        }

        DB::transaction(function () use ($request, $user) {
            $user->update([
                'name' => $request->name,
                'username' => $request->username,
                'email' => $request->email,
                'role' => $request->role,
            ]);

            if ($request->password) {
                $user->update(['password' => Hash::make($request->password)]);
            }

            $user->sinkronProfil();
        });

        return redirect()->route('admin.users.index')->with('success', 'User berhasil diupdate!');
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->is($request->user())) {
            return redirect()->route('admin.users.index')->with('error', 'Anda tidak bisa menghapus akun sendiri.');
        }

        if ($user->isOwnerAktifTerakhir()) {
            return redirect()->route('admin.users.index')->with('error', 'Minimal harus ada satu owner aktif.');
        }

        if ($user->punyaTransaksi()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Akun sudah mencatat transaksi, tidak dapat dihapus. Nonaktifkan lewat menu Sekretaris.');
        }

        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User berhasil dihapus!');
    }
}