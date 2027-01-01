@extends('layouts.admin')

@section('title', 'Edit User')

@section('content')
<div class="space-y-6">

    <div>
        <h1 class="text-2xl font-bold">Edit User</h1>
        <p class="text-gray-500">Perbarui informasi akun pengguna.</p>
    </div>

    @if ($errors->any())
        <div class="rounded-lg bg-red-100 p-3 text-red-700">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.user.update', $user->id_user) }}"
          method="POST"
          class="space-y-4 rounded-lg border bg-white p-6">

        @csrf
        @method('PUT')

        <div>
            <label class="mb-1 block">ID User</label>
            <input type="text" value="{{ $user->id_user }}"
                   class="w-full rounded-lg border bg-gray-100 p-2" disabled>
        </div>

        <div>
            <label class="mb-1 block">Username</label>
            <input type="text" name="username"
                   value="{{ old('username', $user->username) }}"
                   class="w-full rounded-lg border p-2" required>
        </div>

        <div>
            <label class="mb-1 block">Nama Lengkap</label>
            <input type="text" name="nama_lengkap"
                   value="{{ old('nama_lengkap', $user->nama_lengkap) }}"
                   class="w-full rounded-lg border p-2">
        </div>

        <div>
            <label class="mb-1 block">Email</label>
            <input type="email" name="email"
                   value="{{ old('email', $user->email) }}"
                   class="w-full rounded-lg border p-2" required>
        </div>

        <div>
            <label class="mb-1 block">Password Baru</label>
            <input type="password" name="password"
                   placeholder="Kosongkan jika tidak ingin mengubah password"
                   class="w-full rounded-lg border p-2">
        </div>

        <div>
            <label class="mb-1 block">Nomor HP</label>
            <input type="text" name="no_hp"
                   value="{{ old('no_hp', $user->no_hp) }}"
                   class="w-full rounded-lg border p-2">
        </div>

        <div>
            <label class="mb-1 block">Alamat</label>
            <textarea name="alamat" rows="3"
                      class="w-full rounded-lg border p-2" required>{{ old('alamat', $user->alamat) }}</textarea>
        </div>

        <div>
            <label class="mb-1 block">Role</label>
            <select name="role" class="w-full rounded-lg border p-2" required>
                <option value="admin" @selected(old('role', $user->role) == 'admin')>Admin</option>
                <option value="customer" @selected(old('role', $user->role) == 'customer')>Customer</option>
                <option value="distributor" @selected(old('role', $user->role) == 'distributor')>Distributor</option>
            </select>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('admin.user.index') }}"
               class="rounded-lg border px-4 py-2">
                Kembali
            </a>

            <button type="submit"
                    class="rounded-lg bg-blue-600 px-4 py-2 text-white">
                Simpan Perubahan
            </button>
        </div>

    </form>
</div>
@endsection
