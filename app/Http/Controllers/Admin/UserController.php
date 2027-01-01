<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('username', 'like', "%{$search}%")
                  ->orWhere('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $users = $query->latest()->paginate(10);

        return view('admin.user', compact('users'));
    }

    public function create()
    {
        return view('admin.user-tambah');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|string|max:45|unique:users,username',
            'nama_lengkap' => 'nullable|string|max:100',
            'email' => 'required|email|max:100|unique:users,email',
            'password' => 'required|string|min:8',
            'no_hp' => 'nullable|string|max:20',
            'alamat' => 'required|string',
            'role' => 'required|in:admin,customer,distributor',
        ]);

        do {
            $id = 'USR' . random_int(1000000, 9999999);
        } while (User::where('id_user', $id)->exists());

        $data['id_user'] = $id;

        User::create($data);

        return redirect()->route('admin.user.index')
            ->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $user = User::findOrFail($id);

        return view('admin.user-edit', compact('user'));
    }

    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $data = $request->validate([
            'username' => 'required|string|max:45|unique:users,username,' . $id . ',id_user',
            'nama_lengkap' => 'nullable|string|max:100',
            'email' => 'required|email|max:100|unique:users,email,' . $id . ',id_user',
            'password' => 'nullable|string|min:8',
            'no_hp' => 'nullable|string|max:20',
            'alamat' => 'required|string',
            'role' => 'required|in:admin,customer,distributor',
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('admin.user.index')
            ->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('admin.user.index')
            ->with('success', 'User berhasil dihapus.');
    }
}
