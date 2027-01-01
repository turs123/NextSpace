@extends('layouts.admin')
@section('title', 'Daftar Pesanan')

@section('content')

<div class="space-y-5">

    {{-- Judul dan pencarian --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-xl font-semibold">Daftar Pesanan</h2>
            <p class="text-sm text-slate-500">
                Kelola pesanan yang masuk dari distributor.
            </p>
        </div>

        <form method="GET" action="{{ route('admin.pesanan.index') }}"
              class="flex gap-2">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari nomor pesanan..."
                class="rounded-lg border border-slate-300 px-3 py-2 text-sm"
            >

            <button type="submit"
                    class="rounded-lg bg-blue-600 px-4 py-2 text-sm text-white">
                Cari
            </button>
        </form>
    </div>

    {{-- Filter status --}}
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('admin.pesanan.index') }}"
           class="rounded-full border px-4 py-2 text-sm">
            Semua
        </a>

        @foreach ([
            'pending' => 'Menunggu',
            'paid' => 'Dibayar',
            'shipped' => 'Dikirim',
            'completed' => 'Selesai',
            'cancelled' => 'Batal'
        ] as $value => $label)

            <a href="{{ route('admin.pesanan.index', ['status' => $value]) }}"
               class="rounded-full border px-4 py-2 text-sm">
                {{ $label }}
            </a>

        @endforeach
    </div>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="rounded-lg bg-green-100 p-3 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    {{-- Tabel pesanan --}}
    <x-card>
        <x-table :head="[
            'No. Pesanan',
            'Distributor',
            'Tanggal',
            'Total',
            'Status',
            'Aksi'
        ]">

            @forelse ($orders as $order)

                <tr>
                    <td class="px-4 py-3">
                        {{ $order->order_number }}
                    </td>

                    <td class="px-4 py-3">
                        {{ $order->user->nama_lengkap ?? $order->user->username ?? '-' }}
                    </td>

                    <td class="px-4 py-3">
                        {{ $order->created_at->format('d M Y') }}
                    </td>

                    <td class="px-4 py-3">
                        Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                    </td>

                    <td class="px-4 py-3">
                        @php
                            $statusLabel = [
                                'pending' => 'Menunggu',
                                'paid' => 'Dibayar',
                                'shipped' => 'Dikirim',
                                'completed' => 'Selesai',
                                'cancelled' => 'Batal',
                            ];
                        @endphp

                        {{ $statusLabel[$order->status] ?? $order->status }}
                    </td>

                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            <a href="{{ route('admin.pesanan.show', $order->id) }}"
                               class="text-blue-600 hover:underline">
                                Detail
                            </a>

                            <form action="{{ route('admin.pesanan.destroy', $order->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus pesanan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="text-red-600 hover:underline">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="6" class="px-4 py-6 text-center text-slate-500">
                        Belum ada data pesanan.
                    </td>
                </tr>

            @endforelse

        </x-table>

        <div class="mt-4">
            {{ $orders->links() }}
        </div>
    </x-card>

</div>

@endsection
