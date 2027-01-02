<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya - NextSpace.id</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <link rel="stylesheet" type="text/css" href="{{ asset('style.css') }}">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['MADEOkine', 'sans-serif'],
                    },
                    colors: {
                        next: {
                            50: '#f8f9fa',
                            100: '#f1f3f5',
                            900: '#111111',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-next-50 text-gray-800 font-sans antialiased selection:bg-gray-300 flex flex-col min-h-screen">
    @include('navbar')

    <main class="max-w-5xl w-full mx-auto px-6 py-8 flex-1">
        <nav class="flex items-center gap-2 text-xs text-gray-500 mb-6">
            <a href="{{ url('/homepage') }}" class="hover:text-next-900 transition">Beranda</a>
            <i class="ph ph-caret-right text-[10px] text-gray-400"></i>
            <span class="text-next-900 font-medium">Pesanan Saya</span>
        </nav>

        <div class="flex flex-wrap items-end justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-next-900">Pesanan Saya</h1>
                <p class="text-sm text-gray-500 mt-1">Riwayat transaksi dan status pesanan kamu</p>
            </div>
            <a href="{{ url('/catalog') }}" class="text-xs font-bold text-next-900 hover:underline flex items-center gap-1">
                Lanjut Belanja <i class="ph ph-arrow-right"></i>
            </a>
        </div>

        @if (session('success'))
            <div class="mb-6 bg-white border border-gray-200 rounded-2xl px-4 py-3 text-sm text-next-900 flex items-center gap-2 shadow-sm">
                <i class="ph-fill ph-check-circle text-lg text-next-900"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if ($orders->isEmpty())
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-12 text-center">
                <i class="ph ph-package text-5xl text-gray-300"></i>
                <h2 class="text-base font-bold text-next-900 mt-3">Belum ada pesanan</h2>
                <p class="text-sm text-gray-500 mt-1">Yuk mulai belanja gadget favorit kamu di NextSpace.</p>
                <a href="{{ url('/catalog') }}"
                   class="inline-flex items-center gap-2 mt-5 bg-next-900 text-white text-xs font-bold px-5 py-3 rounded-xl hover:bg-gray-800 transition">
                    Lihat Katalog
                </a>
            </div>
        @else
            <div class="space-y-4">
                @foreach ($orders as $order)
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                        <!-- Header Card -->
                        <div class="flex flex-wrap items-center justify-between gap-3 px-6 py-3.5 border-b border-gray-100 bg-next-50/50">
                            <div class="flex flex-wrap items-center gap-3 text-xs">
                                <span class="font-bold text-next-900">{{ $order->order_number }}</span>
                                <span class="text-gray-300">|</span>
                                <span class="text-gray-500">{{ \Carbon\Carbon::parse($order->created_at)->format('d M Y, H:i') }}</span>
                            </div>
                            <span class="inline-flex items-center gap-1.5 text-[11px] font-bold px-3 py-1 rounded-full uppercase {{ $order->status === 'paid' ? 'bg-next-900 text-white' : 'bg-next-100 text-gray-700' }}">
                                <i class="ph-fill {{ $order->status === 'paid' ? 'ph-check-circle' : 'ph-clock' }} text-xs"></i>
                                {{ $order->status === 'paid' ? 'Sudah Dibayar' : $order->status }}
                            </span>
                        </div>

                        <!-- Daftar Produk di Pesanan -->
                        <div class="p-6 divide-y divide-gray-100">
                            @foreach ($order->items as $item)
                                <div class="flex items-center gap-4 py-3 first:pt-0 last:pb-0">
                                    <div class="w-16 h-16 bg-gray-50 rounded-xl overflow-hidden flex-shrink-0 border border-gray-100">
                                        <img src="{{ asset('assets/' . ($item->gambar ?? 'default.jpg')) }}"
                                             data-default="{{ asset('assets/default.jpg') }}"
                                             alt="{{ $item->nama_produk }}"
                                             class="w-full h-full object-cover"
                                             onerror="this.onerror=null; this.src=this.dataset.default;">
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">{{ $item->brand }}</div>
                                        <a href="{{ url('/product/' . $item->id_product) }}" class="text-sm font-bold text-gray-800 hover:text-next-900 transition truncate block">
                                            {{ $item->nama_produk }}
                                        </a>
                                        <div class="text-xs text-gray-500 mt-0.5">{{ $item->qty }} barang x Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</div>
                                    </div>
                                    <div class="text-sm font-bold text-next-900 whitespace-nowrap">
                                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Footer Card -->
                        <div class="flex flex-wrap items-center justify-between gap-4 px-6 py-4 border-t border-gray-100">
                            <div>
                                <div class="text-[11px] text-gray-400 font-bold uppercase tracking-wider">Total Pesanan</div>
                                <div class="text-lg font-bold text-next-900">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</div>
                            </div>

                            <div class="flex items-center gap-2">
                                @if ($order->status === 'pending')
                                    <a href="{{ route('payment.pay', $order->order_number) }}"
                                       class="bg-next-900 text-white text-xs font-bold px-5 py-2.5 rounded-xl hover:bg-gray-800 transition">
                                        Bayar Sekarang
                                    </a>
                                @else
                                    <a href="{{ url('/catalog') }}"
                                       class="border-2 border-next-900 text-next-900 text-xs font-bold px-5 py-2 rounded-xl hover:bg-next-100 transition">
                                        Beli Lagi
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </main>

    @include('footer')
</body>
</html>