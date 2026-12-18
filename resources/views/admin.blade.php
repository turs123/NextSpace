<?php
require_once '../backend/Product.php';

$productObj = new Product();
$allProducts = $productObj->getAllProducts();
$categories  = $productObj->getAllCategories();
$orders      = $productObj->getAllOrders();
$limit       = 5;
$totalProduk = count($allProducts);
$totalPages  = max(1, ceil($totalProduk / $limit));
$page        = isset($_GET['page']) ? max(1, min((int)$_GET['page'], $totalPages)) : 1;
$offset      = ($page - 1) * $limit;
$products    = $productObj->getProductsPaginated($limit, $offset);
$catMap = [];
foreach ($categories as $c) {
    $catMap[$c['id_category']] = $c['nama_kategori'];
}
$totalStok   = array_sum(array_column($allProducts, 'stok'));
$totalOrder  = count($orders);
$omset       = array_sum(array_column($orders, 'grandtotal'));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Console - NextSpace</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <link rel="stylesheet" type="text/css" href="style.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['MADEOkine', 'sans-serif'] },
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
    <header class="bg-next-900 text-white py-4 sticky top-0 z-40">
        <div class="max-w-6xl mx-auto px-6 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="admin.php" class="text-2xl font-bold tracking-tight">
                    NextSpace<span class="text-gray-400">.</span>
                </a>
                <span class="text-[10px] font-bold uppercase tracking-widest bg-white/10 text-gray-300 px-2.5 py-1 rounded-full">
                    Admin Console
                </span>
            </div>
            <div class="flex items-center gap-4 text-sm">
                <a href="landingpage.php" class="text-gray-300 hover:text-white transition flex items-center gap-1.5">
                    <i class="ph ph-storefront text-lg"></i>
                    <span>Lihat Toko</span>
                </a>
            </div>
        </div>
    </header>
    <main class="max-w-6xl mx-auto px-6 py-8">
        <?php if (isset($_GET['status'])) : ?>
            <div id="alertBox" class="mb-6 bg-next-900 text-white px-5 py-3.5 rounded-2xl flex items-center justify-between text-sm shadow-sm">
                <div class="flex items-center gap-2">
                    <i class="ph-fill ph-check-circle text-lg text-gray-300"></i>
                    <span>
                        <?php
                        if ($_GET['status'] === 'added') echo "Produk baru berhasil ditambahkan ke katalog.";
                        elseif ($_GET['status'] === 'updated') echo "Data produk berhasil diperbarui.";
                        elseif ($_GET['status'] === 'deleted') echo "Produk berhasil dihapus dari database.";
                        ?>
                    </span>
                </div>
                <button onclick="document.getElementById('alertBox').remove()" class="text-gray-400 hover:text-white">
                    <i class="ph ph-x"></i>
                </button>
            </div>
        <?php endif; ?>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
                <div class="flex items-center justify-between text-gray-400 mb-2">
                    <span class="text-xs font-bold uppercase tracking-wider">Total Produk</span>
                    <i class="ph ph-package text-xl text-next-900"></i>
                </div>
                <div class="text-2xl font-bold text-next-900"><?= $totalProduk; ?> <span class="text-xs font-normal text-gray-400">Item</span></div>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
                <div class="flex items-center justify-between text-gray-400 mb-2">
                    <span class="text-xs font-bold uppercase tracking-wider">Total Stok</span>
                    <i class="ph ph-stack text-xl text-next-900"></i>
                </div>
                <div class="text-2xl font-bold text-next-900"><?= $totalStok; ?> <span class="text-xs font-normal text-gray-400">Unit</span></div>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
                <div class="flex items-center justify-between text-gray-400 mb-2">
                    <span class="text-xs font-bold uppercase tracking-wider">Transaksi</span>
                    <i class="ph ph-receipt text-xl text-next-900"></i>
                </div>
                <div class="text-2xl font-bold text-next-900"><?= $totalOrder; ?> <span class="text-xs font-normal text-gray-400">Order</span></div>
            </div>
            <div class="bg-next-900 text-white p-5 rounded-2xl shadow-sm">
                <div class="flex items-center justify-between text-gray-400 mb-2">
                    <span class="text-xs font-bold uppercase tracking-wider">Total Pendapatan</span>
                    <i class="ph ph-wallet text-xl text-white"></i>
                </div>
                <div class="text-xl font-bold">Rp <?= number_format($omset, 0, ',', '.'); ?></div>
            </div>
        </div>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
            <div>
                <h1 class="text-2xl font-bold text-next-900">Manajemen Produk</h1>
                <p class="text-xs text-gray-500 mt-0.5">Kelola katalog gadget, harga, dan ketersediaan stok.</p>
            </div>
            <button onclick="openAddModal()" class="bg-next-900 text-white text-sm font-medium px-5 py-2.5 rounded-xl hover:bg-gray-800 transition inline-flex items-center gap-2 self-start sm:self-auto shadow-sm">
                <i class="ph ph-plus-circle text-lg"></i>
                <span>Tambah Produk</span>
            </button>
        </div>
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden mb-10">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-next-100/70 text-[11px] font-bold text-gray-500 uppercase tracking-wider border-b border-gray-100">
                            <th class="py-4 px-5">Produk</th>
                            <th class="py-4 px-4">Kategori</th>
                            <th class="py-4 px-4">Brand</th>
                            <th class="py-4 px-4">Harga</th>
                            <th class="py-4 px-4">Stok</th>
                            <th class="py-4 px-5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        <?php foreach ($products as $row) : ?>
                        <tr class="hover:bg-next-50/80 transition">
                            <td class="py-3.5 px-5">
                                <div class="flex items-center gap-3.5">
                                    <div class="w-12 h-12 rounded-xl bg-next-100 flex items-center justify-center overflow-hidden shrink-0 border border-gray-100">
                                        <img src="assets/<?= htmlspecialchars($row['gambar']); ?>" alt="" class="w-full h-full object-contain p-1" onerror="this.style.display='none';">
                                    </div>
                                    <div>
                                        <div class="text-[10px] font-bold text-gray-400"><?= htmlspecialchars($row['id_product']); ?></div>
                                        <div class="font-bold text-next-900 line-clamp-1"><?= htmlspecialchars($row['nama_produk']); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-xs text-gray-600">
                                <span class="bg-next-100 px-2.5 py-1 rounded-lg font-medium">
                                    <?= htmlspecialchars($catMap[$row['id_category']] ?? $row['id_category']); ?>
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-xs font-bold text-gray-700 uppercase">
                                <?= htmlspecialchars($row['brand']); ?>
                            </td>
                            <td class="py-3.5 px-4 font-bold text-next-900 whitespace-nowrap">
                                Rp <?= number_format($row['harga'], 0, ',', '.'); ?>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="text-xs font-bold <?= $row['stok'] <= 5 ? 'text-red-600 bg-red-50' : 'text-gray-700 bg-next-100'; ?> px-2.5 py-1 rounded-full">
                                    <?= $row['stok']; ?> unit
                                </span>
                            </td>
                            <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <button onclick='openEditModal(<?= json_encode($row); ?>)' class="p-2 rounded-lg bg-next-100 text-gray-700 hover:bg-next-900 hover:text-white transition" title="Edit">
                                        <i class="ph ph-pencil-simple text-base"></i>
                                    </button>
                                    <a href="../backend/Product_proses.php?delete=<?= urlencode($row['id_product']); ?>" onclick="return confirm('Hapus produk <?= htmlspecialchars($row['nama_produk']); ?>?')" class="p-2 rounded-lg bg-next-100 text-gray-700 hover:bg-red-600 hover:text-white transition" title="Hapus">
                                        <i class="ph ph-trash text-base"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <div class="px-5 py-4 bg-next-50/60 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div class="text-xs text-gray-500">
                            Menampilkan <span class="font-bold text-next-900"><?= $totalProduk > 0 ? $offset + 1 : 0; ?>–<?= min($offset + $limit, $totalProduk); ?></span> dari <span class="font-bold text-next-900"><?= $totalProduk; ?></span> produk
                        </div>
                        <?php if ($totalPages > 1) : ?>
                        <div class="flex items-center gap-1.5">
                            <a href="?page=<?= max(1, $page - 1); ?>" class="w-9 h-9 rounded-xl flex items-center justify-center border border-gray-200 bg-white text-gray-600 hover:bg-next-900 hover:text-white hover:border-next-900 transition <?= $page <= 1 ? 'pointer-events-none opacity-40' : ''; ?>">
                                <i class="ph ph-caret-left text-sm"></i>
                            </a>
                            <?php for ($i = 1; $i <= $totalPages; $i++) : ?>
                                <a href="?page=<?= $i; ?>" class="w-9 h-9 rounded-xl flex items-center justify-center text-xs font-bold transition <?= $i === $page ? 'bg-next-900 text-white shadow-sm' : 'bg-white border border-gray-200 text-gray-600 hover:bg-next-100'; ?>">
                                    <?= $i; ?>
                                </a>
                            <?php endfor; ?>
                            <a href="?page=<?= min($totalPages, $page + 1); ?>" class="w-9 h-9 rounded-xl flex items-center justify-center border border-gray-200 bg-white text-gray-600 hover:bg-next-900 hover:text-white hover:border-next-900 transition <?= $page >= $totalPages ? 'pointer-events-none opacity-40' : ''; ?>">
                                <i class="ph ph-caret-right text-sm"></i>
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="mb-5">
            <h2 class="text-xl font-bold text-next-900">Riwayat Transaksi Masuk</h2>
            <p class="text-xs text-gray-500 mt-0.5">Data relasi pesanan pelanggan dari tabel orders.</p>
        </div>
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-next-100/70 text-[11px] font-bold text-gray-500 uppercase tracking-wider border-b border-gray-100">
                            <th class="py-3.5 px-5">ID Order</th>
                            <th class="py-3.5 px-4">Pelanggan</th>
                            <th class="py-3.5 px-4">Tanggal Order</th>
                            <th class="py-3.5 px-5 text-right">Grand Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        <?php foreach ($orders as $ord) : ?>
                        <tr class="hover:bg-next-50/80 transition">
                            <td class="py-3.5 px-5 font-bold text-next-900"><?= htmlspecialchars($ord['id_order']); ?></td>
                            <td class="py-3.5 px-4 text-gray-600"><?= htmlspecialchars($ord['username'] ?? $ord['id_user']); ?></td>
                            <td class="py-3.5 px-4 text-xs text-gray-500"><?= htmlspecialchars($ord['tgl_order']); ?></td>
                            <td class="py-3.5 px-5 text-right font-bold text-next-900">Rp <?= number_format($ord['grandtotal'], 0, ',', '.'); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
    <div id="productModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm hidden">
        <div id="productModalBox" class="bg-white rounded-3xl p-7 w-full max-w-lg shadow-2xl relative border border-gray-100 transform transition-all duration-300 scale-95 opacity-0">
            <button onclick="closeProductModal()" class="absolute right-5 top-5 text-gray-400 hover:text-next-900 transition">
                <i class="ph ph-x text-xl"></i>
            </button>
            <div class="mb-6">
                <span id="modalBadge" class="text-[10px] font-bold uppercase tracking-widest bg-next-100 text-gray-600 px-3 py-1 rounded-full">
                    Katalog Baru
                </span>
                <h3 id="modalTitle" class="text-2xl font-bold text-next-900 mt-2">Tambah Produk</h3>
            </div>
            <form action="../backend/Product_proses.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" id="formAction" value="add">
                <input type="hidden" name="id_product" id="formIdProduct" value="">
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-1.5">Kategori</label>
                        <select name="id_category" id="formCategory" class="w-full bg-next-100 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-gray-300" required>
                            <?php foreach ($categories as $cat) : ?>
                                <option value="<?= $cat['id_category']; ?>"><?= htmlspecialchars($cat['nama_kategori']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-1.5">Brand</label>
                        <input type="text" name="brand" id="formBrand" placeholder="Contoh: ASUS, Apple" class="w-full bg-next-100 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-gray-300" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-1.5">Nama Produk</label>
                    <input type="text" name="nama_produk" id="formNama" placeholder="Nama lengkap gadget / komponen..." class="w-full bg-next-100 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-gray-300" required>
                </div>
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-1.5">Harga (Rp)</label>
                        <input type="number" name="harga" id="formHarga" placeholder="1500000" class="w-full bg-next-100 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-gray-300" required>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-1.5">Stok Unit</label>
                        <input type="number" name="stok" id="formStok" placeholder="10" class="w-full bg-next-100 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-gray-300" required>
                    </div>
                </div>
                <div class="mb-6">
                    <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-1.5">
                        Foto Produk <span id="fotoHint" class="normal-case font-normal text-gray-400">(JPG/PNG)</span>
                    </label>
                    <input type="file" name="gambar" accept="image/*" class="w-full bg-next-100 rounded-xl px-3.5 py-2 text-xs text-gray-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-next-900 file:text-white hover:file:bg-gray-800 cursor-pointer">
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeProductModal()" class="px-5 py-2.5 rounded-xl text-sm font-medium text-gray-600 hover:bg-next-100 transition">
                        Batal
                    </button>
                    <button type="submit" class="bg-next-900 text-white text-sm font-medium px-6 py-2.5 rounded-xl hover:bg-gray-800 transition shadow-sm">
                        Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const prodModal = document.getElementById('productModal');
        const prodBox   = document.getElementById('productModalBox');

        function showModalAnimation() {
            prodModal.classList.remove('hidden');
            setTimeout(() => {
                prodBox.classList.remove('scale-95', 'opacity-0');
                prodBox.classList.add('scale-100', 'opacity-100');
            }, 10);
        }
        function closeProductModal() {
            prodBox.classList.remove('scale-100', 'opacity-100');
            prodBox.classList.add('scale-95', 'opacity-0');
            setTimeout(() => {
                prodModal.classList.add('hidden');
            }, 250);
        }
        function openAddModal() {
            document.getElementById('modalBadge').innerText = 'Katalog Baru';
            document.getElementById('modalTitle').innerText = 'Tambah Produk';
            document.getElementById('formAction').value = 'add';
            document.getElementById('formIdProduct').value = '';
            document.getElementById('formBrand').value = '';
            document.getElementById('formNama').value = '';
            document.getElementById('formHarga').value = '';
            document.getElementById('formStok').value = '';
            document.getElementById('fotoHint').innerText = '(JPG/PNG)';
            showModalAnimation();
        }
        function openEditModal(data) {
            document.getElementById('modalBadge').innerText = 'Edit • ' + data.id_product;
            document.getElementById('modalTitle').innerText = 'Perbarui Produk';
            document.getElementById('formAction').value = 'edit';
            document.getElementById('formIdProduct').value = data.id_product;
            document.getElementById('formCategory').value = data.id_category;
            document.getElementById('formBrand').value = data.brand;
            document.getElementById('formNama').value = data.nama_produk;
            document.getElementById('formHarga').value = data.harga;
            document.getElementById('formStok').value = data.stok;
            document.getElementById('fotoHint').innerText = '(Kosongkan jika tidak ganti foto)';
            showModalAnimation();
        }
        window.addEventListener('click', (e) => {
            if (e.target === prodModal) closeProductModal();
        });
    </script>
</body>
</html>