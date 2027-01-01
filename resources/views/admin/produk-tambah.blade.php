@extends('layouts.admin')
@section('title', 'Tambah Produk')

@section('content')
<form action="{{ url('admin/produk') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
    @csrf

    <div class="grid gap-4 lg:grid-cols-3">
        <x-card title="Informasi Produk" class="lg:col-span-2">
            <div class="grid gap-3 sm:grid-cols-2">

                <label class="block">
                    Nama produk
                    <input type="text" name="nama_produk"
                        value="{{ old('nama_produk') }}"
                        required
                        class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2">
                    @error('nama_produk')
                        <span class="text-sm text-red-500">{{ $message }}</span>
                    @enderror
                </label>

                <label class="block">
                    SKU / ID Produk
                    <input type="text" name="id_product"
                        value="{{ old('id_product') }}"
                        maxlength="10"
                        required
                        class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2">
                    @error('id_product')
                        <span class="text-sm text-red-500">{{ $message }}</span>
                    @enderror
                </label>

                <label class="block">
                    Brand
                    <input type="text" name="brand"
                        value="{{ old('brand') }}"
                        maxlength="50"
                        required
                        class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2">
                    @error('brand')
                        <span class="text-sm text-red-500">{{ $message }}</span>
                    @enderror
                </label>

                <label class="block">
                    Kategori
                    <select name="id_category" required
                        class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2">
                        <option value="">Pilih kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id_category }}"
                                {{ old('id_category') == $category->id_category ? 'selected' : '' }}>
                                {{ $category->nama_category }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_category')
                        <span class="text-sm text-red-500">{{ $message }}</span>
                    @enderror
                </label>

                <label class="block">
                    Harga distributor
                    <input type="number" name="harga"
                        value="{{ old('harga', 0) }}"
                        min="0"
                        required
                        class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2">
                    @error('harga')
                        <span class="text-sm text-red-500">{{ $message }}</span>
                    @enderror
                </label>

                <label class="block">
                    Stok
                    <input type="number" name="stok"
                        value="{{ old('stok', 0) }}"
                        min="0"
                        required
                        class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2">
                    @error('stok')
                        <span class="text-sm text-red-500">{{ $message }}</span>
                    @enderror
                </label>

                <label class="block">
                    Berat produk (gram)
                    <input type="number" name="berat_gram"
                        value="{{ old('berat_gram', 500) }}"
                        min="1"
                        required
                        class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2">
                    @error('berat_gram')
                        <span class="text-sm text-red-500">{{ $message }}</span>
                    @enderror
                </label>

                <label class="block sm:col-span-2">
                    Deskripsi
                    <textarea name="deskripsi" rows="3"
                        class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <span class="text-sm text-red-500">{{ $message }}</span>
                    @enderror
                </label>

            </div>
        </x-card>

        <x-card title="Foto Produk">
            <label class="mb-3 block">
                Unggah foto produk
                <input type="file" name="gambar" accept="image/*"
                    class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2">
                @error('gambar')
                    <span class="text-sm text-red-500">{{ $message }}</span>
                @enderror
            </label>

            <p class="mt-3 text-sm text-slate-500">
                Format foto yang didukung: JPG, JPEG, PNG, atau WEBP.
            </p>
        </x-card>
    </div>

    <button type="submit"
        class="rounded-md bg-[#1D4ED8] px-4 py-2 font-medium text-white">
        Simpan
    </button>

    <a href="{{ url('admin/produk') }}"
        class="rounded-md border border-slate-300 bg-white px-4 py-2 font-medium">
        Batal
    </a>
</form>
@endsection
