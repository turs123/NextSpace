@extends('layouts.distributor')
@section('title', 'Detail Produk')

@section('content')
<div class="grid items-start gap-4 lg:grid-cols-2">
    <div class="flex min-h-72 items-center justify-center rounded-xl bg-slate-200 text-slate-500">Foto produk</div>
    <x-card title="Produk Contoh 1">
        <p class="mb-3 text-slate-500">SKU-001 - Kategori A</p>
        <x-table :head="['Jumlah', 'Harga / pcs']">
            <tr><td>1 - 9</td><td>Rp 25.000</td></tr>
            <tr><td>10 - 49</td><td>Rp 22.000</td></tr>
            <tr><td>50 ke atas</td><td>Rp 20.000</td></tr>
        </x-table>
        <p class="my-3">Stok: <x-badge status="Tersedia" /> 240 pcs - Min. order 10</p>
        <label class="mb-3 block">Jumlah<input type="number" min="10" max="240" value="50" class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2"></label>
        <a href="{{ url('distributor/keranjang') }}" class="inline-block rounded-md bg-[#1D4ED8] px-4 py-2 font-medium text-white">Tambah ke Keranjang</a>
        <button class="rounded-md border border-slate-300 bg-white px-4 py-2 font-medium">Simpan ke Favorit</button>
    </x-card>
</div>
@endsection
