@extends('layouts.admin')
@section('title', 'Laporan Penjualan')

@section('content')
<div class="flex flex-wrap gap-2">
    <select aria-label="Periode" class="mr-auto rounded-md border border-slate-300 bg-white px-3 py-2"><option>Bulan ini</option></select>
    <button class="rounded-md border border-slate-300 bg-white px-4 py-2 font-medium">Ekspor PDF</button>
    <button class="rounded-md border border-slate-300 bg-white px-4 py-2 font-medium">Ekspor Excel</button>
</div>
<x-stats :items="['Penjualan' => 'Rp 128.450.000', 'Pesanan' => '342', 'Rata-rata Pesanan' => 'Rp 375.585']" />
<div class="grid gap-4 lg:grid-cols-3">
    <x-card title="Penjualan Harian" class="lg:col-span-2"><x-chart :values="[32,46,42,62,56,72,52,68,82,62,78,94]" /></x-card>
    <x-card title="Produk Terlaris">
        <x-table :head="['Produk', 'Terjual']">
            @foreach ([1 => 820, 4 => 640, 2 => 510, 5 => 470] as $no => $qty)
                <tr><td>Produk Contoh {{ $no }}</td><td>{{ $qty }}</td></tr>
            @endforeach
        </x-table>
    </x-card>
</div>
@endsection
