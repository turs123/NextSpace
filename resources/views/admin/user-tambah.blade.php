
@extends('layouts.admin')

@section('title', 'Tambah User')

@section('content')
<div class="space-y-6">

    <div>
        <h1 class="text-2xl font-bold">Tambah User</h1>
        <p class="text-gray-500">Tambahkan akun pengguna baru.</p>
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

    <form action="{{ route('admin.user.store') }}" method="POST"
          class="space-y-4 rounded-lg border bg-white p-6">
        @csrf

        <div>
            <label class="mb-1 block">Username</label>
            <input type="text" name="username"
                   value="{{ old('username') }}"
                   class="w-full rounded-lg border p-2" required>
        </div>

        <div>
            <label class="mb-1 block">Nama Lengkap</label>
            <input type="text" name="nama_lengkap"
                   value="{{ old('nama_lengkap') }}"
                   class="w-full rounded-lg border p-2">
        </div>

        <div>
            <label class="mb-1 block">Email</label>
            <input type="email" name="email"
                   value="{{ old('email') }}"
                   class="w-full rounded-lg border p-2" required>
        </div>

        <div>
            <label class="mb-1 block">Password</label>
            <input type="password" name="password"
                   class="w-full rounded-lg border p-2" required>
        </div>

        <div>
            <label class="mb-1 block">Nomor HP</label>
            <input type="text" name="no_hp"
                   value="{{ old('no_hp') }}"
                   class="w-full rounded-lg border p-2">
        </div>

        <div>
            <label class="mb-1 block">Alamat</label>
            <textarea name="alamat" rows="3"
                      class="w-full rounded-lg border p-2" required>{{ old('alamat') }}</textarea>
        </div>

        <div>
            <label class="mb-1 block">Role</label>
            <select name="role" class="w-full rounded-lg border p-2" required>
                <option value="">Pilih Role</option>
                <option value="admin" @selected(old('role') == 'admin')>Admin</option>
                <option value="customer" @selected(old('role') == 'customer')>Customer</option>
                <option value="distributor" @selected(old('role') == 'distributor')>Distributor</option>
            </select>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('admin.user.index') }}"
               class="rounded-lg border px-4 py-2">
                Kembali
            </a>

            <button type="submit"
                    class="rounded-lg bg-blue-600 px-4 py-2 text-white">
                Simpan User
            </button>
        </div>
    </form>

</div>
@endsection
