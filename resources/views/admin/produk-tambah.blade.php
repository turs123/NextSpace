@extends('layouts.admin')
@section('title', 'Tambah Produk')

@section('content')
<form class="space-y-4" onsubmit="return false">
    <div class="grid gap-4 lg:grid-cols-3">
        <x-card title="Informasi Produk" class="lg:col-span-2">
            <div class="grid gap-3 sm:grid-cols-2">
                <label class="block">Nama produk<input type="text" value="" class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2"></label>
                <label class="block">SKU<input type="text" value="" class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2"></label>
                <label class="block">Kategori<select class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2"><option>Kategori A</option><option>Kategori B</option></select></label>
                <label class="block">Satuan<select class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2"><option>pcs</option></select></label>
                <label class="block">Harga distributor<input type="number" value="0" class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2"></label>
                <label class="block">Stok minimum<input type="number" value="1" class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2"></label>
                <label class="block sm:col-span-2">Deskripsi<textarea rows="3" class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2"></textarea></label>
            </div>
        </x-card>
        <x-card title="Foto dan Status">
            <label class="mb-3 block">Unggah foto produk<input type="file" accept="image/*" class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2"></label>
            <label class="block">Status<select class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2"><option>Aktif</option><option>Nonaktif</option></select></label>
            <p class="mt-3 text-slate-500">Varian: ukuran, warna (opsional)</p>
        </x-card>
    </div>
    <button class="rounded-md bg-[#1D4ED8] px-4 py-2 font-medium text-white">Simpan</button>
    <a href="{{ url('admin/produk') }}" class="rounded-md border border-slate-300 bg-white px-4 py-2 font-medium">Batal</a>
</form>
@endsection
