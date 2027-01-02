@extends('layouts.admin')
@section('title', 'Data Distributor')
@section('actions')
    <a href="{{ route('admin.user.create') }}"
       class="rounded-md bg-[#1D4ED8] px-4 py-2 font-medium text-white">
        + Tambah Distributor
    </a>
@endsection

@section('content')
<x-stats :items="['Total Distributor' => '48', 'Menunggu Verifikasi' => '5', 'Tagihan Tertunda' => 'Rp 18.200.000']" />
<x-card title="Daftar Distributor">
    <x-table :head="['Nama Usaha', 'Kota', 'Tier Harga', 'Limit Kredit', 'Status', 'Aksi']">
        @foreach ([['CV Maju Jaya','Bandung','Gold','50','Aktif'], ['UD Sumber Rejeki','Jakarta','Silver','25','Aktif'], ['PT Berkah Niaga','Surabaya','Gold','80','Aktif'], ['Toko Sinar Abadi','Cimahi','Silver','10','Menunggu'], ['CV Karya Mandiri','Bekasi','Bronze','5','Menunggu']] as [$nama, $kota, $tier, $limit, $s])
            <tr><td>{{ $nama }}</td><td>{{ $kota }}</td><td>{{ $tier }}</td><td>Rp {{ $limit }}.000.000</td><td><x-badge :status="$s" /></td><td><a href="#" class="font-medium text-[#1D4ED8]">{{ $s === 'Aktif' ? 'Detail' : 'Verifikasi' }}</a></td></tr>
        @endforeach
    </x-table>
</x-card>
@endsection
