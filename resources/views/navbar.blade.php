<div id="cartConfig" hidden
     data-logged-in="{{ auth()->check() ? '1' : '0' }}"
     data-cart-url="{{ url('/cart') }}"
     data-csrf="{{ csrf_token() }}"></div>

<div class="bg-white border-b border-gray-100 text-xs text-gray-500 py-2 hidden md:block">
    <div class="max-w-7xl mx-auto px-6 flex justify-between items-center">
        <div class="flex gap-4">
            <span><i class="ph ph-phone"></i>&nbsp; +62 812 3456 7890</span>
            <span><i class="ph ph-envelope-simple"></i>&nbsp; support@nextspace.id</span>
        </div>
        <div class="flex gap-4">
        </div>
    </div>
</div>
<header class="bg-white py-5 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-6 flex items-center justify-between gap-8">
        <a href="{{ url('/homepage') }}" class="text-3xl font-bold text-next-900 tracking-tight shrink-0">
            NextSpace<span class="text-gray-400">.</span>
        </a>
        <form action="{{ url('/catalog') }}" method="GET" class="relative w-full flex">
            <input
                type="text"
                name="q"
                value="{{ request('q') }}"
                placeholder="Cari gadget, laptop, atau komponen PC..."
                class="w-full bg-next-100 text-gray-700 rounded-full py-3 pl-6 pr-12 focus:outline-none focus:ring-2 focus:ring-gray-300 transition"
            >
            <button
                type="submit"
                aria-label="Cari produk"
                class="absolute right-2 top-1.5 p-2 bg-next-900 text-white rounded-full hover:bg-gray-800 transition cursor-pointer"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </button>
        </form>
        <div class="flex items-center gap-5 shrink-0">
            <div class="relative" id="cartWrapper">
                <button type="button" onclick="toggleCartPopover()" class="text-gray-700 hover:text-next-900 transition flex items-center gap-2 cursor-pointer p-1">
                    <div class="relative">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        <span id="cartBadge" class="absolute -top-1 -right-1 bg-next-900 text-white text-[10px] font-bold w-4 h-4 flex items-center justify-center rounded-full">{{ $totalCartItems }}</span>
                    </div>
                </button>
                <div id="cartPopover" class="hidden absolute right-0 top-full mt-3 w-80 sm:w-96 bg-white rounded-3xl shadow-2xl border border-gray-200/80 p-5 z-50 transform transition-all duration-200 origin-top-right scale-95 opacity-0">
                    <div id="cartPopoverBody">
                        <div class="flex items-center justify-between pb-3 mb-3 border-b border-gray-100">
                            <div class="flex items-center gap-2">
                                <i class="ph-fill ph-shopping-bag text-lg text-next-900"></i>
                                <span class="font-bold text-sm text-next-900">Keranjang Belanja</span>
                            </div>
                            <span class="text-[11px] font-bold bg-next-100 text-gray-600 px-2.5 py-0.5 rounded-full">{{ $totalCartItems }} Item</span>
                        </div>
                        @if (!empty($cartItems))
                            <div class="max-h-64 overflow-y-auto space-y-3 pr-1 mb-4">
                                @foreach ($cartItems as $cItem)
                                <div class="flex items-center gap-3 bg-next-50 p-2.5 rounded-2xl border border-gray-100">
                                    <div class="w-12 h-12 rounded-xl bg-white flex items-center justify-center overflow-hidden shrink-0 border border-gray-100">
                                        <img src="{{ asset('assets/' . $cItem['gambar']) }}" alt="" class="w-full h-full object-contain p-1" onerror="this.style.display='none';">
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <h4 class="text-xs font-bold text-next-900 truncate">{{ $cItem['nama_produk'] }}</h4>
                                        <div class="text-[11px] text-gray-500 mt-0.5">
                                            Rp {{ number_format($cItem['harga'], 0, ',', '.') }} <span class="font-bold text-next-900">x{{ $cItem['qty'] }}</span>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-1">
                                        <button type="button" data-no-loader data-product-id="{{ $cItem['id_product'] }}" onclick="handleCartAction('remove', this.dataset.productId, this)" class="w-6 h-6 rounded-lg bg-white border border-gray-200 flex items-center justify-center text-xs font-bold text-gray-600 hover:bg-next-900 hover:text-white transition cursor-pointer">-</button>
                                        <button type="button" data-no-loader data-product-id="{{ $cItem['id_product'] }}" onclick="handleCartAction('add', this.dataset.productId, this)" class="w-6 h-6 rounded-lg bg-white border border-gray-200 flex items-center justify-center text-xs font-bold text-gray-600 hover:bg-next-900 hover:text-white transition cursor-pointer">+</button>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            <div class="pt-3 border-t border-gray-100">
                                <div class="flex items-center justify-between mb-4">
                                    <span class="text-xs text-gray-500">Total Pembayaran</span>
                                    <span class="text-base font-bold text-next-900">Rp {{ number_format($cartGrandTotal, 0, ',', '.') }}</span>
                                </div>
                                @auth
                                    <form action="{{ url('/cart/checkout') }}" method="POST">
                                        @csrf
                                        <button type="submit" name="checkout" class="w-full bg-next-900 text-white text-xs font-bold py-3 rounded-xl hover:bg-gray-800 transition flex items-center justify-center gap-2 shadow-sm cursor-pointer">
                                            <span>Checkout Sekarang</span>
                                            <i class="ph ph-arrow-right text-sm"></i>
                                        </button>
                                    </form>
                                @else
                                    <button type="button" onclick="toggleCartPopover(); openAuthModal();" class="w-full bg-next-900 text-white text-xs font-bold py-3 rounded-xl hover:bg-gray-800 transition cursor-pointer">
                                        Masuk untuk Checkout
                                    </button>
                                @endauth
                            </div>
                        @else
                            <div class="py-8 text-center">
                                <i class="ph ph-shopping-cart text-3xl text-gray-300 mb-2"></i>
                                <p class="text-xs text-gray-500">Keranjang belanja masih kosong.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            @auth
                <div class="hidden md:flex items-center gap-3">
                    @if (auth()->user()->role === 'admin')
                        <a href="{{ url('/admin/dashboard') }}" class="text-xs font-bold bg-next-900 text-white px-3.5 py-2 rounded-full hover:bg-gray-800 transition">
                            Admin Panel
                        </a>
                    @endif
                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 text-sm font-bold text-next-900 bg-next-100 px-3.5 py-1.5 rounded-full">
                        <i class="ph-fill ph-user-circle text-xl"></i>
                        <span>{{ auth()->user()->name ?? auth()->user()->username }}</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Keluar dari akun?')" class="inline">
                        @csrf
                        <button type="submit" title="Keluar" class="text-gray-400 hover:text-red-600 transition p-1 cursor-pointer">
                            <i class="ph ph-sign-out text-xl"></i>
                        </button>
                    </form>
                </div>
            @else
                <button onclick="openAuthModal()" class="hidden md:flex items-center gap-2 text-gray-700 hover:text-next-900 font-medium transition cursor-pointer">
                    <i class="ph ph-user-circle text-2xl"></i>
                    <span>Masuk</span>
                </button>
            @endauth
        </div>
    </div>
</header>
<nav class="bg-next-900 text-white hidden md:block">
    <div class="max-w-7xl mx-auto px-6 flex items-center">
        <div class="relative group">
            <div class="bg-gray-800 py-3 px-6 flex items-center justify-between cursor-pointer hover:bg-gray-700 transition w-64">
                <div class="flex items-center gap-3">
                    <i class="ph ph-list text-xl"></i>
                    <span class="font-medium">Semua Kategori</span>
                </div>
                <i class="ph ph-caret-down text-sm text-gray-400 group-hover:rotate-180 transition-transform duration-200"></i>
            </div>
            <div class="absolute left-0 top-full w-64 bg-white text-gray-800 rounded-b-2xl shadow-xl border border-gray-100 py-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                <a href="{{ url('/catalog') }}" class="flex items-center justify-between px-5 py-2.5 text-sm hover:bg-next-100 hover:text-next-900 font-semibold transition">
                    <span>Semua Produk</span>
                    <i class="ph ph-squares-four text-gray-400"></i>
                </a>
                <div class="border-t border-gray-100 my-1"></div>
                @foreach ($navCategories as $cat)
                    <a href="{{ url('/catalog?kategori[]=' . $cat->id_category) }}" class="flex items-center justify-between px-5 py-2.5 text-sm text-gray-600 hover:bg-next-100 hover:text-next-900 hover:font-medium transition">
                        <span>{{ $cat->nama_category }}</span>
                        <i class="ph ph-caret-right text-xs text-gray-400"></i>
                    </a>
                @endforeach
            </div>
        </div>
        <div class="flex gap-8 ml-8 text-sm font-medium">
            <a href="{{ url('/homepage') }}" class="hover:text-gray-300 transition">Beranda</a>
            <a href="{{ url('/catalog') }}" class="hover:text-gray-300 transition">Katalog</a>
            <a href="#" class="hover:text-gray-300 transition">Trade-In</a>
            <a href="#" class="hover:text-gray-300 transition">About Us</a>
        </div>
    </div>
</nav>
<div id="authModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm hidden">
    <div class="bg-white rounded-3xl p-8 w-full max-w-md shadow-2xl relative border border-gray-100 transform transition-all scale-95 opacity-0 duration-300" id="modalContainer">
        <button onclick="closeAuthModal()" class="absolute right-5 top-5 text-gray-400 hover:text-gray-700 transition">
            <i class="ph ph-x text-xl"></i>
        </button>
        <div id="modal-login" class="transition-opacity duration-300 ease-in-out opacity-100">
            <div class="text-center mb-6">
                <h3 class="text-2xl font-bold text-next-900">Selamat Datang</h3>
                <p class="text-xs text-gray-400 mt-1">Masuk untuk melanjutkan belanja di NextSpace</p>
            </div>
            <form action="{{ url('/login') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-2">Username</label>
                    <input type="text" name="username" class="w-full bg-next-100 border border-transparent rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-gray-400 transition" required>
                </div>
                <div class="mb-6">
                    <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-2">Password</label>
                    <input type="password" name="password" class="w-full bg-next-100 border border-transparent rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-gray-400 transition" required>
                </div>
                <button type="submit" class="w-full bg-next-900 text-white font-medium py-3 rounded-xl hover:bg-gray-800 transition shadow-sm">
                    Masuk Sekarang
                </button>
            </form>
            <p class="text-center text-xs text-gray-500 mt-6">
                Belum punya akun? <button type="button" onclick="switchModalTab('register')" class="text-next-900 font-bold hover:underline">Daftar di sini</button>
            </p>
        </div>
        <div id="modal-register" class="hidden transition-opacity duration-300 ease-in-out opacity-0">
            <div class="text-center mb-6">
                <h3 class="text-2xl font-bold text-next-900">Buat Akun Baru</h3>
                <p class="text-xs text-gray-400 mt-1">Gabung bersama NextSpace sekarang</p>
            </div>
            <form action="{{ url('/register') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-2">Username Baru</label>
                    <input type="text" name="username" class="w-full bg-next-100 border border-transparent rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-gray-400 transition" required>
                </div>
                <div class="mb-6">
                    <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-2">Password</label>
                    <input type="password" name="password" class="w-full bg-next-100 border border-transparent rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-gray-400 transition" required>
                </div>
                <button type="submit" class="w-full bg-next-900 text-white font-medium py-3 rounded-xl hover:bg-gray-800 transition shadow-sm">
                    Daftar Akun
                </button>
            </form>
            <p class="text-center text-xs text-gray-500 mt-6">
                Sudah punya akun? <button type="button" onclick="switchModalTab('login')" class="text-next-900 font-bold hover:underline">Masuk</button>
            </p>
        </div>
    </div>
</div>
<div id="loginRequiredModal" class="fixed inset-0 z-[60] flex items-center justify-center bg-black/60 backdrop-blur-sm hidden">
    <div id="loginRequiredContainer" class="bg-white rounded-3xl p-7 w-full max-w-sm shadow-2xl relative border border-gray-100 transform transition-all scale-95 opacity-0 duration-200 text-center">
        <button type="button" onclick="closeLoginRequiredModal()" class="absolute right-4 top-4 text-gray-400 hover:text-gray-700 transition cursor-pointer">
            <i class="ph ph-x text-xl"></i>
        </button>

        

        <h3 class="text-xl font-bold text-next-900">Masuk Dulu, ya!</h3>
        <p class="text-xs text-gray-500 mt-2 leading-relaxed">
            Fitur Add to Cart hanya tersedia untuk customer yang sudah punya akun.
        </p>

        <div class="mt-6 flex flex-col gap-2.5">
            <button type="button" onclick="closeLoginRequiredModal(); setTimeout(() => { openAuthModal(); switchModalTab('login'); }, 180);" class="w-full bg-next-900 text-white text-xs font-bold py-3 rounded-xl hover:bg-gray-800 transition cursor-pointer">
                Login
            </button>
            <button type="button" onclick="closeLoginRequiredModal(); setTimeout(() => { openAuthModal(); switchModalTab('register'); }, 180);" class="w-full bg-next-100 text-next-900 text-xs font-bold py-3 rounded-xl hover:bg-gray-200 transition cursor-pointer">
                Register
            </button>
        </div>
    </div>
</div>
<div id="pageLoader" class="fixed inset-0 z-[100] bg-white/80 backdrop-blur-md flex flex-col items-center justify-center transition-opacity duration-300 opacity-100">
    <div class="relative flex items-center justify-center">
        <div class="w-12 h-12 rounded-full border-[3px] border-gray-200 border-t-next-900 animate-spin"></div>
    </div>
    <p class="mt-4 text-xl font-bold tracking-widest text-next-900 animate-pulse">
        NextSpace<span class="text-gray-400">.</span>
    </p>
</div>
<script>
    const modal = document.getElementById('authModal');
    const container = document.getElementById('modalContainer');
    const formLogin = document.getElementById('modal-login');
    const formRegister = document.getElementById('modal-register');

    function openAuthModal() {
        modal.classList.remove('hidden');
        setTimeout(() => {
            container.classList.remove('scale-95', 'opacity-0');
            container.classList.add('scale-100', 'opacity-100');
        }, 10);
    }
    function closeAuthModal() {
        container.classList.remove('scale-100', 'opacity-100');
        container.classList.add('scale-95', 'opacity-0');
        setTimeout(() => modal.classList.add('hidden'), 200);
    }
    function switchModalTab(target) {
        const hide = target === 'register' ? formLogin : formRegister;
        const show = target === 'register' ? formRegister : formLogin;
        hide.classList.remove('opacity-100');
        hide.classList.add('opacity-0');
        setTimeout(() => {
            hide.classList.add('hidden');
            show.classList.remove('hidden');
            setTimeout(() => {
                show.classList.remove('opacity-0');
                show.classList.add('opacity-100');
            }, 20);
        }, 300);
    }

    const loginRequiredModal = document.getElementById('loginRequiredModal');
    const loginRequiredContainer = document.getElementById('loginRequiredContainer');

    function openLoginRequiredModal() {
        loginRequiredModal.classList.remove('hidden');
        setTimeout(() => {
            loginRequiredContainer.classList.remove('scale-95', 'opacity-0');
            loginRequiredContainer.classList.add('scale-100', 'opacity-100');
        }, 10);
    }
    function closeLoginRequiredModal() {
        loginRequiredContainer.classList.remove('scale-100', 'opacity-100');
        loginRequiredContainer.classList.add('scale-95', 'opacity-0');
        setTimeout(() => loginRequiredModal.classList.add('hidden'), 200);
    }
    loginRequiredModal.addEventListener('click', (e) => {
        if (e.target === loginRequiredModal) closeLoginRequiredModal();
    });

    const pageLoader = document.getElementById('pageLoader');

    function showLoader() {
        if (!pageLoader) return;
        pageLoader.classList.remove('hidden', 'opacity-0');
        pageLoader.classList.add('opacity-100');
    }
    function hideLoader() {
        if (!pageLoader) return;
        setTimeout(() => {
            pageLoader.classList.remove('opacity-100');
            pageLoader.classList.add('opacity-0');
            setTimeout(() => pageLoader.classList.add('hidden'), 300);
        }, 350);
    }
    window.addEventListener('load', hideLoader);
    window.addEventListener('pageshow', (e) => { if (e.persisted) hideLoader(); });
    window.addEventListener('beforeunload', showLoader);

    const cartPopover = document.getElementById('cartPopover');
    const cartWrapper = document.getElementById('cartWrapper');

    function toggleCartPopover() {
        if (cartPopover.classList.contains('hidden')) {
            cartPopover.classList.remove('hidden');
            setTimeout(() => {
                cartPopover.classList.remove('scale-95', 'opacity-0');
                cartPopover.classList.add('scale-100', 'opacity-100');
            }, 10);
        } else {
            cartPopover.classList.remove('scale-100', 'opacity-100');
            cartPopover.classList.add('scale-95', 'opacity-0');
            setTimeout(() => cartPopover.classList.add('hidden'), 200);
        }
    }
    document.addEventListener('click', (e) => {
        if (cartWrapper && !cartWrapper.contains(e.target) && !cartPopover.classList.contains('hidden')) {
            toggleCartPopover();
        }
    });

    const cartConfig = document.getElementById('cartConfig').dataset;
    const IS_LOGGED_IN = cartConfig.loggedIn === '1';
    let cartBusy = false;

    async function refreshCartUI() {
        const res = await fetch(window.location.href, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin'
        });
        const doc = new DOMParser().parseFromString(await res.text(), 'text/html');

        const newBadge = doc.getElementById('cartBadge');
        const newBody = doc.getElementById('cartPopoverBody');
        if (newBadge) document.getElementById('cartBadge').textContent = newBadge.textContent;
        if (newBody) document.getElementById('cartPopoverBody').innerHTML = newBody.innerHTML;
    }

    async function handleCartAction(action, productId, btn) {
        if (!IS_LOGGED_IN) {
            openLoginRequiredModal();
            return;
        }
        if (cartBusy) return;
        cartBusy = true;
        if (btn) btn.disabled = true;

        try {
            const url = cartConfig.cartUrl + '?' + action + '=' + encodeURIComponent(productId);
            const res = await fetch(url, {
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (res.status === 401) {
                openLoginRequiredModal();
                return;
            }
            if (!res.ok) throw new Error('HTTP ' + res.status);

            await refreshCartUI();
        } catch (err) {
            console.error(err);
            alert('Gagal memperbarui keranjang, coba lagi ya.');
        } finally {
            cartBusy = false;
            if (btn) btn.disabled = false;
        }
    }
</script>