@extends('layouts.admin')
@section('title', 'Detail Pesanan')

@section('content')

<div class="space-y-5">

    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-semibold">Detail Pesanan</h2>
            <p class="text-sm text-slate-500">
                Nomor Pesanan: {{ $order->order_number }}
            </p>
        </div>

        <a href="{{ route('admin.pesanan.index') }}"
           class="rounded-lg border px-4 py-2 text-sm">
            Kembali
        </a>
    </div>

    @if (session('success'))
        <div class="rounded-lg bg-green-100 p-3 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    {{-- Informasi distributor --}}
    <x-card title="Informasi Distributor">
        <div class="space-y-2 text-sm">
            <p>
                <strong>Nama:</strong>
                {{ $order->user->nama_lengkap ?? $order->user->username ?? '-' }}
            </p>

            <p>
                <strong>Email:</strong>
                {{ $order->user->email ?? '-' }}
            </p>

            <p>
                <strong>Alamat Pengiriman:</strong>
                {{ $order->alamat_pengiriman }}
            </p>

            <p>
                <strong>No. HP Penerima:</strong>
                {{ $order->no_hp_penerima ?? '-' }}
            </p>

            <p>
                <strong>Catatan:</strong>
                {{ $order->catatan ?? '-' }}
            </p>
        </div>
    </x-card>

    {{-- Produk pesanan --}}
    <x-card title="Produk yang Dipesan">
        <x-table :head="[
            'Produk',
            'Harga Satuan',
            'Jumlah',
            'Subtotal'
        ]">

            @forelse ($order->details as $detail)
                <tr>
                    <td class="px-4 py-3">
                        {{ $detail->product->nama_produk ?? 'Produk tidak ditemukan' }}
                    </td>

                    <td class="px-4 py-3">
                        Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}
                    </td>

                    <td class="px-4 py-3">
                        {{ $detail->qty }}
                    </td>

                    <td class="px-4 py-3">
                        Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-4 py-4 text-center">
                        Belum ada detail produk.
                    </td>
                </tr>
            @endforelse

        </x-table>

        <div class="mt-4 text-right font-semibold">
            Total Pesanan:
            Rp {{ number_format($order->total_harga, 0, ',', '.') }}
        </div>
    </x-card>

    {{-- Ubah status --}}
    <x-card title="Status Pesanan">

        <p class="mb-3 text-sm">
            Status saat ini: <strong>{{ $order->status }}</strong>
        </p>

        <form
            action="{{ route('admin.pesanan.update-status', $order->id) }}"
            method="POST"
            class="flex flex-wrap items-center gap-3"
        >
            @csrf
            @method('PUT')

            <select
                name="status"
                class="rounded-lg border border-slate-300 px-3 py-2"
                required
            >
                <option value="pending"
                    {{ $order->status == 'pending' ? 'selected' : '' }}>
                    Menunggu
                </option>

                <option value="paid"
                    {{ $order->status == 'paid' ? 'selected' : '' }}>
                    Dibayar
                </option>

                <option value="shipped"
                    {{ $order->status == 'shipped' ? 'selected' : '' }}>
                    Dikirim
                </option>

                <option value="completed"
                    {{ $order->status == 'completed' ? 'selected' : '' }}>
                    Selesai
                </option>

                <option value="cancelled"
                    {{ $order->status == 'cancelled' ? 'selected' : '' }}>
                    Batal
                </option>
            </select>

            <button
                type="submit"
                class="rounded-lg bg-blue-600 px-4 py-2 text-white"
            >
                Simpan Status
            </button>
        </form>

        @error('status')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror

    </x-card>

</div>

@endsection
