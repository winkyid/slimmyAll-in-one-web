<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?= view('partials/head_brand') ?>
    <title><?= esc($settings['store_name']) ?> - <?= esc($settings['tagline']) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <?= view('partials/styles') ?>
</head>
<body>
    <?= view('partials/header', ['settings' => $settings, 'catalog' => $catalog, 'isGuest' => true]) ?>

    <main>
        <section class="hero container guest-page">
            <div class="badge"><i data-lucide="sparkles" style="width:14px;height:14px;"></i> Solusi Digital Terintegrasi</div>
            <h1><?= esc($settings['tagline']) ?></h1>
            <p><?= esc($settings['description']) ?></p>
            <div style="display:flex;justify-content:center;gap:16px;flex-wrap:wrap;">
                <a href="/layanan" class="btn">Lihat Layanan <i data-lucide="arrow-right" style="width:16px;height:16px;"></i></a>
                <a onclick="openModal('loginModal')" class="btn btn-outline">Login S-Account</a>
            </div>

            <div class="bento-grid">
                <div class="bento-cell wide">
                    <h4>Platform</h4>
                    <p><?= esc($settings['store_name']) ?></p>
                </div>
                <div class="bento-cell">
                    <h4>Layanan</h4>
                    <p class="mono"><?= $productCount ?>+ Produk</p>
                </div>
                <div class="bento-cell">
                    <h4>Hub</h4>
                    <p class="mono"><?= count($catalog) ?> Kategori</p>
                </div>
                <div class="bento-cell wide">
                    <h4>Lokasi Offline</h4>
                    <p><?= esc($settings['address']) ?></p>
                </div>
            </div>
        </section>
    </main>

    <?= view('partials/footer_compact', ['settings' => $settings]) ?>
    <?= view('partials/modals') ?>
    <?= view('partials/ui') ?>

    <script>
        lucide.createIcons();
        <?php include APPPATH . 'Views/partials/scripts.php'; ?>
    </script>
</body>
</html>
