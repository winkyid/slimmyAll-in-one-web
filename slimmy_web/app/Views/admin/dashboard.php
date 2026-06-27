<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?= view('partials/head_brand') ?>
    <title>Admin Dashboard | Slimmy</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <?= view('partials/styles') ?>
</head>
<body>
<?php $activeTab = $_GET['tab'] ?? 'overview'; ?>
<div class="dash-layout">
    <aside class="dash-sidebar">
        <a href="/admin" class="dash-logo"><img src="<?= esc(brand_logo_url()) ?>" alt="" class="dash-logo-img">Admin Panel</a>
        <nav class="dash-nav">
            <div class="dash-nav-label">Manajemen</div>
            <a href="/admin?tab=overview" class="<?= $activeTab === 'overview' ? 'active' : '' ?>"><i data-lucide="layout-dashboard" style="width:16px;"></i> Overview</a>
            <a href="/admin?tab=products" class="<?= $activeTab === 'products' ? 'active' : '' ?>"><i data-lucide="box" style="width:16px;"></i> Produk</a>
            <a href="/admin?tab=categories" class="<?= $activeTab === 'categories' ? 'active' : '' ?>"><i data-lucide="folder-tree" style="width:16px;"></i> Kategori</a>
            <a href="/admin?tab=orders" class="<?= $activeTab === 'orders' ? 'active' : '' ?>"><i data-lucide="shopping-bag" style="width:16px;"></i> Pesanan</a>
            <a href="/" target="_blank"><i data-lucide="external-link" style="width:16px;"></i> Lihat Storefront</a>

            <div class="dash-nav-label">Struktur Katalog</div>
            <?php
            $renderNav = function ($items, $depth = 0) use (&$renderNav) {
                foreach ($items as $item) {
                    echo '<div class="' . ($depth ? 'dash-nav-children' : '') . '">';
                    echo '<span style="display:flex;align-items:center;gap:8px;padding:8px 10px;font-size:0.82rem;color:var(--text-muted);"><i data-lucide="' . ($depth === 2 ? 'box' : ($depth ? 'folder' : 'layers')) . '" style="width:13px;"></i>' . esc($item['name']) . '</span>';
                    if (! empty($item['children'])) $renderNav($item['children'], $depth + 1);
                    echo '</div>';
                }
            };
            $renderNav($categoryTree);
            ?>
        </nav>
        <div class="dash-footer">
            <a href="/auth/logout" style="color:#ff6b6b;display:flex;align-items:center;gap:8px;padding:10px 12px;text-decoration:none;font-size:0.88rem;"><i data-lucide="log-out" style="width:16px;"></i> Logout</a>
        </div>
    </aside>

    <main class="dash-main">
        <div class="dash-header">
            <h1>Admin Dashboard</h1>
            <p>Kelola produk, kategori 3-tingkat, gambar, dan pesanan.</p>
        </div>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert-box alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert-box alert-error"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>

        <?php if ($activeTab === 'overview'): ?>
            <div class="stat-grid">
                <div class="stat-card"><h4>Produk</h4><p><?= $stats['products'] ?></p></div>
                <div class="stat-card"><h4>Kategori</h4><p><?= $stats['categories'] ?></p></div>
                <div class="stat-card"><h4>Pesanan</h4><p><?= $stats['orders'] ?></p></div>
                <div class="stat-card"><h4>Item Keranjang</h4><p><?= $stats['carts'] ?></p></div>
            </div>
            <div class="panel">
                <div class="panel-head"><h3>Ringkasan</h3></div>
                <p style="color:var(--text-muted);line-height:1.7;">Struktur katalog menggunakan 3 tingkat: <strong>Hub</strong> → <strong>Grup</strong> → <strong>Leaf</strong>. Produk hanya ditambahkan pada kategori leaf (tingkat 3). Gambar produk bisa diupload atau via URL eksternal.</p>
            </div>
        <?php endif; ?>

        <?php if ($activeTab === 'products'): ?>
            <div style="display:grid;grid-template-columns:1fr 380px;gap:24px;align-items:start;">
                <div class="panel" style="margin:0;">
                    <div class="panel-head"><h3>Daftar Produk</h3><span class="tag"><?= count($products) ?> item</span></div>
                    <div style="overflow-x:auto;">
                        <table class="data-table">
                            <thead><tr><th></th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Status</th><th>Aksi</th></tr></thead>
                            <tbody>
                            <?php foreach ($products as $p): ?>
                                <tr>
                                    <td>
                                        <?php if (! empty($p['image_url'])): ?>
                                            <img src="<?= esc(product_image($p['image_url'])) ?>" class="thumb" alt="">
                                        <?php else: ?>
                                            <div class="thumb" style="display:flex;align-items:center;justify-content:center;color:var(--accent);opacity:0.5;"><i data-lucide="image" style="width:16px;"></i></div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div><?= esc($p['name']) ?></div>
                                        <div style="font-size:0.75rem;color:var(--text-muted);font-family:var(--font-mono);">/<?= esc($p['slug']) ?></div>
                                    </td>
                                    <td><span class="tag"><?= esc($p['cat_name'] ?? '-') ?></span></td>
                                    <td style="font-family:var(--font-mono);color:var(--accent);"><?= format_price($p['price']) ?></td>
                                    <td><span class="tag <?= $p['status'] === 'inactive' ? 'tag-warn' : 'tag-ok' ?>"><?= esc($p['status']) ?></span></td>
                                    <td style="white-space:nowrap;">
                                        <button class="btn btn-outline btn-sm" style="padding:4px 8px;font-size:0.78rem;margin-right:4px;" onclick='editProduct(<?= json_encode($p) ?>)'>Edit</button>
                                        <form action="/admin/products/delete/<?= $p['id'] ?>" method="post" style="display:inline;" data-confirm="Hapus produk?">
                                            <button type="submit" style="background:none;border:none;color:#ff6b6b;cursor:pointer;padding:4px;"><i data-lucide="trash-2" style="width:14px;"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="panel" style="margin:0;" id="productFormPanel">
                    <div class="panel-head"><h3 id="productFormTitle">Tambah Produk</h3></div>
                    <form id="productForm" action="/admin/products/store" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="product_id" id="productId" value="">
                        <div class="form-field"><label>Nama Produk</label><input type="text" name="name" id="productName" required></div>
                        <div class="form-field">
                            <label>Kategori (Leaf / Tingkat 3)</label>
                            <select name="category_id" id="productCategory" required>
                                <option value="">-- Pilih kategori leaf --</option>
                                <?php foreach ($categoryOptions as $opt): ?>
                                    <?php if ($opt['depth'] === 3): ?>
                                        <option value="<?= $opt['id'] ?>"><?= esc($opt['name']) ?></option>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </select>
                            <p class="form-hint">Produk hanya bisa ditambahkan di kategori tingkat 3.</p>
                        </div>
                        <div class="form-grid">
                            <div class="form-field"><label>Harga (0 = Custom)</label><input type="number" name="price" id="productPrice" min="0" step="1000" value="0"></div>
                            <div class="form-field">
                                <label>Tipe</label>
                                <select name="service_type" id="productType">
                                    <option value="custom_request">Custom Request</option>
                                    <option value="fixed">Fixed Price</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-field">
                            <label>Status</label>
                            <select name="status" id="productStatus">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                        <div class="form-field"><label>Deskripsi</label><textarea name="description" id="productDesc" rows="3"></textarea></div>
                        <div class="form-field">
                            <label>URL Gambar (online)</label>
                            <input type="url" name="image_url" id="productImageUrl" placeholder="https://example.com/image.jpg">
                        </div>
                        <div class="form-field">
                            <label>Upload Gambar</label>
                            <input type="file" name="image" id="productImageFile" accept="image/*">
                            <p class="form-hint">Opsional. Upload file atau isi URL di atas.</p>
                        </div>
                        <div id="productImagePreview" style="margin-bottom:14px;display:none;"><img src="" alt="" style="max-width:100%;border-radius:8px;border:1px solid var(--border-color);"></div>
                        <button type="submit" class="btn" style="width:100%;" id="productSubmitBtn">Tambah Produk</button>
                        <button type="button" class="btn btn-outline" style="width:100%;margin-top:8px;display:none;" id="productCancelBtn" onclick="resetProductForm()">Batal Edit</button>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($activeTab === 'categories'): ?>
            <div style="display:grid;grid-template-columns:1fr 380px;gap:24px;">
                <div class="panel" style="margin:0;">
                    <div class="panel-head"><h3>Pohon Kategori (3 Tingkat)</h3></div>
                    <?php
                    $renderTree = function ($items, $depth = 0) use (&$renderTree) {
                        echo '<ul style="list-style:none;padding-left:' . ($depth * 16) . 'px;">';
                        foreach ($items as $item) {
                            $levelLabel = ['Hub', 'Grup', 'Leaf'][$depth] ?? 'L' . ($depth + 1);
                            echo '<li style="padding:8px 0;border-bottom:1px solid var(--border-color);display:flex;justify-content:space-between;align-items:center;">';
                            echo '<div><span class="tag" style="margin-right:8px;">' . $levelLabel . '</span><strong>' . esc($item['name']) . '</strong>';
                            if (! empty($item['description'])) echo '<div style="font-size:0.82rem;color:var(--text-muted);margin-top:2px;">' . esc($item['description']) . '</div>';
                            echo '</div>';
                            echo '<form action="/admin/categories/delete/' . $item['id'] . '" method="post" data-confirm="Hapus kategori dan semua isinya?"><button type="submit" style="background:none;border:none;color:#ff6b6b;cursor:pointer;"><i data-lucide="trash-2" style="width:14px;"></i></button></form>';
                            echo '</li>';
                            if (! empty($item['children'])) $renderTree($item['children'], $depth + 1);
                        }
                        echo '</ul>';
                    };
                    $renderTree($categoryTree);
                    ?>
                </div>
                <div class="panel" style="margin:0;">
                    <div class="panel-head"><h3>Tambah Kategori</h3></div>
                    <form action="/admin/categories/store" method="post">
                        <div class="form-field"><label>Nama</label><input type="text" name="name" required placeholder="Nama kategori"></div>
                        <div class="form-field">
                            <label>Parent</label>
                            <select name="parent_id">
                                <option value="">-- Tingkat 1: Hub --</option>
                                <?php foreach ($categoryOptions as $opt): ?>
                                    <?php if ($opt['depth'] < 3): ?>
                                        <option value="<?= $opt['id'] ?>"><?= esc($opt['name']) ?> (Lv<?= $opt['depth'] ?>)</option>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </select>
                            <p class="form-hint">Hub (Lv1) → Grup (Lv2) → Leaf (Lv3). Maks 3 tingkat.</p>
                        </div>
                        <div class="form-field"><label>Deskripsi</label><textarea name="description" rows="3"></textarea></div>
                        <button type="submit" class="btn" style="width:100%;">Tambah Kategori</button>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($activeTab === 'orders'): ?>
            <div class="panel">
                <div class="panel-head"><h3>Semua Pesanan</h3></div>
                <table class="data-table" id="adminOrdersTable">
                    <thead><tr><th>ID</th><th>User</th><th>Produk</th><th>Kode</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr></thead>
                    <tbody>
                    <?php if (empty($orders)): ?>
                        <tr><td colspan="7" style="text-align:center;color:var(--text-muted);padding:24px;">Belum ada pesanan</td></tr>
                    <?php else: ?>
                        <?php foreach ($orders as $order): ?>
                        <?php
                        $orderData = [
                            'id'                => (int) $order['id'],
                            'product_id'        => (int) $order['product_id'],
                            'product_name'      => $order['product_name'],
                            'product_slug'      => $order['product_slug'] ?? '',
                            'image_url'         => product_image($order['image_url'] ?? null),
                            'price_formatted'   => format_price($order['price'] ?? 0),
                            'verification_code' => $order['verification_code'],
                            'order_status'      => $order['order_status'],
                            'created_at'        => $order['created_at'],
                            's_account_prefix'  => $order['s_account_prefix'] ?? '',
                            'email'             => $order['email'] ?? '',
                        ];
                        ?>
                        <tr class="clickable-row" data-order="<?= esc(rawurlencode(json_encode($orderData)), 'attr') ?>" onclick="handleAdminOrderRowClick(event, this)">
                            <td style="font-family:var(--font-mono);">#<?= $order['id'] ?></td>
                            <td><?= esc($order['s_account_prefix']) ?>@scount.com</td>
                            <td><?= esc($order['product_name']) ?></td>
                            <td style="font-family:var(--font-mono);"><?= esc($order['verification_code']) ?></td>
                            <td><span class="tag"><?= esc($order['order_status']) ?></span></td>
                            <td style="font-size:0.78rem;color:var(--text-muted);"><?= esc($order['created_at']) ?></td>
                            <td><span style="font-size:0.78rem;color:var(--text-muted);">Klik baris untuk detail</span></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </main>
</div>

<?= view('partials/ui') ?>
<?= view('partials/dash_modals') ?>

<script>
lucide.createIcons();
<?php include APPPATH . 'Views/partials/scripts.php'; ?>

function editProduct(p) {
    document.getElementById('productFormTitle').innerText = 'Edit Produk';
    document.getElementById('productForm').action = '/admin/products/update/' + p.id;
    document.getElementById('productId').value = p.id;
    document.getElementById('productName').value = p.name;
    document.getElementById('productCategory').value = p.category_id;
    document.getElementById('productPrice').value = p.price;
    document.getElementById('productType').value = p.service_type;
    document.getElementById('productStatus').value = p.status;
    document.getElementById('productDesc').value = p.description || '';
    document.getElementById('productImageUrl').value = (p.image_url && p.image_url.startsWith('http')) ? p.image_url : '';
    document.getElementById('productSubmitBtn').innerText = 'Simpan Perubahan';
    document.getElementById('productCancelBtn').style.display = 'block';
    const preview = document.getElementById('productImagePreview');
    if (p.image_url) {
        preview.style.display = 'block';
        preview.querySelector('img').src = p.image_url.startsWith('http') ? p.image_url : '/' + p.image_url.replace(/^\//, '');
    } else {
        preview.style.display = 'none';
    }
    document.getElementById('productFormPanel').scrollIntoView({ behavior: 'smooth' });
}

function resetProductForm() {
    document.getElementById('productFormTitle').innerText = 'Tambah Produk';
    document.getElementById('productForm').action = '/admin/products/store';
    document.getElementById('productForm').reset();
    document.getElementById('productSubmitBtn').innerText = 'Tambah Produk';
    document.getElementById('productCancelBtn').style.display = 'none';
    document.getElementById('productImagePreview').style.display = 'none';
}
</script>
</body>
</html>
