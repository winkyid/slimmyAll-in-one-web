<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?= view('partials/head_brand') ?>
    <title><?= esc($product['name']) ?> | <?= esc($settings['store_name']) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <?= view('partials/styles') ?>
</head>
<body>
    <?= view('partials/header', ['settings' => $settings, 'catalog' => $catalog ?? []]) ?>

    <main class="container detail-page">
        <nav class="breadcrumb">
            <a href="<?= session()->get('logged_in') ? (session()->get('role') === 'admin' ? '/admin' : '/dashboard') : '/layanan' ?>">Home</a>
            <?php foreach ($breadcrumb as $crumb): ?>
                <i data-lucide="chevron-right"></i>
                <a href="/layanan#leaf-<?= $crumb['id'] ?>"><?= esc($crumb['name']) ?></a>
            <?php endforeach; ?>
            <i data-lucide="chevron-right"></i>
            <span><?= esc($product['name']) ?></span>
        </nav>

        <div class="detail-grid">
            <div class="detail-visual bento">
                <?php if (! empty($product['image_url'])): ?>
                    <img src="<?= esc(product_image($product['image_url'])) ?>" alt="<?= esc($product['name']) ?>" style="width:100%;border-radius:8px;object-fit:cover;max-height:320px;border:1px solid var(--border-color);">
                <?php else: ?>
                    <div class="visual-placeholder">
                        <i data-lucide="package" style="width:48px;height:48px;color:var(--accent);opacity:0.6;"></i>
                    </div>
                <?php endif; ?>
            </div>

            <div class="detail-info bento">
                <div class="detail-meta">
                    <span class="badge-type"><?= $product['service_type'] === 'fixed' ? 'Harga Tetap' : 'Custom Request' ?></span>
                    <span class="badge-status"><?= esc($product['status']) ?></span>
                </div>
                <h1><?= esc($product['name']) ?></h1>
                <p class="detail-desc"><?= esc($product['description']) ?: 'Layanan premium dengan hasil pengerjaan terbaik dan dukungan prioritas.' ?></p>

                <div class="price-block">
                    <span class="price-label">Estimasi Harga</span>
                    <span class="price-value"><?= format_price($product['price']) ?></span>
                </div>

                <div class="detail-actions">
                    <?php if (session()->get('logged_in')): ?>
                        <button class="btn" onclick="addToCart(<?= $product['id'] ?>, this)">
                            + Keranjang <i data-lucide="shopping-cart" style="width:16px;height:16px;"></i>
                        </button>
                        <button class="btn btn-outline" onclick="openCheckoutModal(<?= $product['id'] ?>, '<?= esc(addslashes($product['name'])) ?>')">
                            Checkout Langsung
                        </button>
                    <?php else: ?>
                        <button class="btn" onclick="openCheckoutModal(<?= $product['id'] ?>, '<?= esc(addslashes($product['name'])) ?>')">
                            Checkout <i data-lucide="arrow-right" style="width:16px;height:16px;"></i>
                        </button>
                        <a onclick="openModal('loginModal')" class="btn btn-outline" style="cursor:pointer;">Login dulu</a>
                    <?php endif; ?>
                    <a href="<?= session()->get('logged_in') ? '/dashboard' : '/layanan' ?>" class="btn btn-outline">Kembali</a>
                </div>
            </div>
        </div>
    </main>

    <?= view('partials/footer', ['settings' => $settings]) ?>
    <?= view('partials/modals') ?>
    <?= view('partials/ui') ?>

    <script>
        lucide.createIcons();
        <?php include APPPATH . 'Views/partials/scripts.php'; ?>
    </script>
</body>
</html>
