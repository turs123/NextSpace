<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NextSpace.id</title>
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
        <div class="max-w-7xl mx-auto px-6 pt-8">
            <div id="bannerContainer" class="overflow-hidden">
                <div id="bannerTrack" class="flex gap-4 transition-transform duration-500 ease-out">
                    <div onclick="goToSlide(0)" class="banner-slide shrink-0 w-[85vw] md:w-[802px] h-[180px] md:h-[289px] rounded-2xl overflow-hidden bg-gray-200 cursor-pointer">
                        <img src="{{ asset('assets/banner1.png') }}" alt="Banner 1" class="w-full h-full object-cover">
                    </div>
                    <div onclick="goToSlide(1)" class="banner-slide shrink-0 w-[85vw] md:w-[802px] h-[180px] md:h-[289px] rounded-2xl overflow-hidden bg-gray-200 cursor-pointer">
                        <img src="{{ asset('assets/banner2.png') }}" alt="Banner 2" class="w-full h-full object-cover">
                    </div>
                    <div onclick="goToSlide(2)" class="banner-slide shrink-0 w-[85vw] md:w-[802px] h-[180px] md:h-[289px] rounded-2xl overflow-hidden bg-gray-200 cursor-pointer">
                        <img src="{{ asset('assets/banner3.png') }}" alt="Banner 3" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>

            <div class="flex justify-center items-center gap-1.5 mt-4">
                <button type="button" onclick="goToSlide(0)" class="banner-dot w-1.5 h-1.5 rounded-full bg-gray-300 transition"></button>
                <button type="button" onclick="goToSlide(1)" class="banner-dot w-1.5 h-1.5 rounded-full bg-next-900 transition"></button>
                <button type="button" onclick="goToSlide(2)" class="banner-dot w-1.5 h-1.5 rounded-full bg-gray-300 transition"></button>
            </div>
        </div>
        <div class="py-12 mt-2 border-b border-gray-200/80">
            <div class="grid grid-cols-3 sm:grid-cols-6 gap-4">
                <a href="{{ url('/catalog') }}" class="flex flex-col items-center gap-3 group">
                    <div class="w-16 h-16 rounded-full bg-white shadow-sm border border-gray-100 flex items-center justify-center group-hover:shadow-md group-hover:border-next-900 transition">
                        <i class="ph ph-device-mobile text-2xl text-gray-500 group-hover:text-next-900 transition"></i>
                    </div>
                    <span class="text-xs font-medium text-gray-600 group-hover:text-next-900 transition text-center">Smartphone</span>
                </a>
                <a href="{{ url('/catalog') }}" class="flex flex-col items-center gap-3 group">
                    <div class="w-16 h-16 rounded-full bg-white shadow-sm border border-gray-100 flex items-center justify-center group-hover:shadow-md group-hover:border-next-900 transition">
                        <i class="ph ph-device-tablet text-2xl text-gray-500 group-hover:text-next-900 transition"></i>
                    </div>
                    <span class="text-xs font-medium text-gray-600 group-hover:text-next-900 transition text-center">Tablet</span>
                </a>
                <a href="{{ url('/catalog') }}" class="flex flex-col items-center gap-3 group">
                    <div class="w-16 h-16 rounded-full bg-white shadow-sm border border-gray-100 flex items-center justify-center group-hover:shadow-md group-hover:border-next-900 transition">
                        <i class="ph ph-laptop text-2xl text-gray-500 group-hover:text-next-900 transition"></i>
                    </div>
                    <span class="text-xs font-medium text-gray-600 group-hover:text-next-900 transition text-center">Laptops</span>
                </a>
                <a href="{{ url('/catalog') }}" class="flex flex-col items-center gap-3 group">
                    <div class="w-16 h-16 rounded-full bg-white shadow-sm border border-gray-100 flex items-center justify-center group-hover:shadow-md group-hover:border-next-900 transition">
                        <i class="ph ph-cpu text-2xl text-gray-500 group-hover:text-next-900 transition"></i>
                    </div>
                    <span class="text-xs font-medium text-gray-600 group-hover:text-next-900 transition text-center">Komponen PC</span>
                </a>
                <a href="{{ url('/catalog') }}" class="flex flex-col items-center gap-3 group">
                    <div class="w-16 h-16 rounded-full bg-white shadow-sm border border-gray-100 flex items-center justify-center group-hover:shadow-md group-hover:border-next-900 transition">
                        <i class="ph ph-headphones text-2xl text-gray-500 group-hover:text-next-900 transition"></i>
                    </div>
                    <span class="text-xs font-medium text-gray-600 group-hover:text-next-900 transition text-center">Aksesoris & Audio</span>
                </a>
                <a href="{{ url('/catalog') }}" class="flex flex-col items-center gap-3 group">
                    <div class="w-16 h-16 rounded-full bg-white shadow-sm border border-gray-100 flex items-center justify-center group-hover:shadow-md group-hover:border-next-900 transition">
                        <i class="ph ph-monitor text-2xl text-gray-500 group-hover:text-next-900 transition"></i>
                    </div>
                    <span class="text-xs font-medium text-gray-600 group-hover:text-next-900 transition text-center">Display & Monitor</span>
                </a>
            </div>
        </div>
        <div class="py-12">
            <div class="flex justify-between items-end mb-8">
                <div>
                    <h2 class="text-2xl font-bold text-next-900">Yang Terbaru</h2>
                    <p class="text-sm text-gray-500 mt-1">Produk terbaru kami</p>
                </div>
                <a href="{{ url('/catalog') }}" class="text-sm font-medium text-gray-500 hover:text-next-900 transition flex items-center gap-1">
                    Lihat Semua <i class="ph ph-arrow-right"></i>
                </a>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @if (!empty($featuredProducts))
                    @foreach ($featuredProducts as $row)
                    <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm hover:shadow-lg transition group flex flex-col justify-between">
                        <div>
                            <div class="aspect-square bg-gray-50 rounded-xl mb-4 flex items-center justify-center overflow-hidden">
                                <img src="{{ asset('assets/' . $row['gambar']) }}" data-default="{{ asset('assets/default.jpg') }}" alt="" class="object-cover w-full h-full group-hover:scale-105 transition duration-300" onerror="this.onerror=null; this.src=this.dataset.default;">
                            </div>
                            <div class="flex justify-between items-center text-[10px] text-gray-400 mb-1 uppercase tracking-wider font-bold">
                                <span class="text-next-900">{{ $row['brand'] }}</span>
                            </div>
                            <h3 class="font-bold text-gray-800 text-sm mb-2 line-clamp-2">{{ $row['nama_produk'] }}</h3>
                        </div>
                        <div>
                            <div class="flex items-center gap-2 mb-3">
                                <span class="text-next-900 font-bold text-sm">Rp {{ number_format($row['harga'], 0, ',', '.') }}</span>
                            </div>
                            <div class="flex items-stretch border-2 border-next-900 rounded-lg overflow-hidden">
                                <a href="{{ url('/product/' . $row->id_product) }}" class="w-2/3 bg-next-900 text-white text-xs font-bold py-2 hover:bg-gray-800 transition flex items-center justify-center">
                                    Lihat
                                </a>
                                <button
                                    type="button"
                                    data-cart-action="add"
                                    data-product-id="{{ $row['id_product'] }}"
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
                @endif
            </div>
        </div>
        <div class="py-10 mt-2 border-t border-gray-200/80">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
                <div class="px-4 flex flex-col items-center">
                    <i class="ph ph-truck text-2xl text-next-900 mb-2"></i>
                    <div class="font-bold text-sm text-gray-800 mb-1">Gratis Ongkir</div>
                    <div class="text-xs text-gray-500">Pesanan di atas Rp 500rb</div>
                </div>
                <div class="px-4 flex flex-col items-center">
                    <i class="ph ph-seal-check text-2xl text-next-900 mb-2"></i>
                    <div class="font-bold text-sm text-gray-800 mb-1">Kepuasan 99%</div>
                    <div class="text-xs text-gray-500">Ulasan pelanggan positif</div>
                </div>
                <div class="px-4 flex flex-col items-center">
                    <i class="ph ph-shield-check text-2xl text-next-900 mb-2"></i>
                    <div class="font-bold text-sm text-gray-800 mb-1">Pembayaran Aman</div>
                    <div class="text-xs text-gray-500">Transaksi terenkripsi</div>
                </div>
                <div class="px-4 flex flex-col items-center">
                    <i class="ph ph-medal text-2xl text-next-900 mb-2"></i>
                    <div class="font-bold text-sm text-gray-800 mb-1">Garansi Resmi</div>
                    <div class="text-xs text-gray-500">Produk 100% original</div>
                </div>
            </div>
        </div>
    </main>

    @include('footer')

    <script>
        const bannerContainer = document.getElementById('bannerContainer');
        const bannerTrack = document.getElementById('bannerTrack');
        const bannerSlides = document.querySelectorAll('.banner-slide');
        const bannerDots = document.querySelectorAll('.banner-dot');
        let currentSlide = 1;

        function goToSlide(index) {
            currentSlide = (index + bannerSlides.length) % bannerSlides.length;
            const slideWidth = bannerSlides[0].offsetWidth + 16;
            const centerOffset = (bannerContainer.clientWidth - bannerSlides[0].offsetWidth) / 2;
            bannerTrack.style.transform = `translateX(${centerOffset - currentSlide * slideWidth}px)`;

            bannerDots.forEach((dot, i) => {
                if (i === currentSlide) {
                    dot.classList.remove('bg-gray-300');
                    dot.classList.add('bg-next-900');
                } else {
                    dot.classList.remove('bg-next-900');
                    dot.classList.add('bg-gray-300');
                }
            });
        }

        goToSlide(currentSlide);
        window.addEventListener('resize', () => goToSlide(currentSlide));
        setInterval(() => goToSlide(currentSlide + 1), 4000);
    </script>

</body>
</html>