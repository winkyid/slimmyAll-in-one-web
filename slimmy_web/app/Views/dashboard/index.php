<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?= view('partials/head_brand') ?>
    <title>Dashboard | <?= esc($settings['store_name']) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <?= view('partials/styles') ?>
</head>
<body>
<div class="dash-layout">
    <aside class="dash-sidebar">
        <a href="/dashboard" class="dash-logo"><img src="<?= esc(brand_logo_url()) ?>" alt="" class="dash-logo-img"><?= esc($settings['store_name']) ?></a>

        <nav class="dash-nav">
            <div class="dash-nav-label">Menu</div>
            <a href="#overview" class="active" onclick="switchDashTab('overview', this)"><i data-lucide="layout-dashboard" style="width:16px;"></i> Overview</a>
            <a href="#catalog" onclick="switchDashTab('catalog', this)"><i data-lucide="store" style="width:16px;"></i> Layanan</a>
            <a href="#orders" onclick="switchDashTab('orders', this)"><i data-lucide="package" style="width:16px;"></i> Pesanan Saya</a>
            <a href="#cart" onclick="switchDashTab('cart', this)"><i data-lucide="shopping-cart" style="width:16px;"></i> Keranjang <?php if ($cartCount > 0): ?><span class="cart-badge" id="sidebarCartBadge"><?= $cartCount ?></span><?php endif; ?></a>

            <div class="dash-nav-label">Kategori</div>
            <?php
            $renderNav = function ($items, $depth = 0) use (&$renderNav) {
                foreach ($items as $item) {
                    $cls = $depth > 0 ? 'dash-nav-children' : '';
                    echo '<div class="' . $cls . '">';
                    $anchor = $depth === 0 ? '#hub-' . $item['id'] : ($depth === 1 ? '#group-' . $item['id'] : '#leaf-' . $item['id']);
                    echo '<a href="' . $anchor . '" onclick="switchDashTab(\'catalog\', document.querySelector(\'[href=\\\'#catalog\\\']\'))"><i data-lucide="' . ($depth === 2 ? 'box' : ($depth ? 'folder' : 'layers')) . '" style="width:14px;"></i> ' . esc($item['name']) . '</a>';
                    if (! empty($item['children'])) {
                        $renderNav($item['children'], $depth + 1);
                    }
                    echo '</div>';
                }
            };
            $renderNav($catalog);
            ?>
        </nav>

        <div class="dash-footer">
            <a href="/auth/logout" style="color:#ff6b6b;display:flex;align-items:center;gap:8px;padding:10px 12px;text-decoration:none;font-size:0.88rem;">
                <i data-lucide="log-out" style="width:16px;"></i> Logout (<?= esc(session()->get('s_account_prefix')) ?>)
            </a>
        </div>
    </aside>

    <main class="dash-main">
        <div class="dash-header">
            <h1>Selamat datang, <?= esc(session()->get('s_account_prefix')) ?></h1>
            <p>Kelola pesanan, jelajahi layanan, dan checkout dari keranjang.</p>
        </div>

        <div id="panel-overview" class="dash-tab-panel active">
            <div class="stat-grid">
                <div class="stat-card"><h4>Pesanan</h4><p id="statOrdersCount"><?= count($orders) ?></p></div>
                <div class="stat-card"><h4>Keranjang</h4><p id="statCartCount"><?= $cartCount ?></p></div>
                <div class="stat-card"><h4>Hub</h4><p><?= count($catalog) ?></p></div>
                <div class="stat-card"><h4>Status</h4><p style="font-size:1rem;color:#51cf66;">Active</p></div>
            </div>

            <div class="panel">
                <div class="panel-head"><h3>Pesanan Terbaru</h3></div>
                <table class="data-table" id="overviewOrders">
                    <thead><tr><th>Produk</th><th>Kode</th><th>Status</th><th>Tanggal</th></tr></thead>
                    <tbody>
                    <?php if (empty($orders)): ?>
                        <tr><td colspan="4" style="text-align:center;color:var(--text-muted);padding:24px;">Belum ada pesanan. Jelajahi layanan dan tambahkan ke keranjang.</td></tr>
                    <?php else: ?>
                        <?php foreach (array_slice($orders, 0, 5) as $order): ?>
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
                            ];
                            ?>
                            <tr class="clickable-row" data-order="<?= esc(rawurlencode(json_encode($orderData)), 'attr') ?>" onclick="handleClientOrderRowClick(event, this)">
                                <td><?= esc($order['product_name']) ?></td>
                                <td style="font-family:var(--font-mono);font-size:0.82rem;"><?= esc($order['verification_code']) ?></td>
                                <td><span class="tag"><?= esc($order['order_status']) ?></span></td>
                                <td style="font-size:0.82rem;color:var(--text-muted);"><?= esc($order['created_at']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div id="panel-catalog" class="dash-tab-panel">
            <?php foreach ($catalog as $hub): ?>
                <div class="hub-block section-anchor" id="hub-<?= $hub['id'] ?>">
                    <div class="hub-header category-header">
                        <div class="category-icon"><i data-lucide="layers"></i></div>
                        <div>
                            <h2 class="hub-title"><?= esc($hub['name']) ?></h2>
                            <p class="category-desc"><?= esc($hub['description']) ?></p>
                        </div>
                    </div>
                    <?php foreach ($hub['children'] ?? [] as $group): ?>
                        <div class="group-block section-anchor" id="group-<?= $group['id'] ?>">
                            <h3 class="group-title"><?= esc($group['name']) ?></h3>
                            <p class="group-desc"><?= esc($group['description']) ?></p>
                            <?php foreach ($group['children'] ?? [] as $leaf): ?>
                                <?php if (empty($leaf['products'])) continue; ?>
                                <div class="leaf-block" id="leaf-<?= $leaf['id'] ?>">
                                    <div class="leaf-title"><i data-lucide="chevron-right" style="width:14px;"></i> <?= esc($leaf['name']) ?></div>
                                    <div class="grid">
                                        <?php foreach ($leaf['products'] as $product): ?>
                                            <div class="card" style="cursor:default;">
                                                <?php if (! empty($product['image_url'])): ?>
                                                    <img src="<?= esc(product_image($product['image_url'])) ?>" alt="" class="card-image">
                                                <?php else: ?>
                                                    <div class="card-image-placeholder"><i data-lucide="box" style="width:28px;height:28px;"></i></div>
                                                <?php endif; ?>
                                                <h3><?= esc($product['name']) ?></h3>
                                                <p><?= esc($product['description']) ?: 'Layanan premium.' ?></p>
                                                <div class="card-footer">
                                                    <span class="price-tag"><?= format_price($product['price']) ?></span>
                                                    <div style="display:flex;gap:8px;">
                                                        <a href="/product/<?= esc($product['slug']) ?>" class="btn btn-outline" style="padding:6px 10px;font-size:0.78rem;">Detail</a>
                                                        <button class="btn" style="padding:6px 10px;font-size:0.78rem;" onclick="addToCart(<?= $product['id'] ?>, this)">+ Keranjang</button>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <div id="panel-orders" class="dash-tab-panel">
            <div class="panel">
                <div class="panel-head"><h3>Semua Pesanan</h3></div>
                <table class="data-table" id="ordersTable">
                    <thead><tr><th>ID</th><th>Produk</th><th>Kode Verifikasi</th><th>Status</th><th>Tanggal</th></tr></thead>
                    <tbody>
                    <?php if (empty($orders)): ?>
                        <tr><td colspan="5" style="text-align:center;color:var(--text-muted);padding:24px;">Belum ada pesanan.</td></tr>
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
                            ];
                            ?>
                            <tr class="clickable-row" data-order="<?= esc(rawurlencode(json_encode($orderData)), 'attr') ?>" onclick="handleClientOrderRowClick(event, this)">
                                <td style="font-family:var(--font-mono);">#<?= $order['id'] ?></td>
                                <td><?= esc($order['product_name']) ?></td>
                                <td style="font-family:var(--font-mono);"><?= esc($order['verification_code']) ?></td>
                                <td><span class="tag"><?= esc($order['order_status']) ?></span></td>
                                <td style="font-size:0.82rem;color:var(--text-muted);"><?= esc($order['created_at']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div id="panel-cart" class="dash-tab-panel">
            <div class="panel">
                <div class="panel-head">
                    <h3>Keranjang Belanja</h3>
                    <?php if (! empty($cartItems)): ?>
                        <button class="btn" id="cartCheckoutBtn" onclick="checkoutCart(this)">Checkout Semua</button>
                    <?php else: ?>
                        <button class="btn" id="cartCheckoutBtn" style="display:none;" onclick="checkoutCart(this)">Checkout Semua</button>
                    <?php endif; ?>
                </div>
                <div id="cartContainer">
                    <?php if (empty($cartItems)): ?>
                        <p style="color:var(--text-muted);text-align:center;padding:24px;">Keranjang kosong.</p>
                    <?php else: ?>
                        <?php foreach ($cartItems as $item): ?>
                            <?php
                            $itemData = [
                                'id'              => (int) $item['id'],
                                'product_id'      => (int) $item['product_id'],
                                'slug'            => $item['slug'] ?? '',
                                'name'            => $item['name'],
                                'description'     => $item['description'] ?? '',
                                'service_type'    => $item['service_type'] ?? '',
                                'category_name'   => $item['category_name'] ?? '-',
                                'quantity'        => (int) $item['quantity'],
                                'price'           => (float) $item['price'],
                                'price_formatted' => format_price($item['price']),
                                'image_url'       => product_image($item['image_url'] ?? null),
                            ];
                            ?>
                            <div class="cart-row cart-row-clickable" id="cart-item-<?= $item['id'] ?>" data-item="<?= esc(rawurlencode(json_encode($itemData)), 'attr') ?>" onclick="handleCartRowClick(event, this)">
                                <?php if (! empty($item['image_url'])): ?>
                                    <img src="<?= esc(product_image($item['image_url'])) ?>" alt="">
                                <?php else: ?>
                                    <div class="cart-thumb" style="display:flex;align-items:center;justify-content:center;color:var(--accent);"><i data-lucide="box" style="width:20px;"></i></div>
                                <?php endif; ?>
                                <div class="cart-row-info">
                                    <h4><?= esc($item['name']) ?></h4>
                                    <p><?= esc($item['category_name']) ?> · Qty: <?= $item['quantity'] ?></p>
                                </div>
                                <span class="cart-row-price"><?= format_price($item['price']) ?></span>
                                <button class="btn btn-outline" style="padding:6px 10px;font-size:0.78rem;color:#ff6b6b;border-color:rgba(255,107,107,0.3);" onclick="event.stopPropagation(); removeFromCart(<?= $item['id'] ?>, this)">Hapus</button>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>
</div>

<?= view('partials/ui') ?>
<?= view('partials/dash_modals') ?>

<script>
    lucide.createIcons();
    <?php include APPPATH . 'Views/partials/scripts.php'; ?>

    function switchDashTab(name, el) {
        document.querySelectorAll('.dash-tab-panel').forEach(p => p.classList.remove('active'));
        document.getElementById('panel-' + name)?.classList.add('active');
        document.querySelectorAll('.dash-nav a').forEach(a => a.classList.remove('active'));
        if (el) el.classList.add('active');
    }

    const hash = window.location.hash.replace('#', '');
    if (['overview', 'catalog', 'orders', 'cart'].includes(hash)) {
        switchDashTab(hash, document.querySelector('[href="#' + hash + '"]'));
    }
</script>
</body>
</html>
