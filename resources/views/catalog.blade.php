<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog - NextSpace.id</title>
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
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 items-start">
            
            <aside class="lg:col-span-1 lg:sticky lg:top-28 bg-white rounded-3xl p-6 border border-gray-100 shadow-sm max-h-[calc(100vh-8rem)] overflow-y-auto">
                <form id="filterForm" action="{{ url('/catalog') }}" method="GET">
                    <div class="flex items-center justify-between mb-5">
                        <h2 class="font-bold text-base text-next-900">Filter</h2>
                        <a href="{{ url('/catalog') }}" class="text-xs text-gray-400 hover:text-next-900 transition">Reset</a>
                    </div>

                    <div class="pb-5 mb-5 border-b border-gray-100">
                        <h3 class="text-xs font-bold text-next-900 uppercase tracking-wider mb-3">Kategori</h3>
                        <div class="space-y-2.5 text-xs text-gray-600">
                            @foreach ($categories as $cat)
                            <label class="flex items-center gap-2.5 cursor-pointer hover:text-next-900">
                                <input type="checkbox" name="kategori[]" value="{{ $cat->id_category }}"
                                    {{ in_array($cat->id_category, (array) request('nama_category')) ? 'checked' : '' }}
                                    class="rounded accent-next-900">
                                <span>{{ $cat->nama_category }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="pb-5 mb-5 border-b border-gray-100">
                        <h3 class="text-xs font-bold text-next-900 uppercase tracking-wider mb-3">Brand</h3>
                        <select name="brand" class="w-full bg-next-100 rounded-xl px-3 py-2.5 text-xs text-gray-700 focus:outline-none cursor-pointer">
                            <option value="">Semua Brand</option>
                            @foreach ($brands as $b)
                                <option value="{{ $b }}" {{ request('brand') == $b ? 'selected' : '' }}>{{ $b }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-6">
                        <h3 class="text-xs font-bold text-next-900 uppercase tracking-wider mb-3">Harga</h3>
                        <div class="space-y-2">
                            <div class="flex items-center bg-next-100 rounded-xl px-3 py-2">
                                <span class="text-xs text-gray-400 mr-2">Rp</span>
                                <input type="text" inputmode="numeric" name="min_harga" value="{{ request('min_harga') }}" placeholder="Harga Minimum" class="harga-input w-full bg-transparent text-xs text-gray-700 focus:outline-none">
                            </div>
                            <div class="flex items-center bg-next-100 rounded-xl px-3 py-2">
                                <span class="text-xs text-gray-400 mr-2">Rp</span>
                                <input type="text" inputmode="numeric" name="max_harga" value="{{ request('max_harga') }}" placeholder="Harga Maksimum" class="harga-input w-full bg-transparent text-xs text-gray-700 focus:outline-none">
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-next-900 text-white text-xs font-bold py-2.5 rounded-xl hover:bg-gray-800 transition cursor-pointer">
                        Terapkan Filter
                    </button>
                </form>
            </aside>

            <div class="lg:col-span-3">
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                    @if (!empty($products))
                        @foreach ($products as $row)
                        <div class="bg-white rounded-3xl p-5 border border-gray-100 shadow-sm hover:shadow-md transition group flex flex-col justify-between">
                            <div>
                                <div class="aspect-square bg-white rounded-2xl mb-4 flex items-center justify-center overflow-hidden p-2">
                                    <img src="{{ asset('assets/' . $row['gambar']) }}" data-default="{{ asset('assets/default.jpg') }}" alt="{{ $row['nama_produk'] }}" class="object-contain w-full h-full group-hover:scale-105 transition duration-300" onerror="this.onerror=null; this.src=this.dataset.default;">
                                </div>
                                <h3 class="font-medium text-gray-800 text-sm mb-1 line-clamp-1">{{ $row['nama_produk'] }}</h3>
                                <p class="text-next-900 font-bold text-base mb-4">Rp {{ number_format($row['harga'], 0, ',', '.') }}</p>
                            </div>
                            <div class="flex items-stretch border-2 border-next-900 rounded-lg overflow-hidden">
                                <a href="{{ url('/product/' . $row['id_product']) }}" class="w-2/3 bg-next-900 text-white text-xs font-bold py-2 hover:bg-gray-800 transition flex items-center justify-center">
                                    Lihat
                                </a>
                                <a href="{{ url('/cart?add=' . $row['id_product']) }}" class="w-1/3 bg-white text-next-900 hover:bg-next-100 transition flex items-center justify-center" title="Tambah ke Keranjang">
                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="8.5" cy="19.5" r="1.5" fill="currentColor" stroke="none"/>
                                        <circle cx="16.5" cy="19.5" r="1.5" fill="currentColor" stroke="none"/>
                                        <path d="M2 3h2.5l2.3 11.2a1 1 0 0 0 1 .8h9.4a1 1 0 0 0 1-.8L19.5 7H5.5"/>
                                        <circle cx="18" cy="6.5" r="4.5" fill="currentColor" stroke="none"/>
                                        <path d="M18 4.5v4M16 6.5h4" stroke="white" stroke-width="1.6"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="col-span-full bg-white rounded-3xl p-12 text-center border border-gray-100">
                            <i class="ph ph-package text-4xl text-gray-300 mb-2"></i>
                            <p class="text-sm text-gray-500">Produk belum tersedia.</p>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </main>

    @include('footer')

    <script>
        const hargaInputs = document.querySelectorAll('.harga-input');

        function formatRibuan(input) {
            let angka = input.value.replace(/\D/g, '');
            input.value = angka.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        hargaInputs.forEach(input => {
            formatRibuan(input);
            input.addEventListener('input', () => formatRibuan(input));
        });

        document.getElementById('filterForm').addEventListener('submit', () => {
            hargaInputs.forEach(input => {
                input.value = input.value.replace(/\./g, '');
            });
        });
    </script>
</body>
</html>