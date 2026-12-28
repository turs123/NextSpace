@extends('layouts.distributor')
@section('title', 'Riwayat Pesanan')

@section('content')
<div class="flex flex-wrap gap-2">
    @foreach (['Semua', 'Diproses', 'Dikirim', 'Selesai'] as $tab)
        <button class="rounded-full border px-4 py-1.5 {{ $loop->first ? 'border-[#1D4ED8] bg-[#1D4ED8] text-white' : 'border-slate-300 bg-white' }}">{{ $tab }}</button>
    @endforeach
</div>
<div class="grid items-start gap-4 lg:grid-cols-3">
    <x-card title="Pesanan Saya" class="lg:col-span-2">
        <x-table :head="['No. Pesanan', 'Tanggal', 'Total', 'Status', 'Aksi']">
            @foreach ([[1042,20,'4.250.000','Baru'], [1041,19,'2.800.000','Diproses'], [1040,18,'9.100.000','Dikirim'], [1039,17,'1.500.000','Selesai'], [1038,15,'3.300.000','Selesai']] as [$no, $tgl, $total, $s])
                <tr><td>INV-{{ $no }}</td><td>{{ $tgl }} Des 2026</td><td>Rp {{ $total }}</td><td><x-badge :status="$s" /></td><td><a href="#" class="font-medium text-[#1D4ED8]">Lacak</a></td></tr>
            @endforeach
        </x-table>
    </x-card>
    <x-card title="Pelacakan INV-1040">
        <ul class="list-disc space-y-2 pl-5"><li>Pesanan dibuat</li><li>Pembayaran dikonfirmasi</li><li>Dikemas</li><li class="font-bold">Dikirim dalam perjalanan</li></ul>
    </x-card>
</div>
@endsection
