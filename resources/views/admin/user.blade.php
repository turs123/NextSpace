@extends('layouts.admin')

@section('title', 'Manajemen User')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold">Manajemen User</h1>
            <p class="text-gray-500">Kelola akun pengguna NextSpace.</p>
        </div>

        <a href="{{ route('admin.user.create') }}"
           class="rounded-lg bg-blue-600 px-4 py-2 text-white">
            + Tambah User
        </a>
    </div>

    @if(session('success'))
        <div class="rounded-lg bg-green-100 p-3 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <form method="GET" action="{{ route('admin.user.index') }}"
          class="flex flex-wrap gap-3">

        <input type="text"
               name="search"
               value="{{ request('search') }}"
               placeholder="Cari username, nama, atau email..."
               class="rounded-lg border px-4 py-2">

        <select name="role" class="rounded-lg border px-4 py-2">
            <option value="">Semua Role</option>
            <option value="admin" @selected(request('role') == 'admin')>Admin</option>
            <option value="customer" @selected(request('role') == 'customer')>Customer</option>
            <option value="distributor" @selected(request('role') == 'distributor')>Distributor</option>
        </select>

        <button type="submit"
                class="rounded-lg bg-gray-800 px-4 py-2 text-white">
            Cari
        </button>
    </form>

    <div class="overflow-x-auto rounded-lg border bg-white">
        <table class="w-full text-left">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3">ID User</th>
                    <th class="p-3">Username</th>
                    <th class="p-3">Nama Lengkap</th>
                    <th class="p-3">Email</th>
                    <th class="p-3">Role</th>
                    <th class="p-3">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($users as $user)
                    <tr class="border-t">
                        <td class="p-3">{{ $user->id_user }}</td>
                        <td class="p-3">{{ $user->username }}</td>
                        <td class="p-3">{{ $user->nama_lengkap ?? '-' }}</td>
                        <td class="p-3">{{ $user->email }}</td>
                        <td class="p-3">{{ ucfirst($user->role) }}</td>
                        <td class="p-3">
                            <div class="flex gap-2">
                                <a href="{{ route('admin.user.edit', $user->id_user) }}"
                                   class="rounded bg-yellow-500 px-3 py-1 text-white">
                                    Edit
                                </a>

                                <form method="POST"
                                      action="{{ route('admin.user.destroy', $user->id_user) }}"
                                      onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="rounded bg-red-600 px-3 py-1 text-white">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-6 text-center text-gray-500">
                            Belum ada data user.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $users->links() }}

</div>
@endsection
