@extends('layouts.admin')
@section('title', 'Daftar Produk')

@section('content')

{{-- Notifikasi berhasil --}}
@if (session('success'))
    <div class="mb-4 rounded-md bg-green-100 p-3 text-green-700">
        {{ session('success') }}
    </div>
@endif

{{-- Pencarian dan filter --}}
<form action="{{ url('admin/produk') }}" method="GET" class="flex flex-wrap gap-2">

    <input
        type="text"
        name="search"
        value="{{ request('search') }}"
        placeholder="Cari nama produk atau SKU"
        class="rounded-md border border-slate-300 bg-white px-3 py-2"
    >

    <select
        name="category"
        class="rounded-md border border-slate-300 bg-white px-3 py-2"
    >
        <option value="">Semua kategori</option>

        @foreach ($categories as $category)
            <option
                value="{{ $category->id_category }}"
                {{ request('category') == $category->id_category ? 'selected' : '' }}
            >
                {{ $category->nama_category }}
            </option>
        @endforeach
    </select>

    <button
        type="submit"
        class="rounded-md border border-slate-300 bg-white px-4 py-2"
    >
        Cari
    </button>

    <a
        href="{{ url('admin/produk/tambah') }}"
        class="ml-auto rounded-md bg-[#1D4ED8] px-4 py-2 font-medium text-white"
    >
        + Tambah Produk
    </a>

</form>

{{-- Tabel produk --}}
<x-card>

    <x-table :head="['Produk', 'SKU', 'Kategori', 'Harga', 'Stok', 'Status', 'Aksi']">

        @forelse ($products as $product)

            <tr>

                {{-- Nama dan Brand --}}
                <td>
                    <div class="font-medium">
                        {{ $product->nama_produk }}
                    </div>

                    <div class="text-xs text-slate-500">
                        {{ $product->brand }}
                    </div>
                </td>

                {{-- SKU --}}
                <td>
                    {{ $product->id_product }}
                </td>

                {{-- Kategori --}}
                <td>
                    {{ $product->category->nama_category ?? '-' }}
                </td>

                {{-- Harga --}}
                <td>
                    Rp {{ number_format($product->harga, 0, ',', '.') }}
                </td>

                {{-- Stok --}}
                <td>
                    {{ $product->stok }}
                </td>

                {{-- Status --}}
                <td>
                    @if ($product->stok > 0)
                        <x-badge status="Tersedia" />
                    @else
                        <x-badge status="Habis" />
                    @endif
                </td>

                {{-- Aksi --}}
                <td>
                    <div class="flex items-center gap-3">

                        {{-- Edit --}}
                        <a
                            href="{{ url('admin/produk/' . $product->id_product . '/edit') }}"
                            class="font-medium text-blue-500 hover:text-blue-700"
                        >
                            Edit
                        </a>

                        {{-- Hapus --}}
                        <form
                            action="{{ url('admin/produk/' . $product->id_product) }}"
                            method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus produk ini?')"
                        >
                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="font-medium text-red-500 hover:text-red-700"
                            >
                                Hapus
                            </button>

                        </form>

                    </div>
                </td>

            </tr>

        @empty

            <tr>
                <td colspan="7" class="py-6 text-center text-slate-500">
                    Belum ada data produk.
                </td>
            </tr>

        @endforelse

    </x-table>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $products->links() }}
    </div>

</x-card>

@endsection
