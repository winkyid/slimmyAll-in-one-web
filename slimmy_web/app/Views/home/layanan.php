<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?= view('partials/head_brand') ?>
    <title>Layanan | <?= esc($settings['store_name']) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <?= view('partials/styles') ?>
</head>
<body>
    <?= view('partials/header', ['settings' => $settings, 'catalog' => $catalog, 'isGuest' => true]) ?>

    <main class="container guest-page">
        <div class="page-intro">
            <h1>Semua Layanan</h1>
            <p>Struktur 3 tingkat: Hub → Grup → Layanan</p>
        </div>

        <?php if (! empty($catalog)): ?>
            <div class="hub-quick-nav" data-hub-filter>
                <button type="button" class="hub-quick-link active" data-hub="">Semua</button>
                <?php foreach ($catalog as $hub): ?>
                    <button type="button" class="hub-quick-link" data-hub="<?= $hub['id'] ?>"><?= esc($hub['name']) ?></button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <section class="services-section" style="padding-top:0;">
            <?= view('home/_catalog', ['catalog' => $catalog]) ?>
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
