@extends('layouts.admin')
@section('title', 'Detail Pesanan INV-1042')
@section('actions')
    <button class="rounded-md border border-slate-300 bg-white px-4 py-2 font-medium">Cetak Invoice</button>
    <button class="rounded-md border border-slate-300 bg-white px-4 py-2 font-medium">Cetak Resi</button>
@endsection

@section('content')
<div class="grid items-start gap-4 lg:grid-cols-3">
    <x-card title="Item Pesanan" class="lg:col-span-2">
        <x-table :head="['Produk', 'Qty', 'Harga', 'Subtotal']">
            @foreach ([[50,25000], [20,100000], [10,100000]] as [$qty, $harga])
                <tr><td>Produk Contoh {{ $loop->iteration }}</td><td>{{ $qty }}</td><td>Rp {{ number_format($harga, 0, ',', '.') }}</td><td>Rp {{ number_format($qty * $harga, 0, ',', '.') }}</td></tr>
            @endforeach
            <tr class="font-bold"><td colspan="3">Total</td><td>Rp 4.250.000</td></tr>
        </x-table>
    </x-card>
    <div class="space-y-4">
        <x-card title="Distributor"><p>CV Maju Jaya</p><p class="text-slate-500">Bandung, Tier Gold</p></x-card>
        <x-card title="Pembayaran dan Pengiriman">
            <p>Metode: Transfer bank</p><p>Bukti bayar: <a href="#" class="font-medium text-[#1D4ED8]">Lihat</a></p><p>Ekspedisi: Ekspedisi A</p>
        </x-card>
        <x-card title="Status">
            <x-badge status="Baru" />
            <div class="my-3"><label class="block">Ubah status<select class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2"><option>Baru</option><option>Diproses</option><option>Dikirim</option><option>Selesai</option><option>Batal</option></select></label></div>
            <button class="rounded-md bg-[#1D4ED8] px-4 py-2 font-medium text-white">Simpan status</button>
        </x-card>
    </div>
</div>
@endsection
