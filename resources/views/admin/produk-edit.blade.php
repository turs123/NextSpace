@extends('layouts.admin')
@section('title', 'Edit Produk')

@section('content')

<form
    action="{{ url('admin/produk/' . $product->id_product) }}"
    method="POST"
    enctype="multipart/form-data"
    class="space-y-4"
>
    @csrf
    @method('PUT')

    <div class="grid gap-4 lg:grid-cols-3">

        {{-- Informasi Produk --}}
        <x-card title="Informasi Produk" class="lg:col-span-2">

            <div class="grid gap-3 sm:grid-cols-2">

                <label class="block">
                    Nama Produk
                    <input
                        type="text"
                        name="nama_produk"
                        value="{{ old('nama_produk', $product->nama_produk) }}"
                        required
                        class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2"
                    >
                    @error('nama_produk')
                        <p class="text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </label>

                <label class="block">
                    SKU
                    <input
                        type="text"
                        value="{{ $product->id_product }}"
                        disabled
                        class="mt-1 w-full rounded-md border border-slate-300 bg-slate-100 px-3 py-2"
                    >
                </label>

                <label class="block">
                    Kategori
                    <select
                        name="id_category"
                        required
                        class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2"
                    >
                        @foreach ($categories as $category)
                            <option
                                value="{{ $category->id_category }}"
                                {{ old('id_category', $product->id_category) == $category->id_category ? 'selected' : '' }}
                            >
                                {{ $category->nama_category }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_category')
                        <p class="text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </label>

                <label class="block">
                    Brand
                    <input
                        type="text"
                        name="brand"
                        value="{{ old('brand', $product->brand) }}"
                        required
                        class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2"
                    >
                    @error('brand')
                        <p class="text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </label>

                <label class="block">
                    Harga Distributor
                    <input
                        type="number"
                        name="harga"
                        value="{{ old('harga', $product->harga) }}"
                        min="0"
                        required
                        class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2"
                    >
                    @error('harga')
                        <p class="text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </label>

                <label class="block">
                    Stok
                    <input
                        type="number"
                        name="stok"
                        value="{{ old('stok', $product->stok) }}"
                        min="0"
                        required
                        class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2"
                    >
                    @error('stok')
                        <p class="text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </label>

                <label class="block">
                    Berat (Gram)
                    <input
                        type="number"
                        name="berat_gram"
                        value="{{ old('berat_gram', $product->berat_gram) }}"
                        min="1"
                        required
                        class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2"
                    >
                    @error('berat_gram')
                        <p class="text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </label>

                <label class="block sm:col-span-2">
                    Deskripsi
                    <textarea
                        name="deskripsi"
                        rows="4"
                        class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2"
                    >{{ old('deskripsi', $product->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <p class="text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </label>

            </div>
        </x-card>

        {{-- Foto Produk --}}
        <x-card title="Foto Produk">

            @if ($product->gambar)
                <p class="mb-2 text-sm text-slate-600">Foto saat ini:</p>

                <img
                    src="{{ asset('storage/' . $product->gambar) }}"
                    alt="{{ $product->nama_produk }}"
                    class="mb-3 h-40 w-full rounded-md object-cover"
                >
            @else
                <p class="mb-3 text-sm text-slate-500">
                    Belum ada foto produk.
                </p>
            @endif

            <label class="block">
                Ganti Foto Produk
                <input
                    type="file"
                    name="gambar"
                    accept="image/jpeg,image/png,image/webp"
                    class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2"
                >
                @error('gambar')
                    <p class="text-sm text-red-500">{{ $message }}</p>
                @enderror
            </label>

            <p class="mt-2 text-xs text-slate-500">
                Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
            </p>

        </x-card>

    </div>

    {{-- Tombol --}}
    <div class="flex flex-wrap gap-2">

        <button
            type="submit"
            class="rounded-md bg-[#1D4ED8] px-4 py-2 font-medium text-white"
        >
            Simpan Perubahan
        </button>

        <a
            href="{{ url('admin/produk') }}"
            class="rounded-md border border-slate-300 bg-white px-4 py-2 font-medium"
        >
            Batal
        </a>

    </div>

</form>

@endsection
