@extends('layouts.admin')
@section('title', 'Daftar Pesanan')

@section('content')
<div class="flex flex-wrap gap-2">
    @foreach (['Semua', 'Baru', 'Diproses', 'Dikirim', 'Selesai', 'Batal'] as $tab)
        <button class="rounded-full border px-4 py-1.5 {{ $loop->first ? 'border-[#1D4ED8] bg-[#1D4ED8] text-white' : 'border-slate-300 bg-white' }}">{{ $tab }}</button>
    @endforeach
</div>
<x-card>
    <x-table :head="['No. Pesanan', 'Distributor', 'Tanggal', 'Total', 'Pembayaran', 'Status', 'Aksi']">
        @foreach ([[1042,'CV Maju Jaya',20,'4.250.000','Transfer','Baru'], [1041,'UD Sumber Rejeki',19,'2.800.000','Tempo','Diproses'], [1040,'PT Berkah Niaga',18,'9.100.000','Transfer','Dikirim'], [1039,'Toko Sinar Abadi',17,'1.500.000','Transfer','Selesai'], [1038,'CV Maju Jaya',15,'3.300.000','Tempo','Selesai'], [1037,'UD Sumber Rejeki',14,'750.000','Transfer','Batal']] as [$no, $nama, $tgl, $total, $bayar, $s])
            <tr><td>INV-{{ $no }}</td><td>{{ $nama }}</td><td>{{ $tgl }} Des 2026</td><td>Rp {{ $total }}</td><td>{{ $bayar }}</td><td><x-badge :status="$s" /></td><td><a href="{{ url('admin/pesanan/detail') }}" class="font-medium text-[#1D4ED8]">Detail</a></td></tr>
        @endforeach
    </x-table>
</x-card>
@endsection
