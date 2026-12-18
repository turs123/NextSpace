<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->nama_produk }} - NextSpace.id</title>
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
<body class="bg-next-50 text-gray-800 font-sans antialiased selection:bg-gray-300">
    @include('navbar')

    <main class="max-w-5xl mx-auto px-6 py-8">
        <nav class="flex items-center gap-2 text-xs text-gray-500 mb-6">
            <a href="{{ url('/homepage') }}" class="hover:text-next-900 transition">Beranda</a>
            <i class="ph ph-caret-right text-[10px] text-gray-400"></i>
            <a href="{{ url('/catalog') }}" class="hover:text-next-900 transition">Katalog</a>
            <i class="ph ph-caret-right text-[10px] text-gray-400"></i>
            <span class="text-next-900 font-medium truncate">{{ $product->nama_produk }}</span>
        </nav>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-12">
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-6">
                <div class="aspect-square bg-gray-50 rounded-2xl flex items-center justify-center overflow-hidden">
                    <img src="{{ asset('assets/' . $product->gambar) }}" data-default="{{ asset('assets/default.jpg') }}" alt="{{ $product->nama_produk }}" class="object-cover w-full h-full" onerror="this.onerror=null; this.src=this.dataset.default;">
                </div>
            </div>

            <div class="flex flex-col">
                @if ($product->brand)
                    <span class="text-[11px] font-bold text-next-900 uppercase tracking-wider mb-2">{{ $product->brand }}</span>
                @endif

                <h1 class="text-2xl md:text-3xl font-bold text-next-900 leading-snug">{{ $product->nama_produk }}</h1>

                <div class="mt-4 text-3xl font-bold text-next-900">
                    Rp {{ number_format($product->harga, 0, ',', '.') }}
                </div>

                <div class="mt-4">
                    @if ($product->stok > 5)
                        <span class="inline-flex items-center gap-1.5 text-[11px] font-bold bg-next-100 text-gray-600 px-3 py-1 rounded-full">
                            <i class="ph-fill ph-check-circle text-sm text-next-900"></i> Stok tersedia ({{ $product->stok }})
                        </span>
                    @elseif ($product->stok > 0)
                        <span class="inline-flex items-center gap-1.5 text-[11px] font-bold bg-next-100 text-gray-600 px-3 py-1 rounded-full">
                            <i class="ph-fill ph-warning-circle text-sm text-next-900"></i> Sisa {{ $product->stok }} unit lagi
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 text-[11px] font-bold bg-next-100 text-gray-400 px-3 py-1 rounded-full">
                            <i class="ph-fill ph-x-circle text-sm"></i> Stok habis
                        </span>
                    @endif
                </div>

                <div class="mt-6 pt-6 border-t border-gray-200/80">
                    <h2 class="text-sm font-bold text-next-900 mb-2">Deskripsi Produk</h2>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        @if ($product->deskripsi)
                            {!! nl2br(e($product->deskripsi)) !!}
                        @else
                            Belum ada deskripsi untuk produk ini.
                        @endif
                    </p>
                </div>

                <div class="mt-8 flex items-stretch gap-3">
                    @if ($product->stok > 0)
                        <button
                            type="button"
                            data-product-id="{{ $product->id_product }}"
                            onclick="handleCartAction('add', this.dataset.productId, this)"
                            class="flex-1 bg-next-900 text-white text-sm font-bold py-3.5 rounded-xl hover:bg-gray-800 transition flex items-center justify-center gap-2 shadow-sm cursor-pointer disabled:opacity-60">
                            <i class="ph ph-shopping-cart-simple text-lg"></i>
                            <span>Tambah ke Keranjang</span>
                        </button>
                    @else
                        <button type="button" disabled class="flex-1 bg-gray-200 text-gray-400 text-sm font-bold py-3.5 rounded-xl cursor-not-allowed">
                            Stok Habis
                        </button>
                    @endif
                </div>

                <div class="mt-6 grid grid-cols-2 gap-3">
                    <div class="flex items-center gap-3 bg-white border border-gray-100 rounded-2xl p-3">
                        <i class="ph ph-shield-check text-2xl text-next-900"></i>
                        <div>
                            <div class="text-xs font-bold text-gray-800">Garansi Resmi</div>
                            <div class="text-[11px] text-gray-500">Produk 100% original</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 bg-white border border-gray-100 rounded-2xl p-3">
                        <i class="ph ph-truck text-2xl text-next-900"></i>
                        <div>
                            <div class="text-xs font-bold text-gray-800">Gratis Ongkir</div>
                            <div class="text-[11px] text-gray-500">Di atas Rp 500rb</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if ($related->isNotEmpty())
            <div class="py-12 mt-10 border-t border-gray-200/80">
                <div class="flex justify-between items-end mb-8">
                    <div>
                        <h2 class="text-2xl font-bold text-next-900">Produk Serupa</h2>
                        <p class="text-sm text-gray-500 mt-1">Dari kategori yang sama</p>
                    </div>
                    <a href="{{ url('/catalog?kategori[]=' . $product->id_category) }}" class="text-sm font-medium text-gray-500 hover:text-next-900 transition flex items-center gap-1">
                        Lihat Semua <i class="ph ph-arrow-right"></i>
                    </a>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                    @foreach ($related as $row)
                    <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm hover:shadow-lg transition group flex flex-col justify-between">
                        <div>
                            <div class="aspect-square bg-gray-50 rounded-xl mb-4 flex items-center justify-center overflow-hidden">
                                <img src="{{ asset('assets/' . $row->gambar) }}" data-default="{{ asset('assets/default.jpg') }}" alt="" class="object-cover w-full h-full group-hover:scale-105 transition duration-300" onerror="this.onerror=null; this.src=this.dataset.default;">
                            </div>
                            <div class="flex justify-between items-center text-[10px] text-gray-400 mb-1 uppercase tracking-wider font-bold">
                                <span class="text-next-900">{{ $row->brand }}</span>
                            </div>
                            <h3 class="font-bold text-gray-800 text-sm mb-2 line-clamp-2">{{ $row->nama_produk }}</h3>
                        </div>
                        <div>
                            <div class="flex items-center gap-2 mb-3">
                                <span class="text-next-900 font-bold text-sm">Rp {{ number_format($row->harga, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex items-stretch border-2 border-next-900 rounded-lg overflow-hidden">
                                <a href="{{ url('/product/' . $row->id_product) }}" class="w-2/3 bg-next-900 text-white text-xs font-bold py-2 hover:bg-gray-800 transition flex items-center justify-center">
                                    Lihat
                                </a>
                                <button
                                    type="button"
                                    data-cart-action="add"
                                    data-product-id="{{ $row->id_product }}"
                                    onclick="handleCartAction('add', this.dataset.productId, this)"
                                    class="w-1/3 bg-white text-next-900 hover:bg-next-100 transition flex items-center justify-center cursor-pointer"
                                    title="Tambah ke Keranjang">
                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="8.5" cy="19.5" r="1.5" fill="currentColor" stroke="none"/>
                                        <circle cx="16.5" cy="19.5" r="1.5" fill="currentColor" stroke="none"/>
                                        <path d="M2 3h2.5l2.3 11.2a1 1 0 0 0 1 .8h9.4a1 1 0 0 0 1-.8L19.5 7H5.5"/>
                                        <circle cx="18" cy="6.5" r="4.5" fill="currentColor" stroke="none"/>
                                        <path d="M18 4.5v4M16 6.5h4" stroke="white" stroke-width="1.6"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        @endif
    </main>

    @include('footer')
</body>
</html>