@extends('layouts.distributor')
@section('title', 'Keranjang dan Checkout')
@section('actions')
    <button class="rounded-md border border-slate-300 bg-white px-4 py-2 font-medium">Upload Order Excel</button>
@endsection

@section('content')
<div class="grid items-start gap-4 lg:grid-cols-3">
    <div class="space-y-4 lg:col-span-2">
        <x-card title="Keranjang">
            <x-table :head="['Produk', 'Qty', 'Harga', 'Subtotal']">
                @foreach ([[50,'25.000','1.250.000'], [20,'100.000','2.000.000'], [10,'100.000','1.000.000']] as [$qty, $harga, $sub])
                    <tr><td>Produk Contoh {{ $loop->iteration }}</td><td>{{ $qty }}</td><td>Rp {{ $harga }}</td><td>Rp {{ $sub }}</td></tr>
                @endforeach
            </x-table>
        </x-card>
        <x-card title="Pengiriman dan Pembayaran">
            <div class="grid gap-3 sm:grid-cols-2">
                <label class="block">Alamat<input type="text" name="" value="Gudang Utama, Bandung" class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2"></label>
                <label class="block">Ekspedisi<input type="text" name="" value="Ekspedisi A" class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2"></label>
                <label class="block">Metode bayar<input type="text" name="" value="Transfer bank" class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2"></label>
                <label class="block">Catatan<input type="text" name="" value="" class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2"></label>
            </div>
        </x-card>
    </div>
    <x-card title="Ringkasan">
        <dl class="mb-3 grid grid-cols-2 gap-2 [&_dd]:text-right">
            <dt>Subtotal</dt><dd>Rp 4.250.000</dd>
            <dt>Diskon grosir</dt><dd>- Rp 250.000</dd>
            <dt>Ongkir</dt><dd>Rp 150.000</dd>
            <dt class="font-bold">Total</dt><dd class="font-bold">Rp 4.150.000</dd>
        </dl>
        <button class="rounded-md bg-[#1D4ED8] px-4 py-2 font-medium text-white">Buat Pesanan</button>
        <p class="mt-3 text-slate-500">Sisa limit kredit Rp 31.000.000</p>
    </x-card>
</div>
@endsection
