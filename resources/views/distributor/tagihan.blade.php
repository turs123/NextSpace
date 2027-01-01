@extends('layouts.distributor')
@section('title', 'Tagihan dan Pembayaran')

@section('content')
<x-stats :items="['Belum Dibayar' => 'Rp 6.750.000', 'Jatuh Tempo 7 Hari' => 'Rp 2.500.000', 'Sisa Limit Kredit' => 'Rp 31.000.000']" />
<x-card title="Daftar Tagihan">
    <x-table :head="['No. Tagihan', 'Tanggal', 'Jatuh Tempo', 'Jumlah', 'Status', 'Aksi']">
        @foreach ([[1042,'20 Des','27 Des','4.250.000','Belum dibayar'], [1036,'10 Des','24 Des','2.500.000','Jatuh tempo'], [1030,'28 Nov','12 Des','3.000.000','Lunas'], [1025,'15 Nov','29 Nov','1.800.000','Lunas']] as [$no, $tgl, $tempo, $jumlah, $s])
            <tr><td>INV-{{ $no }}</td><td>{{ $tgl }} 2026</td><td>{{ $tempo }} 2026</td><td>Rp {{ $jumlah }}</td><td><x-badge :status="$s" /></td><td><a href="#" class="font-medium text-[#1D4ED8]">{{ $s === 'Lunas' ? 'Unduh' : 'Upload bukti' }}</a></td></tr>
        @endforeach
    </x-table>
</x-card>
@endsection
