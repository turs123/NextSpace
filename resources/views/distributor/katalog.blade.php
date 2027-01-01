@extends('layouts.distributor')
@section('title', 'Katalog Produk')

@section('content')
<div class="flex flex-wrap gap-2">
    <input placeholder="Cari produk" aria-label="Cari produk" class="rounded-md border border-slate-300 bg-white px-3 py-2">
    <select aria-label="Kategori" class="rounded-md border border-slate-300 bg-white px-3 py-2"><option>Semua kategori</option></select>
    <select aria-label="Urutkan" class="ml-auto rounded-md border border-slate-300 bg-white px-3 py-2"><option>Terbaru</option></select>
</div>
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    @foreach (range(1, 8) as $i)
        <x-card>
            <div class="mb-2 flex h-24 items-center justify-center rounded-md bg-slate-200 text-slate-500">Foto</div>
            <h2 class="font-semibold">Produk Contoh {{ $i }}</h2>
            <p class="mb-2 text-slate-500">Mulai Rp 20.000 / pcs</p>
            <x-badge status="Tersedia" />
            <a href="{{ url('distributor/katalog/detail') }}" class="mt-2 block w-fit rounded-md bg-[#1D4ED8] px-4 py-2 font-medium text-white">Tambah</a>
        </x-card>
    @endforeach
</div>
@endsection
