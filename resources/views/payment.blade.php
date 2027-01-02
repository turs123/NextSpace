<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran {{ $order->order_number }} - NextSpace.id</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <link rel="stylesheet" type="text/css" href="{{ asset('style.css') }}">
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ $clientKey }}"></script>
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
            <a href="{{ route('orders.index') }}" class="hover:text-next-900 transition">Pesanan Saya</a>
            <i class="ph ph-caret-right text-[10px] text-gray-400"></i>
            <span class="text-next-900 font-medium truncate">{{ $order->order_number }}</span>
        </nav>

        <div class="mb-6">
            <h1 class="text-2xl md:text-3xl font-bold text-next-900">Selesaikan Pembayaran</h1>
            <p class="text-sm text-gray-500 mt-1">Periksa kembali detail pesanan kamu sebelum melanjutkan pembayaran.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Kiri: Info Pesanan & Pengiriman -->
            <div class="md:col-span-2 space-y-5">
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                    <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-gray-100">
                        <div>
                            <div class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Nomor Pesanan</div>
                            <div class="text-base font-bold text-next-900 mt-0.5">{{ $order->order_number }}</div>
                        </div>
                        <span class="inline-flex items-center gap-1.5 text-[11px] font-bold bg-next-100 text-gray-700 px-3 py-1 rounded-full uppercase">
                            <i class="ph-fill ph-clock text-sm text-next-900"></i> {{ $order->status }}
                        </span>
                    </div>

                    <div class="mt-4 space-y-3 text-sm">
                        <div>
                            <div class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1">Alamat Pengiriman</div>
                            <p class="text-gray-700 leading-relaxed">{{ $order->alamat_pengiriman ?? '-' }}</p>
                        </div>
                        <div>
                            <div class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1">No. HP Penerima</div>
                            <p class="text-gray-700">{{ $order->no_hp_penerima ?? '-' }}</p>
                        </div>
                        @if (!empty($order->catatan))
                            <div>
                                <div class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1">Catatan</div>
                                <p class="text-gray-600">{{ $order->catatan }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                @if (!empty($orderItems) && count($orderItems) > 0)
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                        <h2 class="text-sm font-bold text-next-900 mb-4">Produk Dipesan</h2>
                        <div class="divide-y divide-gray-100">
                            @foreach ($orderItems as $item)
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
                                        <div class="text-sm font-bold text-gray-800 truncate">{{ $item->nama_produk }}</div>
                                        <div class="text-xs text-gray-500 mt-0.5">{{ $item->qty }} x Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</div>
                                    </div>
                                    <div class="text-sm font-bold text-next-900 whitespace-nowrap">
                                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Kanan: Ringkasan Bayar -->
            <div class="md:col-span-1">
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sticky top-24">
                    <h2 class="text-sm font-bold text-next-900 mb-4">Ringkasan Pembayaran</h2>

                    <div class="space-y-2.5 text-sm border-b border-gray-100 pb-4">
                        <div class="flex justify-between text-gray-600">
                            <span>Subtotal Pesanan</span>
                            <span>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Ongkos Kirim</span>
                            <span class="font-medium text-next-900">Gratis</span>
                        </div>
                    </div>

                    <div class="flex justify-between items-center py-4">
                        <span class="text-sm font-bold text-gray-800">Total Tagihan</span>
                        <span class="text-lg font-bold text-next-900">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span>
                    </div>

                    <button id="pay-button"
                            type="button"
                            class="w-full bg-next-900 text-white text-sm font-bold py-3.5 rounded-xl hover:bg-gray-800 transition flex items-center justify-center gap-2 cursor-pointer">
                        <i class="ph ph-credit-card text-lg"></i>
                        <span>Bayar Sekarang</span>
                    </button>

                    <a href="{{ route('orders.index') }}"
                       class="mt-3 w-full border border-gray-200 text-gray-600 text-xs font-bold py-2.5 rounded-xl hover:border-next-900 hover:text-next-900 transition flex items-center justify-center">
                        Lihat Daftar Pesanan
                    </a>

                    <div class="mt-4 pt-4 border-t border-gray-100 flex items-center gap-2 text-[11px] text-gray-500">
                        <i class="ph ph-shield-check text-base text-next-900"></i>
                        <span>Transaksi diproses aman melalui Midtrans</span>
                    </div>
                </div>
            </div>
        </div>
    </main>

    @include('footer')

    <script>
        const payButton = document.getElementById('pay-button');
        const snapToken = @json($snapToken);
        const successUrl = @json(route('payment.success', $order->order_number));

        function openSnap() {
            window.snap.pay(snapToken, {
                onSuccess: function () {
                    window.location.href = successUrl;
                },
                onPending: function () {
                    window.location.href = @json(route('orders.index'));
                },
                onError: function () {
                    alert('Pembayaran gagal, silakan coba lagi.');
                }
            });
        }

        payButton.addEventListener('click', openSnap);
    </script>
</body>
</html>