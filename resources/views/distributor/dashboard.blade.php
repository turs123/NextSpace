@extends('layouts.distributor')
@section('title', 'Dashboard')

@section('content')
<x-stats :items="['Pembelian Bulan Ini' => 'Rp 24.500.000', 'Pesanan Aktif' => '3', 'Tagihan Belum Dibayar' => 'Rp 6.750.000', 'Sisa Limit Kredit' => 'Rp 31.000.000']" />
<div class="grid items-start gap-4 lg:grid-cols-3">
    <x-card title="Pesanan Aktif" class="lg:col-span-2">
        <x-table :head="['No. Pesanan', 'Tanggal', 'Total', 'Status']">
            @foreach ([[1042,20,'4.250.000','Baru'], [1041,19,'2.800.000','Diproses'], [1040,18,'9.100.000','Dikirim']] as [$no, $tgl, $total, $s])
                <tr><td>INV-{{ $no }}</td><td>{{ $tgl }} Des 2026</td><td>Rp {{ $total }}</td><td><x-badge :status="$s" /></td></tr>
            @endforeach
        </x-table>
    </x-card>
    <x-card title="Pesan Cepat">
        <p class="mb-3 text-slate-500">Ulangi pesanan terakhir atau lihat produk favorit.</p>
        <button class="rounded-md bg-[#1D4ED8] px-4 py-2 font-medium text-white">Pesan Ulang Terakhir</button>
    </x-card>
</div>
@endsection
