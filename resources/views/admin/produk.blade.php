@extends('layouts.admin')
@section('title', 'Daftar Produk')

@section('content')
<div class="flex flex-wrap gap-2">
    <input placeholder="Cari produk" aria-label="Cari produk" class="rounded-md border border-slate-300 bg-white px-3 py-2">
    <select aria-label="Kategori" class="rounded-md border border-slate-300 bg-white px-3 py-2"><option>Semua kategori</option><option>Kategori A</option><option>Kategori B</option></select>
    <a href="{{ url('admin/produk/tambah') }}" class="ml-auto rounded-md bg-[#1D4ED8] px-4 py-2 font-medium text-white">+ Tambah Produk</a>
</div>
<x-card>
    <x-table :head="['Produk', 'SKU', 'Kategori', 'Harga', 'Stok', 'Status', 'Aksi']">
        @foreach ([['B','25.000',240], ['A','100.000',85], ['B','100.000',12], ['A','45.000',300], ['B','60.000',150], ['A','80.000',64]] as [$k, $harga, $stok])
            <tr><td>Produk Contoh {{ $loop->iteration }}</td><td>SKU-00{{ $loop->iteration }}</td><td>Kategori {{ $k }}</td><td>Rp {{ $harga }}</td><td>{{ $stok }}</td><td><x-badge status="Tersedia" /></td><td><a href="#" class="font-medium text-[#1D4ED8]">Edit</a></td></tr>
        @endforeach
    </x-table>
    <p class="mt-3 text-slate-500">Menampilkan 1-6 dari 120 produk</p>
</x-card>
@endsection
