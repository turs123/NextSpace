@props(['status'])
@php
    $color = match ($status) {
        'Baru', 'Diproses' => $status === 'Baru' ? 'bg-blue-100 text-blue-700' : 'bg-amber-100 text-amber-700',
        'Dikirim' => 'bg-indigo-100 text-indigo-700',
        'Menunggu', 'Jatuh tempo' => 'bg-amber-100 text-amber-700',
        'Batal', 'Belum dibayar' => 'bg-red-100 text-red-700',
        default => 'bg-green-100 text-green-700',
    };
@endphp
<span class="rounded-full px-2 py-0.5 text-xs font-medium {{ $color }}">{{ $status }}</span>
