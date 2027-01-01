@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<x-stats :items="['Total Penjualan' => 'Rp 128.450.000', 'Pesanan' => '342', 'Stok Menipis' => '12', 'Distributor Aktif' => '48']" />
<div class="grid gap-4 lg:grid-cols-3">
    <x-card title="Tren Penjualan 12 Bulan" class="lg:col-span-2"><x-chart :values="[42,56,46,62,72,54,66,82,76,92,86,97]" /></x-card>
    <x-card title="Pesanan Terbaru">
        <x-table :head="['No. Pesanan', 'Status']">
            @foreach (['INV-1042' => 'Baru', 'INV-1041' => 'Diproses', 'INV-1040' => 'Dikirim', 'INV-1039' => 'Selesai', 'INV-1038' => 'Selesai'] as $no => $s)
                <tr><td>{{ $no }}</td><td><x-badge :status="$s" /></td></tr>
            @endforeach
        </x-table>
    </x-card>
</div>
@endsection
